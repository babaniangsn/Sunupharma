<?php

namespace App\Http\Controllers\Pharmacie;

use App\Http\Controllers\Controller;
use App\Models\HistoriqueOperation;
use App\Support\FiltersByPeriod;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HistoriqueController extends Controller
{
    use FiltersByPeriod;
    public function index(Request $request): View
    {
        $query = HistoriqueOperation::where('pharmacy_id', $this->pharmacyId($request))->with('user');
        $historiques = $this->applyPeriodFilter($query, $request)->latest()->paginate(25)->withQueryString();
        return view('pharmacie.historique.index', compact('historiques'));
    }
}
