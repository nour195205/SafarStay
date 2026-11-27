<?php

namespace App\Http\Controllers;

use App\Models\Tour;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TourController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('q', ''));
        $category = $request->input('category');
        $maxPrice = $request->input('max_price');
        $travelers = max(1, (int) $request->input('travelers', 2));
        $travelDate = $request->input('travel_date');

        $query = Tour::query()
            ->with(['upcomingSchedules'])
            ->where('is_active', true);

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title_en', 'like', "%{$search}%")
                    ->orWhere('title_ar', 'like', "%{$search}%")
                    ->orWhere('destination_en', 'like', "%{$search}%")
                    ->orWhere('destination_ar', 'like', "%{$search}%")
                    ->orWhere('country_en', 'like', "%{$search}%")
                    ->orWhere('country_ar', 'like', "%{$search}%");
            });
        }

        if ($category) {
            $query->where('category', $category);
        }

        if ($maxPrice) {
            $query->where('price_per_person', '<=', (float) $maxPrice);
        }

        if ($travelers > 1) {
            $query->where('max_travelers', '>=', $travelers);
        }

        $tours = $query->orderByDesc('is_featured')
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('tours.index', compact('tours', 'search', 'category', 'maxPrice', 'travelers', 'travelDate'));
    }

    public function show(Request $request, Tour $tour): View
    {
        if (!$tour->is_active && !$request->user()?->isAdmin()) {
            abort(404);
        }

        $tour->load(['images', 'upcomingSchedules']);
        $travelers = max(1, (int) $request->input('travelers', 2));
        $travelDate = $request->input('travel_date', $tour->upcomingSchedules->first()?->departure_date?->toDateString() ?? now()->addDays(7)->toDateString());

        return view('tours.show', compact('tour', 'travelers', 'travelDate'));
    }
}
