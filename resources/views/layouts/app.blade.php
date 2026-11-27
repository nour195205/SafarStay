@php
    $locale = app()->getLocale();
    $isRtl = $locale === 'ar';
@endphp
<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', __('app.brand')) — {{ __('app.tagline') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-slate-50 text-slate-800 antialiased">
    {{-- Header --}}
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-slate-200 no-print">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 gap-4">
                {{-- Brand --}}
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0">
                    <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-teal-600 to-emerald-500 text-white flex items-center justify-center font-extrabold text-lg shadow-sm">S</span>
                    <div>
                        <div class="font-extrabold text-lg leading-tight text-slate-900">{{ __('app.brand') }}</div>
                        <div class="text-[11px] text-slate-500 hidden sm:block">{{ __('app.tagline') }}</div>
                    </div>
                </a>

                {{-- Desktop Navigation --}}
                <nav class="hidden md:flex items-center gap-1">
                    <a href="{{ route('home') }}" class="px-3.5 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('home') ? 'bg-teal-50 text-teal-700' : 'text-slate-600 hover:bg-slate-100' }}">
                        {{ __('app.home') }}
                    </a>
                    <a href="{{ route('hotels.index') }}" class="px-3.5 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('hotels.*') ? 'bg-teal-50 text-teal-700' : 'text-slate-600 hover:bg-slate-100' }}">
                        {{ __('app.hotels') }}
                    </a>
                    <a href="{{ route('tours.index') }}" class="px-3.5 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('tours.*') ? 'bg-teal-50 text-teal-700' : 'text-slate-600 hover:bg-slate-100' }}">
                        {{ __('app.tours') }}
                    </a>
                    @auth
                        <a href="{{ route('bookings.index') }}" class="px-3.5 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('bookings.*') ? 'bg-teal-50 text-teal-700' : 'text-slate-600 hover:bg-slate-100' }}">
                            {{ __('app.my_bookings') }}
                        </a>
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="px-3.5 py-2 rounded-lg text-sm font-semibold bg-amber-50 text-amber-700 hover:bg-amber-100">
                                {{ __('app.admin_panel') }}
                            </a>
                        @endif
                    @endauth
                </nav>

                {{-- Right Controls --}}
                <div class="flex items-center gap-2">
                    {{-- Language Toggle --}}
                    @if($locale === 'ar')
                        <a href="{{ route('locale.switch', 'en') }}" class="px-2.5 py-1.5 rounded-lg border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-100 transition">
                            EN
                        </a>
                    @else
                        <a href="{{ route('locale.switch', 'ar') }}" class="px-2.5 py-1.5 rounded-lg border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-100 transition">
                            عربي
                        </a>
                    @endif

                    @guest
                        <a href="{{ route('login') }}" class="hidden sm:inline-flex px-3.5 py-2 rounded-lg text-sm font-semibold text-slate-700 hover:bg-slate-100">
                            {{ __('app.login') }}
                        </a>
                        <a href="{{ route('register') }}" class="inline-flex px-4 py-2 rounded-lg text-sm font-semibold bg-teal-600 text-white hover:bg-teal-700 shadow-sm">
                            {{ __('app.register') }}
                        </a>
                    @else
                        <div class="hidden sm:flex items-center gap-2">
                            <a href="{{ route('profile.edit') }}" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-xs font-semibold text-slate-700">
                                {{ auth()->user()->name }}
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-rose-600 hover:bg-rose-50 cursor-pointer">
                                    {{ __('app.logout') }}
                                </button>
                            </form>
                        </div>
                    @endguest

                    {{-- Mobile Menu Toggle --}}
                    <button type="button" onclick="document.getElementById('mobile-nav').classList.toggle('hidden')" class="md:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100" aria-label="Menu">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>
            </div>

            {{-- Mobile Nav --}}
            <div id="mobile-nav" class="hidden md:hidden pb-4 pt-2 border-t border-slate-100 space-y-1">
                <a href="{{ route('home') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('home') ? 'bg-teal-50 text-teal-700' : 'text-slate-700' }}">{{ __('app.home') }}</a>
                <a href="{{ route('hotels.index') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('hotels.*') ? 'bg-teal-50 text-teal-700' : 'text-slate-700' }}">{{ __('app.hotels') }}</a>
                <a href="{{ route('tours.index') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('tours.*') ? 'bg-teal-50 text-teal-700' : 'text-slate-700' }}">{{ __('app.tours') }}</a>
                @auth
                    <a href="{{ route('bookings.index') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-slate-700">{{ __('app.my_bookings') }}</a>
                    <a href="{{ route('profile.edit') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-slate-700">{{ __('app.profile') }}</a>
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-amber-700 bg-amber-50">{{ __('app.admin_panel') }}</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="pt-1">
                        @csrf
                        <button type="submit" class="w-full text-start px-3 py-2 rounded-lg text-sm font-semibold text-rose-600 hover:bg-rose-50">{{ __('app.logout') }}</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-slate-700">{{ __('app.login') }}</a>
                    <a href="{{ route('register') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-teal-700">{{ __('app.register') }}</a>
                @endauth
            </div>
        </div>
    </header>

    {{-- Alerts --}}
    <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 no-print">
        @if(session('success'))
            <div class="mt-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm font-medium flex items-center justify-between">
                <span>{{ session('success') }}</span>
                <button onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900 font-bold px-2">&times;</button>
            </div>
        @endif

        @if($errors->any())
            <div class="mt-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    {{-- Main --}}
    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-slate-900 text-slate-300 mt-16 no-print">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 grid grid-cols-1 md:grid-cols-3 gap-8">
            <div>
                <div class="flex items-center gap-2 text-white font-extrabold text-lg mb-2">
                    <span class="w-8 h-8 rounded-lg bg-teal-500 text-white flex items-center justify-center">S</span>
                    {{ __('app.brand') }}
                </div>
                <p class="text-sm text-slate-400 leading-relaxed">{{ __('app.hero_subtitle') }}</p>
            </div>
            <div>
                <h3 class="text-white font-bold text-sm mb-3">{{ __('app.home') }}</h3>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('hotels.index') }}" class="hover:text-teal-400">{{ __('app.hotels') }}</a></li>
                    <li><a href="{{ route('tours.index') }}" class="hover:text-teal-400">{{ __('app.tours') }}</a></li>
                    @auth
                        <li><a href="{{ route('bookings.index') }}" class="hover:text-teal-400">{{ __('app.my_bookings') }}</a></li>
                    @endauth
                </ul>
            </div>
            <div>
                <h3 class="text-white font-bold text-sm mb-3">{{ __('app.language') }}</h3>
                <div class="flex gap-2">
                    <a href="{{ route('locale.switch', 'ar') }}" class="px-3 py-1.5 rounded-lg text-xs font-bold {{ $locale === 'ar' ? 'bg-teal-600 text-white' : 'bg-slate-800 text-slate-300 hover:bg-slate-700' }}">{{ __('app.arabic') }}</a>
                    <a href="{{ route('locale.switch', 'en') }}" class="px-3 py-1.5 rounded-lg text-xs font-bold {{ $locale === 'en' ? 'bg-teal-600 text-white' : 'bg-slate-800 text-slate-300 hover:bg-slate-700' }}">{{ __('app.english') }}</a>
                </div>
            </div>
        </div>
        <div class="border-t border-slate-800 py-4 text-center text-xs text-slate-500">
            &copy; {{ date('Y') }} {{ __('app.brand') }} — Laravel 12 &amp; MySQL
        </div>
    </footer>
</body>
</html>
