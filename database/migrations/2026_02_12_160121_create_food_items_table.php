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
        Schema::create('food_items', function (Blueprint $table) {
            $table->id();
            $table->string('name');           // Pangalan ng pagkain [cite: 14]
            $table->string('category')->nullable(); // Halimbawa: Meals, Drinks, Snacks [cite: 16]
            $table->decimal('price', 8, 2);   // Presyo para sa Sales tracking [cite: 17]
            $table->integer('stock');         // Para sa Real-time inventory
            $table->integer('low_stock_threshold')->default(10); // Para sa Low stock alerts [cite: 36, 42]
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('food_items');
    }
};
