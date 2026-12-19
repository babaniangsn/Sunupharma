<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ventes', function (Blueprint $table): void {
            // La base historique utilisait un ENUM avec « espece » au singulier,
            // tandis que l’application et les migrations actuelles utilisent « especes ».
            // Un VARCHAR évite de tronquer les modes pris en charge par le formulaire.
            $table->string('mode_paiement', 50)->default('especes')->change();
        });
    }

    public function down(): void
    {
        // Aucun retour automatique à un ENUM : cela pourrait tronquer les modes
        // déjà enregistrés après cette mise à niveau.
    }
};
