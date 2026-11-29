<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class SessionAndRecoveryTest extends TestCase
{
    use DatabaseTransactions;

    private function storedSession(int $minutesAgo): string
    {
        config(['session.driver' => 'database', 'session.lifetime' => 120]);
        $admin = User::where('rol', 'administrador')->firstOrFail();
        $id = bin2hex(random_bytes(20));
        $key = auth()->guard('web')->getName();
        DB::table('sessions')->insert(['id' => $id, 'user_id' => $admin->id,
            'payload' => base64_encode(json_encode([$key => $admin->id, '_token' => 'qa-session-token'])),
            'last_activity' => now()->subMinutes($minutesAgo)->timestamp]);
        $this->freshBrowserSession();
        return $id;
    }

    private function freshBrowserSession(): void
    {
        auth()->forgetGuards();
        auth()->shouldUse('web');
        app('session')->forgetDrivers();
        app()->forgetInstance('session.store');
    }

    public function test_database_session_expires_after_120_minutes_of_inactivity_on_web(): void
    {
        $id = $this->storedSession(121);
        $this->withCookie(config('session.cookie'), $id)->get('/')->assertRedirect('/login');
        $this->assertGuest('web');
    }

    public function test_expired_browser_session_cannot_read_the_api(): void
    {
        $id = $this->storedSession(121);
        $this->withCookie(config('session.cookie'), $id)
            ->withHeaders(['Origin' => 'http://localhost', 'Referer' => 'http://localhost/'])
            ->getJson('/api/pacientes')->assertUnauthorized();
    }

    public function test_activity_renews_the_database_session_before_expiry(): void
    {
        $id = $this->storedSession(119);
        $this->withCookie(config('session.cookie'), $id)->get('/')->assertOk();
        $this->assertAuthenticated('web');
        $this->assertGreaterThanOrEqual(now()->subSeconds(2)->timestamp,
            DB::table('sessions')->where('id', $id)->value('last_activity'));
    }

    private function qaUser(): User
    {
        return User::create(['name' => 'QA Recuperacion', 'email' => 'qa.recovery.'.bin2hex(random_bytes(5)).'@example.test',
            'password' => 'ClaveInicialQA123', 'rol' => 'administrador']);
    }

    private function requestToken(User $user): string
    {
        Notification::fake();
        $this->from('/forgot-password')->post('/forgot-password', ['email' => $user->email])
            ->assertRedirect('/forgot-password')->assertSessionHas('status');
        $token = '';
        Notification::assertSentTo($user, ResetPassword::class, function ($notification, $channels) use ($user, &$token) {
            $this->assertContains('mail', $channels);
            $token = $notification->token;
            $message = $notification->toMail($user);
            $this->assertSame('Recupera tu contraseña', $message->subject);
            $this->assertStringContainsString('/reset-password/'.$token, $message->actionUrl);
            $this->assertStringContainsString('email=', $message->actionUrl);
            return true;
        });
        $this->assertNotSame('', $token);
        $this->assertDatabaseHas('password_reset_tokens', ['email' => $user->email]);
        $this->assertNotSame($token, DB::table('password_reset_tokens')->where('email', $user->email)->value('token'));
        return $token;
    }

    private function resetPayload(User $user, string $token): array
    {
        return ['email' => $user->email, 'token' => $token,
            'password' => 'ClaveNuevaQA456', 'password_confirmation' => 'ClaveNuevaQA456'];
    }

    public function test_local_recovery_generates_a_message_resets_password_and_rejects_token_reuse(): void
    {
        $user = $this->qaUser();
        $token = $this->requestToken($user);
        $this->get('/reset-password/'.$token.'?email='.urlencode($user->email))->assertOk();
        $this->post('/reset-password', $this->resetPayload($user, $token))->assertRedirect('/login');
        $this->assertTrue(Hash::check('ClaveNuevaQA456', $user->fresh()->password));
        $this->assertFalse(Hash::check('ClaveInicialQA123', $user->fresh()->password));
        $this->assertDatabaseMissing('password_reset_tokens', ['email' => $user->email]);
        $this->from('/reset-password/'.$token)->post('/reset-password', $this->resetPayload($user, $token))
            ->assertSessionHasErrors('email');
        $this->post('/login', ['email' => $user->email, 'password' => 'ClaveNuevaQA456'])->assertRedirect('/');
        $this->assertAuthenticatedAs($user, 'web');
    }

    public function test_recovery_rejects_invalid_expired_and_mismatched_tokens(): void
    {
        $user = $this->qaUser();
        $token = $this->requestToken($user);
        $this->post('/reset-password', $this->resetPayload($user, 'invalid-token'))->assertSessionHasErrors('email');
        $this->post('/reset-password', array_replace($this->resetPayload($user, $token), ['password_confirmation' => 'different']))
            ->assertSessionHasErrors('password');
        $this->post('/reset-password', array_replace($this->resetPayload($user, $token), ['password' => '1234567', 'password_confirmation' => '1234567']))
            ->assertSessionHasErrors('password');
        $this->travel(61)->minutes();
        $this->post('/reset-password', $this->resetPayload($user, $token))->assertSessionHasErrors('email');
        $this->assertTrue(Hash::check('ClaveInicialQA123', $user->fresh()->password));
        $this->travelBack();
    }

    public function test_reset_invalidates_only_that_users_existing_database_sessions(): void
    {
        config(['session.driver' => 'database']);
        $user = $this->qaUser();
        $token = $this->requestToken($user);
        $other = User::where('id', '!=', $user->id)->firstOrFail();
        foreach (['qa-reset-session-a' => $user->id, 'qa-reset-session-b' => $user->id, 'qa-reset-other-session' => $other->id] as $id => $owner) {
            DB::table('sessions')->insert(['id' => $id, 'user_id' => $owner, 'payload' => base64_encode(serialize([])), 'last_activity' => time()]);
        }
        $this->post('/reset-password', $this->resetPayload($user, $token))->assertRedirect('/login');
        $this->assertDatabaseMissing('sessions', ['id' => 'qa-reset-session-a']);
        $this->assertDatabaseMissing('sessions', ['id' => 'qa-reset-session-b']);
        $this->assertDatabaseHas('sessions', ['id' => 'qa-reset-other-session', 'user_id' => $other->id]);
    }

    public function test_local_recovery_response_does_not_reveal_if_an_email_exists(): void
    {
        $user = $this->qaUser();
        Notification::fake();
        $this->post('/forgot-password', ['email' => $user->email])
            ->assertSessionHas('status', 'Solicitud procesada en modo de prueba local. No se enviará un correo real.');
        $this->post('/forgot-password', ['email' => 'qa.unknown@example.test'])
            ->assertSessionHas('status', 'Solicitud procesada en modo de prueba local. No se enviará un correo real.');
        Notification::assertSentToTimes($user, ResetPassword::class, 1);
    }

    public function test_reset_link_uses_configured_site_instead_of_the_request_host(): void
    {
        config(['app.url' => 'http://127.0.0.1:8000']);
        $user = $this->qaUser();
        Notification::fake();
        $this->withServerVariables(['HTTP_HOST' => 'untrusted.example.test'])
            ->post('/forgot-password', ['email' => $user->email])->assertSessionHas('status');
        Notification::assertSentTo($user, ResetPassword::class, function ($notification) use ($user) {
            $this->assertStringStartsWith('http://127.0.0.1:8000/reset-password/', $notification->toMail($user)->actionUrl);
            return true;
        });
    }

    public function test_search_treats_sql_like_input_as_text_without_exposing_all_patients(): void
    {
        $admin = User::where('rol', 'administrador')->firstOrFail();
        \Laravel\Sanctum\Sanctum::actingAs($admin);
        $before = DB::table('paciente')->count();
        $this->getJson('/api/pacientes?page=1&q='.urlencode("%' OR 1=1 --"))
            ->assertOk()->assertJsonPath('total', 0)->assertJsonCount(0, 'data');
        $this->assertSame($before, DB::table('paciente')->count());
    }
}
