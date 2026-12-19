<?php

namespace App\Http\Controllers;

use App\Models\Achat;
use App\Models\ChariowTransaction;
use App\Models\HistoriqueOperation;
use App\Models\Medicament;
use App\Models\Pharmacy;
use App\Models\Subscription;
use App\Models\Vente;
use App\Support\FiltersByPeriod;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PdfExportController extends Controller
{
    use FiltersByPeriod;
    public function pharmacies(Request $request)
    {
        $query = Pharmacy::withCount('users');
        $search = trim((string) $request->query('recherche', ''));
        $status = $request->query('statut');

        if ($search !== '') {
            $query->where(fn ($q) => $q->where('nom', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('telephone', 'like', "%{$search}%"));
        }
        if (in_array($status, ['actif', 'essai', 'grace', 'suspendu'], true)) {
            $query->where('statut', $status);
        }

        $rows = $query->latest()->get()->map(fn ($pharmacy) => [
            $pharmacy->nom,
            $pharmacy->email ?: '—',
            $pharmacy->telephone ?: '—',
            $pharmacy->adresse ?: '—',
            ucfirst($pharmacy->statut),
            (string) $pharmacy->users_count,
        ]);

        return $this->download('Liste des pharmacies', ['Pharmacie', 'Email', 'Téléphone', 'Adresse', 'Statut', 'Utilisateurs'], $rows);
    }

    public function subscriptions(Request $request)
    {
        $query = Subscription::with(['pharmacy', 'plan']);
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->whereHas('pharmacy', fn ($q) => $q->where('nom', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"));
        }
        foreach (['pharmacy_id', 'plan_id', 'statut', 'intervalle'] as $filter) {
            if ($request->filled($filter)) {
                $query->where($filter, $request->input($filter));
            }
        }

        $rows = $query->latest()->get()->map(fn ($subscription) => [
            $subscription->pharmacy?->nom ?? 'Pharmacie inconnue',
            $subscription->plan?->nom ?? 'Forfait supprimé',
            ucfirst($subscription->intervalle),
            $this->money($subscription->intervalle === 'annuel' ? $subscription->plan?->prix_annuel_fcfa : $subscription->plan?->prix_mensuel_fcfa),
            $subscription->starts_at?->format('d/m/Y') ?? '—',
            $subscription->ends_at?->format('d/m/Y') ?? '—',
            ucfirst($subscription->statut),
        ]);

        return $this->download('Abonnements', ['Pharmacie', 'Forfait', 'Période', 'Montant', 'Début', 'Expiration', 'Statut'], $rows);
    }

    public function transactions(Request $request)
    {
        $query = ChariowTransaction::with('pharmacy');
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(fn ($q) => $q->where('event_id', 'like', "%{$search}%")
                ->orWhere('chariow_reference', 'like', "%{$search}%")
                ->orWhere('event_type', 'like', "%{$search}%")
                ->orWhereHas('pharmacy', fn ($pharmacy) => $pharmacy->where('nom', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%")));
        }
        if ($request->filled('pharmacy_id')) $query->where('pharmacy_id', $request->input('pharmacy_id'));
        if ($request->filled('event_type')) $query->where('event_type', $request->input('event_type'));
        if ($request->filled('date_debut')) $query->whereDate('created_at', '>=', $request->input('date_debut'));
        if ($request->filled('date_fin')) $query->whereDate('created_at', '<=', $request->input('date_fin'));

        $rows = $query->latest()->get()->map(fn ($transaction) => [
            $transaction->created_at?->format('d/m/Y H:i') ?? '—',
            $transaction->pharmacy?->nom ?? 'Pharmacie inconnue',
            $transaction->chariow_reference,
            $transaction->event_type,
            $this->money($transaction->montant_fcfa),
        ]);

        return $this->download('Transactions Chariow', ['Date', 'Pharmacie', 'Référence', 'Événement / statut', 'Montant (FCFA)'], $rows);
    }

    public function activities(Request $request)
    {
        $query = HistoriqueOperation::with(['pharmacy:id,nom', 'user:id,name,email']);
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(fn ($q) => $q->where('description', 'like', "%{$search}%")
                ->orWhere('type_operation', 'like', "%{$search}%")
                ->orWhereHas('pharmacy', fn ($pharmacy) => $pharmacy->where('nom', 'like', "%{$search}%"))
                ->orWhereHas('user', fn ($user) => $user->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%")));
        }
        foreach (['pharmacy_id', 'user_id', 'type_operation'] as $filter) {
            if ($request->filled($filter)) $query->where($filter, $request->input($filter));
        }
        if ($request->filled('date_debut')) $query->whereDate('created_at', '>=', $request->input('date_debut'));
        if ($request->filled('date_fin')) $query->whereDate('created_at', '<=', $request->input('date_fin'));

        $rows = $query->latest()->get()->map(fn ($activity) => [
            $activity->created_at?->format('d/m/Y H:i') ?? '—',
            str($activity->type_operation)->replace('_', ' ')->headline(),
            $activity->pharmacy?->nom ?? 'Pharmacie supprimée',
            $activity->user?->name ?? 'Système',
            $activity->description,
        ]);

        return $this->download('Historique des activités', ['Date', 'Action', 'Pharmacie', 'Utilisateur', 'Détail'], $rows);
    }

    public function sales(Request $request)
    {
        $pharmacyId = $this->pharmacyId($request);
        $query = Vente::with(['medicament', 'user'])->where('pharmacy_id', $pharmacyId);
        $this->applyPeriodFilter($query, $request);
        $rows = $query->latest()->get()->map(fn ($sale) => [
            $sale->created_at?->format('d/m/Y H:i') ?? '—',
            $sale->code_vente,
            $sale->medicament?->nom ?? 'Médicament supprimé',
            (string) $sale->quantite,
            $this->money($sale->prix_unitaire_fcfa),
            $this->money($sale->montant_total_fcfa),
            str($sale->mode_paiement)->replace('_', ' ')->headline(),
            $sale->user?->name ?? '—',
        ]);
        return $this->download('Rapport des ventes', ['Date', 'N° vente', 'Produit', 'Qté', 'Prix unitaire', 'Total', 'Paiement', 'Vendeur'], $rows);
    }

    public function saleReceipt(Request $request, Vente $vente)
    {
        abort_unless((int) $vente->pharmacy_id === $this->pharmacyId($request), 404);
        $vente->load(['pharmacy', 'medicament', 'user']);
        $items = Vente::with('medicament')
            ->where('pharmacy_id', $vente->pharmacy_id)
            ->where('code_vente', $vente->code_vente)
            ->orderBy('id')
            ->get();
        $grandTotal = $items->sum('montant_total_fcfa');

        $pdf = Pdf::loadView('pdf.sale-receipt', [
            'sale' => $vente,
            'items' => $items,
            'grandTotal' => $grandTotal,
        ])->setPaper('a4', 'portrait');

        return $pdf->download('recu-' . Str::slug($vente->code_vente) . '.pdf');
    }

    public function purchases(Request $request)
    {
        $pharmacyId = $this->pharmacyId($request);
        $query = Achat::with(['medicament', 'user'])->where('pharmacy_id', $pharmacyId);
        $this->applyPeriodFilter($query, $request);
        $rows = $query->latest()->get()->map(fn ($purchase) => [
            $purchase->created_at?->format('d/m/Y H:i') ?? '—',
            $purchase->medicament?->nom ?? 'Médicament supprimé',
            $purchase->fournisseur,
            (string) $purchase->quantite,
            $this->money($purchase->prix_achat_unitaire_fcfa),
            $this->money($purchase->montant_total_fcfa),
            $purchase->user?->name ?? '—',
        ]);
        return $this->download('Rapport des achats', ['Date', 'Produit', 'Fournisseur', 'Qté', 'Prix unitaire', 'Total', 'Enregistré par'], $rows);
    }

    public function stock(Request $request)
    {
        $query = Medicament::where('pharmacy_id', $this->pharmacyId($request));
        if ($search = trim((string) $request->query('search'))) {
            $query->where('nom', 'like', "%{$search}%");
        }
        $this->applyPeriodFilter($query, $request);
        $rows = $query->orderBy('nom')->get()->map(fn ($medicine) => [
            $medicine->nom,
            $medicine->dosage ?: '—',
            (string) $medicine->quantite_stock,
            (string) $medicine->seuil_alerte,
            $this->money($medicine->prix_achat_fcfa),
            $this->money($medicine->prix_vente_fcfa),
        ]);
        return $this->download('Inventaire du stock', ['Médicament', 'Dosage', 'Stock', 'Seuil alerte', 'Prix achat', 'Prix vente'], $rows);
    }
    public function pharmacyActivities(Request $request)
    {
        $query = HistoriqueOperation::with('user')->where('pharmacy_id', $this->pharmacyId($request));
        foreach (['user_id', 'type_operation'] as $filter) {
            if ($request->filled($filter)) $query->where($filter, $request->input($filter));
        }
        $this->applyPeriodFilter($query, $request);
        $rows = $query->latest()->get()->map(fn ($activity) => [
            $activity->created_at?->format('d/m/Y H:i') ?? '—',
            str($activity->type_operation)->replace('_', ' ')->headline(),
            $activity->description,
            $activity->user?->name ?? 'Système',
        ]);
        return $this->download('Historique des opérations', ['Date', 'Action', 'Détail', 'Utilisateur'], $rows);
    }

    public function pharmacySubscriptions(Request $request)
    {
        $pharmacy = Pharmacy::findOrFail($this->pharmacyId($request));
        $subscriptions = $pharmacy->subscriptions()->with('plan')->latest()->get();
        $rows = $subscriptions->map(fn ($subscription) => [
            $subscription->plan?->nom ?? 'Forfait supprimé',
            ucfirst($subscription->intervalle),
            $this->money($subscription->intervalle === 'annuel' ? $subscription->plan?->prix_annuel_fcfa : $subscription->plan?->prix_mensuel_fcfa),
            $subscription->reference_chariow ?: '—',
            $subscription->starts_at?->format('d/m/Y') ?? '—',
            $subscription->ends_at?->format('d/m/Y') ?? '—',
            ucfirst($subscription->statut),
        ]);
        return $this->download('Historique des abonnements - ' . $pharmacy->nom, ['Forfait', 'Période', 'Montant', 'Référence Chariow', 'Début', 'Expiration', 'Statut'], $rows);
    }

    private function download(string $title, array $headers, iterable $rows, string $orientation = 'landscape')
    {
        $pdf = Pdf::loadView('pdf.export', [
            'title' => $title,
            'headers' => $headers,
            'rows' => $rows,
            'generatedAt' => now(),
        ])->setPaper('a4', $orientation);

        return $pdf->download(Str::slug($title) . '-' . now()->format('Ymd-His') . '.pdf');
    }

    private function money(mixed $amount): string
    {
        return number_format((float) $amount, 0, ',', ' ') . ' FCFA';
    }
}
