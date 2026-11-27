@extends('layouts.admin')

@section('title', __('app.dashboard'))

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="bg-white rounded-2xl border border-slate-200 p-5">
        <div class="text-xs font-bold text-slate-500 mb-1">{{ __('app.total_revenue') }}</div>
        <div class="text-2xl font-extrabold text-emerald-600">${{ number_format($stats['total_revenue'], 2) }}</div>
        <div class="text-xs text-slate-500 mt-1">{{ __('app.pending_payments') }}: ${{ number_format($stats['pending_payments'], 2) }}</div>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 p-5">
        <div class="text-xs font-bold text-slate-500 mb-1">{{ __('app.total_bookings') }}</div>
        <div class="text-2xl font-extrabold text-slate-900">{{ $stats['total_bookings'] }}</div>
        <div class="text-xs text-slate-500 mt-1">{{ __('app.booking_statuses.confirmed') }}: {{ $stats['confirmed_bookings'] }}</div>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 p-5">
        <div class="text-xs font-bold text-slate-500 mb-1">{{ __('app.active_hotels') }}</div>
        <div class="text-2xl font-extrabold text-slate-900">{{ $stats['active_hotels'] }}</div>
        <div class="text-xs text-slate-500 mt-1">{{ __('app.rooms') }}: {{ $stats['total_rooms'] }}</div>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 p-5">
        <div class="text-xs font-bold text-slate-500 mb-1">{{ __('app.active_tours') }} / {{ __('app.registered_customers') }}</div>
        <div class="text-2xl font-extrabold text-slate-900">{{ $stats['active_tours'] }} / {{ $stats['customers_count'] }}</div>
    </div>
</div>

<div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
    <div class="p-5 border-b border-slate-100 flex items-center justify-between">
        <h2 class="text-base font-extrabold text-slate-900">{{ __('app.recent_bookings') }}</h2>
        <a href="{{ route('admin.bookings.index') }}" class="text-xs font-bold text-teal-600 hover:underline">{{ __('app.manage_bookings') }} &rarr;</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-start">
            <thead class="bg-slate-50 text-xs text-slate-500 uppercase">
                <tr>
                    <th class="px-4 py-3 text-start">{{ __('app.booking_reference') }}</th>
                    <th class="px-4 py-3 text-start">{{ __('app.customer') }}</th>
                    <th class="px-4 py-3 text-start">{{ __('app.booking_type') }}</th>
                    <th class="px-4 py-3 text-start">{{ __('app.total_amount') }}</th>
                    <th class="px-4 py-3 text-start">{{ __('app.status') }}</th>
                    <th class="px-4 py-3 text-start">{{ __('app.payment_status') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($recentBookings as $b)
                    <tr>
                        <td class="px-4 py-3 font-mono text-xs font-bold">{{ $b->booking_reference }}</td>
                        <td class="px-4 py-3">{{ $b->user?->name }}</td>
                        <td class="px-4 py-3">
                            @if($b->booking_type === 'hotel')
                                🏨 {{ $b->hotel?->localized('name') }}
                            @else
                                🧭 {{ $b->tour?->localized('title') }}
                            @endif
                        </td>
                        <td class="px-4 py-3 font-bold">${{ number_format($b->total_amount, 2) }}</td>
                        <td class="px-4 py-3 text-xs font-bold">{{ __('app.booking_statuses.'.$b->status) }}</td>
                        <td class="px-4 py-3 text-xs font-bold">{{ $b->latestPayment ? __('app.payment_statuses.'.$b->latestPayment->status) : '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
