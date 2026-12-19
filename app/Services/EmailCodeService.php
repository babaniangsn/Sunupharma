<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use RuntimeException;
use Throwable;

class EmailCodeService
{
    public function send(User $user, string $subject, string $intro): void
    {
        $mailer = (string) config('mail.default');
        if (in_array($mailer, ['log', 'array'], true)) {
            throw new RuntimeException('L’envoi réel des courriels n’est pas configuré. Configurez un serveur SMTP dans le fichier .env.');
        }

        $code = (string) random_int(100000, 999999);
        $user->forceFill([
            'email_verification_code' => Hash::make($code),
            'code_expires_at' => now()->addMinutes(10),
            'code_attempts' => 0,
        ])->save();

        try {
            Mail::raw($intro . "\n\nVotre code de vérification SunuPharma est : {$code}.\nIl expire dans 10 minutes.", function ($message) use ($user, $subject) {
                $message->to($user->email)->subject($subject);
            });
        } catch (Throwable $exception) {
            $user->forceFill([
                'email_verification_code' => null,
                'code_expires_at' => null,
                'code_attempts' => 0,
            ])->save();

            report($exception);
            throw new RuntimeException('Le courriel de vérification n’a pas pu être envoyé. Vérifiez la configuration SMTP puis demandez un nouveau code.');
        }
    }
}
