@php $room = $room ?? null; @endphp
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('app.hotels') }}</label>
        <select name="hotel_id" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            @foreach($hotels as $h)
                <option value="{{ $h->id }}" @selected((int)old('hotel_id', $room?->hotel_id) === $h->id)>{{ $h->localized('name') }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Room Type</label>
        <select name="room_type" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            @foreach(['single','double','deluxe','suite','family'] as $t)
                <option value="{{ $t }}" @selected(old('room_type', $room?->room_type ?? 'deluxe') === $t)>{{ ucfirst($t) }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Name (EN)</label>
        <input type="text" name="name_en" value="{{ old('name_en', $room?->name_en) }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">الاسم (AR)</label>
        <input type="text" name="name_ar" value="{{ old('name_ar', $room?->name_ar) }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Description (EN)</label>
        <textarea name="description_en" rows="2" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">{{ old('description_en', $room?->description_en) }}</textarea>
    </div>
    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">الوصف (AR)</label>
        <textarea name="description_ar" rows="2" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">{{ old('description_ar', $room?->description_ar) }}</textarea>
    </div>
    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Price / Night ($)</label>
        <input type="number" step="0.01" min="1" name="price_per_night" value="{{ old('price_per_night', $room?->price_per_night ?? 120) }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Discount (%)</label>
        <input type="number" min="0" max="90" name="discount_percent" value="{{ old('discount_percent', $room?->discount_percent ?? 0) }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Max Guests</label>
        <input type="number" min="1" max="20" name="max_guests" value="{{ old('max_guests', $room?->max_guests ?? 2) }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Total Units (Inventory)</label>
        <input type="number" min="1" max="500" name="total_units" value="{{ old('total_units', $room?->total_units ?? 5) }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Bed Type (EN)</label>
        <input type="text" name="bed_type_en" value="{{ old('bed_type_en', $room?->bed_type_en ?? 'King Bed') }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">نوع السرير (AR)</label>
        <input type="text" name="bed_type_ar" value="{{ old('bed_type_ar', $room?->bed_type_ar ?? 'سرير كينج') }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Size (m²)</label>
        <input type="number" name="size_sqm" value="{{ old('size_sqm', $room?->size_sqm ?? 38) }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('app.image_upload_hint') }}</label>
        <input type="file" name="image_path" accept="image/*" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div class="md:col-span-2">
        <label class="flex items-center gap-2 text-sm font-semibold">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $room?->is_active ?? true))>
            {{ __('app.active') }}
        </label>
    </div>
</div>
