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
        Schema::create('events', function (Blueprint $table) {
         $table->id();

            $table->foreignId('city_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('venue_id')
                ->constrained()
                ->restrictOnDelete();

            $table->string('title_ar');
            $table->string('title_en');

            $table->string('slug')->unique();

            $table->longText('description_ar')->nullable();
            $table->longText('description_en')->nullable();

            $table->string('cover_image')->nullable();
            $table->string('thumbnail')->nullable();

            $table->dateTime('start_at');
            $table->dateTime('end_at')->nullable();

            $table->dateTime('booking_opens_at')->nullable();
            $table->dateTime('booking_closes_at')->nullable();

            $table->string('status')->default('draft');

            $table->boolean('is_featured')->default(false);

            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();

            $table->index(['city_id', 'status']);
            $table->index(['venue_id', 'start_at']);
            $table->index('is_featured');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
