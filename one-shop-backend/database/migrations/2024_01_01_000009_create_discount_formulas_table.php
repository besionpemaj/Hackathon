<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('discount_formulas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('segment_id')->constrained('user_segments')->cascadeOnDelete();
            $table->decimal('base_percentage', 5, 2)->default(5);
            $table->decimal('yearly_increment', 5, 2)->default(2);
            $table->integer('max_years')->default(10);
            $table->decimal('max_discount', 5, 2)->default(30);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique('segment_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('discount_formulas');
    }
};
