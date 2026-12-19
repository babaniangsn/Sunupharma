<?php
namespace App\Services;

use App\Models\Pharmacy;
use App\Models\Subscription;
use Illuminate\Database\Eloquent\Builder;

class SubscriptionFeatureService
{
    /**
     * Fonctionnalités autorisées par forfait.
     *
     * Les forfaits supérieurs héritent des fonctionnalités
     * des forfaits précédents.
     */
    private const FEATURES = [

        'starter' => [
            'medicaments',
            'stock',
            'ventes',
            'historique',
            'dashboard',
            'support_standard',
        ],

        'pro' => [
            'medicaments',
            'stock',
            'ventes',
            'historique',
            'dashboard',
            'support_standard',

            'achats',
            'stock_avance',
            'statistiques',
            'personnel',
            'support_prioritaire',
        ],

        'premium' => [
            'medicaments',
            'stock',
            'ventes',
            'historique',
            'dashboard',
            'support_standard',

            'achats',
            'stock_avance',
            'statistiques',
            'personnel',
            'support_prioritaire',

            'pharmacie_avancee',
            'rapports_detailles',
            'suivi_activites',
            'personnel_avance',
            'assistance_prioritaire',
        ],
    ];

    /**
     * Récupérer l'abonnement actuellement valide.
     */
    public function getActiveSubscription(Pharmacy|int $pharmacy): ?Subscription
    {
        $pharmacyId = $pharmacy instanceof Pharmacy
            ? $pharmacy->id
            : $pharmacy;

        return Subscription::with('plan')
            ->where('pharmacy_id', $pharmacyId)
            ->where('statut', 'actif')
            ->where('starts_at', '<=', now())
            ->where('ends_at', '>=', now())
            ->latest('starts_at')
            ->first();
    }

    /**
     * Vérifier si la pharmacie possède un abonnement valide.
     */
    public function hasActiveSubscription(Pharmacy|int $pharmacy): bool
{
    return $this->isTrialActive($pharmacy)
        || $this->getActiveSubscription($pharmacy) !== null;
}

    /**
     * Récupérer le forfait actuellement utilisé.
     */
    public function getCurrentPlan(Pharmacy|int $pharmacy)
    {
        return $this->getActiveSubscription($pharmacy)?->plan;
    }

    /**
     * Vérifier si une fonctionnalité est autorisée.
     */
    public function hasFeature(
    Pharmacy|int $pharmacy,
    string $feature
): bool {
    // Pendant l'essai, toutes les fonctionnalités sont accessibles.
    if ($this->isTrialActive($pharmacy)) {
        return true;
    }

    $subscription = $this->getActiveSubscription($pharmacy);

    if (!$subscription || !$subscription->plan) {
        return false;
    }

    $planSlug = $subscription->plan->slug;
    $features = self::FEATURES[$planSlug] ?? [];

    return in_array($feature, $features, true);
}

    /**
     * Récupérer la limite totale de comptes autorisés.
     *
     * Le responsable est compris dans cette limite.
     */
    public function getUserLimit(Pharmacy|int $pharmacy): int
{
    if ($this->isTrialActive($pharmacy)) {
        // Essai complet : limite du forfait Premium.
        return 15;
    }

    $plan = $this->getCurrentPlan($pharmacy);

    return $plan
        ? (int) $plan->limite_utilisateurs
        : 0;
}

    /**
     * Compter tous les utilisateurs de la pharmacie.
     */
    public function getUsersCount(Pharmacy|int $pharmacy): int
    {
        $pharmacyId = $pharmacy instanceof Pharmacy
            ? $pharmacy->id
            : $pharmacy;

        return Pharmacy::findOrFail($pharmacyId)
            ->users()
            ->count();
    }

    /**
     * Vérifier si un nouvel utilisateur peut être créé.
     */
    public function canAddUser(Pharmacy|int $pharmacy): bool
    {
        if (!$this->hasFeature($pharmacy, 'personnel')) {
            return false;
        }

        return $this->getUsersCount($pharmacy)
            < $this->getUserLimit($pharmacy);
    }

    /**
     * Récupérer le nombre de comptes encore disponibles.
     */
    public function getRemainingUsers(Pharmacy|int $pharmacy): int
    {
        if (!$this->hasFeature($pharmacy, 'personnel')) {
            return 0;
        }

        return max(
            0,
            $this->getUserLimit($pharmacy)
                - $this->getUsersCount($pharmacy)
        );
    }
    /**
 * Vérifier si la période d'essai est encore valide.
 */
public function isTrialActive(Pharmacy|int $pharmacy): bool
{
    if (is_int($pharmacy)) {
        $pharmacy = Pharmacy::find($pharmacy);
    }

    return $pharmacy !== null
        && $pharmacy->statut === 'essai'
        && $pharmacy->trial_ends_at !== null
        && $pharmacy->trial_ends_at->isFuture();
}
}
