@extends('layouts.app')

@section('title', $booking->booking_reference)

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 py-10">
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6 sm:p-8 space-y-6">
        <div class="flex flex-wrap items-start justify-between gap-4 border-b border-slate-100 pb-5">
            <div>
                <div class="text-xs font-bold text-teal-600 uppercase">{{ __('app.booking_summary') }}</div>
                <h1 class="text-2xl font-extrabold text-slate-900">{{ $booking->booking_reference }}</h1>
                <div class="text-xs text-slate-500">{{ $booking->created_at->format('Y-m-d H:i') }}</div>
            </div>
            <div class="flex items-center gap-2 no-print">
                <button onclick="window.print()" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-bold cursor-pointer">
                    🖨️ {{ __('app.print_receipt') }}
                </button>
                @if(!$booking->isPaid() && in_array($booking->status, ['pending', 'confirmed'], true))
                    <a href="{{ route('payments.checkout', $booking) }}" class="px-4 py-2 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold">
                        {{ __('app.pay_now') }}
                    </a>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
            <div class="p-4 rounded-2xl bg-slate-50">
                <div class="text-xs font-bold text-slate-500 mb-1">{{ __('app.customer') }}</div>
                <div class="font-extrabold text-slate-900">{{ $booking->user->name }}</div>
                <div class="text-slate-600">{{ $booking->user->email }}</div>
                @if($booking->user->phone)
                    <div class="text-slate-600">{{ $booking->user->phone }}</div>
                @endif
            </div>
            <div class="p-4 rounded-2xl bg-slate-50">
                <div class="text-xs font-bold text-slate-500 mb-1">{{ __('app.status') }}</div>
                <div class="font-extrabold text-slate-900">{{ __('app.booking_statuses.'.$booking->status) }}</div>
                @if($booking->free_cancel_until)
                    <div class="text-xs text-slate-600 mt-1">{{ __('app.free_cancel_deadline') }}: {{ $booking->free_cancel_until->format('Y-m-d H:i') }}</div>
                @endif
            </div>
        </div>

        <div class="p-5 rounded-2xl border border-slate-200 space-y-2 text-sm">
            @if($booking->booking_type === 'hotel')
                <div class="font-extrabold text-slate-900 text-base">🏨 {{ $booking->hotel?->localized('name') }}</div>
                <div class="text-slate-700">{{ $booking->room?->localized('name') }}</div>
                <div class="text-xs text-slate-500">
                    {{ __('app.check_in') }}: {{ $booking->check_in_date?->format('Y-m-d') }} |
                    {{ __('app.check_out') }}: {{ $booking->check_out_date?->format('Y-m-d') }} |
                    {{ $booking->quantity_multiplier }} {{ __('app.nights') }} × {{ $booking->rooms_count }} {{ __('app.rooms') }}
                </div>
            @else
                <div class="font-extrabold text-slate-900 text-base">🧭 {{ $booking->tour?->localized('title') }}</div>
                <div class="text-xs text-slate-500">
                    {{ __('app.travel_date') }}: {{ $booking->tour_date?->format('Y-m-d') }} |
                    {{ $booking->guests_count }} {{ __('app.travelers') }}
                </div>
            @endif

            @if($booking->special_requests)
                <div class="pt-2 text-xs text-slate-600"><strong>{{ __('app.special_requests') }}:</strong> {{ $booking->special_requests }}</div>
            @endif
        </div>

        {{-- Totals --}}
        <div class="space-y-2 text-sm border-t border-slate-100 pt-4">
            <div class="flex justify-between text-slate-600">
                <span>{{ __('app.subtotal') }}</span>
                <span>${{ number_format($booking->subtotal_amount, 2) }}</span>
            </div>
            @if($booking->discount_amount > 0)
                <div class="flex justify-between text-emerald-700">
                    <span>{{ __('app.discount') }}</span>
                    <span>-${{ number_format($booking->discount_amount, 2) }}</span>
                </div>
            @endif
            <div class="flex justify-between text-slate-600">
                <span>{{ __('app.taxes_fees') }}</span>
                <span>${{ number_format($booking->tax_amount, 2) }}</span>
            </div>
            <div class="flex justify-between text-lg font-extrabold text-slate-900 pt-2 border-t border-slate-200">
                <span>{{ __('app.total_amount') }}</span>
                <span>${{ number_format($booking->total_amount, 2) }}</span>
            </div>
        </div>

        {{-- Payments History --}}
        @if($booking->payments->isNotEmpty())
            <div class="border-t border-slate-100 pt-4">
                <h2 class="text-sm font-extrabold text-slate-900 mb-3">{{ __('app.manage_payments') }}</h2>
                <div class="space-y-2">
                    @foreach($booking->payments as $payment)
                        <div class="flex flex-wrap items-center justify-between gap-2 text-xs bg-slate-50 rounded-xl p-3">
                            <div>
                                <span class="font-mono font-bold">{{ $payment->transaction_reference }}</span>
                                · {{ __('app.payment_methods.'.$payment->payment_method) }}
                                @if($payment->card_last4) (•••• {{ $payment->card_last4 }}) @endif
                            </div>
                            <div class="font-bold">
                                ${{ number_format($payment->amount, 2) }} — {{ __('app.payment_statuses.'.$payment->status) }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Cancel Form --}}
        @if($booking->canBeCancelledByCustomer())
            <div class="border-t border-slate-100 pt-5 no-print">
                <form method="POST" action="{{ route('bookings.cancel', $booking) }}" class="space-y-3">
                    @csrf
                    <label class="block text-xs font-bold text-slate-700">{{ __('app.cancellation_reason') }}</label>
                    <div class="flex flex-col sm:flex-row gap-2">
                        <input type="text" name="cancellation_reason" class="flex-1 rounded-xl border border-slate-300 px-3 py-2 text-sm">
                        <button type="submit" onclick="return confirm('{{ __('app.confirm_cancel') }}?')" class="px-5 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold cursor-pointer">
                            {{ __('app.cancel_booking') }}
                        </button>
                    </div>
                </form>
            </div>
        @endif
    </div>
</div>
@endsection
