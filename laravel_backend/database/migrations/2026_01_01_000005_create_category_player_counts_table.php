<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Stores available player count options per sport (e.g. 5v5, 7v7, 11v11)
        Schema::create('category_player_counts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();
            $table->integer('players_count'); // players per team
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('category_player_counts');
    }
};
