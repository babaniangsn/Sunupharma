<?php
namespace App\Http\Controllers\Pharmacie;

use App\Http\Controllers\Controller;
use App\Models\Medicament;
use App\Models\Vente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $pharmacyId = $this->pharmacyId($request);

        $aujourdHui = Carbon::today();
        $debut7Jours = Carbon::today()->subDays(6);
        $debut30Jours = Carbon::today()->subDays(29);

        /*
        |--------------------------------------------------------------------------
        | STATISTIQUES DU JOUR
        |--------------------------------------------------------------------------
        */

        $ventesAujourdhui = Vente::where('pharmacy_id', $pharmacyId)
            ->whereDate('created_at', $aujourdHui);

        $caAujourdhui = (clone $ventesAujourdhui)
            ->sum('montant_total_fcfa');

        $nbVentesAujourdhui = (clone $ventesAujourdhui)
            ->count();

        /*
        |--------------------------------------------------------------------------
        | STATISTIQUES DES MÉDICAMENTS ET DU STOCK
        |--------------------------------------------------------------------------
        */

        $medicaments = Medicament::where('pharmacy_id', $pharmacyId);

        $nbMedicaments = (clone $medicaments)->count();

        $quantiteTotaleStock = (clone $medicaments)
            ->sum('quantite_stock');

        $valeurStock = (clone $medicaments)
            ->selectRaw('SUM(prix_achat_fcfa * quantite_stock) as total')
            ->value('total') ?? 0;

        $alertesStock = Medicament::where('pharmacy_id', $pharmacyId)
            ->whereColumn('quantite_stock', '<=', 'seuil_alerte')
            ->orderBy('quantite_stock')
            ->get();

        $nbAlertesStock = $alertesStock->count();

        /*
        |--------------------------------------------------------------------------
        | REVENUS DES 7 DERNIERS JOURS
        |--------------------------------------------------------------------------
        */

        $revenusBruts = Vente::where('pharmacy_id', $pharmacyId)
            ->whereDate('created_at', '>=', $debut7Jours)
            ->selectRaw('DATE(created_at) as jour, SUM(montant_total_fcfa) as total')
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('jour')
            ->get()
            ->keyBy('jour');

        $labelsRevenus = [];
        $donneesRevenus = [];

        for ($i = 0; $i < 7; $i++) {

            $date = Carbon::today()->subDays(6 - $i);
            $cle = $date->format('Y-m-d');

            $labelsRevenus[] = $date->translatedFormat('D d');

            $donneesRevenus[] = (float) ($revenusBruts[$cle]->total ?? 0);
        }

        $revenus7Jours = [
            'labels' => $labelsRevenus,
            'data' => $donneesRevenus,
        ];

        /*
        |--------------------------------------------------------------------------
        | RÉPARTITION DES PAIEMENTS
        |--------------------------------------------------------------------------
        */

        $paiementsBruts = Vente::where('pharmacy_id', $pharmacyId)
            ->whereDate('created_at', '>=', $debut30Jours)
            ->selectRaw('mode_paiement, SUM(montant_total_fcfa) as total')
            ->groupBy('mode_paiement')
            ->get();

        $modesPaiement = [
            'especes' => 'Espèces',
            'wave' => 'Wave',
            'orange_money' => 'Orange Money',
            'carte' => 'Carte bancaire',
        ];

        $revenusParPaiement = [
            'labels' => [],
            'data' => [],
        ];

        foreach ($paiementsBruts as $paiement) {

            $mode = $paiement->mode_paiement;

            $revenusParPaiement['labels'][] =
                $modesPaiement[$mode] ?? ucfirst(str_replace('_', ' ', $mode));

            $revenusParPaiement['data'][] = (float) $paiement->total;
        }

        /*
        |--------------------------------------------------------------------------
        | PRODUITS LES PLUS VENDUS
        |--------------------------------------------------------------------------
        */

        $produitsPlusVendus = Vente::where('pharmacy_id', $pharmacyId)
            ->select('medicament_id')
            ->selectRaw('SUM(quantite) as quantite_vendue')
            ->selectRaw('SUM(montant_total_fcfa) as chiffre_affaires')
            ->groupBy('medicament_id')
            ->orderByDesc('quantite_vendue')
            ->with('medicament')
            ->limit(5)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | DERNIÈRES TRANSACTIONS
        |--------------------------------------------------------------------------
        */

        $dernieresVentes = Vente::where('pharmacy_id', $pharmacyId)
            ->with(['medicament', 'user'])
            ->latest()
            ->limit(10)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | STATISTIQUES DES 30 DERNIERS JOURS
        |--------------------------------------------------------------------------
        */

        $ventes30Jours = Vente::where('pharmacy_id', $pharmacyId)
            ->whereDate('created_at', '>=', $debut30Jours);

        $ca30DerniersJours = (clone $ventes30Jours)
            ->sum('montant_total_fcfa');

        $nbVentes30DerniersJours = (clone $ventes30Jours)
            ->count();

        /*
        |--------------------------------------------------------------------------
        | AFFICHAGE DU TABLEAU DE BORD
        |--------------------------------------------------------------------------
        */

        return view('pharmacie.dashboard', compact(
            'caAujourdhui',
            'nbVentesAujourdhui',
            'nbMedicaments',
            'quantiteTotaleStock',
            'valeurStock',
            'alertesStock',
            'nbAlertesStock',
            'revenus7Jours',
            'revenusParPaiement',
            'produitsPlusVendus',
            'dernieresVentes',
            'ca30DerniersJours',
            'nbVentes30DerniersJours'
        ));
    }
}