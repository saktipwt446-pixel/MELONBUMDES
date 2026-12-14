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
            $table->string('detail_badge_label')->nullable();
        });

        DB::table('melons')
            ->whereIn('nama', ['Melon Golden Aroma', 'Melon Honey Globe'])
            ->update(['detail_badge_label' => 'Panen Hari Ini']);
    }

    public function down(): void
    {
        Schema::table('melons', function (Blueprint $table) {
            $table->dropColumn('detail_badge_label');
        });
    }
};
