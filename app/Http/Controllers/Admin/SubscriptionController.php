<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use App\Models\Pharmacy;
use App\Models\Plan;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    /**
     * Afficher tous les abonnements de la plateforme.
     */
    public function index(Request $request)
    {
        $query = Subscription::with([
            'pharmacy',
            'plan'
        ]);

        // Recherche par nom ou email de pharmacie
        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('pharmacy', function ($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filtre par pharmacie
        if ($request->filled('pharmacy_id')) {
            $query->where('pharmacy_id', $request->pharmacy_id);
        }

        // Filtre par forfait
        if ($request->filled('plan_id')) {
            $query->where('plan_id', $request->plan_id);
        }

        // Filtre par statut
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        // Filtre par périodicité
        if ($request->filled('intervalle')) {
            $query->where('intervalle', $request->intervalle);
        }

        $subscriptions = $query
            ->latest()
            ->paginate(15)
            ->withQueryString();

        // Données des filtres
        $pharmacies = Pharmacy::orderBy('nom')->get();

        $plans = Plan::orderBy('prix_mensuel_fcfa')->get();

        // Statistiques globales
        $totalSubscriptions = Subscription::count();

        $activeSubscriptions = Subscription::where('statut', 'actif')
            ->where('starts_at', '<=', now())
            ->where('ends_at', '>=', now())
            ->count();

        $expiredSubscriptions = Subscription::where('statut', 'expire')
            ->count();

        $cancelledSubscriptions = Subscription::where('statut', 'annule')
            ->count();

        return view('admin.subscriptions.index', compact(
            'subscriptions',
            'pharmacies',
            'plans',
            'totalSubscriptions',
            'activeSubscriptions',
            'expiredSubscriptions',
            'cancelledSubscriptions'
        ));
    }
}