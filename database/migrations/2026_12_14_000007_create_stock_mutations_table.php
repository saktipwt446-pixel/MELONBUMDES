<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_mutations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('melon_id')->constrained()->cascadeOnDelete();
            $table->date('tanggal_panen');
            $table->string('tipe', 10);
            $table->unsignedInteger('jumlah_stok');
            $table->text('catatan');
            $table->string('greenhouse');
            $table->unsignedInteger('saldo_sebelum');
            $table->unsignedInteger('sisa_stok');
            $table->timestamps();

            $table->index(['melon_id', 'id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_mutations');
    }
};
