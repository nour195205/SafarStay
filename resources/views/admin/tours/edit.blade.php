@extends('layouts.admin')

@section('title', __('app.edit_tour'))

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-6">
    <form method="POST" action="{{ route('admin.tours.update', $tour) }}" enctype="multipart/form-data" class="space-y-6">
        @csrf @method('PUT')
        @include('admin.tours._form', ['tour' => $tour])
        <button type="submit" class="px-6 py-2.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-sm font-bold cursor-pointer">{{ __('app.save') }}</button>
    </form>

    {{-- Tour Schedules --}}
    <div class="border-t border-slate-100 pt-6 space-y-4">
        <h3 class="text-base font-extrabold text-slate-900">{{ __('app.upcoming_departures') }}</h3>
        <form method="POST" action="{{ route('admin.tours.schedules.store', $tour) }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">{{ __('app.travel_date') }}</label>
                <input type="date" name="departure_date" min="{{ now()->toDateString() }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Total Seats</label>
                <input type="number" name="total_seats" value="{{ $tour->max_travelers }}" min="1" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Price Override (Optional $)</label>
                <input type="number" step="0.01" name="price_override" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <button type="submit" class="rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold py-2.5 px-4 cursor-pointer">
                + {{ __('app.add_schedule') }}
            </button>
        </form>

        <div class="divide-y divide-slate-100 border border-slate-200 rounded-xl overflow-hidden">
            @foreach($tour->schedules as $schedule)
                <div class="px-4 py-2.5 flex items-center justify-between text-xs bg-white">
                    <div>
                        <strong>{{ $schedule->departure_date->format('Y-m-d') }}</strong>
                        · Seats: {{ $schedule->remaining_seats }}/{{ $schedule->total_seats }}
                        · Price: ${{ number_format($schedule->effective_price, 2) }}
                    </div>
                    <form method="POST" action="{{ route('admin.tours.schedules.destroy', $schedule) }}">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-rose-600 font-bold hover:underline cursor-pointer">{{ __('app.delete') }}</button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
