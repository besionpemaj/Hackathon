<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('spec_groups', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('spec_fields', function (Blueprint $table) {
            $table->id();
            $table->foreignId('spec_group_id')->constrained('spec_groups')->cascadeOnDelete();
            $table->string('name');
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('product_spec_values', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('spec_field_id')->constrained('spec_fields')->cascadeOnDelete();
            $table->string('value')->nullable();
            $table->timestamps();

            $table->unique(['product_id', 'spec_field_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_spec_values');
        Schema::dropIfExists('spec_fields');
        Schema::dropIfExists('spec_groups');
    }
};
