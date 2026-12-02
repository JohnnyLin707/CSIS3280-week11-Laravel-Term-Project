<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('meal_plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->enum('meal_type', ['breakfast', 'lunch', 'dinner']);
            $table->string('cuisine')->nullable();
            $table->date('planned_date');
            $table->decimal('budget', 8, 2)->default(0);
            $table->unsignedInteger('servings')->default(1);
            $table->boolean('is_cooked')->default(false);
            $table->text('notes')->nullable();
            $table->string('image_path')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('meal_plans');
    }
};
