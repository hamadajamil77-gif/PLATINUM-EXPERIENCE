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
        Schema::create('payments', function (Blueprint $table) {
           $table->id();

            $table->foreignId('booking_id')
                ->constrained()
                ->restrictOnDelete();

            $table->string('provider')->nullable();

            $table->string('provider_reference')
                ->nullable()
                ->unique();

            $table->string('idempotency_key')
                ->nullable()
                ->unique();

            $table->decimal('amount', 10, 2);
            $table->char('currency', 3)->default('AED');

            $table->string('status')->default('pending');
            $table->string('payment_method')->nullable();

            $table->dateTime('paid_at')->nullable();

            $table->string('failure_code')->nullable();
            $table->text('failure_message')->nullable();

            $table->json('gateway_payload')->nullable();

            $table->timestamps();

            $table->index(['booking_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
