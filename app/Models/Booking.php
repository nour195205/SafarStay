<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Booking extends Model
{
    protected $fillable = [
        'booking_reference',
        'user_id',
        'booking_type',
        'hotel_id',
        'room_id',
        'tour_id',
        'tour_schedule_id',
        'check_in_date',
        'check_out_date',
        'tour_date',
        'guests_count',
        'rooms_count',
        'unit_price',
        'quantity_multiplier',
        'subtotal_amount',
        'tax_amount',
        'discount_amount',
        'total_amount',
        'status',
        'free_cancel_until',
        'cancellation_reason',
        'cancelled_at',
        'special_requests',
    ];

    protected function casts(): array
    {
        return [
            'check_in_date' => 'date',
            'check_out_date' => 'date',
            'tour_date' => 'date',
            'free_cancel_until' => 'datetime',
            'cancelled_at' => 'datetime',
            'unit_price' => 'decimal:2',
            'subtotal_amount' => 'decimal:2',
            'tax_amount' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'total_amount' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function tour(): BelongsTo
    {
        return $this->belongsTo(Tour::class);
    }

    public function tourSchedule(): BelongsTo
    {
        return $this->belongsTo(TourSchedule::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function latestPayment(): HasOne
    {
        return $this->hasOne(Payment::class)->latestOfMany();
    }

    public function canBeCancelledByCustomer(): bool
    {
        if (!in_array($this->status, ['pending', 'confirmed'], true)) {
            return false;
        }

        if ($this->free_cancel_until === null) {
            return true;
        }

        return now()->lessThanOrEqualTo($this->free_cancel_until);
    }

    public function isPaid(): bool
    {
        return $this->payments()->where('status', 'paid')->exists();
    }
}
