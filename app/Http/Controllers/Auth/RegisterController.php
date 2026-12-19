<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Pharmacy;
use App\Models\PlatformSetting;
use App\Models\User;
use App\Services\EmailCodeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RuntimeException;

class RegisterController extends Controller
{
    public function showRegistrationForm(): View
    {
        return view('auth.register');
    }

    public function register(Request $request, EmailCodeService $emailCodes): RedirectResponse
    {
        $data = $request->validate([
            'nom_pharmacie' => ['required', 'string', 'max:255'],
            'adresse' => ['required', 'string', 'max:255'],
            'telephone' => ['required', 'string', 'max:50'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = DB::transaction(function () use ($data) {
            $baseSlug = Str::slug($data['nom_pharmacie']) ?: 'pharmacie';
            $slug = $baseSlug;
            $suffix = 1;
            while (Pharmacy::where('slug', $slug)->exists()) {
                $slug = $baseSlug . '-' . $suffix++;
            }

            $pharmacy = Pharmacy::create([
                'nom' => $data['nom_pharmacie'],
                'slug' => $slug,
                'adresse' => $data['adresse'],
                'telephone' => $data['telephone'],
                'email' => $data['email'],
                'statut' => 'essai',
                'trial_ends_at' => now()->addDays((int) PlatformSetting::valueFor('default_trial_days', 14)),
            ]);

            return User::create([
                'pharmacy_id' => $pharmacy->id,
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => 'responsable',
            ]);
        });

        Auth::login($user);
        $request->session()->regenerate();

        try {
            $emailCodes->send($user, 'Code de vérification SunuPharma', 'Bienvenue sur SunuPharma. Confirmez votre adresse électronique pour activer votre compte.');
        } catch (RuntimeException $exception) {
            return redirect()->route('verification.notice')->withErrors(['email' => $exception->getMessage()]);
        }

        return redirect()->route('verification.notice')->with('status', 'Un code de vérification vient d’être envoyé à votre adresse électronique.');
    }
}
