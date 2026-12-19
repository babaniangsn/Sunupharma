<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('medicaments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pharmacy_id')->constrained('pharmacies')->onDelete('cascade');
            $table->string('nom');
            $table->string('dosage')->nullable();
            $table->decimal('prix_achat_fcfa', 12, 2)->default(0);
            $table->decimal('prix_vente_fcfa', 12, 2)->default(0);
            $table->integer('quantite_stock')->default(0);
            $table->integer('seuil_alerte')->default(5);
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('medicaments'); }
};
