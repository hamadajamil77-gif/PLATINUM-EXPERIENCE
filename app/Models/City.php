<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class City extends Model
{
    use HasFactory;

    protected $fillable = [
        'name_ar',
        'name_en',
        'slug',
        'country_ar',
        'country_en',
        'image',
        'description_ar',
        'description_en',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * الفعاليات التابعة للمدينة
     */
    public function events(): HasMany
    {
        return $this->hasMany(Event::class);
    }

    /**
     * المسارح والأماكن التابعة للمدينة
     */
    public function venues(): HasMany
    {
        return $this->hasMany(Venue::class);
    }
}