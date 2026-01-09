<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('supply_request_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('supply_request_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('inventory_item_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->decimal('quantity_requested', 12, 2);

            // Snapshot prices for audit safety
            $table->decimal('base_price', 12, 2);
            $table->decimal('negotiated_price', 12, 2);

            $table->decimal('line_total', 14, 2);

            $table->timestamps();

            $table->index(['supply_request_id', 'inventory_item_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('supply_request_items');
    }
};
