<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('sub_counties', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('county_id');
            $table->string('name');
            $table->timestamps();

            $table->foreign('county_id')->references('id')->on('counties')->cascadeOnDelete();
        });
    }
    public function down(): void {
        Schema::dropIfExists('sub_counties');
    }
};
