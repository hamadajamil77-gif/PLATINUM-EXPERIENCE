<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Seat extends Model
{
    use HasFactory;

    protected $fillable = [
        'venue_section_id',
        'row_label',
        'seat_number',
        'seat_code',
        'position_x',
        'position_y',
        'seat_type',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'position_x' => 'decimal:2',
            'position_y' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function venueSection(): BelongsTo
    {
        return $this->belongsTo(VenueSection::class);
    }
}
