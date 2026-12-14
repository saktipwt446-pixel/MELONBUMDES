<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('melon_comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('melon_id')->constrained()->cascadeOnDelete();
            $table->string('author_name');
            $table->text('body');
            $table->timestamp('commented_at')->useCurrent();
            $table->timestamps();
            $table->index(['melon_id', 'commented_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('melon_comments');
    }
};
