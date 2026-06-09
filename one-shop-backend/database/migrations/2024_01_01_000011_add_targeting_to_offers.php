<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('offers', function (Blueprint $table) {
            $table->string('target_plan_type')->nullable()->after('segment_id');
            $table->integer('min_loyalty_months')->default(0)->after('target_plan_type');
            $table->string('label')->nullable()->after('is_hot');
        });
    }

    public function down(): void
    {
        Schema::table('offers', function (Blueprint $table) {
            $table->dropColumn(['target_plan_type', 'min_loyalty_months', 'label']);
        });
    }
};
