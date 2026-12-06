<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'site_name',
        'site_logo',
        'site_email',
        'site_phone',
        'site_address',

        'whatsapp_number',
        'whatsapp_country_code',
        'whatsapp_enabled',

        'telegram_bot_name',
        'telegram_bot_username',
        'telegram_bot_token',
        'telegram_chat_id',
        'telegram_enabled',

        'booking_notifications',
        'payment_notifications',
        'ticket_notifications',
    ];

    protected $hidden = [
        'telegram_bot_token',
    ];

    protected function casts(): array
    {
        return [
            'whatsapp_enabled' => 'boolean',
            'telegram_enabled' => 'boolean',
            'telegram_bot_token' => 'encrypted',
            'booking_notifications' => 'boolean',
            'payment_notifications' => 'boolean',
            'ticket_notifications' => 'boolean',
        ];
    }
}
