<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * The Laravel base migration already creates users. Add SunuPharma fields
     * without replacing the existing table or its records.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            if (!Schema::hasColumn('users', 'pharmacy_id')) {
                $table->foreignId('pharmacy_id')
                    ->nullable()
                    ->constrained('pharmacies')
                    ->cascadeOnDelete();
            }

            if (!Schema::hasColumn('users', 'role')) {
                $table->enum('role', ['super_admin', 'responsable', 'employe'])
                    ->default('responsable');
            }

            if (!Schema::hasColumn('users', 'email_verification_code')) {
                $table->string('email_verification_code')->nullable();
            }

            if (!Schema::hasColumn('users', 'code_expires_at')) {
                $table->timestamp('code_expires_at')->nullable();
            }

            if (!Schema::hasColumn('users', 'code_attempts')) {
                $table->integer('code_attempts')->default(0);
            }
        });
    }

    public function down(): void
    {
        // Keep existing user data and columns when rolling back this migration.
    }
};