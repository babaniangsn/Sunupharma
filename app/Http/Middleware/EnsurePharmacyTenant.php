<?php

namespace App\Http\Middleware;

use App\Models\PlatformSetting;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePharmacyTenant
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // Vérifier la connexion
        if (!$user) {
            return redirect()->route('login');
        }

        // Le Super Admin conserve son accès
        if ($user->isSuperAdmin()) {
            return $next($request);
        }

        $maintenanceMode = (string) PlatformSetting::valueFor('maintenance_mode', '0') === '1';
        view()->share('pharmacyMaintenanceMode', $maintenanceMode);

        // Laisser la pharmacie consulter ses données, mais suspendre les modifications.
        if ($maintenanceMode && ! in_array($request->method(), ['GET', 'HEAD', 'OPTIONS'], true)) {
            abort(503, 'Mode maintenance : les modifications sont temporairement suspendues.');
        }

        // Vérifier l'association à une pharmacie
        if (!$user->pharmacy_id || !$user->pharmacy) {
            abort(403, 'Aucune pharmacie associée à ce compte.');
        }

        // Bloquer les pharmacies suspendues
        if ($user->pharmacy->statut === 'suspendu') {
            abort(403, 'Votre pharmacie a été suspendue. Veuillez contacter le support SunuPharma.');
        }

        // Définir la pharmacie courante
        session(['current_pharmacy_id' => $user->pharmacy_id]);

        return $next($request);
    }
}
