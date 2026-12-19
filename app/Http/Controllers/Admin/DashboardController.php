<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ChariowTransaction;
use App\Models\Pharmacy;
use App\Models\Subscription;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $now = now();

        // Abonnements réellement actifs
        $abonnementsActifs = Subscription::query()
            ->where('statut', 'actif')
            ->where('starts_at', '<=', $now)
            ->where('ends_at', '>=', $now);

        // Statistiques des pharmacies
        $totalPharmacies = Pharmacy::count();

        $pharmaciesActives = Pharmacy::where('statut', 'actif')
            ->count();

        $pharmaciesEnEssai = Pharmacy::query()
            ->where('statut', 'essai')
            ->whereNotNull('trial_ends_at')
            ->where('trial_ends_at', '>', $now)
            ->count();

        $essaisExpires = Pharmacy::query()
            ->where('statut', 'essai')
            ->whereNotNull('trial_ends_at')
            ->where('trial_ends_at', '<=', $now)
            ->count();

        $nombreAbonnementsActifs = (clone $abonnementsActifs)
            ->distinct('pharmacy_id')
            ->count('pharmacy_id');

        // Revenus Chariow
        $revenusChariow = ChariowTransaction::whereIn('event_type', ['successful.sale', 'charge.success'])
            ->sum('montant_fcfa');

        $revenusMois = ChariowTransaction::query()
            ->whereIn('event_type', ['successful.sale', 'charge.success'])
            ->whereYear('created_at', $now->year)
            ->whereMonth('created_at', $now->month)
            ->sum('montant_fcfa');

        // Évolution sur les six derniers mois
        $revenusMensuels = [];
        $inscriptionsMensuelles = [];
        $labelsMois = [];

        for ($i = 5; $i >= 0; $i--) {
            $debutMois = Carbon::now()
                ->startOfMonth()
                ->subMonths($i);

            $finMois = $debutMois->copy()->endOfMonth();

            $labelsMois[] = $debutMois->translatedFormat('M Y');

            $revenusMensuels[] = (float) ChariowTransaction::query()
                ->whereIn('event_type', ['successful.sale', 'charge.success'])
                ->whereBetween('created_at', [$debutMois, $finMois])
                ->sum('montant_fcfa');

            $inscriptionsMensuelles[] = Pharmacy::query()
                ->whereBetween('created_at', [$debutMois, $finMois])
                ->count();
        }

        // Répartition des abonnements actifs par forfait
        $repartitionForfaits = (clone $abonnementsActifs)
            ->with('plan')
            ->get()
            ->groupBy(fn ($subscription) =>
                $subscription->plan?->nom ?? 'Forfait inconnu'
            )
            ->map(fn ($subscriptions) => $subscriptions->count());

        // Dernières pharmacies inscrites
        $dernieresPharmacies = Pharmacy::latest()
            ->limit(10)
            ->get();

        // Dernières transactions
        $dernieresTransactions = ChariowTransaction::with('pharmacy')
            ->whereIn('event_type', ['successful.sale', 'charge.success'])
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard', [
            'totalPharmacies' => $totalPharmacies,
            'pharmaciesActives' => $pharmaciesActives,
            'pharmaciesEnEssai' => $pharmaciesEnEssai,
            'essaisExpires' => $essaisExpires,
            'nombreAbonnementsActifs' => $nombreAbonnementsActifs,

            'revenusChariow' => $revenusChariow,
            'revenusMois' => $revenusMois,

            'labelsMois' => $labelsMois,
            'revenusMensuels' => $revenusMensuels,
            'inscriptionsMensuelles' => $inscriptionsMensuelles,

            'repartitionForfaits' => $repartitionForfaits,

            'dernieresPharmacies' => $dernieresPharmacies,
            'dernieresTransactions' => $dernieresTransactions,
        ]);
    }
}
