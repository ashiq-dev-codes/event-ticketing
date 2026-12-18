<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            // No cascade: orders are payment records, so deleting a user must not wipe them.
            $table->foreignId('user_id')->constrained();
            $table->string('status')->default('pending');
            $table->unsignedInteger('total_amount'); // in paise, never floats
            $table->string('currency', 3)->default('inr');
            // End of the seat hold for pending orders; after this the seats are free again.
            $table->timestamp('expires_at')->nullable();
            $table->string('stripe_session_id')->nullable()->unique();
            $table->string('stripe_payment_intent_id')->nullable();
            $table->timestamps();

            $table->index(['status', 'expires_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
