<?php

namespace App\Models;

use App\Traits\HasLocalizedAttributes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tour extends Model
{
    use HasLocalizedAttributes;

    protected $fillable = [
        'slug',
        'title_en',
        'title_ar',
        'destination_en',
        'destination_ar',
        'country_en',
        'country_ar',
        'category',
        'duration_days',
        'price_per_person',
        'discount_percent',
        'max_travelers',
        'description_en',
        'description_ar',
        'itinerary_en',
        'itinerary_ar',
        'includes_en',
        'includes_ar',
        'cover_image',
        'free_cancellation_hours',
        'cancellation_policy_en',
        'cancellation_policy_ar',
        'is_featured',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price_per_person' => 'decimal:2',
            'discount_percent' => 'integer',
            'duration_days' => 'integer',
            'max_travelers' => 'integer',
            'free_cancellation_hours' => 'integer',
            'itinerary_en' => 'array',
            'itinerary_ar' => 'array',
            'includes_en' => 'array',
            'includes_ar' => 'array',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function images(): HasMany
    {
        return $this->hasMany(TourImage::class)->orderBy('sort_order');
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(TourSchedule::class)->orderBy('departure_date');
    }

    public function upcomingSchedules(): HasMany
    {
        return $this->hasMany(TourSchedule::class)
            ->where('is_active', true)
            ->whereDate('departure_date', '>=', now()->toDateString())
            ->orderBy('departure_date');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function getEffectivePriceAttribute(): float
    {
        $base = (float) $this->price_per_person;
        if ($this->discount_percent > 0) {
            return round($base * (1 - $this->discount_percent / 100), 2);
        }
        return round($base, 2);
    }

    public function availableSeatsForDate(string $date): int
    {
        $schedule = $this->schedules()->whereDate('departure_date', $date)->first();
        $totalSeats = $schedule ? $schedule->total_seats : $this->max_travelers;

        $bookedSeats = (int) $this->bookings()
            ->where('booking_type', 'tour')
            ->whereIn('status', ['pending', 'confirmed'])
            ->whereDate('tour_date', $date)
            ->sum('guests_count');

        return max(0, $totalSeats - $bookedSeats);
    }
}
