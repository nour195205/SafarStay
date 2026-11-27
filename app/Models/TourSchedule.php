<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TourSchedule extends Model
{
    protected $fillable = [
        'tour_id',
        'departure_date',
        'total_seats',
        'price_override',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'departure_date' => 'date',
            'total_seats' => 'integer',
            'price_override' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function tour(): BelongsTo
    {
        return $this->belongsTo(Tour::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function getRemainingSeatsAttribute(): int
    {
        $booked = (int) $this->bookings()
            ->whereIn('status', ['pending', 'confirmed'])
            ->sum('guests_count');

        return max(0, $this->total_seats - $booked);
    }

    public function getEffectivePriceAttribute(): float
    {
        if ($this->price_override !== null) {
            return round((float) $this->price_override, 2);
        }
        return $this->tour ? $this->tour->effective_price : 0.0;
    }
}
