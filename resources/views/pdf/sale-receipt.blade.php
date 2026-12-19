<!doctype html>
<html lang="fr"><head><meta charset="utf-8"><style>
@page { margin: 38px; } body { font-family: DejaVu Sans, sans-serif; color: #172033; font-size: 12px; }
.brand { color:#16834b; font-size:11px; font-weight:bold; letter-spacing:1px; text-transform:uppercase; }
h1 { font-size:25px; margin:8px 0 4px; } .muted {color:#64748b;} .top {border-bottom:3px solid #16834b; padding-bottom:20px;}
.details {margin-top:24px;width:100%;} .details td {padding:6px 0;} .label {color:#64748b;width:40%;}
.items {width:100%;border-collapse:collapse;margin-top:28px;} .items th {padding:11px 8px;text-align:left;background:#0f2b20;color:white;}
.items td {padding:12px 8px;border-bottom:1px solid #e2e8f0;} .total {margin-top:18px;padding:14px;text-align:right;background:#ecfdf3;color:#14532d;font-weight:bold;font-size:16px;}
.thanks {margin-top:40px;text-align:center;color:#64748b;font-size:10px;}
</style></head><body>
<div class="top"><div class="brand">{{ \App\Models\PlatformSetting::valueFor('platform_name', 'SunuPharma') }}</div><h1>Reçu de vente</h1><div class="muted">{{ $sale->pharmacy?->nom }} · {{ $sale->pharmacy?->adresse }}</div></div>
<table class="details">
<tr><td class="label">N° de vente</td><td><strong>{{ $sale->code_vente }}</strong></td></tr>
<tr><td class="label">Date</td><td>{{ $sale->created_at?->format('d/m/Y à H:i') }}</td></tr>
<tr><td class="label">Mode de paiement</td><td>{{ str($sale->mode_paiement)->replace('_', ' ')->headline() }}</td></tr>
<tr><td class="label">Enregistrée par</td><td>{{ $sale->user?->name ?? '—' }}</td></tr>
</table>
<table class="items"><thead><tr><th>Produit</th><th>Quantité</th><th>Prix unitaire</th><th>Total</th></tr></thead><tbody>
@foreach ($items as $item)
<tr><td>{{ $item->medicament?->nom ?? 'Médicament supprimé' }}</td><td>{{ $item->quantite }}</td><td>{{ number_format((float) $item->prix_unitaire_fcfa, 0, ',', ' ') }} FCFA</td><td>{{ number_format((float) $item->montant_total_fcfa, 0, ',', ' ') }} FCFA</td></tr>
@endforeach
</tbody></table>
<div class="total">Total payé : {{ number_format((float) $grandTotal, 0, ',', ' ') }} FCFA</div><div class="thanks">Merci pour votre confiance.</div>
</body></html>