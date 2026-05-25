<?php

namespace App\Providers;

use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\ServiceProvider;

/**
 * Proveedor principal de la aplicación. Personaliza el email de verificación de correo.
 */
class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        VerifyEmail::toMailUsing(function (object $notifiable, string $url) {
            return (new MailMessage)
                ->subject('Verifica tu correo electrónico — Venalia')
                ->view('emails.verify-email', [
                    'url'  => $url,
                    'name' => $notifiable->name,
                ]);
        });
    }
}
