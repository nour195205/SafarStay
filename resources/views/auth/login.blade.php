@extends('layouts.app')

@section('title', __('app.login'))

@section('content')
<div class="max-w-md mx-auto px-4 py-12">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
        <h1 class="text-2xl font-extrabold text-slate-900 mb-6">{{ __('app.login') }}</h1>

        <form method="POST" action="{{ route('login.attempt') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('app.email') }}</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-teal-500 focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('app.password') }}</label>
                <input type="password" name="password" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-teal-500 focus:outline-none">
            </div>

            <label class="flex items-center gap-2 text-sm text-slate-600">
                <input type="checkbox" name="remember" class="rounded border-slate-300 text-teal-600">
                {{ __('app.remember_me') }}
            </label>

            <button type="submit" class="w-full rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-bold py-2.5 text-sm transition cursor-pointer">
                {{ __('app.sign_in') }}
            </button>
        </form>

        <div class="mt-6 pt-5 border-t border-slate-100 text-center text-sm text-slate-600">
            {{ __('app.no_account_yet') }}
            <a href="{{ route('register') }}" class="text-teal-600 font-bold hover:underline">{{ __('app.create_account') }}</a>
        </div>
    </div>

    {{-- Demo Credentials Box --}}
    <div class="mt-6 bg-slate-900 text-slate-200 rounded-2xl p-5 text-xs space-y-2">
        <div class="font-bold text-teal-400">{{ __('app.demo_accounts') }}</div>
        <div><span class="font-bold">{{ __('app.admin_demo') }}:</span> <code>admin@safarstay.com</code> / <code>Admin@12345</code></div>
        <div><span class="font-bold">{{ __('app.customer_demo') }}:</span> <code>sara@example.com</code> / <code>Customer@12345</code></div>
    </div>
</div>
@endsection
