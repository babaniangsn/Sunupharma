<?php
namespace App\Http\Controllers\Pharmacie;

use App\Http\Controllers\Controller;
use App\Models\Medicament;
use App\Models\Vente;
use App\Support\FiltersByPeriod;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Illuminate\Validation\ValidationException;

class VenteController extends Controller
{
    use FiltersByPeriod;
    private const MODES_PAIEMENT = ['especes', 'wave', 'orange_money', 'carte'];

    public function index(Request $request): View
    {
        $query = Vente::with('medicament')->where('pharmacy_id', $this->pharmacyId($request));
        $ventes = $this->applyPeriodFilter($query, $request)->latest()->paginate(15)->withQueryString();
        return view('pharmacie.ventes.index', compact('ventes'));
    }

    public function create(Request $request): View
    {
        $medicaments = Medicament::where('pharmacy_id', $this->pharmacyId($request))
            ->where('quantite_stock', '>', 0)->orderBy('nom')->get();
        return view('pharmacie.ventes.create', compact('medicaments'));
    }

    public function store(Request $request): RedirectResponse
    {
        $pharmacyId = $this->pharmacyId($request);
        $data = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.medicament_id' => ['required', 'integer', 'distinct'],
            'items.*.quantite' => ['required', 'integer', 'min:1'],
            'mode_paiement' => ['required', 'in:' . implode(',', self::MODES_PAIEMENT)],
        ], [
            'items.required' => 'Ajoutez au moins un médicament au panier.',
            'items.min' => 'Ajoutez au moins un médicament au panier.',
            'items.*.medicament_id.distinct' => 'Un médicament ne peut apparaître qu’une fois dans le panier.',
            'items.*.quantite.min' => 'Chaque quantité doit être au moins égale à 1.',
        ]);

        $firstSale = DB::transaction(function () use ($data, $pharmacyId, $request) {
            $requested = collect($data['items'])->map(fn ($item) => [
                'medicament_id' => (int) $item['medicament_id'],
                'quantite' => (int) $item['quantite'],
            ]);
            $medicaments = Medicament::where('pharmacy_id', $pharmacyId)
                ->whereIn('id', $requested->pluck('medicament_id'))
                ->orderBy('id')->lockForUpdate()->get()->keyBy('id');

            if ($medicaments->count() !== $requested->count()) {
                throw ValidationException::withMessages(['items' => 'Un médicament est introuvable ou n’appartient pas à cette pharmacie.']);
            }

            foreach ($requested as $index => $item) {
                $med = $medicaments->get($item['medicament_id']);
                if ($med->quantite_stock < $item['quantite']) {
                    throw ValidationException::withMessages(["items.$index.quantite" => "Stock insuffisant pour {$med->nom} (disponible : {$med->quantite_stock})."]);
                }
                if ((float) $med->prix_vente_fcfa <= 0) {
                    throw ValidationException::withMessages(['items' => "Le prix de {$med->nom} doit être supérieur à zéro."]);
                }
            }

            $code = 'V-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(5));
            $created = collect();
            foreach ($requested as $item) {
                $med = $medicaments->get($item['medicament_id']);
                $price = (float) $med->prix_vente_fcfa;
                $sale = Vente::create([
                    'pharmacy_id' => $pharmacyId,
                    'medicament_id' => $med->id,
                    'user_id' => $request->user()->id,
                    'code_vente' => $code,
                    'quantite' => $item['quantite'],
                    'prix_unitaire_fcfa' => $price,
                    'montant_total_fcfa' => $price * $item['quantite'],
                    'mode_paiement' => $data['mode_paiement'],
                ]);
                $med->decrement('quantite_stock', $item['quantite']);
                $created->push($sale);
            }

            $this->logOperation($pharmacyId, $request->user()->id, 'vente_enregistree',
                'Vente ' . $code . ' : ' . $created->count() . ' ligne(s), total ' .
                number_format((float) $created->sum('montant_total_fcfa'), 0, ',', ' ') . ' FCFA',
                ['code_vente' => $code, 'vente_ids' => $created->pluck('id')->all(),
                 'nombre_lignes' => $created->count(), 'montant_total_fcfa' => $created->sum('montant_total_fcfa')]);

            return $created->first();
        });

        return redirect()->route('pharmacie.ventes.index')
            ->with('status', 'Vente enregistrée (' . $firstSale->code_vente . '). Le reçu PDF est disponible dans l’historique.');
    }
}