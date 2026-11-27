<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use App\Models\Tour;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $featuredHotels = Hotel::query()
            ->with(['activeRooms'])
            ->where('is_active', true)
            ->orderByDesc('is_featured')
            ->orderByDesc('star_rating')
            ->take(6)
            ->get();

        $featuredTours = Tour::query()
            ->with(['upcomingSchedules'])
            ->where('is_active', true)
            ->orderByDesc('is_featured')
            ->latest()
            ->take(6)
            ->get();

        return view('home', compact('featuredHotels', 'featuredTours'));
    }
}
