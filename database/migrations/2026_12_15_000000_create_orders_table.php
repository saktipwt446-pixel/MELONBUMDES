<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('customer_name');
            $table->string('customer_whatsapp', 24);
            $table->text('order_summary');
            $table->decimal('total_weight_kg', 8, 2);
            $table->unsignedBigInteger('total_amount');
            $table->enum('delivery_method', ['delivery', 'pickup']);
            $table->unsignedBigInteger('shipping_cost')->default(0);
            $table->enum('status', ['pending', 'confirmed', 'shipped', 'completed', 'cancelled'])
                ->default('pending');
            $table->date('order_date');
            $table->timestamps();

            $table->index(['status', 'order_date']);
            $table->index('delivery_method');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
