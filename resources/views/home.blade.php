@extends('layouts.app')

@section('title', __('app.home'))

@section('content')
    {{-- Hero Section --}}
    <section class="relative bg-gradient-to-br from-slate-900 via-teal-900 to-emerald-900 text-white overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-20 relative z-10">
            <div class="max-w-3xl">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-teal-500/20 text-teal-200 border border-teal-400/30 mb-4">
                    ✨ {{ __('app.hero_badge') }}
                </span>
                <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight leading-tight mb-4">
                    {{ __('app.hero_title') }}
                </h1>
                <p class="text-slate-200 text-base sm:text-lg leading-relaxed mb-8">
                    {{ __('app.hero_subtitle') }}
                </p>
            </div>

            {{-- Search Tabs Card --}}
            <div class="bg-white text-slate-800 rounded-2xl shadow-2xl p-4 sm:p-6 max-w-5xl">
                <div class="flex gap-2 border-b border-slate-200 pb-3 mb-4">
                    <button type="button" id="tab-hotels-btn" onclick="switchSearchTab('hotels')" class="px-4 py-2 rounded-xl text-sm font-bold bg-teal-600 text-white cursor-pointer">
                        🏨 {{ __('app.search_hotels_tab') }}
                    </button>
                    <button type="button" id="tab-tours-btn" onclick="switchSearchTab('tours')" class="px-4 py-2 rounded-xl text-sm font-bold bg-slate-100 text-slate-700 hover:bg-slate-200 cursor-pointer">
                        🧭 {{ __('app.search_tours_tab') }}
                    </button>
                </div>

                {{-- Hotels Search Form --}}
                <form id="form-search-hotels" action="{{ route('hotels.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
                    <div class="lg:col-span-2">
                        <label class="block text-xs font-bold text-slate-600 mb-1">{{ __('app.hotels') }}</label>
                        <input type="text" name="q" placeholder="{{ __('app.destination_placeholder') }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-teal-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">{{ __('app.check_in') }}</label>
                        <input type="date" name="check_in" value="{{ now()->addDays(3)->toDateString() }}" min="{{ now()->toDateString() }}" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm focus:border-teal-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">{{ __('app.check_out') }}</label>
                        <input type="date" name="check_out" value="{{ now()->addDays(6)->toDateString() }}" min="{{ now()->addDay()->toDateString() }}" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm focus:border-teal-500 focus:outline-none">
                    </div>
                    <div class="flex gap-2">
                        <div class="w-24">
                            <label class="block text-xs font-bold text-slate-600 mb-1">{{ __('app.guests') }}</label>
                            <input type="number" name="guests" value="2" min="1" max="20" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm focus:border-teal-500 focus:outline-none">
                        </div>
                        <button type="submit" class="flex-1 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-bold text-sm px-4 py-2.5 transition cursor-pointer">
                            {{ __('app.search_now') }}
                        </button>
                    </div>
                </form>

                {{-- Tours Search Form --}}
                <form id="form-search-tours" action="{{ route('tours.index') }}" method="GET" class="hidden grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
                    <div class="lg:col-span-2">
                        <label class="block text-xs font-bold text-slate-600 mb-1">{{ __('app.tours') }}</label>
                        <input type="text" name="q" placeholder="{{ __('app.destination_placeholder') }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-teal-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">{{ __('app.travel_date') }}</label>
                        <input type="date" name="travel_date" value="{{ now()->addDays(7)->toDateString() }}" min="{{ now()->toDateString() }}" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm focus:border-teal-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">{{ __('app.travelers') }}</label>
                        <input type="number" name="travelers" value="2" min="1" max="30" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm focus:border-teal-500 focus:outline-none">
                    </div>
                    <button type="submit" class="rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-bold text-sm px-4 py-2.5 transition cursor-pointer">
                        {{ __('app.search_now') }}
                    </button>
                </form>
            </div>
        </div>
    </section>

    {{-- Featured Hotels --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-14">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-extrabold text-slate-900">{{ __('app.featured_hotels') }}</h2>
            <a href="{{ route('hotels.index') }}" class="text-sm font-bold text-teal-600 hover:text-teal-700">{{ __('app.view_all_hotels') }} &rarr;</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($featuredHotels as $hotel)
                <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition flex flex-col">
                    <div class="relative h-52 bg-slate-200">
                        <img src="{{ $hotel->cover_image }}" alt="{{ $hotel->localized('name') }}" class="w-full h-full object-cover">
                        <span class="absolute top-3 start-3 px-2.5 py-1 rounded-lg bg-slate-900/80 text-white text-xs font-bold">
                            ★ {{ $hotel->star_rating }} {{ __('app.stars') }}
                        </span>
                    </div>
                    <div class="p-5 flex-1 flex flex-col">
                        <div class="text-xs font-bold text-teal-600 mb-1">{{ $hotel->localized('city') }}, {{ $hotel->localized('country') }}</div>
                        <h3 class="text-lg font-extrabold text-slate-900 mb-2">{{ $hotel->localized('name') }}</h3>
                        <p class="text-sm text-slate-600 line-clamp-2 mb-4 flex-1">{{ $hotel->localized('description') }}</p>
                        <div class="flex items-center justify-between pt-3 border-t border-slate-100">
                            <div>
                                <span class="text-xs text-slate-500 block">{{ __('app.starting_from') }}</span>
                                <span class="text-lg font-extrabold text-slate-900">${{ number_format($hotel->minNightlyPrice(), 0) }}</span>
                                <span class="text-xs text-slate-500">{{ __('app.per_night') }}</span>
                            </div>
                            <a href="{{ route('hotels.show', $hotel) }}" class="px-4 py-2 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold transition">
                                {{ __('app.explore_details') }}
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Featured Tours --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-14">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-extrabold text-slate-900">{{ __('app.featured_tours') }}</h2>
            <a href="{{ route('tours.index') }}" class="text-sm font-bold text-teal-600 hover:text-teal-700">{{ __('app.view_all_tours') }} &rarr;</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($featuredTours as $tour)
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
                        <h3 class="text-lg font-extrabold text-slate-900 mb-2">{{ $tour->localized('title') }}</h3>
                        <p class="text-sm text-slate-600 line-clamp-2 mb-4 flex-1">{{ $tour->localized('description') }}</p>
                        <div class="flex items-center justify-between pt-3 border-t border-slate-100">
                            <div>
                                @if($tour->discount_percent > 0)
                                    <span class="text-xs text-slate-400 line-through block">${{ number_format($tour->price_per_person, 0) }}</span>
                                @endif
                                <span class="text-lg font-extrabold text-slate-900">${{ number_format($tour->effective_price, 0) }}</span>
                                <span class="text-xs text-slate-500">{{ __('app.per_person') }}</span>
                            </div>
                            <a href="{{ route('tours.show', $tour) }}" class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition">
                                {{ __('app.explore_details') }}
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Why Choose Us --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16">
        <div class="bg-white rounded-3xl border border-slate-200 p-8 sm:p-10">
            <h2 class="text-2xl font-extrabold text-slate-900 text-center mb-8">{{ __('app.why_choose_us') }}</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="p-5 rounded-2xl bg-slate-50">
                    <div class="text-2xl mb-2">⚡</div>
                    <h3 class="font-extrabold text-slate-900 mb-1">{{ __('app.feature_1_title') }}</h3>
                    <p class="text-sm text-slate-600">{{ __('app.feature_1_desc') }}</p>
                </div>
                <div class="p-5 rounded-2xl bg-slate-50">
                    <div class="text-2xl mb-2">🛡️</div>
                    <h3 class="font-extrabold text-slate-900 mb-1">{{ __('app.feature_2_title') }}</h3>
                    <p class="text-sm text-slate-600">{{ __('app.feature_2_desc') }}</p>
                </div>
                <div class="p-5 rounded-2xl bg-slate-50">
                    <div class="text-2xl mb-2">💳</div>
                    <h3 class="font-extrabold text-slate-900 mb-1">{{ __('app.feature_3_title') }}</h3>
                    <p class="text-sm text-slate-600">{{ __('app.feature_3_desc') }}</p>
                </div>
            </div>
        </div>
    </section>

    <script>
        function switchSearchTab(tab) {
            const hotelsForm = document.getElementById('form-search-hotels');
            const toursForm = document.getElementById('form-search-tours');
            const hotelsBtn = document.getElementById('tab-hotels-btn');
            const toursBtn = document.getElementById('tab-tours-btn');

            if (tab === 'hotels') {
                hotelsForm.classList.remove('hidden');
                hotelsForm.classList.add('grid');
                toursForm.classList.add('hidden');
                toursForm.classList.remove('grid');
                hotelsBtn.className = 'px-4 py-2 rounded-xl text-sm font-bold bg-teal-600 text-white cursor-pointer';
                toursBtn.className = 'px-4 py-2 rounded-xl text-sm font-bold bg-slate-100 text-slate-700 hover:bg-slate-200 cursor-pointer';
            } else {
                toursForm.classList.remove('hidden');
                toursForm.classList.add('grid');
                hotelsForm.classList.add('hidden');
                hotelsForm.classList.remove('grid');
                toursBtn.className = 'px-4 py-2 rounded-xl text-sm font-bold bg-teal-600 text-white cursor-pointer';
                hotelsBtn.className = 'px-4 py-2 rounded-xl text-sm font-bold bg-slate-100 text-slate-700 hover:bg-slate-200 cursor-pointer';
            }
        }
    </script>
@endsection
