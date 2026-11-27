@extends('layouts.app')

@section('title', __('app.my_bookings'))

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">{{ __('app.my_bookings') }}</h1>
        <div class="flex gap-2">
            <a href="{{ route('hotels.index') }}" class="px-4 py-2 rounded-xl bg-teal-600 text-white text-xs font-bold hover:bg-teal-700">{{ __('app.explore_hotels_cta') }}</a>
            <a href="{{ route('tours.index') }}" class="px-4 py-2 rounded-xl bg-slate-900 text-white text-xs font-bold hover:bg-slate-800">{{ __('app.explore_tours_cta') }}</a>
        </div>
    </div>

    @if($bookings->isEmpty())
        <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center text-slate-500">
            {{ __('app.no_bookings_yet') }}
        </div>
    @else
        <div class="space-y-4">
            @foreach($bookings as $booking)
                @php
                    $payment = $booking->latestPayment;
                    $statusColors = [
                        'pending' => 'bg-amber-100 text-amber-800',
                        'confirmed' => 'bg-emerald-100 text-emerald-800',
                        'cancelled' => 'bg-rose-100 text-rose-800',
                        'completed' => 'bg-sky-100 text-sky-800',
                    ];
                    $payColors = [
                        'pending' => 'bg-amber-50 text-amber-700 border-amber-200',
                        'paid' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                        'failed' => 'bg-rose-50 text-rose-700 border-rose-200',
                        'refunded' => 'bg-purple-50 text-purple-700 border-purple-200',
                    ];
                @endphp
                <div class="bg-white rounded-2xl border border-slate-200 p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4 shadow-sm">
                    <div class="space-y-1.5">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-mono text-xs font-bold px-2.5 py-1 rounded-lg bg-slate-100 text-slate-800">{{ $booking->booking_reference }}</span>
                            <span class="text-xs font-bold px-2.5 py-1 rounded-lg {{ $statusColors[$booking->status] ?? 'bg-slate-100' }}">
                                {{ __('app.booking_statuses.'.$booking->status) }}
                            </span>
                            @if($payment)
                                <span class="text-xs font-bold px-2.5 py-1 rounded-lg border {{ $payColors[$payment->status] ?? '' }}">
                                    {{ __('app.payment_status') }}: {{ __('app.payment_statuses.'.$payment->status) }}
                                </span>
                            @endif
                        </div>

                        @if($booking->booking_type === 'hotel')
                            <h2 class="text-lg font-extrabold text-slate-900">
                                🏨 {{ $booking->hotel?->localized('name') }} — {{ $booking->room?->localized('name') }}
                            </h2>
                            <div class="text-xs text-slate-600">
                                {{ __('app.check_in') }}: <strong>{{ $booking->check_in_date?->format('Y-m-d') }}</strong>
                                · {{ __('app.check_out') }}: <strong>{{ $booking->check_out_date?->format('Y-m-d') }}</strong>
                                · {{ $booking->rooms_count }} {{ __('app.rooms') }} · {{ $booking->guests_count }} {{ __('app.guests') }}
                            </div>
                        @else
                            <h2 class="text-lg font-extrabold text-slate-900">
                                🧭 {{ $booking->tour?->localized('title') }}
                            </h2>
                            <div class="text-xs text-slate-600">
                                {{ __('app.travel_date') }}: <strong>{{ $booking->tour_date?->format('Y-m-d') }}</strong>
                                · {{ $booking->guests_count }} {{ __('app.travelers') }}
                            </div>
                        @endif

                        @if($booking->free_cancel_until && in_array($booking->status, ['pending', 'confirmed'], true))
                            <div class="text-xs {{ $booking->canBeCancelledByCustomer() ? 'text-emerald-700' : 'text-slate-400' }}">
                                {{ $booking->canBeCancelledByCustomer() ? __('app.free_cancel_deadline').': '.$booking->free_cancel_until->format('Y-m-d H:i') : __('app.policy_expired') }}
                            </div>
                        @endif
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <div class="text-end">
                            <div class="text-xs text-slate-500">{{ __('app.total_amount') }}</div>
                            <div class="text-xl font-extrabold text-slate-900">${{ number_format($booking->total_amount, 2) }}</div>
                        </div>

                        <a href="{{ route('bookings.show', $booking) }}" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-bold">
                            {{ __('app.view_receipt') }}
                        </a>

                        @if(!$booking->isPaid() && in_array($booking->status, ['pending', 'confirmed'], true))
                            <a href="{{ route('payments.checkout', $booking) }}" class="px-4 py-2 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold">
                                {{ __('app.pay_now') }}
                            </a>
                        @endif

                        @if($booking->canBeCancelledByCustomer())
                            <form method="POST" action="{{ route('bookings.cancel', $booking) }}" onsubmit="return confirm('{{ __('app.confirm_cancel') }}?')">
                                @csrf
                                <button type="submit" class="px-4 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold cursor-pointer">
                                    {{ __('app.cancel_booking') }}
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $bookings->links() }}
        </div>
    @endif
</div>
@endsection
