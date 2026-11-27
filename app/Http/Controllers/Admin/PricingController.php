<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\Tour;
use App\Models\TourSchedule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PricingController extends Controller
{
    public function index(): View
    {
        $rooms = Room::with('hotel')->orderBy('hotel_id')->get();
        $tours = Tour::with('upcomingSchedules')->orderBy('title_en')->get();

        return view('admin.pricing.index', compact('rooms', 'tours'));
    }

    public function updateRoomPrice(Request $request, Room $room): RedirectResponse
    {
        $data = $request->validate([
            'price_per_night' => ['required', 'numeric', 'min:1'],
            'discount_percent' => ['required', 'integer', 'min:0', 'max:90'],
        ]);

        $room->update($data);

        return back()->with('success', __('app.updated_successfully'));
    }

    public function updateTourPrice(Request $request, Tour $tour): RedirectResponse
    {
        $data = $request->validate([
            'price_per_person' => ['required', 'numeric', 'min:1'],
            'discount_percent' => ['required', 'integer', 'min:0', 'max:90'],
        ]);

        $tour->update($data);

        return back()->with('success', __('app.updated_successfully'));
    }

    public function updateSchedulePrice(Request $request, TourSchedule $schedule): RedirectResponse
    {
        $data = $request->validate([
            'price_override' => ['nullable', 'numeric', 'min:1'],
            'total_seats' => ['required', 'integer', 'min:1', 'max:500'],
        ]);

        $schedule->update([
            'price_override' => $data['price_override'] ?: null,
            'total_seats' => (int) $data['total_seats'],
        ]);

        return back()->with('success', __('app.updated_successfully'));
    }
}
