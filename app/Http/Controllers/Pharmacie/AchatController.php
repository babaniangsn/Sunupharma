<?php

namespace App\Http\Controllers\Pharmacie;

use App\Http\Controllers\Controller;
use App\Models\Achat;
use App\Models\Medicament;
use App\Support\FiltersByPeriod;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AchatController extends Controller
{
    use FiltersByPeriod;
    public function index(Request $request): View
    {
        $query = Achat::with('medicament')->where('pharmacy_id', $this->pharmacyId($request));
        $achats = $this->applyPeriodFilter($query, $request)->latest()->paginate(15)->withQueryString();
        return view('pharmacie.achats.index', compact('achats'));
    }

    public function create(Request $request): View
    {
        $medicaments = Medicament::where('pharmacy_id', $this->pharmacyId($request))->orderBy('nom')->get();
        return view('pharmacie.achats.create', compact('medicaments'));
    }

    public function store(Request $request): RedirectResponse
    {
        $pharmacyId = $this->pharmacyId($request);
        $data = $request->validate([
            'medicament_id' => ['required', 'integer'],
            'fournisseur' => ['required', 'string', 'max:255'],
            'quantite' => ['required', 'integer', 'min:1'],
            'prix_achat_unitaire_fcfa' => ['required', 'numeric', 'min:0'],
        ]);

        DB::transaction(function () use ($data, $pharmacyId, $request) {
            $medicament = Medicament::where('pharmacy_id', $pharmacyId)
                ->lockForUpdate()->findOrFail($data['medicament_id']);
            $total = $data['quantite'] * $data['prix_achat_unitaire_fcfa'];
            Achat::create([
                'pharmacy_id' => $pharmacyId,
                'medicament_id' => $medicament->id,
                'user_id' => $request->user()->id,
                'fournisseur' => $data['fournisseur'],
                'quantite' => $data['quantite'],
                'prix_achat_unitaire_fcfa' => $data['prix_achat_unitaire_fcfa'],
                'montant_total_fcfa' => $total,
            ]);
            $medicament->increment('quantite_stock', $data['quantite']);
            $medicament->update(['prix_achat_fcfa' => $data['prix_achat_unitaire_fcfa']]);
            $this->logOperation($pharmacyId, $request->user()->id, 'achat_enregistre', "Approvisionnement de {$data['quantite']} unité(s) : {$medicament->nom}", ['medicament_id' => $medicament->id, 'quantite' => $data['quantite'], 'montant_total_fcfa' => $total]);
        });

        return redirect()->route('pharmacie.achats.index')->with('status', 'Achat enregistré et stock mis à jour.');
    }
}
