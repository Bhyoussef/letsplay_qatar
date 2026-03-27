<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Saved Dibsy payment cards
        Schema::create('payment_cards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('card_token')->unique(); // Dibsy card token (used as 'id' in their API)
            $table->string('card_bin', 10)->nullable();   // first 6 digits (cardBin)
            $table->string('card_last4', 4)->nullable();  // last 4 digits (cardLast4)
            $table->string('card_holder')->nullable();    // cardHolder name
            $table->string('card_scheme')->nullable();    // e.g. Visa, Mastercard (cardScheme)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_cards');
    }
};
