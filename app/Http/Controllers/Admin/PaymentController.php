<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->input('status');
        $method = $request->input('method');

        $payments = Payment::with(['booking', 'user'])
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($method, fn ($q) => $q->where('payment_method', $method))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $summary = [
            'paid' => (float) Payment::where('status', 'paid')->sum('amount'),
            'pending' => (float) Payment::where('status', 'pending')->sum('amount'),
            'refunded' => (float) Payment::where('status', 'refunded')->sum('amount'),
        ];

        return view('admin.payments.index', compact('payments', 'status', 'method', 'summary'));
    }

    public function updateStatus(Request $request, Payment $payment): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,paid,failed,refunded'],
        ]);

        DB::transaction(function () use ($payment, $data) {
            $updates = ['status' => $data['status']];

            if ($data['status'] === 'paid') {
                $updates['paid_at'] = now();
                if ($payment->booking && $payment->booking->status === 'pending') {
                    $payment->booking->update(['status' => 'confirmed']);
                }
            } elseif ($data['status'] === 'refunded') {
                $updates['refunded_at'] = now();
            }

            $payment->update($updates);
        });

        return back()->with('success', __('app.updated_successfully'));
    }
}
