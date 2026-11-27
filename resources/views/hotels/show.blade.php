@extends('layouts.app')

@section('title', $hotel->localized('name'))

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    {{-- Header --}}
    <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-sm">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-2 p-2 bg-slate-100">
            <div class="lg:col-span-2 h-72 sm:h-96 rounded-2xl overflow-hidden">
                <img src="{{ $hotel->cover_image }}" alt="{{ $hotel->localized('name') }}" class="w-full h-full object-cover">
            </div>
            <div class="grid grid-cols-2 lg:grid-cols-1 gap-2">
                @foreach($hotel->images->take(2) as $img)
                    <div class="h-36 lg:h-[188px] rounded-2xl overflow-hidden bg-slate-200">
                        <img src="{{ $img->image_path }}" alt="{{ $hotel->localized('name') }}" class="w-full h-full object-cover">
                    </div>
                @endforeach
                @if($hotel->images->isEmpty())
                    <div class="h-36 lg:h-[188px] rounded-2xl overflow-hidden bg-slate-200">
                        <img src="{{ $hotel->cover_image }}" alt="{{ $hotel->localized('name') }}" class="w-full h-full object-cover">
                    </div>
                @endif
            </div>
        </div>

        <div class="p-6 sm:p-8">
            <div class="flex flex-wrap items-center gap-2 mb-2">
                <span class="px-2.5 py-1 rounded-lg bg-amber-100 text-amber-800 text-xs font-bold">★ {{ $hotel->star_rating }} {{ __('app.stars') }}</span>
                <span class="text-sm font-bold text-teal-600">{{ $hotel->localized('city') }}, {{ $hotel->localized('country') }}</span>
                <span class="text-xs text-slate-500">· {{ $hotel->localized('address') }}</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mb-3">{{ $hotel->localized('name') }}</h1>
            <p class="text-slate-600 leading-relaxed mb-6">{{ $hotel->localized('description') }}</p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-4 border-t border-slate-100">
                @if(!empty($hotel->amenities))
                    <div>
                        <h3 class="text-sm font-extrabold text-slate-900 mb-2">{{ __('app.amenities') }}</h3>
                        <div class="flex flex-wrap gap-2">
                            @foreach($hotel->amenities as $amenity)
                                <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-700 text-xs font-semibold">{{ $amenity }}</span>
                            @endforeach
                        </div>
                    </div>
                @endif
                <div>
                    <h3 class="text-sm font-extrabold text-slate-900 mb-2">{{ __('app.cancellation_policy') }}</h3>
                    <p class="text-sm text-emerald-700 font-medium">
                        {{ $hotel->localized('cancellation_policy') ?: __('app.free_cancellation_until', ['hours' => $hotel->free_cancellation_hours]) }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- Date & Availability Selector --}}
    <div class="bg-white rounded-2xl border border-slate-200 p-5">
        <div class="text-sm font-extrabold text-slate-900 mb-3">{{ __('app.select_dates_to_book') }}</div>
        <form method="GET" action="{{ route('hotels.show', $hotel) }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">{{ __('app.check_in') }}</label>
                <input type="date" name="check_in" value="{{ $checkIn }}" min="{{ now()->toDateString() }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">{{ __('app.check_out') }}</label>
                <input type="date" name="check_out" value="{{ $checkOut }}" min="{{ now()->addDay()->toDateString() }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">{{ __('app.guests') }}</label>
                <input type="number" name="guests" value="{{ $guests }}" min="1" max="20" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <button type="submit" class="rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-bold py-2.5 px-4 cursor-pointer">
                {{ __('app.search_now') }} ({{ $nights }} {{ __('app.nights') }})
            </button>
        </form>
    </div>

    {{-- Rooms List --}}
    <div>
        <h2 class="text-2xl font-extrabold text-slate-900 mb-4">{{ __('app.available_rooms') }}</h2>
        <div class="space-y-4">
            @foreach($hotel->activeRooms as $room)
                @php
                    $availableUnits = $roomAvailability[$room->id] ?? 0;
                    $nightly = $room->effective_price;
                    $estSubtotal = $nightly * $nights;
                    $estTotal = round($estSubtotal * 1.10, 2);
                @endphp
                <div class="bg-white rounded-2xl border border-slate-200 p-5 grid grid-cols-1 lg:grid-cols-12 gap-5 items-center">
                    <div class="lg:col-span-3 h-44 rounded-xl overflow-hidden bg-slate-200">
                        <img src="{{ $room->image_path ?: $hotel->cover_image }}" alt="{{ $room->localized('name') }}" class="w-full h-full object-cover">
                    </div>

                    <div class="lg:col-span-5 space-y-2">
                        <div class="flex flex-wrap items-center gap-2">
                            <h3 class="text-lg font-extrabold text-slate-900">{{ $room->localized('name') }}</h3>
                            @if($room->discount_percent > 0)
                                <span class="px-2 py-0.5 rounded-md bg-rose-100 text-rose-700 text-xs font-bold">{{ __('app.off_discount', ['percent' => $room->discount_percent]) }}</span>
                            @endif
                        </div>
                        <p class="text-sm text-slate-600">{{ $room->localized('description') }}</p>
                        <div class="flex flex-wrap gap-3 text-xs text-slate-600 font-semibold pt-1">
                            <span>👥 {{ __('app.max_guests_label', ['count' => $room->max_guests]) }}</span>
                            @if($room->localized('bed_type'))
                                <span>🛏️ {{ $room->localized('bed_type') }}</span>
                            @endif
                            @if($room->size_sqm)
                                <span>📐 {{ $room->size_sqm }} {{ __('app.sqm') }}</span>
                            @endif
                        </div>
                        @if($availableUnits > 0)
                            <div class="text-xs font-bold text-emerald-700">✓ {{ $availableUnits }} {{ __('app.units_left') }}</div>
                        @else
                            <div class="text-xs font-bold text-rose-600">✕ {{ __('app.sold_out_dates') }}</div>
                        @endif
                    </div>

                    <div class="lg:col-span-4 border-t lg:border-t-0 lg:border-s border-slate-100 pt-4 lg:pt-0 lg:ps-5">
                        <div class="mb-3">
                            @if($room->discount_percent > 0)
                                <span class="text-xs text-slate-400 line-through">${{ number_format($room->price_per_night, 2) }}</span>
                            @endif
                            <div class="text-2xl font-extrabold text-slate-900">
                                ${{ number_format($nightly, 2) }}
                                <span class="text-xs font-normal text-slate-500">{{ __('app.per_night') }}</span>
                            </div>
                            <div class="text-xs text-slate-500">
                                {{ $nights }} {{ __('app.nights') }} (+10% tax) ≈ <span class="font-bold text-slate-800">${{ number_format($estTotal, 2) }}</span>
                            </div>
                        </div>

                        @if($availableUnits > 0)
                            @auth
                                <form method="POST" action="{{ route('hotels.rooms.book', [$hotel, $room]) }}" class="space-y-2.5">
                                    @csrf
                                    <input type="hidden" name="check_in_date" value="{{ $checkIn }}">
                                    <input type="hidden" name="check_out_date" value="{{ $checkOut }}">
                                    <div class="grid grid-cols-2 gap-2">
                                        <div>
                                            <label class="block text-[11px] font-bold text-slate-600">{{ __('app.rooms') }}</label>
                                            <input type="number" name="rooms_count" value="1" min="1" max="{{ $availableUnits }}" class="w-full rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs">
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-bold text-slate-600">{{ __('app.guests') }}</label>
                                            <input type="number" name="guests_count" value="{{ min($guests, $room->max_guests) }}" min="1" max="{{ $room->max_guests * $availableUnits }}" class="w-full rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs">
                                        </div>
                                    </div>
                                    <input type="text" name="special_requests" placeholder="{{ __('app.special_requests_placeholder') }}" class="w-full rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs">
                                    <button type="submit" class="w-full rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-bold text-sm py-2.5 transition cursor-pointer">
                                        {{ __('app.book_room') }}
                                    </button>
                                </form>
                            @else
                                <a href="{{ route('login') }}" class="block text-center w-full rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-sm py-2.5">
                                    {{ __('app.login') }} — {{ __('app.book_room') }}
                                </a>
                            @endauth
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
