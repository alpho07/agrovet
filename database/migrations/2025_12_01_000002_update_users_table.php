<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'deleted_at')) {
                $table->softDeletes();
            }

            $table->foreign('role_id')->references('id')->on('roles')->nullOnDelete();
            $table->foreign('parent_id')->references('id')->on('users')->nullOnDelete();
            $table->foreign('sub_county_id')->references('id')->on('sub_counties')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropSoftDeletes();
            $table->dropForeign(['role_id']);
            $table->dropForeign(['parent_id']);
            $table->dropForeign(['sub_county_id']);
        });
    }
};
