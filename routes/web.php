
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\VerifyCodeController;
use App\Http\Controllers\Auth\PasswordChangeController;

use App\Http\Controllers\Pharmacie\DashboardController;
use App\Http\Controllers\Pharmacie\MedicamentController;
use App\Http\Controllers\Pharmacie\AchatController;
use App\Http\Controllers\Pharmacie\VenteController;
use App\Http\Controllers\Pharmacie\HistoriqueController;
use App\Http\Controllers\Pharmacie\AbonnementController;
use App\Http\Controllers\Pharmacie\PersonnelController;

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\PharmacyController as AdminPharmacyController;
use App\Http\Controllers\Admin\PlanController as AdminPlanController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\SubscriptionController as AdminSubscriptionController;
use App\Http\Controllers\Admin\TransactionController as AdminTransactionController;
use App\Http\Controllers\Admin\ActivityController as AdminActivityController;
use App\Http\Controllers\Admin\SupportController as AdminSupportController;
use App\Http\Controllers\Admin\NotificationController as AdminNotificationController;
use App\Http\Controllers\Admin\PlatformSettingController;
use App\Http\Controllers\Admin\SecurityController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Pharmacie\SupportController as PharmacySupportController;
use App\Http\Controllers\PdfExportController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->name('register.store');

    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.store');
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/verify-code', [VerifyCodeController::class, 'show'])
        ->name('verification.notice');

    Route::post('/verify-code', [VerifyCodeController::class, 'verify'])
        ->middleware('throttle:6,1')
        ->name('verification.verify');

    Route::post('/verify-code/resend', [VerifyCodeController::class, 'resend'])
        ->middleware('throttle:3,10')
        ->name('verification.resend');
});

Route::middleware(['auth', 'verified.code'])->prefix('account')->name('account.')->group(function () {
    Route::get('/password', [PasswordChangeController::class, 'edit'])->name('password.edit');
    Route::put('/password', [PasswordChangeController::class, 'sendCode'])->name('password.request');
    Route::get('/password/verify', [PasswordChangeController::class, 'verifyForm'])->name('password.verify');
    Route::post('/password/verify', [PasswordChangeController::class, 'verify'])->middleware('throttle:6,1')->name('password.confirm');
    Route::post('/password/resend', [PasswordChangeController::class, 'resend'])->middleware('throttle:3,10')->name('password.resend');
});

Route::middleware(['auth', 'verified.code', 'tenant'])
    ->prefix('pharmacie')
    ->name('pharmacie.')
    ->group(function () {

        // Tableau de bord : tous les forfaits
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->middleware('subscription.feature:dashboard')
            ->name('dashboard');

        // Médicaments et stock : tous les forfaits
       // Consultation des médicaments : responsable et employé
Route::resource('medicaments', MedicamentController::class)
    ->only(['index', 'show'])
    ->middleware('subscription.feature:medicaments');

// Gestion des médicaments : responsable uniquement
Route::middleware('responsable')->group(function () {
    Route::get('pharmacie/medicaments/create', [MedicamentController::class, 'create'])
        ->middleware('subscription.feature:medicaments')
        ->name('medicaments.create');

    Route::post('/medicaments', [MedicamentController::class, 'store'])
        ->middleware('subscription.feature:medicaments')
        ->name('medicaments.store');

    Route::get('/medicaments/{medicament}/edit', [MedicamentController::class, 'edit'])
        ->middleware('subscription.feature:medicaments')
        ->name('medicaments.edit');

    Route::put('/medicaments/{medicament}', [MedicamentController::class, 'update'])
        ->middleware('subscription.feature:medicaments')
        ->name('medicaments.update');

    Route::patch('/medicaments/{medicament}', [MedicamentController::class, 'update'])
        ->middleware('subscription.feature:medicaments');

    Route::delete('/medicaments/{medicament}', [MedicamentController::class, 'destroy'])
        ->middleware('subscription.feature:medicaments')
        ->name('medicaments.destroy');
});

        // Achats : Pro et Premium
        Route::get('/achats', [AchatController::class, 'index'])
            ->middleware('subscription.feature:achats')
            ->name('achats.index');

        Route::get('/achats/create', [AchatController::class, 'create'])
            ->middleware('subscription.feature:achats')
            ->name('achats.create');

        Route::post('/achats', [AchatController::class, 'store'])
            ->middleware('subscription.feature:achats')
            ->name('achats.store');

        // Ventes : tous les forfaits
        Route::get('/ventes', [VenteController::class, 'index'])
            ->middleware('subscription.feature:ventes')
            ->name('ventes.index');

        Route::get('/ventes/create', [VenteController::class, 'create'])
            ->middleware('subscription.feature:ventes')
            ->name('ventes.create');

        Route::post('/ventes', [VenteController::class, 'store'])
            ->middleware('subscription.feature:ventes')
            ->name('ventes.store');

        // Historique : tous les forfaits
        Route::get('/historique', [HistoriqueController::class, 'index'])
            ->middleware('subscription.feature:historique')
            ->name('historique.index');

        // Gestion du personnel : Pro et Premium uniquement
        Route::resource('personnel', PersonnelController::class)
            ->except(['show'])
            ->middleware('subscription.feature:personnel');

        // Abonnement : accessible même si l'abonnement est expiré
        Route::get('/abonnement', [AbonnementController::class, 'index'])
            ->name('abonnement.index');

        Route::post('/abonnement/checkout/{plan}', [AbonnementController::class, 'checkout'])
            ->name('abonnement.checkout');

        Route::get('/support', [PharmacySupportController::class, 'index'])->name('support.index');
        Route::post('/support', [PharmacySupportController::class, 'store'])->name('support.store');

        Route::get('/exports/ventes', [PdfExportController::class, 'sales'])->name('exports.sales');
        Route::get('/ventes/{vente}/recu-pdf', [PdfExportController::class, 'saleReceipt'])->name('ventes.receipt.pdf');
        Route::get('/exports/achats', [PdfExportController::class, 'purchases'])->name('exports.purchases');
        Route::get('/exports/stock', [PdfExportController::class, 'stock'])->name('exports.stock');
        Route::get('/exports/historique', [PdfExportController::class, 'pharmacyActivities'])->name('exports.activities');
        Route::get('/exports/abonnements', [PdfExportController::class, 'pharmacySubscriptions'])->name('exports.subscriptions');
    });

