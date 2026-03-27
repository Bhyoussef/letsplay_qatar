<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Each row is a specific shift (open/close time) per day per playground
        Schema::create('playground_working_shifts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('playground_id')->constrained('playgrounds')->cascadeOnDelete();
            $table->enum('day', ['monday','tuesday','wednesday','thursday','friday','saturday','sunday']);
            $table->integer('shift')->default(1); // shift number (1 or 2)
            $table->time('open_at')->nullable();
            $table->time('close_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('playground_working_shifts');
    }
};
