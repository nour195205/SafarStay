@extends('layouts.admin')

@section('title', __('app.manage_rooms'))

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <form method="GET" action="{{ route('admin.rooms.index') }}" class="flex gap-2">
        <select name="hotel_id" onchange="this.form.submit()" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs font-semibold">
            <option value="">{{ __('app.hotels') }} ({{ __('app.all_cities') }})</option>
            @foreach($hotels as $h)
                <option value="{{ $h->id }}" @selected((string)$hotelId === (string)$h->id)>{{ $h->localized('name') }}</option>
            @endforeach
        </select>
    </form>
    <a href="{{ route('admin.rooms.create') }}" class="px-4 py-2.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold">+ {{ __('app.add_room') }}</a>
</div>

<div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-start">
            <thead class="bg-slate-50 text-xs text-slate-500 uppercase">
                <tr>
                    <th class="px-4 py-3 text-start">{{ __('app.rooms') }}</th>
                    <th class="px-4 py-3 text-start">{{ __('app.hotels') }}</th>
                    <th class="px-4 py-3 text-start">{{ __('app.per_night') }}</th>
                    <th class="px-4 py-3 text-start">Units / Guests</th>
                    <th class="px-4 py-3 text-start">{{ __('app.status') }}</th>
                    <th class="px-4 py-3 text-end">{{ __('app.actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($rooms as $room)
                    <tr>
                        <td class="px-4 py-3 font-bold">{{ $room->localized('name') }}</td>
                        <td class="px-4 py-3 text-xs">{{ $room->hotel?->localized('name') }}</td>
                        <td class="px-4 py-3 font-bold">
                            ${{ number_format($room->effective_price, 2) }}
                            @if($room->discount_percent > 0)
                                <span class="text-xs text-rose-600">(-{{ $room->discount_percent }}%)</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-xs">{{ $room->total_units }} units · max {{ $room->max_guests }}</td>
                        <td class="px-4 py-3 text-xs">
                            <span class="px-2 py-1 rounded-md font-bold {{ $room->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-600' }}">
                                {{ $room->is_active ? __('app.active') : __('app.inactive') }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-end space-x-2">
                            <a href="{{ route('admin.rooms.edit', $room) }}" class="inline-block px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-xs font-bold">{{ __('app.edit') }}</a>
                            <form method="POST" action="{{ route('admin.rooms.destroy', $room) }}" class="inline" onsubmit="return confirm('{{ __('app.confirm_delete') }}')">
                                @csrf @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold cursor-pointer">{{ __('app.delete') }}</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="p-4">{{ $rooms->links() }}</div>
</div>
@endsection
