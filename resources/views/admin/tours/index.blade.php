@extends('layouts.admin')

@section('title', __('app.manage_tours'))

@section('content')
<div class="flex justify-end">
    <a href="{{ route('admin.tours.create') }}" class="px-4 py-2.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold">+ {{ __('app.add_tour') }}</a>
</div>

<div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-start">
            <thead class="bg-slate-50 text-xs text-slate-500 uppercase">
                <tr>
                    <th class="px-4 py-3 text-start">{{ __('app.tours') }}</th>
                    <th class="px-4 py-3 text-start">{{ __('app.per_person') }}</th>
                    <th class="px-4 py-3 text-start">{{ __('app.days') }}</th>
                    <th class="px-4 py-3 text-start">Schedules</th>
                    <th class="px-4 py-3 text-start">{{ __('app.status') }}</th>
                    <th class="px-4 py-3 text-end">{{ __('app.actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($tours as $tour)
                    <tr>
                        <td class="px-4 py-3 flex items-center gap-3">
                            <img src="{{ $tour->cover_image }}" alt="" class="w-12 h-10 rounded-lg object-cover bg-slate-200">
                            <div>
                                <div class="font-bold text-slate-900">{{ $tour->localized('title') }}</div>
                                <div class="text-xs text-slate-500">{{ $tour->localized('destination') }}, {{ $tour->localized('country') }}</div>
                            </div>
                        </td>
                        <td class="px-4 py-3 font-bold">
                            ${{ number_format($tour->effective_price, 2) }}
                            @if($tour->discount_percent > 0)
                                <span class="text-xs text-rose-600">(-{{ $tour->discount_percent }}%)</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-xs">{{ $tour->duration_days }}</td>
                        <td class="px-4 py-3 text-xs font-bold">{{ $tour->upcoming_schedules_count }}</td>
                        <td class="px-4 py-3 text-xs">
                            <span class="px-2 py-1 rounded-md font-bold {{ $tour->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-600' }}">
                                {{ $tour->is_active ? __('app.active') : __('app.inactive') }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-end space-x-2">
                            <a href="{{ route('admin.tours.edit', $tour) }}" class="inline-block px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-xs font-bold">{{ __('app.edit') }}</a>
                            <form method="POST" action="{{ route('admin.tours.destroy', $tour) }}" class="inline" onsubmit="return confirm('{{ __('app.confirm_delete') }}')">
                                @csrf @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold cursor-pointer">{{ __('app.delete') }}</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="p-4">{{ $tours->links() }}</div>
</div>
@endsection
