<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('sales_target_allocations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('target_id');
            $table->unsignedBigInteger('allocated_to');
            $table->integer('allocated_amount');
            $table->timestamps();

            $table->foreign('target_id')->references('id')->on('sales_targets');
            $table->foreign('allocated_to')->references('id')->on('users');
        });
    }
    public function down(): void {
        Schema::dropIfExists('sales_target_allocations');
    }
};
