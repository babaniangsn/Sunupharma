<?php

namespace App\Http\Controllers\Pharmacie;

use App\Http\Controllers\Controller;
use App\Models\Pharmacy;
use App\Models\Plan;
use App\Services\ChariowService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use RuntimeException;

class AbonnementController extends Controller
{
    public function index(Request $request): View
    {
        $pharmacy = Pharmacy::findOrFail($this->pharmacyId($request));
        $plans = Plan::orderBy('prix_mensuel_fcfa')->get();
        return view('pharmacie.abonnement.index', compact('pharmacy', 'plans'));
    }

    public function checkout(Request $request, Plan $plan, ChariowService $chariow): RedirectResponse
    {
        $validated = $request->validate([
            'intervalle' => ['required', 'in:mensuel,annuel'],
        ]);

        $pharmacy = Pharmacy::findOrFail($this->pharmacyId($request));

        try {
            $url = $chariow->createCheckoutLink($pharmacy, $plan, $request->user(), $validated['intervalle']);
        } catch (RuntimeException $exception) {
            return back()->withErrors(['paiement' => $exception->getMessage()]);
        }

        return redirect()->away($url);
    }
}
