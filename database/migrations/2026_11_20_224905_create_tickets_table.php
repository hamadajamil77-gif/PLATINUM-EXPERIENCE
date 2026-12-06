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
        Schema::create('tickets', function (Blueprint $table) {
             $table->id();

            $table->foreignId('booking_item_id')
                ->unique()
                ->constrained()
                ->cascadeOnDelete();

            $table->string('ticket_number')->unique();

            $table->string('qr_token')->unique();

            $table->string('status')->default('valid');

            $table->dateTime('issued_at')->nullable();
            $table->dateTime('checked_in_at')->nullable();

            $table->timestamps();

            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
