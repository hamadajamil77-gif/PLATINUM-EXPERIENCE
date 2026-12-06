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
        Schema::create('booking_items', function (Blueprint $table) {
             $table->id();

            $table->foreignId('booking_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('ticket_type_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('seat_id')
                ->nullable()
                ->constrained()
                ->restrictOnDelete();

            $table->decimal('unit_price', 10, 2);
            $table->decimal('service_fee', 10, 2)->default(0);
            $table->decimal('line_total', 10, 2);

            $table->string('ticket_type_name_ar')->nullable();
            $table->string('ticket_type_name_en')->nullable();

            $table->string('seat_label')->nullable();

            $table->timestamps();

            $table->index('booking_id');
            $table->index('seat_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking_items');
    }
};
