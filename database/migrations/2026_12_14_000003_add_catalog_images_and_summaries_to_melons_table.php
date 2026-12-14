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
            $table->text('short_description')->nullable();
            $table->string('detail_image_url')->nullable();
        });

        DB::table('melons')->where('nama', 'Melon Golden Aroma')->update([
            'gambar' => 'images/melon-golden-aroma.jpg',
            'short_description' => 'Daging berwarna oranye keemasan yang renyah serta aroma harum kuat.',
            'detail_image_url' => 'images/melon-golden-detail.jpeg',
        ]);

        DB::table('melons')->where('nama', 'Melon Honey Globe')->update([
            'short_description' => 'Kulit gading mulus dengan rasa manis madu yang tinggi.',
        ]);
    }

    public function down(): void
    {
        Schema::table('melons', function (Blueprint $table) {
            $table->dropColumn(['short_description', 'detail_image_url']);
        });
    }
};
