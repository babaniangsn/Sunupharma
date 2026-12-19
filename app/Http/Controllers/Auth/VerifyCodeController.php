<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Services\EmailCodeService;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;

class VerifyCodeController extends Controller
{
    public function show(Request $request): View|RedirectResponse
    {
        $user = $request->user();
        abort_unless($user, 401);

        if ($user->email_verified_at) {
            return redirect()->intended('/pharmacie/dashboard');
        }

        return view('auth.verify-code');
    }

    public function verify(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'array', 'size:6'],
            'code.*' => ['required', 'digits:1'],
        ]);

        $user = $request->user();
        if ($user->code_expires_at?->isPast() || $user->code_attempts >= 5) {
            return back()->withErrors(['code' => 'Le code a expiré ou le nombre de tentatives est dépassé. Renvoyez un nouveau code.']);
        }

        $code = implode('', $data['code']);
        if (!$user->email_verification_code || !Hash::check($code, $user->email_verification_code)) {
            $user->increment('code_attempts');
            return back()->withErrors(['code' => 'Le code saisi est incorrect.']);
        }

        $user->forceFill([
            'email_verified_at' => now(),
            'email_verification_code' => null,
            'code_expires_at' => null,
            'code_attempts' => 0,
        ])->save();

        return redirect()->intended('/pharmacie/dashboard')->with('status', 'Adresse e-mail vérifiée.');
    }

    public function resend(Request $request, EmailCodeService $emailCodes): RedirectResponse
    {
        $user = $request->user();
        if ($user->email_verified_at) {
            return redirect()->intended('/pharmacie/dashboard');
        }

        $key = 'verification-resend:' . $user->id;
        if (RateLimiter::tooManyAttempts($key, 3)) {
            return back()->withErrors(['code' => 'Veuillez patienter avant de demander un nouveau code.']);
        }
        RateLimiter::hit($key, 60);

        try {
            $emailCodes->send($user, 'Nouveau code de vérification SunuPharma', 'Voici votre nouveau code pour confirmer votre adresse électronique.');
        } catch (\RuntimeException $exception) {
            return back()->withErrors(['code' => $exception->getMessage()]);
        }

        return back()->with('status', 'Un nouveau code vient de vous être envoyé par courriel.');
    }
}
