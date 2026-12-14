<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('melons')
            ->where('nama', 'Melon Golden Aroma')
            ->update(['gambar' => 'images/melon-golden-aroma.png']);
    }

    public function down(): void
    {
        DB::table('melons')
            ->where('nama', 'Melon Golden Aroma')
            ->update(['gambar' => 'images/melon-golden-aroma.jpg']);
    }
};
