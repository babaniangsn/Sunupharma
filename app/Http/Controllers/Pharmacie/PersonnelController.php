<?php

namespace App\Http\Controllers\Pharmacie;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\SubscriptionFeatureService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Support\Facades\Hash;
use App\Services\EmailCodeService;
use RuntimeException;

class PersonnelController extends Controller
{
    public function __construct(
        private SubscriptionFeatureService $subscriptionService
    ) {}

    /**
     * Afficher la liste des employés.
     */
    public function index(Request $request): View
    {
        $responsable = $request->user();

        $this->authorizeResponsable($responsable);

        $pharmacyId = $this->pharmacyId($request);

        $employes = User::where('pharmacy_id', $pharmacyId)
            ->where('role', 'employe')
            ->latest()
            ->paginate(10);

        $limite = $this->subscriptionService->getUserLimit($pharmacyId);
        $utilises = $this->subscriptionService->getUsersCount($pharmacyId);
        $restants = $this->subscriptionService->getRemainingUsers($pharmacyId);

        return view('pharmacie.personnel.index', compact(
            'employes',
            'limite',
            'utilises',
            'restants'
        ));
    }

    /**
     * Afficher le formulaire de création.
     */
    public function create(Request $request): View
    {
        $this->authorizeResponsable($request->user());

        $this->ensurePersonnelAccess($request);

        return view('pharmacie.personnel.create');
    }

    /**
     * Enregistrer un nouvel employé.
     */
    
public function store(Request $request, EmailCodeService $emailCodes): RedirectResponse
{
    $responsable = $request->user();

    $this->authorizeResponsable($responsable);

    $pharmacyId = $this->pharmacyId($request);

    $this->ensurePersonnelAccess($request);

    if (!$this->subscriptionService->canAddUser($pharmacyId)) {
        return redirect()->route('pharmacie.personnel.index')
            ->with('error', 'La limite de comptes de votre forfait est atteinte.');
    }

    $data = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'email', 'max:255', 'unique:users,email'],
        'password' => ['required', 'string', 'min:8', 'confirmed'],
    ]);

    $employee = DB::transaction(function () use ($data, $pharmacyId) {

        $pharmacy = \App\Models\Pharmacy::whereKey($pharmacyId)
            ->lockForUpdate()
            ->firstOrFail();

        if (!$this->subscriptionService->canAddUser($pharmacy)) {
            abort(403, 'La limite de comptes de votre forfait est atteinte.');
        }

        return User::create([
            'pharmacy_id' => $pharmacyId,
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => 'employe',
        ]);
    });

    try {
        $emailCodes->send($employee, 'Vérification de votre compte SunuPharma', 'Votre compte employé a été créé. Confirmez votre adresse électronique pour pouvoir vous connecter.');
    } catch (RuntimeException $exception) {
        return redirect()->route('pharmacie.personnel.index')->withErrors(['email' => $exception->getMessage()]);
    }

    return redirect()->route('pharmacie.personnel.index')
        ->with('status', 'Compte créé. Un code de vérification a été envoyé à l’employé.');
}


    /**
     * Afficher le formulaire de modification.
     */
    public function edit(Request $request, string $employe): View
    {
        $this->authorizeResponsable($request->user());

        $employe = $this->findEmployee($request, $employe);

        return view('pharmacie.personnel.edit', compact('employe'));
    }

    /**
     * Modifier un employé.
     */
    public function update(Request $request, string $employe, EmailCodeService $emailCodes): RedirectResponse
{
    $this->authorizeResponsable($request->user());

    $employe = $this->findEmployee($request, $employe);

    $data = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => [
            'required',
            'email',
            'max:255',
            Rule::unique('users', 'email')->ignore($employe->id),
        ],
    ]);

    $emailChanged = $employe->email !== $data['email'];

    if ($emailChanged) {
        $employe->update([
            'name' => $data['name'],
            'email' => $data['email'],
            'email_verified_at' => null,
            'email_verification_code' => null,
            'code_expires_at' => null,
            'code_attempts' => 0,
        ]);

        try {
            $emailCodes->send($employe, 'Vérification de votre nouvelle adresse SunuPharma', 'Une nouvelle adresse électronique a été définie pour votre compte. Confirmez-la avec ce code.');
        } catch (RuntimeException $exception) {
            return redirect()->route('pharmacie.personnel.index')->withErrors(['email' => $exception->getMessage()]);
        }

        return redirect()->route('pharmacie.personnel.index')
            ->with('status', 'La nouvelle adresse doit être confirmée. Un code a été envoyé à l’employé.');
    }

    $employe->update([
        'name' => $data['name'],
    ]);

    return redirect()
        ->route('pharmacie.personnel.index')
        ->with('status', 'Informations de l’employé mises à jour.');
}

    /**
     * Supprimer un employé.
     */
    public function destroy(Request $request, string $employe): RedirectResponse
    {
        $this->authorizeResponsable($request->user());

        $employe = $this->findEmployee($request, $employe);

        $employe->delete();

        return redirect()
            ->route('pharmacie.personnel.index')
            ->with('status', 'Compte employé supprimé.');
    }

    /**
     * Vérifier que seul le responsable gère le personnel.
     */
    private function authorizeResponsable(User $user): void
    {
        abort_unless(
            $user->role === 'responsable',
            403,
            'Seul le responsable peut gérer le personnel.'
        );
    }

    /**
     * Vérifier l'accès au module personnel.
     */
    private function ensurePersonnelAccess(Request $request): void
    {
        $pharmacy = $request->user()->pharmacy;

        abort_unless(
            $pharmacy && $this->subscriptionService->hasActiveSubscription($pharmacy),
            403,
            'Votre abonnement est expiré ou inactif.'
        );

        abort_unless(
            $this->subscriptionService->hasFeature($pharmacy, 'personnel'),
            403,
            'La gestion du personnel nécessite un forfait Pro ou Premium.'
        );
    }

    /**
     * Retrouver un employé appartenant à la pharmacie.
     */
    private function findEmployee(Request $request, string $id): User
    {
        return User::where('pharmacy_id', $this->pharmacyId($request))
            ->where('role', 'employe')
            ->findOrFail($id);
    }
}
