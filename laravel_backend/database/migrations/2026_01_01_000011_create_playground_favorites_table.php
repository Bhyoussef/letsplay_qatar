<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('playground_favorites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('playground_id')->constrained('playgrounds')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['user_id', 'playground_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('playground_favorites');
    }
};
