<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const COLUMNS = ['code_barres', 'dci', 'forme'];

    public function up(): void
    {
        $existing = array_values(array_filter(
            self::COLUMNS,
            fn (string $column): bool => Schema::hasColumn('medicaments', $column)
        ));

        if ($existing !== []) {
            Schema::table('medicaments', function (Blueprint $table) use ($existing): void {
                $table->dropColumn($existing);
            });
        }
    }

    public function down(): void
    {
        $missing = array_values(array_filter(
            self::COLUMNS,
            fn (string $column): bool => !Schema::hasColumn('medicaments', $column)
        ));

        if ($missing !== []) {
            Schema::table('medicaments', function (Blueprint $table) use ($missing): void {
                foreach ($missing as $column) {
                    $table->string($column)->nullable();
                }
            });
        }
    }
};