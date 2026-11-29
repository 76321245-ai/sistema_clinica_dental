<?php

namespace App\Providers;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\ServiceProvider;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Http\Request;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        RateLimiter::for('login', fn (Request $request) => Limit::perMinute(5)
            ->by(strtolower((string) $request->input('email')).'|'.$request->ip()));
        ResetPassword::toMailUsing(function ($notifiable, $token) {
            // Use the configured site, never an untrusted request Host header.
            $url = rtrim(config('app.url'), '/').route('password.reset', [
                'token' => $token,
                'email' => $notifiable->getEmailForPasswordReset(),
            ], false);

            return (new MailMessage)
                ->subject('Recupera tu contraseña')
                ->greeting('¡Hola!')
                ->line('Recibiste este correo porque solicitaste restablecer la contraseña de tu cuenta en Clínica Odontológica.')
                ->action('Restablecer contraseña', $url)
                ->line('Este enlace caducará en 60 minutos.')
                ->line('Si no solicitaste el cambio, no necesitas hacer nada.')
                ->salutation('Saludos, Clínica Odontológica');
        });
    }
}
