<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('achats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pharmacy_id')->constrained('pharmacies')->onDelete('cascade');
            $table->foreignId('medicament_id')->constrained('medicaments')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users');
            $table->string('fournisseur');
            $table->integer('quantite');
            $table->decimal('prix_achat_unitaire_fcfa', 12, 2);
            $table->decimal('montant_total_fcfa', 12, 2);
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('achats'); }
};
