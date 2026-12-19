<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Pharmacy;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Liste globale des utilisateurs.
     */
    public function index(Request $request)
    {
        $query = User::with('pharmacy');

        // Recherche par nom, email ou téléphone
        $search = $request->input('search');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filtre par pharmacie
        if ($request->filled('pharmacy_id')) {
            $query->where('pharmacy_id', $request->pharmacy_id);
        }

        // Filtre par rôle
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        // Filtre par vérification de l'email
        if ($request->verification === 'verifie') {
            $query->whereNotNull('email_verified_at');
        } elseif ($request->verification === 'non_verifie') {
            $query->whereNull('email_verified_at');
        }

        $users = $query->latest()
            ->paginate(15)
            ->withQueryString();

        $pharmacies = Pharmacy::orderBy('nom')->get();

        $totalUsers = User::count();
        $totalResponsables = User::where('role', 'responsable')->count();
        $totalEmployes = User::where('role', 'employe')->count();
        $totalSuperAdmins = User::where('role', 'super_admin')->count();

        return view('admin.users.index', compact(
            'users',
            'pharmacies',
            'totalUsers',
            'totalResponsables',
            'totalEmployes',
            'totalSuperAdmins'
        ));
    }

    /**
     * Détails d'un utilisateur.
     */
    public function show(User $user)
    {
        $user->load([
            'pharmacy',
            'achats',
            'ventes',
            'historiqueOperations'
        ]);

        return view('admin.users.show', compact('user'));
    }
}
