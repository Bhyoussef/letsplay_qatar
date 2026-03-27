<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('playground_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('playground_id')->constrained('playgrounds')->cascadeOnDelete();
            $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['playground_id', 'category_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('playground_categories');
    }
};
