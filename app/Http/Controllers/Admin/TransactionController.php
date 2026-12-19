<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ChariowTransaction;
use App\Models\Pharmacy;
use App\Models\Plan;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = ChariowTransaction::with('pharmacy');

        // Recherche globale
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('event_id', 'like', "%{$search}%")
                    ->orWhere('chariow_reference', 'like', "%{$search}%")
                    ->orWhere('event_type', 'like', "%{$search}%")
                    ->orWhereHas('pharmacy', function ($pharmacyQuery) use ($search) {
                        $pharmacyQuery->where('nom', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        // Filtre par pharmacie
        if ($request->filled('pharmacy_id')) {
            $query->where('pharmacy_id', $request->pharmacy_id);
        }

        // Filtre par type d'événement
        if ($request->filled('event_type')) {
            $query->where('event_type', $request->event_type);
        }

        // Filtre par date de début
        if ($request->filled('date_debut')) {
            $query->whereDate('created_at', '>=', $request->date_debut);
        }

        // Filtre par date de fin
        if ($request->filled('date_fin')) {
            $query->whereDate('created_at', '<=', $request->date_fin);
        }

        $transactions = $query
            ->latest()
            ->paginate(15)
            ->withQueryString();

        // Le forfait est conservé dans le payload du webhook Chariow.
        $planIds = $transactions->getCollection()
            ->map(fn (ChariowTransaction $transaction) => data_get($transaction->payload_brut, 'sale.custom_metadata.plan_id', data_get($transaction->payload_brut, 'data.metadata.plan_id')))
            ->filter()
            ->unique()
            ->values();
        $plans = Plan::whereIn('id', $planIds)->get()->keyBy('id');

        // Données des filtres
        $pharmacies = Pharmacy::orderBy('nom')->get();

        $eventTypes = ChariowTransaction::query()
            ->select('event_type')
            ->distinct()
            ->orderBy('event_type')
            ->pluck('event_type');

        // Les montants reçus ne comptent que les paiements confirmés par Chariow.
        $paiementsConfirmes = ChariowTransaction::whereIn('event_type', ['successful.sale', 'charge.success']);
        $totalTransactions = (clone $paiementsConfirmes)->count();
        $totalMontant = (clone $paiementsConfirmes)->sum('montant_fcfa');

        // Statistiques du mois actuel
        $transactionsMois = ChariowTransaction::whereIn('event_type', ['successful.sale', 'charge.success'])
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year);

        $totalTransactionsMois = (clone $transactionsMois)->count();

        $totalMontantMois = (clone $transactionsMois)->sum('montant_fcfa');

        return view('admin.transactions.index', compact(
            'transactions',
            'plans',
            'pharmacies',
            'eventTypes',
            'totalTransactions',
            'totalMontant',
            'totalTransactionsMois',
            'totalMontantMois'
        ));
    }
}
