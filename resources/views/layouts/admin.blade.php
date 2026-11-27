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
    <title>@yield('title', __('app.admin_panel')) — {{ __('app.brand') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-800 antialiased">
    <div class="min-h-screen flex flex-col lg:flex-row">
        {{-- Mobile Top Bar --}}
        <div class="lg:hidden bg-slate-900 text-white px-4 py-3 flex items-center justify-between">
            <a href="{{ route('admin.dashboard') }}" class="font-extrabold text-base flex items-center gap-2">
                <span class="w-7 h-7 rounded-lg bg-teal-500 flex items-center justify-center text-sm">S</span>
                {{ __('app.admin_panel') }}
            </a>
            <button onclick="document.getElementById('admin-sidebar').classList.toggle('hidden')" class="p-2 rounded-lg bg-slate-800">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
        </div>

        {{-- Sidebar --}}
        <aside id="admin-sidebar" class="hidden lg:flex lg:flex-col w-full lg:w-64 bg-slate-900 text-slate-200 shrink-0">
            <div class="p-5 border-b border-slate-800 hidden lg:flex items-center gap-2.5">
                <span class="w-9 h-9 rounded-xl bg-teal-500 text-white flex items-center justify-center font-extrabold">S</span>
                <div>
                    <div class="font-extrabold text-white leading-tight">{{ __('app.brand') }}</div>
                    <div class="text-xs text-slate-400">{{ __('app.admin_panel') }}</div>
                </div>
            </div>

            <nav class="p-3 space-y-1 flex-1 text-sm font-semibold">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.dashboard') ? 'bg-teal-600 text-white' : 'hover:bg-slate-800 text-slate-300' }}">
                    <span>📊</span> {{ __('app.dashboard') }}
                </a>
                <a href="{{ route('admin.hotels.index') }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.hotels.*') ? 'bg-teal-600 text-white' : 'hover:bg-slate-800 text-slate-300' }}">
                    <span>🏨</span> {{ __('app.manage_hotels') }}
                </a>
                <a href="{{ route('admin.rooms.index') }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.rooms.*') ? 'bg-teal-600 text-white' : 'hover:bg-slate-800 text-slate-300' }}">
                    <span>🛏️</span> {{ __('app.manage_rooms') }}
                </a>
                <a href="{{ route('admin.tours.index') }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.tours.*') ? 'bg-teal-600 text-white' : 'hover:bg-slate-800 text-slate-300' }}">
                    <span>🧭</span> {{ __('app.manage_tours') }}
                </a>
                <a href="{{ route('admin.bookings.index') }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.bookings.*') ? 'bg-teal-600 text-white' : 'hover:bg-slate-800 text-slate-300' }}">
                    <span>📅</span> {{ __('app.manage_bookings') }}
                </a>
                <a href="{{ route('admin.payments.index') }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.payments.*') ? 'bg-teal-600 text-white' : 'hover:bg-slate-800 text-slate-300' }}">
                    <span>💳</span> {{ __('app.manage_payments') }}
                </a>
                <a href="{{ route('admin.pricing.index') }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.pricing.*') ? 'bg-teal-600 text-white' : 'hover:bg-slate-800 text-slate-300' }}">
                    <span>🏷️</span> {{ __('app.manage_pricing') }}
                </a>
                <a href="{{ route('admin.customers.index') }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.customers.*') ? 'bg-teal-600 text-white' : 'hover:bg-slate-800 text-slate-300' }}">
                    <span>👥</span> {{ __('app.manage_customers') }}
                </a>
            </nav>

            <div class="p-3 border-t border-slate-800 space-y-2 text-xs font-semibold">
                <div class="flex gap-2">
                    <a href="{{ route('locale.switch', 'ar') }}" class="flex-1 text-center py-1.5 rounded-lg {{ $locale === 'ar' ? 'bg-teal-600 text-white' : 'bg-slate-800 text-slate-300' }}">عربي</a>
                    <a href="{{ route('locale.switch', 'en') }}" class="flex-1 text-center py-1.5 rounded-lg {{ $locale === 'en' ? 'bg-teal-600 text-white' : 'bg-slate-800 text-slate-300' }}">EN</a>
                </div>
                <a href="{{ route('home') }}" class="block text-center py-2 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-200">{{ __('app.back_to_site') }}</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full py-2 rounded-lg bg-rose-600/20 hover:bg-rose-600/30 text-rose-300 cursor-pointer">{{ __('app.logout') }}</button>
                </form>
            </div>
        </aside>

        {{-- Main Content --}}
        <div class="flex-1 flex flex-col min-w-0">
            <header class="bg-white border-b border-slate-200 px-6 py-4 flex items-center justify-between">
                <h1 class="text-xl font-extrabold text-slate-900">@yield('title', __('app.dashboard'))</h1>
                <div class="text-xs font-semibold text-slate-500">
                    {{ auth()->user()->name }} ({{ auth()->user()->email }})
                </div>
            </header>

            <main class="p-4 sm:p-6 flex-1 space-y-6">
                @if(session('success'))
                    <div class="rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm font-medium">
                        {{ session('success') }}
                    </div>
                @endif
                @if($errors->any())
                    <div class="rounded-xl bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 text-sm">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
