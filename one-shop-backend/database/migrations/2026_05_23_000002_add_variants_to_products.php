<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // JSON array of {name: 'Black', hex: '#111'} objects.
            $table->json('colors')->nullable()->after('os');
            // JSON array of strings (e.g. ['128 GB', '256 GB', '512 GB']).
            $table->json('storage_options')->nullable()->after('colors');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['colors', 'storage_options']);
        });
    }
};
