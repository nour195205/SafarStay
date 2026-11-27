<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Hotel;
use App\Models\Room;
use App\Models\Tour;
use App\Models\TourSchedule;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        $bookings = Booking::query()
            ->with(['hotel', 'room', 'tour', 'tourSchedule', 'latestPayment'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return view('bookings.index', compact('bookings'));
    }

    public function show(Booking $booking): View
    {
        Gate::authorize('view', $booking);

        $booking->load(['user', 'hotel', 'room', 'tour', 'tourSchedule', 'payments']);

        return view('bookings.show', compact('booking'));
    }

    public function storeHotelBooking(Request $request, Hotel $hotel, Room $room): RedirectResponse
    {
        if ($room->hotel_id !== $hotel->id || !$hotel->is_active || !$room->is_active) {
            abort(404);
        }

        $data = $request->validate([
            'check_in_date' => ['required', 'date', 'after_or_equal:today'],
            'check_out_date' => ['required', 'date', 'after:check_in_date'],
            'rooms_count' => ['required', 'integer', 'min:1', 'max:20'],
            'guests_count' => ['required', 'integer', 'min:1', 'max:50'],
            'special_requests' => ['nullable', 'string', 'max:1000'],
        ]);

        $maxAllowedGuests = $room->max_guests * (int) $data['rooms_count'];
        if ((int) $data['guests_count'] > $maxAllowedGuests) {
            return back()->withInput()->withErrors([
                'guests_count' => __('app.guests_exceed_room', ['max' => $room->max_guests]),
            ]);
        }

        $checkIn = Carbon::parse($data['check_in_date']);
        $checkOut = Carbon::parse($data['check_out_date']);
        $nights = max(1, $checkIn->diffInDays($checkOut));

        $booking = DB::transaction(function () use ($request, $hotel, $room, $data, $checkIn, $checkOut, $nights) {
            $lockedRoom = Room::whereKey($room->id)->lockForUpdate()->firstOrFail();
            $available = $lockedRoom->availableUnitsForDates($checkIn, $checkOut);

            if ($available < (int) $data['rooms_count']) {
                return null;
            }

            $baseUnit = (float) $lockedRoom->price_per_night;
            $effectiveUnit = $lockedRoom->effective_price;
            $roomsCount = (int) $data['rooms_count'];

            $rawSubtotal = round($baseUnit * $nights * $roomsCount, 2);
            $discountedSubtotal = round($effectiveUnit * $nights * $roomsCount, 2);
            $discountAmount = round(max(0, $rawSubtotal - $discountedSubtotal), 2);
            $taxAmount = round($discountedSubtotal * 0.10, 2);
            $totalAmount = round($discountedSubtotal + $taxAmount, 2);

            $freeCancelUntil = $hotel->free_cancellation_hours > 0
                ? $checkIn->copy()->startOfDay()->subHours($hotel->free_cancellation_hours)
                : null;

            return Booking::create([
                'booking_reference' => $this->generateReference(),
                'user_id' => $request->user()->id,
                'booking_type' => 'hotel',
                'hotel_id' => $hotel->id,
                'room_id' => $lockedRoom->id,
                'check_in_date' => $checkIn->toDateString(),
                'check_out_date' => $checkOut->toDateString(),
                'guests_count' => (int) $data['guests_count'],
                'rooms_count' => $roomsCount,
                'unit_price' => $effectiveUnit,
                'quantity_multiplier' => $nights,
                'subtotal_amount' => $discountedSubtotal,
                'tax_amount' => $taxAmount,
                'discount_amount' => $discountAmount,
                'total_amount' => $totalAmount,
                'status' => 'pending',
                'free_cancel_until' => $freeCancelUntil,
                'special_requests' => $data['special_requests'] ?? null,
            ]);
        });

        if (!$booking) {
            $available = $room->availableUnitsForDates($checkIn, $checkOut);
            return back()->withInput()->withErrors([
                'rooms_count' => __('app.not_enough_rooms', ['available' => $available]),
            ]);
        }

        return redirect()
            ->route('payments.checkout', $booking)
            ->with('success', __('app.booking_created_pay_now'));
    }

    public function storeTourBooking(Request $request, Tour $tour): RedirectResponse
    {
        if (!$tour->is_active) {
            abort(404);
        }

        $data = $request->validate([
            'tour_schedule_id' => ['nullable', 'integer', 'exists:tour_schedules,id'],
            'tour_date' => ['nullable', 'date', 'after_or_equal:today'],
            'guests_count' => ['required', 'integer', 'min:1', 'max:50'],
            'special_requests' => ['nullable', 'string', 'max:1000'],
        ]);

        $schedule = null;
        if (!empty($data['tour_schedule_id'])) {
            $schedule = TourSchedule::where('id', $data['tour_schedule_id'])
                ->where('tour_id', $tour->id)
                ->where('is_active', true)
                ->firstOrFail();
            $tourDate = $schedule->departure_date->copy();
        } elseif (!empty($data['tour_date'])) {
            $tourDate = Carbon::parse($data['tour_date']);
            $schedule = TourSchedule::where('tour_id', $tour->id)
                ->whereDate('departure_date', $tourDate->toDateString())
                ->where('is_active', true)
                ->first();
        } else {
            return back()->withInput()->withErrors([
                'tour_date' => __('validation.required', ['attribute' => __('app.travel_date')]),
            ]);
        }

        $travelers = (int) $data['guests_count'];

        $booking = DB::transaction(function () use ($request, $tour, $schedule, $tourDate, $travelers, $data) {
            $lockedTour = Tour::whereKey($tour->id)->lockForUpdate()->firstOrFail();
            $availableSeats = $lockedTour->availableSeatsForDate($tourDate->toDateString());

            if ($availableSeats < $travelers) {
                return null;
            }

            $baseUnit = (float) $lockedTour->price_per_person;
            $effectiveUnit = $schedule ? $schedule->effective_price : $lockedTour->effective_price;

            $rawSubtotal = round($baseUnit * $travelers, 2);
            $discountedSubtotal = round($effectiveUnit * $travelers, 2);
            $discountAmount = round(max(0, $rawSubtotal - $discountedSubtotal), 2);
            $taxAmount = round($discountedSubtotal * 0.10, 2);
            $totalAmount = round($discountedSubtotal + $taxAmount, 2);

            $freeCancelUntil = $lockedTour->free_cancellation_hours > 0
                ? $tourDate->copy()->startOfDay()->subHours($lockedTour->free_cancellation_hours)
                : null;

            return Booking::create([
                'booking_reference' => $this->generateReference(),
                'user_id' => $request->user()->id,
                'booking_type' => 'tour',
                'tour_id' => $lockedTour->id,
                'tour_schedule_id' => $schedule?->id,
                'tour_date' => $tourDate->toDateString(),
                'guests_count' => $travelers,
                'rooms_count' => 1,
                'unit_price' => $effectiveUnit,
                'quantity_multiplier' => $travelers,
                'subtotal_amount' => $discountedSubtotal,
                'tax_amount' => $taxAmount,
                'discount_amount' => $discountAmount,
                'total_amount' => $totalAmount,
                'status' => 'pending',
                'free_cancel_until' => $freeCancelUntil,
                'special_requests' => $data['special_requests'] ?? null,
            ]);
        });

        if (!$booking) {
            $availableSeats = $tour->availableSeatsForDate($tourDate->toDateString());
            return back()->withInput()->withErrors([
                'guests_count' => __('app.not_enough_seats', ['available' => $availableSeats]),
            ]);
        }

        return redirect()
            ->route('payments.checkout', $booking)
            ->with('success', __('app.booking_created_pay_now'));
    }

    public function cancel(Request $request, Booking $booking): RedirectResponse
    {
        Gate::authorize('view', $booking);

        if (!$booking->canBeCancelledByCustomer()) {
            return back()->withErrors(['cancel' => __('app.cannot_cancel_booking')]);
        }

        $data = $request->validate([
            'cancellation_reason' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($booking, $data) {
            $booking->update([
                'status' => 'cancelled',
                'cancellation_reason' => $data['cancellation_reason'] ?? null,
                'cancelled_at' => now(),
            ]);

            $booking->payments()
                ->where('status', 'paid')
                ->update([
                    'status' => 'refunded',
                    'refunded_at' => now(),
                    'notes' => 'Auto-refunded upon policy-compliant cancellation.',
                ]);
        });

        return redirect()
            ->route('bookings.index')
            ->with('success', __('app.booking_cancelled_success'));
    }

    private function generateReference(): string
    {
        do {
            $ref = 'BK-'.now()->format('Y').'-'.strtoupper(Str::random(6));
        } while (Booking::where('booking_reference', $ref)->exists());

        return $ref;
    }
}
