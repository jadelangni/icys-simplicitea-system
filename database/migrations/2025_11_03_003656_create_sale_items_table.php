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
        Schema::create('sale_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->string('product_name'); // Store at time of sale
            $table->string('product_sku'); // Store at time of sale
            $table->integer('quantity');
            $table->decimal('unit_price', 10, 2); // Price at time of sale
            $table->decimal('subtotal', 10, 2); // quantity * unit_price
            $table->json('product_variations')->nullable(); // size, flavor, etc.
            $table->timestamps();
            
            $table->index(['sale_id']);
            $table->index(['product_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sale_items');
    }
};
