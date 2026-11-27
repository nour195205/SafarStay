<?php

namespace App\Models;

use App\Traits\HasLocalizedAttributes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Hotel extends Model
{
    use HasLocalizedAttributes;

    protected $fillable = [
        'slug',
        'name_en',
        'name_ar',
        'city_en',
        'city_ar',
        'country_en',
        'country_ar',
        'address_en',
        'address_ar',
        'description_en',
        'description_ar',
        'star_rating',
        'cover_image',
        'amenities',
        'free_cancellation_hours',
        'cancellation_policy_en',
        'cancellation_policy_ar',
        'is_featured',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'amenities' => 'array',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'star_rating' => 'integer',
            'free_cancellation_hours' => 'integer',
        ];
    }

    public function images(): HasMany
    {
        return $this->hasMany(HotelImage::class)->orderBy('sort_order');
    }

    public function rooms(): HasMany
    {
        return $this->hasMany(Room::class);
    }

    public function activeRooms(): HasMany
    {
        return $this->hasMany(Room::class)->where('is_active', true);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function minNightlyPrice(): float
    {
        $rooms = $this->relationLoaded('rooms') ? $this->rooms->where('is_active', true) : $this->activeRooms()->get();
        if ($rooms->isEmpty()) {
            return 0.0;
        }
        return (float) $rooms->min(fn (Room $room) => $room->effective_price);
    }
}
