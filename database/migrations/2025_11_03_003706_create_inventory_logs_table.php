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
        Schema::create('inventory_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // who made the change
            $table->foreignId('branch_id')->constrained()->onDelete('cascade');
            $table->enum('type', ['stock_in', 'stock_out', 'adjustment', 'sale', 'return', 'damaged']);
            $table->integer('quantity_before');
            $table->integer('quantity_changed'); // + for in, - for out
            $table->integer('quantity_after');
            $table->string('reference_number')->nullable(); // Sale number, PO number, etc.
            $table->text('reason')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->index(['product_id', 'created_at']);
            $table->index(['branch_id', 'created_at']);
            $table->index(['type', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventory_logs');
    }
};