Route::middleware(['auth', 'verified.code', 'super_admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/pharmacies', [AdminPharmacyController::class, 'index'])
            ->name('pharmacies.index');

        Route::get('/plans', [AdminPlanController::class, 'index'])
            ->name('plans.index');
            Route::get('/pharmacies/{pharmacy}', [AdminPharmacyController::class, 'show'])
    ->name('pharmacies.show');

Route::post('/pharmacies/{pharmacy}/suspend', [AdminPharmacyController::class, 'suspend'])
    ->name('pharmacies.suspend');

Route::post('/pharmacies/{pharmacy}/reactivate', [AdminPharmacyController::class, 'reactivate'])
    ->name('pharmacies.reactivate');
    // Gestion globale des utilisateurs
Route::get('/users', [AdminUserController::class, 'index'])
    ->name('users.index');

Route::get('/users/{user}', [AdminUserController::class, 'show'])
    ->name('users.show');
    Route::get('/subscriptions', [AdminSubscriptionController::class, 'index'])
    ->name('subscriptions.index');
    Route::get('/transactions', [AdminTransactionController::class, 'index'])
    ->name('transactions.index');
    Route::get('/activities', [AdminActivityController::class, 'index'])
        ->name('activities.index');
    Route::get('/support', [AdminSupportController::class, 'index'])
        ->defaults('type', 'support')->name('support.index');
    Route::get('/claims', [AdminSupportController::class, 'index'])
        ->defaults('type', 'reclamation')->name('claims.index');
    Route::patch('/support-tickets/{ticket}', [AdminSupportController::class, 'update'])
        ->name('support-tickets.update');
    Route::get('/notifications', [AdminNotificationController::class, 'index'])
        ->name('notifications.index');
    Route::get('/settings', [PlatformSettingController::class, 'index'])
        ->name('settings.index');
    Route::put('/settings', [PlatformSettingController::class, 'update'])
        ->name('settings.update');
    Route::get('/security', [SecurityController::class, 'index'])
        ->name('security.index');
    Route::get('/profile', [ProfileController::class, 'index'])
        ->name('profile.index');
    Route::put('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');
    Route::get('/exports/pharmacies', [PdfExportController::class, 'pharmacies'])
        ->name('exports.pharmacies');
    Route::get('/exports/subscriptions', [PdfExportController::class, 'subscriptions'])
        ->name('exports.subscriptions');
    Route::get('/exports/transactions', [PdfExportController::class, 'transactions'])
        ->name('exports.transactions');
    Route::get('/exports/activities', [PdfExportController::class, 'activities'])
        ->name('exports.activities');

    });
