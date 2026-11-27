@extends('layouts.admin')

@section('title', __('app.manage_payments'))

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
    <div class="bg-white rounded-2xl border border-slate-200 p-4">
        <div class="text-xs font-bold text-slate-500">{{ __('app.payment_statuses.paid') }}</div>
        <div class="text-2xl font-extrabold text-emerald-600">${{ number_format($summary['paid'], 2) }}</div>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 p-4">
        <div class="text-xs font-bold text-slate-500">{{ __('app.payment_statuses.pending') }}</div>
        <div class="text-2xl font-extrabold text-amber-600">${{ number_format($summary['pending'], 2) }}</div>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 p-4">
        <div class="text-xs font-bold text-slate-500">{{ __('app.payment_statuses.refunded') }}</div>
        <div class="text-2xl font-extrabold text-purple-600">${{ number_format($summary['refunded'], 2) }}</div>
    </div>
</div>

<div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-start">
            <thead class="bg-slate-50 text-xs text-slate-500 uppercase">
                <tr>
                    <th class="px-4 py-3 text-start">TXN</th>
                    <th class="px-4 py-3 text-start">{{ __('app.booking_reference') }}</th>
                    <th class="px-4 py-3 text-start">{{ __('app.customer') }}</th>
                    <th class="px-4 py-3 text-start">{{ __('app.payment_method') }}</th>
                    <th class="px-4 py-3 text-start">{{ __('app.total_amount') }}</th>
                    <th class="px-4 py-3 text-start">{{ __('app.status') }}</th>
                    <th class="px-4 py-3 text-end">{{ __('app.actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($payments as $payment)
                    <tr>
                        <td class="px-4 py-3 font-mono text-xs font-bold">{{ $payment->transaction_reference }}</td>
                        <td class="px-4 py-3 font-mono text-xs">{{ $payment->booking?->booking_reference }}</td>
                        <td class="px-4 py-3 text-xs">{{ $payment->user?->name }}</td>
                        <td class="px-4 py-3 text-xs">{{ __('app.payment_methods.'.$payment->payment_method) }}</td>
                        <td class="px-4 py-3 font-bold">${{ number_format($payment->amount, 2) }}</td>
                        <td class="px-4 py-3 text-xs font-bold">{{ __('app.payment_statuses.'.$payment->status) }}</td>
                        <td class="px-4 py-3 text-end">
                            <form method="POST" action="{{ route('admin.payments.status', $payment) }}" class="inline-flex gap-1.5 items-center">
                                @csrf @method('PATCH')
                                <select name="status" class="rounded-lg border border-slate-300 px-2 py-1 text-xs">
                                    @foreach(__('app.payment_statuses') as $k => $v)
                                        <option value="{{ $k }}" @selected($payment->status === $k)>{{ $v }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="px-2.5 py-1 rounded-lg bg-slate-900 text-white text-xs font-bold cursor-pointer">{{ __('app.save') }}</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="p-4">{{ $payments->links() }}</div>
</div>
@endsection
