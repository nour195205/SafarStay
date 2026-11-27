@extends('layouts.app')

@section('title', __('app.hotels'))

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mb-6">{{ __('app.hotels') }}</h1>

    {{-- Filters --}}
    <form method="GET" action="{{ route('hotels.index') }}" class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 mb-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 items-end">
        <div class="lg:col-span-2">
            <label class="block text-xs font-bold text-slate-600 mb-1">{{ __('app.hotels') }}</label>
            <input type="text" name="q" value="{{ $search }}" placeholder="{{ __('app.destination_placeholder') }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-600 mb-1">{{ __('app.check_in') }}</label>
            <input type="date" name="check_in" value="{{ $checkIn }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-600 mb-1">{{ __('app.check_out') }}</label>
            <input type="date" name="check_out" value="{{ $checkOut }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-600 mb-1">{{ __('app.stars') }}</label>
            <select name="stars" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                <option value="">{{ __('app.all_ratings') }}</option>
                @foreach([5,4,3] as $s)
                    <option value="{{ $s }}" @selected((string)$starRating === (string)$s)>{{ $s }} ★</option>
                @endforeach
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-sm font-bold py-2 px-4 cursor-pointer">{{ __('app.filter') }}</button>
            <a href="{{ route('hotels.index') }}" class="rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-bold py-2 px-3">{{ __('app.reset') }}</a>
        </div>
    </form>

    @if($hotels->isEmpty())
        <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center text-slate-500">
            {{ __('app.no_hotels_found') }}
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($hotels as $hotel)
                <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition flex flex-col">
                    <div class="relative h-52 bg-slate-200">
                        <img src="{{ $hotel->cover_image }}" alt="{{ $hotel->localized('name') }}" class="w-full h-full object-cover">
                        <span class="absolute top-3 start-3 px-2.5 py-1 rounded-lg bg-slate-900/80 text-white text-xs font-bold">
                            ★ {{ $hotel->star_rating }} {{ __('app.stars') }}
                        </span>
                    </div>
                    <div class="p-5 flex-1 flex flex-col">
                        <div class="text-xs font-bold text-teal-600 mb-1">{{ $hotel->localized('city') }}, {{ $hotel->localized('country') }}</div>
                        <h2 class="text-lg font-extrabold text-slate-900 mb-2">{{ $hotel->localized('name') }}</h2>
                        <p class="text-sm text-slate-600 line-clamp-2 mb-4 flex-1">{{ $hotel->localized('description') }}</p>
                        <div class="flex items-center justify-between pt-3 border-t border-slate-100">
                            <div>
                                <span class="text-xs text-slate-500 block">{{ __('app.starting_from') }}</span>
                                <span class="text-lg font-extrabold text-slate-900">${{ number_format($hotel->minNightlyPrice(), 0) }}</span>
                                <span class="text-xs text-slate-500">{{ __('app.per_night') }}</span>
                            </div>
                            <a href="{{ route('hotels.show', ['hotel' => $hotel->slug, 'check_in' => $checkIn, 'check_out' => $checkOut, 'guests' => $guests]) }}" class="px-4 py-2 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold transition">
                                {{ __('app.explore_details') }}
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $hotels->links() }}
        </div>
    @endif
</div>
@endsection
