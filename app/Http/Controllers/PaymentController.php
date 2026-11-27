<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function checkout(Booking $booking): View|RedirectResponse
    {
        Gate::authorize('view', $booking);

        if ($booking->status === 'cancelled' || $booking->isPaid()) {
            return redirect()->route('bookings.show', $booking);
        }

        $booking->load(['hotel', 'room', 'tour', 'tourSchedule', 'latestPayment']);

        return view('payments.checkout', compact('booking'));
    }

    public function process(Request $request, Booking $booking): RedirectResponse
    {
        Gate::authorize('pay', $booking);

        $rules = [
            'payment_method' => ['required', 'in:card,wallet,bank_transfer,cash_on_arrival'],
            'notes' => ['nullable', 'string', 'max:500'],
        ];

        if ($request->input('payment_method') === 'card') {
            $rules['card_number'] = ['required', 'string', 'min:12', 'max:25'];
            $rules['card_holder'] = ['required', 'string', 'max:100'];
            $rules['card_expiry'] = ['required', 'string', 'max:10'];
            $rules['card_cvv'] = ['required', 'string', 'min:3', 'max:4'];
        }

        $data = $request->validate($rules);

        $instantPaid = in_array($data['payment_method'], ['card', 'wallet'], true);
        $digits = preg_replace('/\D+/', '', (string) ($data['card_number'] ?? ''));
        $last4 = strlen($digits) >= 4 ? substr($digits, -4) : null;

        DB::transaction(function () use ($request, $booking, $data, $instantPaid, $last4) {
            Payment::create([
                'booking_id' => $booking->id,
                'user_id' => $request->user()->id,
                'transaction_reference' => 'TXN-'.strtoupper(Str::random(10)),
                'payment_method' => $data['payment_method'],
                'amount' => $booking->total_amount,
                'currency' => 'USD',
                'status' => $instantPaid ? 'paid' : 'pending',
                'card_last4' => $last4,
                'paid_at' => $instantPaid ? now() : null,
                'notes' => $data['notes'] ?? null,
            ]);

            $booking->update([
                'status' => $instantPaid ? 'confirmed' : 'pending',
            ]);
        });

        $message = $instantPaid ? __('app.payment_success') : __('app.payment_pending_recorded');

        return redirect()
            ->route('bookings.show', $booking)
            ->with('success', $message);
    }
}
