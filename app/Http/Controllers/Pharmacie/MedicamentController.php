<?php

namespace App\Http\Controllers\Pharmacie;

use App\Http\Controllers\Controller;
use App\Models\Medicament;
use App\Support\FiltersByPeriod;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MedicamentController extends Controller
{
    use FiltersByPeriod;
    public function index(Request $request): View
    {
        $query = Medicament::where('pharmacy_id', $this->pharmacyId($request));
        if ($search = trim((string) $request->query('search'))) {
            $query->where('nom', 'like', "%{$search}%");
        }

        $this->applyPeriodFilter($query, $request);
        return view('pharmacie.medicaments.index', ['medicaments' => $query->orderBy('nom')->paginate(15)->withQueryString()]);
    }

    public function create(Request $request): View
    {
        $this->pharmacyId($request);
        return view('pharmacie.medicaments.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $pharmacyId = $this->pharmacyId($request);
        $data = $this->validatedData($request);
        $medicament = Medicament::create([...$data, 'pharmacy_id' => $pharmacyId]);
        $this->logOperation($pharmacyId, $request->user()->id, 'medicament_cree', 'Médicament ajouté : ' . $medicament->nom, ['medicament_id' => $medicament->id]);

        return redirect()->route('pharmacie.medicaments.index')->with('status', 'Médicament ajouté.');
    }

    public function show(Request $request, string $medicament): RedirectResponse
    {
        $item = $this->findForPharmacy($request, $medicament);
        return redirect()->route('pharmacie.medicaments.edit', $item);
    }

    public function edit(Request $request, string $medicament): View
    {
        return view('pharmacie.medicaments.edit', ['medicament' => $this->findForPharmacy($request, $medicament)]);
    }

    public function update(Request $request, string $medicament): RedirectResponse
    {
        $pharmacyId = $this->pharmacyId($request);
        $item = $this->findForPharmacy($request, $medicament);
        $item->update($this->validatedData($request));
        $this->logOperation($pharmacyId, $request->user()->id, 'medicament_modifie', 'Médicament modifié : ' . $item->nom, ['medicament_id' => $item->id]);

        return redirect()->route('pharmacie.medicaments.index')->with('status', 'Médicament mis à jour.');
    }

    public function destroy(Request $request, string $medicament): RedirectResponse
    {
        $pharmacyId = $this->pharmacyId($request);
        $item = $this->findForPharmacy($request, $medicament);
        if ($item->achats()->exists() || $item->ventes()->exists()) {
            return back()->withErrors(['medicament' => 'Impossible de supprimer un médicament déjà présent dans l’historique.']);
        }

        $name = $item->nom;
        $item->delete();
        $this->logOperation($pharmacyId, $request->user()->id, 'medicament_supprime', 'Médicament supprimé : ' . $name);
        return redirect()->route('pharmacie.medicaments.index')->with('status', 'Médicament supprimé.');
    }

    private function findForPharmacy(Request $request, string $id): Medicament
    {
        return Medicament::where('pharmacy_id', $this->pharmacyId($request))->findOrFail($id);
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'dosage' => ['nullable', 'string', 'max:255'],
            'prix_achat_fcfa' => ['required', 'numeric', 'min:0'],
            'prix_vente_fcfa' => ['required', 'numeric', 'min:0'],
            'quantite_stock' => ['required', 'integer', 'min:0'],
            'seuil_alerte' => ['required', 'integer', 'min:0'],
        ]);
    }
}
