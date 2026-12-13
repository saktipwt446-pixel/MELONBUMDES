<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('melons', function (Blueprint $table) {
            $table->id();
            $table->string('nama')->unique();
            $table->string('jenis');
            $table->unsignedInteger('harga');
            $table->unsignedInteger('stok_kg');
            $table->string('greenhouse');
            $table->string('jadwal_panen');
            $table->decimal('brix', 3, 1);
            $table->text('deskripsi');
            $table->string('gambar');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('melons');
    }
};
