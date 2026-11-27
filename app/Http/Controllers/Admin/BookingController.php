<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->input('status');
        $type = $request->input('type');
        $search = trim((string) $request->input('q', ''));

        $bookings = Booking::with(['user', 'hotel', 'room', 'tour', 'latestPayment'])
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($type, fn ($q) => $q->where('booking_type', $type))
            ->when($search !== '', function ($q) use ($search) {
                $q->where('booking_reference', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"));
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.bookings.index', compact('bookings', 'status', 'type', 'search'));
    }

    public function updateStatus(Request $request, Booking $booking): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,confirmed,cancelled,completed'],
            'cancellation_reason' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($booking, $data) {
            $updates = ['status' => $data['status']];

            if ($data['status'] === 'cancelled') {
                $updates['cancelled_at'] = now();
                $updates['cancellation_reason'] = $data['cancellation_reason'] ?? 'Cancelled by administrator.';
                $booking->payments()->where('status', 'paid')->update([
                    'status' => 'refunded',
                    'refunded_at' => now(),
                ]);
            }

            $booking->update($updates);
        });

        return back()->with('success', __('app.updated_successfully'));
    }
}
