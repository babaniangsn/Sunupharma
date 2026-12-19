<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('chariow_transactions', function (Blueprint $table) {
            $table->id();
            $table->string('event_id')->unique();
            $table->foreignId('pharmacy_id')->constrained('pharmacies')->onDelete('cascade');
            $table->string('chariow_reference');
            $table->string('event_type');
            $table->decimal('montant_fcfa', 12, 2);
            $table->json('payload_brut')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('chariow_transactions'); }
};
