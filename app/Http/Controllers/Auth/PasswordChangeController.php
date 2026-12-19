<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\EmailCodeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;
use RuntimeException;

class PasswordChangeController extends Controller
{
    public function edit(Request $request): View
    {
        return view('auth.password-change', ['user' => $request->user()]);
    }

    public function sendCode(Request $request, EmailCodeService $emailCodes): RedirectResponse
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:10', 'confirmed'],
        ]);

        $user = $request->user();
        $key = 'password-change-send:' . $user->id;
        if (RateLimiter::tooManyAttempts($key, 3)) {
            return back()->withErrors(['email' => 'Trop de demandes. Réessayez dans quelques minutes.']);
        }
        RateLimiter::hit($key, 600);

        $request->session()->put('pending_password_change', [
            'password' => Crypt::encryptString($data['password']),
            'expires_at' => now()->addMinutes(10)->timestamp,
        ]);

        try {
            $emailCodes->send($user, 'Code de confirmation du changement de mot de passe', 'Vous avez demandé à modifier le mot de passe de votre compte. Saisissez ce code pour confirmer la modification.');
        } catch (RuntimeException $exception) {
            $request->session()->forget('pending_password_change');
            RateLimiter::clear($key);
            return back()->withErrors(['email' => $exception->getMessage()]);
        }

        return redirect()->route('account.password.verify')
            ->with('status', 'Un code de confirmation vient d’être envoyé à votre adresse électronique.');
    }

    public function verifyForm(Request $request): View|RedirectResponse
    {
        if (! $this->hasPendingChange($request)) {
            return redirect()->route('account.password.edit')
                ->withErrors(['password' => 'Demandez d’abord la modification de votre mot de passe.']);
        }

        return view('auth.password-change-verify');
    }

    public function verify(Request $request): RedirectResponse
    {
        $data = $request->validate(['code' => ['required', 'digits:6']]);
        $user = $request->user();
        $pending = $request->session()->get('pending_password_change');

        if (! $this->hasPendingChange($request) || $user->code_expires_at?->isPast() || $user->code_attempts >= 5) {
            $request->session()->forget('pending_password_change');
            return redirect()->route('account.password.edit')
                ->withErrors(['code' => 'Le code a expiré ou le nombre de tentatives est dépassé. Recommencez la procédure.']);
        }

        if (! $user->email_verification_code || ! Hash::check($data['code'], $user->email_verification_code)) {
            $user->increment('code_attempts');
            return back()->withErrors(['code' => 'Le code saisi est incorrect.']);
        }

        try {
            $newPassword = Crypt::decryptString($pending['password']);
        } catch (\Throwable) {
            $request->session()->forget('pending_password_change');
            return redirect()->route('account.password.edit')
                ->withErrors(['password' => 'La demande a expiré. Recommencez la procédure.']);
        }

        $user->forceFill([
            'password' => $newPassword,
            'email_verification_code' => null,
            'code_expires_at' => null,
            'code_attempts' => 0,
        ])->save();

        $request->session()->forget('pending_password_change');
        RateLimiter::clear('password-change-send:' . $user->id);

        $destination = $user->isSuperAdmin() ? 'admin.security.index' : 'account.password.edit';
        return redirect()->route($destination)->with('status', 'Le mot de passe a été modifié après vérification de votre adresse électronique.');
    }

    public function resend(Request $request, EmailCodeService $emailCodes): RedirectResponse
    {
        if (! $this->hasPendingChange($request)) {
            return redirect()->route('account.password.edit')
                ->withErrors(['code' => 'La demande a expiré. Recommencez la procédure.']);
        }

        $key = 'password-change-resend:' . $request->user()->id;
        if (RateLimiter::tooManyAttempts($key, 3)) {
            return back()->withErrors(['code' => 'Trop de renvois. Réessayez dans quelques minutes.']);
        }
        RateLimiter::hit($key, 600);

        try {
            $emailCodes->send($request->user(), 'Nouveau code de confirmation du mot de passe', 'Voici votre nouveau code pour confirmer la modification de votre mot de passe.');
        } catch (RuntimeException $exception) {
            return back()->withErrors(['code' => $exception->getMessage()]);
        }

        $request->session()->put('pending_password_change.expires_at', now()->addMinutes(10)->timestamp);
        return back()->with('status', 'Un nouveau code vient de vous être envoyé.');
    }

    private function hasPendingChange(Request $request): bool
    {
        $pending = $request->session()->get('pending_password_change');
        return is_array($pending)
            && ! empty($pending['password'])
            && ! empty($pending['expires_at'])
            && (int) $pending['expires_at'] >= now()->timestamp;
    }
}
