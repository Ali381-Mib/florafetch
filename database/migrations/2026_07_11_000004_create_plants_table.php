<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('botanical_name')->nullable();
            $table->text('description')->nullable();
            $table->decimal('price', 8, 2);
            $table->enum('size', ['small', 'medium', 'large'])->default('medium');
            $table->string('sunlight')->nullable();          // e.g. Full sun / Partial shade
            $table->string('watering_frequency')->nullable(); // e.g. Twice a week
            $table->boolean('pet_friendly')->default(false);
            $table->boolean('low_maintenance')->default(false);
            $table->string('growth_rate')->nullable();       // Slow / Medium / Fast
            $table->integer('stock')->default(0);
            $table->string('image')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plants');
    }
};
