<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('receipt_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('receipt_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('inventory_item_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->decimal('quantity_received', 12, 2);

            $table->timestamps();

            $table->unique(['receipt_id', 'inventory_item_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('receipt_items');
    }
};
