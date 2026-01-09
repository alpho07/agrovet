<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('user_sub_county', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('sub_county_id')->constrained('sub_counties')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['user_id', 'sub_county_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_sub_county');
    }
};
