@extends('layouts.app')

@section('title', __('app.register'))

@section('content')
<div class="max-w-lg mx-auto px-4 py-12">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
        <h1 class="text-2xl font-extrabold text-slate-900 mb-6">{{ __('app.create_account') }}</h1>

        <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('app.full_name') }}</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-teal-500 focus:outline-none">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('app.email') }}</label>
                    <input type="email" name="email" value="{{ old('email') }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-teal-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('app.phone') }}</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-teal-500 focus:outline-none">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('app.country') }}</label>
                <input type="text" name="country" value="{{ old('country') }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-teal-500 focus:outline-none">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('app.password') }}</label>
                    <input type="password" name="password" required minlength="8" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-teal-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('app.confirm_password') }}</label>
                    <input type="password" name="password_confirmation" required minlength="8" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-teal-500 focus:outline-none">
                </div>
            </div>

            <button type="submit" class="w-full rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-bold py-2.5 text-sm transition cursor-pointer">
                {{ __('app.register') }}
            </button>
        </form>

        <div class="mt-6 pt-5 border-t border-slate-100 text-center text-sm text-slate-600">
            {{ __('app.already_have_account') }}
            <a href="{{ route('login') }}" class="text-teal-600 font-bold hover:underline">{{ __('app.login') }}</a>
        </div>
    </div>
</div>
@endsection
