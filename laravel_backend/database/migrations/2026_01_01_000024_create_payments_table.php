<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('booking_id')->nullable()->constrained('bookings')->nullOnDelete();
            $table->decimal('amount', 10, 2);
            $table->string('dibsy_status')->nullable(); // raw status from Dibsy gateway
            $table->string('redirect_url')->nullable(); // 3DS redirect URL if needed
            $table->boolean('result')->default(false);
            $table->string('message')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'result']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
