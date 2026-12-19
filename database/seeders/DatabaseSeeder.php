<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Pharmacy;
use App\Models\Plan;
use App\Models\Medicament;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Super Admin (seeder séparé et idempotent)
        $this->call(SuperAdminSeeder::class);

        // 2. Plans SaaS FCFA
        $planStarter = Plan::create([
            'nom' => 'Starter',
            'slug' => 'starter',
            'prix_mensuel_fcfa' => 5000,
            'prix_annuel_fcfa' => 50000,
            'limite_utilisateurs' => 2,
            'features' => ['Gestion stock de base', '1 Caisse', 'Alerte e-mail stock faible'],
        ]);

        $planPro = Plan::create([
            'nom' => 'Pro',
            'slug' => 'pro',
            'prix_mensuel_fcfa' => 10000,
            'prix_annuel_fcfa' => 100000,
            'limite_utilisateurs' => 5,
            'features' => ['Gestion avancée des stocks', 'Multi-caisses', 'Rapports de ventes FCFA', 'Support prioritaire'],
        ]);

        $planPremium = Plan::create([
            'nom' => 'Premium',
            'slug' => 'premium',
            'prix_mensuel_fcfa' => 15000,
            'prix_annuel_fcfa' => 150000,
            'limite_utilisateurs' => 15,
            'features' => ['Multi-officines', 'Intégration Chariow API', 'Rapprochement bancaire', 'Support 24/7'],
        ]);

        // 3. Pharmacie de démonstration (Dakar)
        $pharmacy = Pharmacy::create([
            'nom' => 'Pharmacie Cheikh Anta Diop',
            'slug' => 'pharmacie-cheikh-anta-diop',
            'adresse' => 'Avenue Cheikh Anta Diop, Dakar',
            'telephone' => '+221 33 825 00 00',
            'email' => 'contact@pharmaciecad.sn',
            'ninea' => '00987654321',
            'statut' => 'essai',
            'trial_ends_at' => now()->addDays(14),
        ]);

        // 4. Utilisateur Pharmacien Responsable
        User::firstOrCreate(['email' => 'abdoulaye@pharmaciecad.sn'], [
            'pharmacy_id' => $pharmacy->id,
            'name' => 'Dr. Abdoulaye Diallo',
            'email' => 'abdoulaye@pharmaciecad.sn',
            'password' => Hash::make('Password123!'),
            'role' => 'responsable',
            'email_verified_at' => now(),
        ]);

        // 5. Catalogue Médicaments initiaux
        Medicament::create([
            'pharmacy_id' => $pharmacy->id,
            'nom' => 'Paracétamol Biogaran 500mg',
            'dosage' => '500mg',
            'prix_achat_fcfa' => 450,
            'prix_vente_fcfa' => 700,
            'quantite_stock' => 150,
            'seuil_alerte' => 20,
        ]);

        Medicament::create([
            'pharmacy_id' => $pharmacy->id,
            'nom' => 'Amoxicilline Sandoz 1g',
            'dosage' => '1g',
            'prix_achat_fcfa' => 1200,
            'prix_vente_fcfa' => 1800,
            'quantite_stock' => 8,
            'seuil_alerte' => 15, // En alerte
        ]);

        Medicament::create([
            'pharmacy_id' => $pharmacy->id,
            'nom' => 'Ibuprofène Mylan 400mg',
            'dosage' => '400mg',
            'prix_achat_fcfa' => 800,
            'prix_vente_fcfa' => 1250,
            'quantite_stock' => 45,
            'seuil_alerte' => 10,
        ]);
    }
}
