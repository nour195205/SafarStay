@extends('layouts.app')

@section('title', $tour->localized('title'))

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 grid grid-cols-1 lg:grid-cols-3 gap-8">
    {{-- Main Details --}}
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-sm">
            <div class="h-72 sm:h-96 bg-slate-200">
                <img src="{{ $tour->cover_image }}" alt="{{ $tour->localized('title') }}" class="w-full h-full object-cover">
            </div>
            @if($tour->images->isNotEmpty())
                <div class="grid grid-cols-3 gap-2 p-2 bg-slate-100">
                    @foreach($tour->images->take(3) as $img)
                        <div class="h-28 rounded-xl overflow-hidden">
                            <img src="{{ $img->image_path }}" alt="{{ $tour->localized('title') }}" class="w-full h-full object-cover">
                        </div>
                    @endforeach
                </div>
            @endif

            <div class="p-6 sm:p-8 space-y-5">
                <div class="flex flex-wrap gap-2 items-center">
                    <span class="px-2.5 py-1 rounded-lg bg-amber-100 text-amber-800 text-xs font-bold">
                        {{ $tour->duration_days }} {{ $tour->duration_days > 1 ? __('app.days') : __('app.day') }}
                    </span>
                    <span class="px-2.5 py-1 rounded-lg bg-teal-50 text-teal-700 text-xs font-bold">
                        {{ __('app.tour_categories.'.$tour->category) }}
                    </span>
                    <span class="text-sm font-bold text-slate-600">{{ $tour->localized('destination') }}, {{ $tour->localized('country') }}</span>
                </div>

                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">{{ $tour->localized('title') }}</h1>
                <p class="text-slate-600 leading-relaxed">{{ $tour->localized('description') }}</p>

                @php
                    $itinerary = $tour->localized('itinerary') ?? [];
                    $includes = $tour->localized('includes') ?? [];
                @endphp

                @if(!empty($itinerary))
                    <div class="pt-4 border-t border-slate-100">
                        <h2 class="text-lg font-extrabold text-slate-900 mb-3">{{ __('app.itinerary') }}</h2>
                        <ul class="space-y-2.5">
                            @foreach($itinerary as $idx => $step)
                                <li class="flex items-start gap-3 text-sm text-slate-700">
                                    <span class="w-6 h-6 rounded-full bg-teal-600 text-white text-xs font-bold flex items-center justify-center shrink-0">{{ $idx + 1 }}</span>
                                    <span>{{ $step }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if(!empty($includes))
                    <div class="pt-4 border-t border-slate-100">
                        <h2 class="text-lg font-extrabold text-slate-900 mb-3">{{ __('app.whats_included') }}</h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                            @foreach($includes as $item)
                                <div class="flex items-center gap-2 text-sm text-slate-700">
                                    <span class="text-emerald-600 font-bold">✓</span> {{ $item }}
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="pt-4 border-t border-slate-100">
                    <h2 class="text-sm font-extrabold text-slate-900 mb-1">{{ __('app.cancellation_policy') }}</h2>
                    <p class="text-sm text-emerald-700 font-medium">
                        {{ $tour->localized('cancellation_policy') ?: __('app.free_cancellation_until', ['hours' => $tour->free_cancellation_hours]) }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- Booking Sidebar --}}
    <div>
        <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm sticky top-24 space-y-5">
            <div>
                @if($tour->discount_percent > 0)
                    <div class="flex items-center gap-2">
                        <span class="text-sm text-slate-400 line-through">${{ number_format($tour->price_per_person, 2) }}</span>
                        <span class="px-2 py-0.5 rounded bg-rose-100 text-rose-700 text-xs font-bold">{{ __('app.off_discount', ['percent' => $tour->discount_percent]) }}</span>
                    </div>
                @endif
                <div class="text-3xl font-extrabold text-slate-900">
                    ${{ number_format($tour->effective_price, 2) }}
                    <span class="text-xs font-normal text-slate-500">{{ __('app.per_person') }}</span>
                </div>
                <div class="text-xs text-slate-500 mt-1">{{ __('app.max_travelers_label', ['count' => $tour->max_travelers]) }}</div>
            </div>

            @auth
                <form method="POST" action="{{ route('tours.book', $tour) }}" class="space-y-4">
                    @csrf

                    @if($tour->upcomingSchedules->isNotEmpty())
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('app.select_departure_or_date') }}</label>
                            <select name="tour_schedule_id" id="schedule_select" onchange="toggleCustomTourDate(this)" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
                                @foreach($tour->upcomingSchedules as $schedule)
                                    <option value="{{ $schedule->id }}" data-price="{{ $schedule->effective_price }}">
                                        {{ $schedule->departure_date->format('Y-m-d') }} — ${{ number_format($schedule->effective_price, 0) }} ({{ __('app.seats_available', ['count' => $schedule->remaining_seats]) }})
                                    </option>
                                @endforeach
                                <option value="">{{ __('app.custom_date') }}</option>
                            </select>
                        </div>
                    @endif

                    <div id="custom_date_wrap" class="{{ $tour->upcomingSchedules->isNotEmpty() ? 'hidden' : '' }}">
                        <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('app.travel_date') }}</label>
                        <input type="date" name="tour_date" value="{{ $travelDate }}" min="{{ now()->toDateString() }}" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('app.travelers') }}</label>
                        <input type="number" id="travelers_input" name="guests_count" value="{{ $travelers }}" min="1" max="{{ $tour->max_travelers }}" oninput="updateTourEstimate()" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('app.special_requests') }}</label>
                        <textarea name="special_requests" rows="2" placeholder="{{ __('app.special_requests_placeholder') }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"></textarea>
                    </div>

                    <div class="rounded-xl bg-slate-50 p-3.5 text-xs space-y-1">
                        <div class="flex justify-between text-slate-600">
                            <span>{{ __('app.subtotal') }}</span>
                            <span id="est_subtotal">${{ number_format($tour->effective_price * $travelers, 2) }}</span>
                        </div>
                        <div class="flex justify-between text-slate-600">
                            <span>{{ __('app.taxes_fees') }}</span>
                            <span id="est_tax">${{ number_format($tour->effective_price * $travelers * 0.10, 2) }}</span>
                        </div>
                        <div class="flex justify-between font-extrabold text-slate-900 text-sm pt-1 border-t border-slate-200">
                            <span>{{ __('app.total_amount') }}</span>
                            <span id="est_total">${{ number_format($tour->effective_price * $travelers * 1.10, 2) }}</span>
                        </div>
                    </div>

                    <button type="submit" class="w-full rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-bold py-3 text-sm transition cursor-pointer">
                        {{ __('app.book_tour') }}
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="block text-center w-full rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold py-3 text-sm">
                    {{ __('app.login') }} — {{ __('app.book_tour') }}
                </a>
            @endauth
        </div>
    </div>
</div>

<script>
    const baseTourPrice = {{ (float) $tour->effective_price }};
    function toggleCustomTourDate(sel) {
        const wrap = document.getElementById('custom_date_wrap');
        if (!wrap) return;
        if (sel.value === '') {
            wrap.classList.remove('hidden');
        } else {
            wrap.classList.add('hidden');
        }
        updateTourEstimate();
    }
    function updateTourEstimate() {
        const sel = document.getElementById('schedule_select');
        const guests = Math.max(1, parseInt(document.getElementById('travelers_input')?.value || 1, 10));
        let unit = baseTourPrice;
        if (sel && sel.value !== '') {
            const opt = sel.options[sel.selectedIndex];
            if (opt && opt.dataset.price) {
                unit = parseFloat(opt.dataset.price);
            }
        }
        const sub = unit * guests;
        const tax = sub * 0.10;
        const tot = sub + tax;
        document.getElementById('est_subtotal').innerText = '$' + sub.toFixed(2);
        document.getElementById('est_tax').innerText = '$' + tax.toFixed(2);
        document.getElementById('est_total').innerText = '$' + tot.toFixed(2);
    }
</script>
@endsection
