<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('pharmacies', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('slug')->unique();
            $table->string('adresse');
            $table->string('telephone');
            $table->string('email');
            $table->string('ninea')->nullable();
            $table->string('rc')->nullable();
            $table->enum('statut', ['essai', 'actif', 'grace', 'suspendu'])->default('essai');
            $table->timestamp('trial_ends_at')->nullable();
            $table->timestamp('grace_ends_at')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('pharmacies'); }
};
