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
        Schema::create('ticket_scans', function (Blueprint $table) {
              $table->id();

            $table->foreignId('ticket_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('scanned_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->dateTime('scanned_at');

            $table->string('gate_name')->nullable();
            $table->string('device_name')->nullable();

            $table->string('result')->default('accepted');

            $table->json('metadata')->nullable();

            $table->timestamps();

            $table->index(['ticket_id', 'scanned_at']);
            $table->index('result');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ticket_scans');
    }
};
