<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('melons', function (Blueprint $table) {
            $table->string('tingkat_manis', 100)->default('0')->change();
            $table->string('estimasi_berat', 100)->default('0')->change();
        });
    }

    public function down(): void
    {
        foreach (['tingkat_manis', 'estimasi_berat'] as $column) {
            foreach (DB::table('melons')->pluck($column) as $value) {
                if ($value !== null && ! is_numeric($value)) {
                    throw new RuntimeException("Cannot convert non-numeric {$column} values back to decimals.");
                }
            }
        }

        Schema::table('melons', function (Blueprint $table) {
            $table->decimal('tingkat_manis', 4, 1)->default(0)->change();
            $table->decimal('estimasi_berat', 8, 2)->default(0)->change();
        });
    }
};
