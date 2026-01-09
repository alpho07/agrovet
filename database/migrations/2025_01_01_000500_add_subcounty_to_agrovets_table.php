<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('agrovets', function (Blueprint $table) {
            if (!Schema::hasColumn('agrovets', 'sub_county_id')) {
                $table->unsignedBigInteger('sub_county_id')->nullable()->after('user_id');
                $table->foreign('sub_county_id')->references('id')->on('sub_counties')->nullOnDelete();
            }
        });
    }
    public function down(): void {
        Schema::table('agrovets', function (Blueprint $table) {
            if (Schema::hasColumn('agrovets', 'sub_county_id')) {
                $table->dropForeign(['sub_county_id']);
                $table->dropColumn('sub_county_id');
            }
        });
    }
};
