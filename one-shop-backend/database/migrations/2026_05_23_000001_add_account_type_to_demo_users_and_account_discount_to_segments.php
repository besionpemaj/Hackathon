<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('demo_users', function (Blueprint $table) {
            // 'personal' or 'business' — orthogonal to plan_type (prepaid/postpaid).
            $table->string('account_type', 20)->default('personal')->after('plan_type');
        });

        Schema::table('user_segments', function (Blueprint $table) {
            // Manual percentage applied to a user when their account_type matches
            // one of the segment slugs ('personal' / 'business'). This replaces the
            // old per-product "zbritje manuale" rules.
            $table->decimal('account_discount_percent', 5, 2)->default(0)->after('description');
        });
    }

    public function down(): void
    {
        Schema::table('demo_users', function (Blueprint $table) {
            $table->dropColumn('account_type');
        });
        Schema::table('user_segments', function (Blueprint $table) {
            $table->dropColumn('account_discount_percent');
        });
    }
};
