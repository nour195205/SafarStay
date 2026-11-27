@php
    $hotel = $hotel ?? null;
@endphp
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Name (EN)</label>
        <input type="text" name="name_en" value="{{ old('name_en', $hotel?->name_en) }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">الاسم (AR)</label>
        <input type="text" name="name_ar" value="{{ old('name_ar', $hotel?->name_ar) }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">City (EN)</label>
        <input type="text" name="city_en" value="{{ old('city_en', $hotel?->city_en) }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">المدينة (AR)</label>
        <input type="text" name="city_ar" value="{{ old('city_ar', $hotel?->city_ar) }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Country (EN)</label>
        <input type="text" name="country_en" value="{{ old('country_en', $hotel?->country_en) }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">الدولة (AR)</label>
        <input type="text" name="country_ar" value="{{ old('country_ar', $hotel?->country_ar) }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Address (EN)</label>
        <input type="text" name="address_en" value="{{ old('address_en', $hotel?->address_en) }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">العنوان (AR)</label>
        <input type="text" name="address_ar" value="{{ old('address_ar', $hotel?->address_ar) }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Description (EN)</label>
        <textarea name="description_en" rows="3" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">{{ old('description_en', $hotel?->description_en) }}</textarea>
    </div>
    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">الوصف (AR)</label>
        <textarea name="description_ar" rows="3" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">{{ old('description_ar', $hotel?->description_ar) }}</textarea>
    </div>
    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('app.stars') }}</label>
        <select name="star_rating" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            @foreach([5,4,3,2,1] as $s)
                <option value="{{ $s }}" @selected((int)old('star_rating', $hotel?->star_rating ?? 5) === $s)>{{ $s }} ★</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Free Cancellation (Hours)</label>
        <input type="number" name="free_cancellation_hours" value="{{ old('free_cancellation_hours', $hotel?->free_cancellation_hours ?? 48) }}" min="0" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Cancellation Policy (EN)</label>
        <input type="text" name="cancellation_policy_en" value="{{ old('cancellation_policy_en', $hotel?->cancellation_policy_en) }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">سياسة الإلغاء (AR)</label>
        <input type="text" name="cancellation_policy_ar" value="{{ old('cancellation_policy_ar', $hotel?->cancellation_policy_ar) }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div class="md:col-span-2">
        <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('app.amenities') }} (comma or newline separated)</label>
        <textarea name="amenities_text" rows="2" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">{{ old('amenities_text', $hotel?->amenities ? implode(', ', $hotel->amenities) : 'Free WiFi, Pool, Spa, Breakfast Included') }}</textarea>
    </div>
    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('app.image_upload_hint') }}</label>
        <input type="file" name="cover_image" accept="image/*" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">{{ __('app.gallery_images') }}</label>
        <input type="file" name="gallery[]" accept="image/*" multiple class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div class="flex items-center gap-6 md:col-span-2 pt-2">
        <label class="flex items-center gap-2 text-sm font-semibold">
            <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $hotel?->is_featured))>
            {{ __('app.featured') }}
        </label>
        <label class="flex items-center gap-2 text-sm font-semibold">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $hotel?->is_active ?? true))>
            {{ __('app.active') }}
        </label>
    </div>
</div>
