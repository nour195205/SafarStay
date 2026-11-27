@php $tour = $tour ?? null; @endphp
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Title (EN)</label>
        <input type="text" name="title_en" value="{{ old('title_en', $tour?->title_en) }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">العنوان (AR)</label>
        <input type="text" name="title_ar" value="{{ old('title_ar', $tour?->title_ar) }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Destination (EN)</label>
        <input type="text" name="destination_en" value="{{ old('destination_en', $tour?->destination_en) }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">الوجهة (AR)</label>
        <input type="text" name="destination_ar" value="{{ old('destination_ar', $tour?->destination_ar) }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Country (EN)</label>
        <input type="text" name="country_en" value="{{ old('country_en', $tour?->country_en) }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">الدولة (AR)</label>
        <input type="text" name="country_ar" value="{{ old('country_ar', $tour?->country_ar) }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Category</label>
        <select name="category" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            @foreach(__('app.tour_categories') as $key => $label)
                <option value="{{ $key }}" @selected(old('category', $tour?->category ?? 'cultural') === $key)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Duration (Days)</label>
        <input type="number" min="1" name="duration_days" value="{{ old('duration_days', $tour?->duration_days ?? 3) }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Price / Person ($)</label>
        <input type="number" step="0.01" min="1" name="price_per_person" value="{{ old('price_per_person', $tour?->price_per_person ?? 180) }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Discount (%)</label>
        <input type="number" min="0" max="90" name="discount_percent" value="{{ old('discount_percent', $tour?->discount_percent ?? 0) }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Max Travelers</label>
        <input type="number" min="1" name="max_travelers" value="{{ old('max_travelers', $tour?->max_travelers ?? 20) }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Free Cancellation (Hours)</label>
        <input type="number" min="0" name="free_cancellation_hours" value="{{ old('free_cancellation_hours', $tour?->free_cancellation_hours ?? 72) }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Description (EN)</label>
        <textarea name="description_en" rows="3" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">{{ old('description_en', $tour?->description_en) }}</textarea>
    </div>
    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">الوصف (AR)</label>
        <textarea name="description_ar" rows="3" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">{{ old('description_ar', $tour?->description_ar) }}</textarea>
    </div>
    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Itinerary EN (one line per day)</label>
        <textarea name="itinerary_en_text" rows="3" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">{{ old('itinerary_en_text', $tour?->itinerary_en ? implode("\n", $tour->itinerary_en) : '') }}</textarea>
    </div>
    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">برنامج الرحلة AR (سطر لكل يوم)</label>
        <textarea name="itinerary_ar_text" rows="3" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">{{ old('itinerary_ar_text', $tour?->itinerary_ar ? implode("\n", $tour->itinerary_ar) : '') }}</textarea>
    </div>
    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Includes EN (one per line)</label>
        <textarea name="includes_en_text" rows="3" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">{{ old('includes_en_text', $tour?->includes_en ? implode("\n", $tour->includes_en) : '') }}</textarea>
    </div>
    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">ما تشمله الرحلة AR (سطر لكل بند)</label>
        <textarea name="includes_ar_text" rows="3" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">{{ old('includes_ar_text', $tour?->includes_ar ? implode("\n", $tour->includes_ar) : '') }}</textarea>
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
            <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $tour?->is_featured))>
            {{ __('app.featured') }}
        </label>
        <label class="flex items-center gap-2 text-sm font-semibold">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $tour?->is_active ?? true))>
            {{ __('app.active') }}
        </label>
    </div>
</div>
