<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('receipts', function (Blueprint $table) {
            $table->id();

            $table->foreignId('supply_request_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('received_by')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->timestamp('received_at');

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->unique('supply_request_id'); // one receipt per request
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('receipts');
    }
};
