<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('debts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('order_id');
            $table->decimal('total_amount', 12,2);
            $table->decimal('paid_amount', 12,2)->default(0);
            $table->decimal('balance', 12,2);
            $table->enum('status', ['pending','partial','cleared'])->default('pending');
            $table->timestamps();

            $table->foreign('order_id')->references('id')->on('orders')->cascadeOnDelete();
        });
    }
    public function down(): void {
        Schema::dropIfExists('debts');
    }
};
