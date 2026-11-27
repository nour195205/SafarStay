<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use App\Models\HotelImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class HotelController extends Controller
{
    public function index(): View
    {
        $hotels = Hotel::withCount('rooms')->latest()->paginate(12);

        return view('admin.hotels.index', compact('hotels'));
    }

    public function create(): View
    {
        return view('admin.hotels.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateHotel($request);

        $coverPath = '/images/hotels/default-hotel.svg';
        if ($request->hasFile('cover_image')) {
            $coverPath = '/storage/'.$request->file('cover_image')->store('hotels', 'public');
        } elseif (!empty($data['cover_image_url'])) {
            $coverPath = $data['cover_image_url'];
        }

        $hotel = Hotel::create([
            'slug' => $this->uniqueSlug($data['name_en']),
            'name_en' => $data['name_en'],
            'name_ar' => $data['name_ar'],
            'city_en' => $data['city_en'],
            'city_ar' => $data['city_ar'],
            'country_en' => $data['country_en'],
            'country_ar' => $data['country_ar'],
            'address_en' => $data['address_en'],
            'address_ar' => $data['address_ar'],
            'description_en' => $data['description_en'],
            'description_ar' => $data['description_ar'],
            'star_rating' => (int) $data['star_rating'],
            'cover_image' => $coverPath,
            'amenities' => $this->parseLines($request->input('amenities_text')),
            'free_cancellation_hours' => (int) $data['free_cancellation_hours'],
            'cancellation_policy_en' => $data['cancellation_policy_en'] ?? null,
            'cancellation_policy_ar' => $data['cancellation_policy_ar'] ?? null,
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $request->boolean('is_active', true),
        ]);

        $this->storeGalleryImages($request, $hotel);

        return redirect()->route('admin.hotels.index')->with('success', __('app.saved_successfully'));
    }

    public function edit(Hotel $hotel): View
    {
        $hotel->load('images');
        return view('admin.hotels.edit', compact('hotel'));
    }

    public function update(Request $request, Hotel $hotel): RedirectResponse
    {
        $data = $this->validateHotel($request, $hotel->id);

        $coverPath = $hotel->cover_image;
        if ($request->hasFile('cover_image')) {
            $coverPath = '/storage/'.$request->file('cover_image')->store('hotels', 'public');
        } elseif (!empty($data['cover_image_url'])) {
            $coverPath = $data['cover_image_url'];
        }

        $hotel->update([
            'name_en' => $data['name_en'],
            'name_ar' => $data['name_ar'],
            'city_en' => $data['city_en'],
            'city_ar' => $data['city_ar'],
            'country_en' => $data['country_en'],
            'country_ar' => $data['country_ar'],
            'address_en' => $data['address_en'],
            'address_ar' => $data['address_ar'],
            'description_en' => $data['description_en'],
            'description_ar' => $data['description_ar'],
            'star_rating' => (int) $data['star_rating'],
            'cover_image' => $coverPath,
            'amenities' => $this->parseLines($request->input('amenities_text')),
            'free_cancellation_hours' => (int) $data['free_cancellation_hours'],
            'cancellation_policy_en' => $data['cancellation_policy_en'] ?? null,
            'cancellation_policy_ar' => $data['cancellation_policy_ar'] ?? null,
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $request->boolean('is_active'),
        ]);

        $this->storeGalleryImages($request, $hotel);

        return redirect()->route('admin.hotels.index')->with('success', __('app.updated_successfully'));
    }

    public function destroy(Hotel $hotel): RedirectResponse
    {
        $hotel->delete();
        return redirect()->route('admin.hotels.index')->with('success', __('app.deleted_successfully'));
    }

    public function destroyImage(HotelImage $image): RedirectResponse
    {
        $image->delete();
        return back()->with('success', __('app.deleted_successfully'));
    }

    private function validateHotel(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'name_en' => ['required', 'string', 'max:200'],
            'name_ar' => ['required', 'string', 'max:200'],
            'city_en' => ['required', 'string', 'max:120'],
            'city_ar' => ['required', 'string', 'max:120'],
            'country_en' => ['required', 'string', 'max:120'],
            'country_ar' => ['required', 'string', 'max:120'],
            'address_en' => ['required', 'string', 'max:255'],
            'address_ar' => ['required', 'string', 'max:255'],
            'description_en' => ['required', 'string'],
            'description_ar' => ['required', 'string'],
            'star_rating' => ['required', 'integer', 'min:1', 'max:5'],
            'free_cancellation_hours' => ['required', 'integer', 'min:0', 'max:720'],
            'cancellation_policy_en' => ['nullable', 'string'],
            'cancellation_policy_ar' => ['nullable', 'string'],
            'cover_image' => ['nullable', 'image', 'max:4096'],
            'cover_image_url' => ['nullable', 'string', 'max:255'],
            'gallery.*' => ['nullable', 'image', 'max:4096'],
        ]);
    }

    private function storeGalleryImages(Request $request, Hotel $hotel): void
    {
        if (!$request->hasFile('gallery')) {
            return;
        }
        $order = (int) $hotel->images()->max('sort_order');
        foreach ($request->file('gallery') as $file) {
            $order++;
            $hotel->images()->create([
                'image_path' => '/storage/'.$file->store('hotels/gallery', 'public'),
                'sort_order' => $order,
            ]);
        }
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'hotel';
        $slug = $base;
        $i = 1;
        while (Hotel::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$i++;
        }
        return $slug;
    }

    private function parseLines(?string $text): array
    {
        if (!$text) {
            return [];
        }
        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n|,/', $text))));
    }
}
