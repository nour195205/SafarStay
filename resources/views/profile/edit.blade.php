@extends('layouts.app')

@section('title', __('app.profile'))

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 grid grid-cols-1 md:grid-cols-2 gap-6">
    <div class="bg-white rounded-2xl border border-slate-200 p-6">
        <h2 class="text-lg font-extrabold text-slate-900 mb-4">{{ __('app.profile') }}</h2>
        <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('app.full_name') }}</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('app.email') }}</label>
                <input type="email" value="{{ $user->email }}" disabled class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-sm text-slate-500">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('app.phone') }}</label>
                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('app.country') }}</label>
                <input type="text" name="country" value="{{ old('country', $user->country) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('app.language') }}</label>
                <select name="preferred_locale" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                    <option value="ar" @selected($user->preferred_locale === 'ar')>{{ __('app.arabic') }}</option>
                    <option value="en" @selected($user->preferred_locale === 'en')>{{ __('app.english') }}</option>
                </select>
            </div>
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-sm font-bold cursor-pointer">{{ __('app.save') }}</button>
        </form>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-6">
        <h2 class="text-lg font-extrabold text-slate-900 mb-4">{{ __('app.password') }}</h2>
        <form method="POST" action="{{ route('profile.password') }}" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('app.current_password') }}</label>
                <input type="password" name="current_password" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('app.new_password') }}</label>
                <input type="password" name="password" required minlength="8" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('app.confirm_password') }}</label>
                <input type="password" name="password_confirmation" required minlength="8" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-bold cursor-pointer">{{ __('app.save') }}</button>
        </form>
    </div>
</div>
@endsection
