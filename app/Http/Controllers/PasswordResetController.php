<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class PasswordResetController extends Controller
{
    // Muestra el formulario donde se escribe el correo
    public function showForgotForm()
    {
        return view('auth.forgot-password');
    }

    // Envía el enlace de recuperación al correo
    public function sendResetLink(Request $request)
    {
        $request->validate(
            ['email' => 'required|email'],
            [
                'email.required' => 'Escribe tu correo electrónico.',
                'email.email' => 'Escribe un correo válido, por ejemplo nombre@correo.com.',
            ]
        );

        $status = Password::sendResetLink($request->only('email'));

        // Keep the same response for existing and unknown email addresses.
        if (in_array($status, [Password::RESET_LINK_SENT, Password::INVALID_USER], true)) {
            $message = in_array(config('mail.default'), ['log', 'array'], true)
                ? 'Solicitud procesada en modo de prueba local. No se enviará un correo real.'
                : 'Si el correo está registrado, recibirás un enlace de recuperación.';
            return back()->with('status', $message);
        }

        if ($status === Password::RESET_THROTTLED) {
            return back()->withErrors(['email' => 'Espera un momento antes de volver a intentarlo.'])->onlyInput('email');
        }

        return back()->withErrors([
            'email' => 'No pudimos enviar el enlace. Verifica el correo ingresado.',
        ])->onlyInput('email');
    }

    // Muestra el formulario para escribir la nueva contraseña
    public function showResetForm(Request $request, string $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    // Guarda la nueva contraseña
    public function resetPassword(Request $request)
    {
        $request->validate(
            [
                'token' => 'required',
                'email' => 'required|email',
                'password' => 'required|min:8|confirmed',
            ],
            [
                'email.required' => 'Escribe tu correo electrónico.',
                'email.email' => 'Escribe un correo válido, por ejemplo nombre@correo.com.',
                'password.required' => 'Escribe la nueva contraseña.',
                'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
                'password.confirmed' => 'Las contraseñas no coinciden.',
            ]
        );

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                DB::transaction(function () use ($user, $password) {
                    $user->forceFill([
                        'password' => Hash::make($password),
                        'remember_token' => Str::random(60),
                    ])->save();

                    if (config('session.driver') === 'database') {
                        DB::connection(config('session.connection'))
                            ->table(config('session.table', 'sessions'))
                            ->where('user_id', $user->getAuthIdentifier())->delete();
                    }
                });

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('login')->with('status', 'Tu contraseña fue restablecida. Ya puedes iniciar sesión.');
        }

        return back()->withErrors([
            'email' => 'El enlace no es válido o ya venció. Solicita uno nuevo.',
        ])->onlyInput('email');
    }
}
