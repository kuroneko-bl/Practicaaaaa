<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('recipes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title', 150);
            $table->text('description')->nullable();
            $table->longText('ingredients');
            $table->longText('instructions');
            $table->string('image')->nullable();
            $table->unsignedInteger('cooking_time')->nullable();
            $table->unsignedInteger('servings')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('recipes'); }
};
