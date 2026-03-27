<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('matches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('playground_id')->constrained('playgrounds')->cascadeOnDelete();
            $table->foreignId('category_id')->constrained('categories');
            $table->foreignId('category_duration_id')->nullable()->constrained('category_durations');
            $table->foreignId('category_number_player_id')->nullable()->constrained('category_player_counts');
            $table->foreignId('creator_id')->constrained('users');
            $table->foreignId('room_id')->nullable()->constrained('rooms')->nullOnDelete();
            $table->enum('type', ['public', 'private'])->default('public');
            $table->timestamp('start_at');
            $table->timestamp('end_at')->nullable();
            $table->decimal('price', 10, 2)->default(0);
            // Status: pending, active, completed, cancelled
            $table->enum('status', ['pending', 'active', 'completed', 'cancelled'])->default('pending');
            $table->timestamps();

            $table->index(['type', 'status']);
            $table->index('start_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('matches');
    }
};
