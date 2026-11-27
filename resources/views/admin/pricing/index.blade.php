@extends('layouts.admin')

@section('title', __('app.manage_pricing'))

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
    <div class="p-5 border-b border-slate-100 font-extrabold text-slate-900">{{ __('app.hotels') }} — {{ __('app.rooms') }}</div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-start">
            <thead class="bg-slate-50 text-xs text-slate-500 uppercase">
                <tr>
                    <th class="px-4 py-3 text-start">{{ __('app.hotels') }}</th>
                    <th class="px-4 py-3 text-start">{{ __('app.rooms') }}</th>
                    <th class="px-4 py-3 text-start">Base Price ($)</th>
                    <th class="px-4 py-3 text-start">Discount (%)</th>
                    <th class="px-4 py-3 text-start">Effective ($)</th>
                    <th class="px-4 py-3 text-end">{{ __('app.actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($rooms as $room)
                    <tr>
                        <td class="px-4 py-3 text-xs">{{ $room->hotel?->localized('name') }}</td>
                        <td class="px-4 py-3 font-bold">{{ $room->localized('name') }}</td>
                        <td colspan="4" class="px-4 py-2">
                            <form method="POST" action="{{ route('admin.pricing.rooms.update', $room) }}" class="flex flex-wrap items-center gap-3">
                                @csrf @method('PATCH')
                                <input type="number" step="0.01" min="1" name="price_per_night" value="{{ $room->price_per_night }}" class="w-28 rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs">
                                <input type="number" min="0" max="90" name="discount_percent" value="{{ $room->discount_percent }}" class="w-20 rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs">
                                <span class="font-extrabold text-emerald-700 text-xs">${{ number_format($room->effective_price, 2) }}</span>
                                <button type="submit" class="ms-auto px-3 py-1.5 rounded-lg bg-teal-600 text-white text-xs font-bold cursor-pointer">{{ __('app.save') }}</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
    <div class="p-5 border-b border-slate-100 font-extrabold text-slate-900">{{ __('app.tours') }}</div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-start">
            <thead class="bg-slate-50 text-xs text-slate-500 uppercase">
                <tr>
                    <th class="px-4 py-3 text-start">{{ __('app.tours') }}</th>
                    <th class="px-4 py-3 text-start">Price / Person ($)</th>
                    <th class="px-4 py-3 text-start">Discount (%)</th>
                    <th class="px-4 py-3 text-start">Effective ($)</th>
                    <th class="px-4 py-3 text-end">{{ __('app.actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($tours as $tour)
                    <tr>
                        <td class="px-4 py-3 font-bold">{{ $tour->localized('title') }}</td>
                        <td colspan="4" class="px-4 py-2">
                            <form method="POST" action="{{ route('admin.pricing.tours.update', $tour) }}" class="flex flex-wrap items-center gap-3">
                                @csrf @method('PATCH')
                                <input type="number" step="0.01" min="1" name="price_per_person" value="{{ $tour->price_per_person }}" class="w-28 rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs">
                                <input type="number" min="0" max="90" name="discount_percent" value="{{ $tour->discount_percent }}" class="w-20 rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs">
                                <span class="font-extrabold text-emerald-700 text-xs">${{ number_format($tour->effective_price, 2) }}</span>
                                <button type="submit" class="ms-auto px-3 py-1.5 rounded-lg bg-teal-600 text-white text-xs font-bold cursor-pointer">{{ __('app.save') }}</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
