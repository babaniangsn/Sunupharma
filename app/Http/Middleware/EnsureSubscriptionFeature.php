<?php
namespace App\Http\Middleware;

use App\Services\SubscriptionFeatureService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSubscriptionFeature
{
    public function __construct(
        protected SubscriptionFeatureService $subscriptionService
    ) {}

    public function handle(
        Request $request,
        Closure $next,
        string $feature
    ): Response {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        if ($user->isSuperAdmin()) {
            return $next($request);
        }

        $pharmacy = $user->pharmacy;

        if (!$pharmacy) {
            abort(403, 'Aucune pharmacie associée à ce compte.');
        }

        if (!$this->subscriptionService->hasActiveSubscription($pharmacy)) {
            return redirect()
                ->route('pharmacie.abonnement.index')
                ->with('error', 'Votre abonnement est expiré ou inactif. Veuillez renouveler votre abonnement.');
        }

        if (!$this->subscriptionService->hasFeature($pharmacy, $feature)) {
            return redirect()
                ->route('pharmacie.abonnement.index')
                ->with('error', 'Cette fonctionnalité n’est pas incluse dans votre forfait actuel. Passez à un forfait supérieur pour y accéder.');
        }

        return $next($request);
    }
}
