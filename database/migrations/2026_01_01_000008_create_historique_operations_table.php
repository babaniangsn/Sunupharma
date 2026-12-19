<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('historique_operations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pharmacy_id')->constrained('pharmacies')->onDelete('cascade');
            $table->foreignId('user_id')->nullable()->constrained('users');
            $table->string('type_operation');
            $table->text('description');
            $table->json('donnees_brutes')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('historique_operations'); }
};
