<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [['nom' => 'Starter',                 'slug' => 'starter',                 'prix_mensuel_fcfa' => 5000,                 'prix_annuel_fcfa' => 50000,                 'limite_utilisateurs' => 2,                 'features' => ['Gestion des médicaments',                     'Gestion du stock',                     'Enregistrement des ventes',                     'Historique des opérations',                     'Tableau de bord',                     'Support standard',],],              ['nom' => 'Pro',                 'slug' => 'pro',                 'prix_mensuel_fcfa' => 10000,                 'prix_annuel_fcfa' => 100000,                 'limite_utilisateurs' => 5,                 'features' => ['Toutes les fonctionnalités Starter',                     'Gestion des achats',                     'Suivi avancé des stocks',                     'Statistiques et rapports',                     'Gestion de plusieurs utilisateurs',                     'Support prioritaire',],],              ['nom' => 'Premium',                 'slug' => 'premium',                 'prix_mensuel_fcfa' => 15000,                 'prix_annuel_fcfa' => 150000,                 'limite_utilisateurs' => 15,                 'features' => ['Toutes les fonctionnalités Pro',                     'Gestion avancée de la pharmacie',                     'Rapports détaillés',                     'Suivi complet des activités',                     'Gestion étendue des utilisateurs',                     'Assistance prioritaire',],],];
        foreach ($plans as $plan) {
            Plan::updateOrCreate(['slug' => $plan['slug']],                 $plan);
        }
    }
}
