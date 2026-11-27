<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HotelController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('q', ''));
        $starRating = $request->input('stars');
        $maxPrice = $request->input('max_price');
        $guests = max(1, (int) $request->input('guests', 2));
        $checkIn = $request->input('check_in', now()->addDays(3)->toDateString());
        $checkOut = $request->input('check_out', now()->addDays(6)->toDateString());

        $query = Hotel::query()
            ->with(['activeRooms'])
            ->where('is_active', true);

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name_en', 'like', "%{$search}%")
                    ->orWhere('name_ar', 'like', "%{$search}%")
                    ->orWhere('city_en', 'like', "%{$search}%")
                    ->orWhere('city_ar', 'like', "%{$search}%")
                    ->orWhere('country_en', 'like', "%{$search}%")
                    ->orWhere('country_ar', 'like', "%{$search}%");
            });
        }

        if ($starRating) {
            $query->where('star_rating', (int) $starRating);
        }

        if ($maxPrice) {
            $query->whereHas('activeRooms', function ($q) use ($maxPrice) {
                $q->where('price_per_night', '<=', (float) $maxPrice);
            });
        }

        $hotels = $query->orderByDesc('is_featured')
            ->orderByDesc('star_rating')
            ->paginate(9)
            ->withQueryString();

        return view('hotels.index', compact('hotels', 'search', 'starRating', 'maxPrice', 'guests', 'checkIn', 'checkOut'));
    }

    public function show(Request $request, Hotel $hotel): View
    {
        if (!$hotel->is_active && !$request->user()?->isAdmin()) {
            abort(404);
        }

        $hotel->load(['images', 'activeRooms']);

        $checkIn = $request->input('check_in', now()->addDays(3)->toDateString());
        $checkOut = $request->input('check_out', now()->addDays(6)->toDateString());
        $guests = max(1, (int) $request->input('guests', 2));

        try {
            $start = Carbon::parse($checkIn);
            $end = Carbon::parse($checkOut);
            if ($end->lessThanOrEqualTo($start)) {
                $end = $start->copy()->addDay();
                $checkOut = $end->toDateString();
            }
        } catch (\Throwable) {
            $start = now()->addDays(3);
            $end = now()->addDays(6);
            $checkIn = $start->toDateString();
            $checkOut = $end->toDateString();
        }

        $nights = max(1, $start->diffInDays($end));

        $roomAvailability = [];
        foreach ($hotel->activeRooms as $room) {
            $roomAvailability[$room->id] = $room->availableUnitsForDates($checkIn, $checkOut);
        }

        return view('hotels.show', compact('hotel', 'checkIn', 'checkOut', 'guests', 'nights', 'roomAvailability'));
    }
}
