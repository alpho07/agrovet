<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('temp_inventory_requests', function (Blueprint $table) {
            $table->id();

            // Renamed field
            $table->string('proposed_item_name');
            $table->integer('quantity');
            $table->decimal('base_price', 10, 2)->nullable();

            $table->foreignId('agrovet_id')->constrained('agrovets')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();

            $table->enum('approval_status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();

            $table->text('notes')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('temp_inventory_requests');
    }
};
