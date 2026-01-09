<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('order_approvals', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('order_id');
            $table->unsignedBigInteger('approved_by');
            $table->enum('type',['order','dispatch']);
            $table->enum('status',['approved','declined']);
            $table->text('reason')->nullable();
            $table->timestamps();

            $table->foreign('order_id')->references('id')->on('orders')->cascadeOnDelete();
            $table->foreign('approved_by')->references('id')->on('users');
        });
    }
    public function down(): void {
        Schema::dropIfExists('order_approvals');
    }
};
