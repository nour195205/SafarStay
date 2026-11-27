@extends('layouts.admin')

@section('title', __('app.manage_customers'))

@section('content')
<form method="GET" action="{{ route('admin.customers.index') }}" class="bg-white rounded-2xl border border-slate-200 p-4 flex gap-3 items-center">
    <input type="text" name="q" value="{{ $search }}" placeholder="{{ __('app.full_name') }} / {{ __('app.email') }}" class="rounded-xl border border-slate-300 px-3 py-2 text-xs w-64">
    <button type="submit" class="px-4 py-2 rounded-xl bg-teal-600 text-white text-xs font-bold cursor-pointer">{{ __('app.filter') }}</button>
</form>

<div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-start">
            <thead class="bg-slate-50 text-xs text-slate-500 uppercase">
                <tr>
                    <th class="px-4 py-3 text-start">{{ __('app.full_name') }}</th>
                    <th class="px-4 py-3 text-start">{{ __('app.email') }}</th>
                    <th class="px-4 py-3 text-start">{{ __('app.phone') }}</th>
                    <th class="px-4 py-3 text-start">{{ __('app.total_bookings') }}</th>
                    <th class="px-4 py-3 text-start">{{ __('app.total_revenue') }}</th>
                    <th class="px-4 py-3 text-start">{{ __('app.status') }}</th>
                    <th class="px-4 py-3 text-end">{{ __('app.actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($customers as $customer)
                    <tr>
                        <td class="px-4 py-3 font-bold">{{ $customer->name }}</td>
                        <td class="px-4 py-3 text-xs">{{ $customer->email }}</td>
                        <td class="px-4 py-3 text-xs">{{ $customer->phone ?: '-' }}</td>
                        <td class="px-4 py-3 text-xs font-bold">{{ $customer->bookings_count }}</td>
                        <td class="px-4 py-3 text-xs font-bold">${{ number_format((float) $customer->total_paid, 2) }}</td>
                        <td class="px-4 py-3 text-xs">
                            <span class="px-2 py-1 rounded-md font-bold {{ $customer->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                {{ $customer->is_active ? __('app.active') : __('app.inactive') }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-end">
                            <form method="POST" action="{{ route('admin.customers.toggle', $customer) }}">
                                @csrf @method('PATCH')
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-xs font-bold cursor-pointer">
                                    {{ __('app.toggle_status') }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="p-4">{{ $customers->links() }}</div>
</div>
@endsection
