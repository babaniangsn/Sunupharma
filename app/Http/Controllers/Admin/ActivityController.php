<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HistoriqueOperation;
use App\Models\Pharmacy;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityController extends Controller
{
    public function index(Request $request): View
    {
        $query = HistoriqueOperation::with(['pharmacy:id,nom', 'user:id,name,email']);

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                    ->orWhere('type_operation', 'like', "%{$search}%")
                    ->orWhereHas('pharmacy', fn ($pharmacyQuery) => $pharmacyQuery->where('nom', 'like', "%{$search}%"))
                    ->orWhereHas('user', fn ($userQuery) => $userQuery->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('pharmacy_id')) {
            $query->where('pharmacy_id', $request->input('pharmacy_id'));
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->input('user_id'));
        }

        if ($request->filled('type_operation')) {
            $query->where('type_operation', $request->input('type_operation'));
        }

        if ($request->filled('date_debut')) {
            $query->whereDate('created_at', '>=', $request->input('date_debut'));
        }

        if ($request->filled('date_fin')) {
            $query->whereDate('created_at', '<=', $request->input('date_fin'));
        }

        $activities = $query->latest()->paginate(20)->withQueryString();
        $pharmacies = Pharmacy::orderBy('nom')->get(['id', 'nom']);
        $users = User::orderBy('name')->get(['id', 'name', 'email']);
        $types = HistoriqueOperation::query()->select('type_operation')->distinct()->orderBy('type_operation')->pluck('type_operation');

        return view('admin.activities.index', [
            'activities' => $activities,
            'pharmacies' => $pharmacies,
            'users' => $users,
            'types' => $types,
            'totalActivities' => HistoriqueOperation::count(),
            'activitiesThisMonth' => HistoriqueOperation::whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->count(),
            'pharmaciesImpacted' => HistoriqueOperation::distinct('pharmacy_id')->count('pharmacy_id'),
        ]);
    }
}
