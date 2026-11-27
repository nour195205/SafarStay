@extends('layouts.app')

@section('title', __('app.proceed_to_payment'))

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 py-10 grid grid-cols-1 lg:grid-cols-12 gap-6">
    {{-- Payment Form --}}
    <div class="lg:col-span-7 bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-sm">
        <h1 class="text-2xl font-extrabold text-slate-900 mb-6">{{ __('app.proceed_to_payment') }}</h1>

        <form method="POST" action="{{ route('payments.process', $booking) }}" class="space-y-5">
            @csrf

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-2">{{ __('app.payment_method') }}</label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    @foreach(__('app.payment_methods') as $method => $label)
                        <label class="flex items-center gap-2.5 p-3 rounded-xl border border-slate-200 cursor-pointer hover:border-teal-500">
                            <input type="radio" name="payment_method" value="{{ $method }}" @checked(old('payment_method', 'card') === $method) onchange="toggleCardFields(this.value)" class="text-teal-600">
                            <span class="text-sm font-semibold text-slate-800">{{ $label }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div id="card-fields" class="space-y-3 p-4 rounded-2xl bg-slate-50 border border-slate-200">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('app.card_holder') }}</label>
                    <input type="text" name="card_holder" value="{{ old('card_holder', auth()->user()->name) }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('app.card_number') }}</label>
                    <input type="text" name="card_number" value="{{ old('card_number', '4532 1100 2200 4242') }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white" dir="ltr">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('app.card_expiry') }}</label>
                        <input type="text" name="card_expiry" value="{{ old('card_expiry', '12/28') }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white" dir="ltr">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('app.card_cvv') }}</label>
                        <input type="text" name="card_cvv" value="{{ old('card_cvv', '424') }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white" dir="ltr">
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('app.payment_notes') }}</label>
                <input type="text" name="notes" value="{{ old('notes') }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>

            <button type="submit" class="w-full rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-bold py-3 text-sm transition cursor-pointer">
                {{ __('app.confirm_payment') }} (${{ number_format($booking->total_amount, 2) }})
            </button>
        </form>
    </div>

    {{-- Summary --}}
    <div class="lg:col-span-5 bg-white rounded-3xl border border-slate-200 p-6 shadow-sm h-fit space-y-4">
        <div class="text-xs font-bold text-teal-600">{{ $booking->booking_reference }}</div>
        <h2 class="text-lg font-extrabold text-slate-900">{{ __('app.booking_summary') }}</h2>

        @if($booking->booking_type === 'hotel')
            <div class="text-sm font-bold text-slate-800">🏨 {{ $booking->hotel?->localized('name') }}</div>
            <div class="text-xs text-slate-600">{{ $booking->room?->localized('name') }}</div>
            <div class="text-xs text-slate-500">
                {{ $booking->check_in_date?->format('Y-m-d') }} &rarr; {{ $booking->check_out_date?->format('Y-m-d') }}
                ({{ $booking->quantity_multiplier }} {{ __('app.nights') }}, {{ $booking->rooms_count }} {{ __('app.rooms') }})
            </div>
        @else
            <div class="text-sm font-bold text-slate-800">🧭 {{ $booking->tour?->localized('title') }}</div>
            <div class="text-xs text-slate-500">{{ $booking->tour_date?->format('Y-m-d') }} · {{ $booking->guests_count }} {{ __('app.travelers') }}</div>
        @endif

        <div class="border-t border-slate-100 pt-3 space-y-1.5 text-sm">
            <div class="flex justify-between text-slate-600">
                <span>{{ __('app.subtotal') }}</span>
                <span>${{ number_format($booking->subtotal_amount, 2) }}</span>
            </div>
            <div class="flex justify-between text-slate-600">
                <span>{{ __('app.taxes_fees') }}</span>
                <span>${{ number_format($booking->tax_amount, 2) }}</span>
            </div>
            <div class="flex justify-between font-extrabold text-slate-900 text-base pt-2 border-t border-slate-200">
                <span>{{ __('app.total_amount') }}</span>
                <span>${{ number_format($booking->total_amount, 2) }}</span>
            </div>
        </div>
    </div>
</div>

<script>
    function toggleCardFields(method) {
        const box = document.getElementById('card-fields');
        if (!box) return;
        box.style.display = method === 'card' ? 'block' : 'none';
    }
    const checked = document.querySelector('input[name="payment_method"]:checked');
    if (checked) toggleCardFields(checked.value);
</script>
@endsection
