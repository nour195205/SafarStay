<?php

namespace App\Models;

use App\Traits\HasLocalizedAttributes;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    use HasLocalizedAttributes;

    protected $fillable = [
        'hotel_id',
        'name_en',
        'name_ar',
        'room_type',
        'description_en',
        'description_ar',
        'price_per_night',
        'discount_percent',
        'max_guests',
        'total_units',
        'bed_type_en',
        'bed_type_ar',
        'size_sqm',
        'image_path',
        'amenities',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price_per_night' => 'decimal:2',
            'discount_percent' => 'integer',
            'max_guests' => 'integer',
            'total_units' => 'integer',
            'size_sqm' => 'integer',
            'amenities' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function getEffectivePriceAttribute(): float
    {
        $base = (float) $this->price_per_night;
        if ($this->discount_percent > 0) {
            return round($base * (1 - $this->discount_percent / 100), 2);
        }
        return round($base, 2);
    }

    /**
     * Calculate available room units for a given check-in / check-out range.
     * Overlap condition: existing.check_in < requested.check_out AND existing.check_out > requested.check_in
     */
    public function availableUnitsForDates(string|Carbon $checkIn, string|Carbon $checkOut): int
    {
        $start = Carbon::parse($checkIn)->toDateString();
        $end = Carbon::parse($checkOut)->toDateString();

        $bookedUnits = (int) $this->bookings()
            ->where('booking_type', 'hotel')
            ->whereIn('status', ['pending', 'confirmed'])
            ->where('check_in_date', '<', $end)
            ->where('check_out_date', '>', $start)
            ->sum('rooms_count');

        return max(0, $this->total_units - $bookedUnits);
    }
}
