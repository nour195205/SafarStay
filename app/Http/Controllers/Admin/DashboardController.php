<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Hotel;
use App\Models\Payment;
use App\Models\Room;
use App\Models\Tour;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_revenue' => (float) Payment::where('status', 'paid')->sum('amount'),
            'pending_payments' => (float) Payment::where('status', 'pending')->sum('amount'),
            'total_bookings' => Booking::count(),
            'confirmed_bookings' => Booking::where('status', 'confirmed')->count(),
            'active_hotels' => Hotel::where('is_active', true)->count(),
            'total_rooms' => Room::where('is_active', true)->count(),
            'active_tours' => Tour::where('is_active', true)->count(),
            'customers_count' => User::where('role', 'customer')->count(),
        ];

        $recentBookings = Booking::with(['user', 'hotel', 'room', 'tour', 'latestPayment'])
            ->latest()
            ->take(8)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentBookings'));
    }
}
