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
        Schema::create('seats', function (Blueprint $table) {
             $table->id();

            $table->foreignId('venue_section_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('row_label');
            $table->string('seat_number');

            $table->string('seat_code')->nullable();

            $table->decimal('position_x', 8, 2)->nullable();
            $table->decimal('position_y', 8, 2)->nullable();

            $table->string('seat_type')->default('standard');

            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->unique(
                ['venue_section_id', 'row_label', 'seat_number'],
                'unique_venue_seat'
            );

            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seats');
    }
};
