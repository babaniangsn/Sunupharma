<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $renames = [
            'pharmacies' => [
                'name' => 'nom',
                'phone' => 'telephone',
                'address' => 'adresse',
            ],
            'plans' => [
                'name' => 'nom',
                'price_monthly_fcfa' => 'prix_mensuel_fcfa',
                'price_yearly_fcfa' => 'prix_annuel_fcfa',
                'max_users' => 'limite_utilisateurs',
            ],
            'subscriptions' => [
                'chariow_subscription_id' => 'reference_chariow',
            ],
            'achats' => [
                'total_fcfa' => 'montant_total_fcfa',
            ],
            'ventes' => [
                'prix_vente_unitaire_fcfa' => 'prix_unitaire_fcfa',
                'total_fcfa' => 'montant_total_fcfa',
            ],
            'historique_operations' => [
                'metadonnees' => 'donnees_brutes',
            ],
            'chariow_transactions' => [
                'amount_fcfa' => 'montant_fcfa',
                'payload' => 'payload_brut',
            ],
        ];

        foreach ($renames as $table => $columns) {
            foreach ($columns as $oldName => $newName) {
                if (Schema::hasColumn($table, $oldName) && !Schema::hasColumn($table, $newName)) {
                    Schema::table($table, function (Blueprint $blueprint) use ($oldName, $newName): void {
                        $blueprint->renameColumn($oldName, $newName);
                    });
                }
            }
        }

        Schema::table('pharmacies', function (Blueprint $table): void {
            if (!Schema::hasColumn('pharmacies', 'ninea')) {
                $table->string('ninea')->nullable();
            }
            if (!Schema::hasColumn('pharmacies', 'rc')) {
                $table->string('rc')->nullable();
            }
            if (!Schema::hasColumn('pharmacies', 'statut')) {
                $table->string('statut')->default('essai');
            }
        });

        if (Schema::hasColumn('pharmacies', 'is_active')) {
            DB::table('pharmacies')->where('is_active', true)->update(['statut' => 'actif']);
        }

        Schema::table('subscriptions', function (Blueprint $table): void {
            if (!Schema::hasColumn('subscriptions', 'statut')) {
                $table->string('statut')->default('actif');
            }
            if (!Schema::hasColumn('subscriptions', 'reference_chariow')) {
                $table->string('reference_chariow')->nullable();
            }
            if (!Schema::hasColumn('subscriptions', 'intervalle')) {
                $table->string('intervalle')->default('mensuel');
            }
        });

        if (Schema::hasColumn('subscriptions', 'status')) {
            DB::table('subscriptions')->where('status', 'active')->update(['statut' => 'actif']);
            DB::table('subscriptions')->where('status', 'expired')->update(['statut' => 'expire']);
            DB::table('subscriptions')->whereIn('status', ['cancelled', 'canceled'])->update(['statut' => 'annule']);
        }

        Schema::table('medicaments', function (Blueprint $table): void {
            if (!Schema::hasColumn('medicaments', 'dosage')) {
                $table->string('dosage')->nullable();
            }
        });

        Schema::table('ventes', function (Blueprint $table): void {
            if (!Schema::hasColumn('ventes', 'code_vente')) {
                $table->string('code_vente')->nullable();
            }
        });
        DB::table('ventes')->whereNull('code_vente')->orderBy('id')->chunkById(500, function ($ventes): void {
            foreach ($ventes as $vente) {
                DB::table('ventes')->where('id', $vente->id)->update(['code_vente' => 'LEGACY-' . $vente->id]);
            }
        });
        Schema::table('ventes', function (Blueprint $table): void {
            $table->string('code_vente')->nullable(false)->change();
        });

        Schema::table('chariow_transactions', function (Blueprint $table): void {
            if (!Schema::hasColumn('chariow_transactions', 'chariow_reference')) {
                $table->string('chariow_reference')->nullable();
            }
        });
        DB::table('chariow_transactions')->whereNull('chariow_reference')->orderBy('id')->chunkById(500, function ($transactions): void {
            foreach ($transactions as $transaction) {
                DB::table('chariow_transactions')->where('id', $transaction->id)
                    ->update(['chariow_reference' => 'LEGACY-' . $transaction->id]);
            }
        });
        Schema::table('chariow_transactions', function (Blueprint $table): void {
            $table->string('chariow_reference')->nullable(false)->change();
        });
    }

    public function down(): void
    {
        // Intentionnellement non réversible automatiquement : les renommages et
        // valeurs de compatibilité peuvent coexister avec des données créées ensuite.
    }
};
