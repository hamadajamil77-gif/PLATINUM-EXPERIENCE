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
        Schema::create('settings', function (Blueprint $table) {
            $table->id();

            // معلومات الموقع
            $table->string('site_name')->nullable();
            $table->string('site_logo')->nullable();
            $table->string('site_email')->nullable();
            $table->string('site_phone')->nullable();
            $table->text('site_address')->nullable();

            // إعدادات واتساب
            $table->string('whatsapp_number')->nullable();
            $table->string('whatsapp_country_code')->default('+971');
            $table->boolean('whatsapp_enabled')->default(true);

            // إعدادات Telegram
            $table->string('telegram_bot_name')->nullable();
            $table->string('telegram_bot_username')->nullable();
            $table->text('telegram_bot_token')->nullable();
            $table->string('telegram_chat_id')->nullable();
            $table->boolean('telegram_enabled')->default(false);

            // إعدادات الإشعارات
            $table->boolean('booking_notifications')->default(true);
            $table->boolean('payment_notifications')->default(true);
            $table->boolean('ticket_notifications')->default(true);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
