@extends('layouts.admin')

@section('title', __('app.manage_bookings'))

@section('content')
<form method="GET" action="{{ route('admin.bookings.index') }}" class="bg-white rounded-2xl border border-slate-200 p-4 flex flex-wrap gap-3 items-center">
    <input type="text" name="q" value="{{ $search }}" placeholder="{{ __('app.booking_reference') }} / {{ __('app.customer') }}" class="rounded-xl border border-slate-300 px-3 py-2 text-xs w-56">
    <select name="type" class="rounded-xl border border-slate-300 px-3 py-2 text-xs">
        <option value="">{{ __('app.booking_type') }}</option>
        <option value="hotel" @selected($type === 'hotel')>{{ __('app.hotel_booking') }}</option>
        <option value="tour" @selected($type === 'tour')>{{ __('app.tour_booking') }}</option>
    </select>
    <select name="status" class="rounded-xl border border-slate-300 px-3 py-2 text-xs">
        <option value="">{{ __('app.status') }}</option>
        @foreach(__('app.booking_statuses') as $k => $v)
            <option value="{{ $k }}" @selected($status === $k)>{{ $v }}</option>
        @endforeach
    </select>
    <button type="submit" class="px-4 py-2 rounded-xl bg-teal-600 text-white text-xs font-bold cursor-pointer">{{ __('app.filter') }}</button>
</form>

<div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-start">
            <thead class="bg-slate-50 text-xs text-slate-500 uppercase">
                <tr>
                    <th class="px-4 py-3 text-start">{{ __('app.booking_reference') }}</th>
                    <th class="px-4 py-3 text-start">{{ __('app.customer') }}</th>
                    <th class="px-4 py-3 text-start">{{ __('app.booking_type') }}</th>
                    <th class="px-4 py-3 text-start">{{ __('app.total_amount') }}</th>
                    <th class="px-4 py-3 text-start">{{ __('app.payment_status') }}</th>
                    <th class="px-4 py-3 text-start">{{ __('app.status') }}</th>
                    <th class="px-4 py-3 text-end">{{ __('app.actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($bookings as $booking)
                    <tr>
                        <td class="px-4 py-3 font-mono text-xs font-bold">{{ $booking->booking_reference }}</td>
                        <td class="px-4 py-3 text-xs">
                            <div class="font-bold">{{ $booking->user?->name }}</div>
                            <div class="text-slate-500">{{ $booking->user?->email }}</div>
                        </td>
                        <td class="px-4 py-3 text-xs">
                            @if($booking->booking_type === 'hotel')
                                🏨 {{ $booking->hotel?->localized('name') }} ({{ $booking->check_in_date?->format('Y-m-d') }})
                            @else
                                🧭 {{ $booking->tour?->localized('title') }} ({{ $booking->tour_date?->format('Y-m-d') }})
                            @endif
                        </td>
                        <td class="px-4 py-3 font-bold">${{ number_format($booking->total_amount, 2) }}</td>
                        <td class="px-4 py-3 text-xs font-bold">
                            {{ $booking->latestPayment ? __('app.payment_statuses.'.$booking->latestPayment->status) : __('app.payment_statuses.pending') }}
                        </td>
                        <td class="px-4 py-3 text-xs font-bold">{{ __('app.booking_statuses.'.$booking->status) }}</td>
                        <td class="px-4 py-3 text-end">
                            <form method="POST" action="{{ route('admin.bookings.status', $booking) }}" class="inline-flex gap-1.5 items-center">
                                @csrf @method('PATCH')
                                <select name="status" class="rounded-lg border border-slate-300 px-2 py-1 text-xs">
                                    @foreach(__('app.booking_statuses') as $k => $v)
                                        <option value="{{ $k }}" @selected($booking->status === $k)>{{ $v }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="px-2.5 py-1 rounded-lg bg-slate-900 text-white text-xs font-bold cursor-pointer">{{ __('app.save') }}</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="p-4">{{ $bookings->links() }}</div>
</div>
@endsection
