<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pharmacy;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PharmacyController extends Controller
{
    /**
     * Liste des pharmacies.
     */
    public function index(Request $request): View
    {
        $recherche = trim((string) $request->query('recherche', ''));
        $statut = $request->query('statut');

        $query = Pharmacy::query()->withCount('users');

        if ($recherche !== '') {
            $query->where(function ($q) use ($recherche) {
                $q->where('nom', 'like', "%{$recherche}%")
                    ->orWhere('email', 'like', "%{$recherche}%")
                    ->orWhere('telephone', 'like', "%{$recherche}%");
            });
        }

        $statutsAutorises = ['actif', 'essai', 'grace', 'suspendu'];

        if (in_array($statut, $statutsAutorises, true)) {
            $query->where('statut', $statut);
        } else {
            $statut = '';
        }

        $pharmacies = $query->latest()->paginate(25)->withQueryString();

        return view('admin.pharmacies.index', [
            'pharmacies' => $pharmacies,
            'recherche' => $recherche,
            'statut' => $statut,
            'totalPharmacies' => Pharmacy::count(),
            'pharmaciesActives' => Pharmacy::where('statut', 'actif')->count(),
            'pharmaciesEnEssai' => Pharmacy::where('statut', 'essai')->count(),
            'pharmaciesEnGrace' => Pharmacy::where('statut', 'grace')->count(),
            'pharmaciesSuspendues' => Pharmacy::where('statut', 'suspendu')->count(),
            'totalUtilisateurs' => Pharmacy::withCount('users')
                ->get()
                ->sum('users_count'),
        ]);
    }

    /**
     * Détails d'une pharmacie.
     */
    public function show(Pharmacy $pharmacy): View
    {
        $pharmacy->load([
            'users',
            'subscriptions.plan',
            'chariowTransactions',
        ]);

        return view('admin.pharmacies.show', compact('pharmacy'));
    }

    /**
     * Suspendre une pharmacie.
     */
    public function suspend(Pharmacy $pharmacy): RedirectResponse
    {
        if ($pharmacy->statut === 'suspendu') {
            return back()->with('info', 'Cette pharmacie est déjà suspendue.');
        }

        $statutsAutorisés = ['actif', 'essai', 'grace'];

        if (!in_array($pharmacy->statut, $statutsAutorisés, true)) {
            return back()->with('error', 'Le statut actuel ne permet pas cette suspension.');
        }

        $pharmacy->update([
            'statut_avant_suspension' => $pharmacy->statut,
            'statut' => 'suspendu',
        ]);

        $this->logOperation(
            $pharmacy->id,
            auth()->id(),
            'pharmacie_suspendue',
            "Pharmacie suspendue par l’administration : {$pharmacy->nom}",
            ['statut_precedent' => $pharmacy->statut_avant_suspension]
        );

        return back()->with('success', 'La pharmacie a été suspendue avec succès.');
    }

    /**
     * Réactiver une pharmacie.
     */
    public function reactivate(Pharmacy $pharmacy): RedirectResponse
    {
        if ($pharmacy->statut !== 'suspendu') {
            return back()->with('info', 'Cette pharmacie n’est pas suspendue.');
        }

        $ancienStatut = $pharmacy->statut_avant_suspension;

        if ($ancienStatut === 'essai') {
            $nouveauStatut = (
                $pharmacy->trial_ends_at !== null
                && $pharmacy->trial_ends_at->isFuture()
            ) ? 'essai' : null;
        } elseif ($ancienStatut === 'grace') {
            $nouveauStatut = (
                $pharmacy->grace_ends_at !== null
                && $pharmacy->grace_ends_at->isFuture()
            ) ? 'grace' : null;
        } elseif ($ancienStatut === 'actif') {
            $abonnementValide = $pharmacy->subscriptions()
                ->where('statut', 'actif')
                ->where('starts_at', '<=', now())
                ->where('ends_at', '>=', now())
                ->exists();

            $nouveauStatut = $abonnementValide ? 'actif' : null;
        } else {
            $nouveauStatut = null;
        }

        if ($nouveauStatut === null) {
            return back()->with(
                'error',
                'Impossible de réactiver automatiquement cette pharmacie : son essai ou son abonnement n’est plus valide.'
            );
        }

        $pharmacy->update([
            'statut' => $nouveauStatut,
            'statut_avant_suspension' => null,
        ]);

        $this->logOperation(
            $pharmacy->id,
            auth()->id(),
            'pharmacie_reactivee',
            "Pharmacie réactivée par l’administration : {$pharmacy->nom}",
            ['nouveau_statut' => $nouveauStatut]
        );

        return back()->with('success', 'La pharmacie a été réactivée avec succès.');
    }
}
