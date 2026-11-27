@extends('layouts.app')

@section('title', __('app.tours'))

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mb-6">{{ __('app.tours') }}</h1>

    {{-- Filters --}}
    <form method="GET" action="{{ route('tours.index') }}" class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 mb-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
        <div class="lg:col-span-2">
            <label class="block text-xs font-bold text-slate-600 mb-1">{{ __('app.tours') }}</label>
            <input type="text" name="q" value="{{ $search }}" placeholder="{{ __('app.destination_placeholder') }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-600 mb-1">{{ __('app.all_categories') }}</label>
            <select name="category" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                <option value="">{{ __('app.all_categories') }}</option>
                @foreach(__('app.tour_categories') as $key => $label)
                    <option value="{{ $key }}" @selected($category === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-600 mb-1">{{ __('app.travelers') }}</label>
            <input type="number" name="travelers" value="{{ $travelers }}" min="1" max="50" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-sm font-bold py-2 px-4 cursor-pointer">{{ __('app.filter') }}</button>
            <a href="{{ route('tours.index') }}" class="rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-bold py-2 px-3">{{ __('app.reset') }}</a>
        </div>
    </form>

    @if($tours->isEmpty())
        <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center text-slate-500">
            {{ __('app.no_tours_found') }}
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($tours as $tour)
                <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition flex flex-col">
                    <div class="relative h-52 bg-slate-200">
                        <img src="{{ $tour->cover_image }}" alt="{{ $tour->localized('title') }}" class="w-full h-full object-cover">
                        <span class="absolute top-3 start-3 px-2.5 py-1 rounded-lg bg-amber-500 text-white text-xs font-bold">
                            {{ $tour->duration_days }} {{ $tour->duration_days > 1 ? __('app.days') : __('app.day') }}
                        </span>
                        @if($tour->discount_percent > 0)
                            <span class="absolute top-3 end-3 px-2.5 py-1 rounded-lg bg-rose-600 text-white text-xs font-bold">
                                {{ __('app.off_discount', ['percent' => $tour->discount_percent]) }}
                            </span>
                        @endif
                    </div>
                    <div class="p-5 flex-1 flex flex-col">
                        <div class="text-xs font-bold text-teal-600 mb-1">
                            {{ __('app.tour_categories.'.$tour->category) }} · {{ $tour->localized('destination') }}
                        </div>
                        <h2 class="text-lg font-extrabold text-slate-900 mb-2">{{ $tour->localized('title') }}</h2>
                        <p class="text-sm text-slate-600 line-clamp-2 mb-4 flex-1">{{ $tour->localized('description') }}</p>
                        <div class="flex items-center justify-between pt-3 border-t border-slate-100">
                            <div>
                                @if($tour->discount_percent > 0)
                                    <span class="text-xs text-slate-400 line-through block">${{ number_format($tour->price_per_person, 0) }}</span>
                                @endif
                                <span class="text-lg font-extrabold text-slate-900">${{ number_format($tour->effective_price, 0) }}</span>
                                <span class="text-xs text-slate-500">{{ __('app.per_person') }}</span>
                            </div>
                            <a href="{{ route('tours.show', ['tour' => $tour->slug, 'travelers' => $travelers, 'travel_date' => $travelDate]) }}" class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition">
                                {{ __('app.explore_details') }}
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $tours->links() }}
        </div>
    @endif
</div>
@endsection
