<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'event_id',
        'booking_number',

        'customer_name',
        'customer_email',
        'customer_phone',
        'identity_type',
        'identity_number',

        'status',
        'currency',
        'subtotal',
        'service_fee',
        'discount_total',
        'total',
        'expires_at',
        'confirmed_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'identity_number' => 'encrypted',

            'subtotal' => 'decimal:2',
            'service_fee' => 'decimal:2',
            'discount_total' => 'decimal:2',
            'total' => 'decimal:2',

            'expires_at' => 'datetime',
            'confirmed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(BookingItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }
}
