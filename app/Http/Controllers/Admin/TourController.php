<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tour;
use App\Models\TourSchedule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TourController extends Controller
{
    public function index(): View
    {
        $tours = Tour::withCount('upcomingSchedules')->latest()->paginate(12);
        return view('admin.tours.index', compact('tours'));
    }

    public function create(): View
    {
        return view('admin.tours.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateTour($request);

        $coverPath = '/images/tours/default-tour.svg';
        if ($request->hasFile('cover_image')) {
            $coverPath = '/storage/'.$request->file('cover_image')->store('tours', 'public');
        } elseif (!empty($data['cover_image_url'])) {
            $coverPath = $data['cover_image_url'];
        }

        $tour = Tour::create([
            'slug' => $this->uniqueSlug($data['title_en']),
            'title_en' => $data['title_en'],
            'title_ar' => $data['title_ar'],
            'destination_en' => $data['destination_en'],
            'destination_ar' => $data['destination_ar'],
            'country_en' => $data['country_en'],
            'country_ar' => $data['country_ar'],
            'category' => $data['category'],
            'duration_days' => (int) $data['duration_days'],
            'price_per_person' => $data['price_per_person'],
            'discount_percent' => (int) ($data['discount_percent'] ?? 0),
            'max_travelers' => (int) $data['max_travelers'],
            'description_en' => $data['description_en'],
            'description_ar' => $data['description_ar'],
            'itinerary_en' => $this->parseLines($request->input('itinerary_en_text')),
            'itinerary_ar' => $this->parseLines($request->input('itinerary_ar_text')),
            'includes_en' => $this->parseLines($request->input('includes_en_text')),
            'includes_ar' => $this->parseLines($request->input('includes_ar_text')),
            'cover_image' => $coverPath,
            'free_cancellation_hours' => (int) $data['free_cancellation_hours'],
            'cancellation_policy_en' => $data['cancellation_policy_en'] ?? null,
            'cancellation_policy_ar' => $data['cancellation_policy_ar'] ?? null,
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $request->boolean('is_active', true),
        ]);

        if ($request->hasFile('gallery')) {
            $order = 0;
            foreach ($request->file('gallery') as $file) {
                $tour->images()->create([
                    'image_path' => '/storage/'.$file->store('tours/gallery', 'public'),
                    'sort_order' => ++$order,
                ]);
            }
        }

        return redirect()->route('admin.tours.edit', $tour)->with('success', __('app.saved_successfully'));
    }

    public function edit(Tour $tour): View
    {
        $tour->load(['images', 'schedules']);
        return view('admin.tours.edit', compact('tour'));
    }

    public function update(Request $request, Tour $tour): RedirectResponse
    {
        $data = $this->validateTour($request);

        $coverPath = $tour->cover_image;
        if ($request->hasFile('cover_image')) {
            $coverPath = '/storage/'.$request->file('cover_image')->store('tours', 'public');
        } elseif (!empty($data['cover_image_url'])) {
            $coverPath = $data['cover_image_url'];
        }

        $tour->update([
            'title_en' => $data['title_en'],
            'title_ar' => $data['title_ar'],
            'destination_en' => $data['destination_en'],
            'destination_ar' => $data['destination_ar'],
            'country_en' => $data['country_en'],
            'country_ar' => $data['country_ar'],
            'category' => $data['category'],
            'duration_days' => (int) $data['duration_days'],
            'price_per_person' => $data['price_per_person'],
            'discount_percent' => (int) ($data['discount_percent'] ?? 0),
            'max_travelers' => (int) $data['max_travelers'],
            'description_en' => $data['description_en'],
            'description_ar' => $data['description_ar'],
            'itinerary_en' => $this->parseLines($request->input('itinerary_en_text')),
            'itinerary_ar' => $this->parseLines($request->input('itinerary_ar_text')),
            'includes_en' => $this->parseLines($request->input('includes_en_text')),
            'includes_ar' => $this->parseLines($request->input('includes_ar_text')),
            'cover_image' => $coverPath,
            'free_cancellation_hours' => (int) $data['free_cancellation_hours'],
            'cancellation_policy_en' => $data['cancellation_policy_en'] ?? null,
            'cancellation_policy_ar' => $data['cancellation_policy_ar'] ?? null,
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $request->boolean('is_active'),
        ]);

        if ($request->hasFile('gallery')) {
            $order = (int) $tour->images()->max('sort_order');
            foreach ($request->file('gallery') as $file) {
                $tour->images()->create([
                    'image_path' => '/storage/'.$file->store('tours/gallery', 'public'),
                    'sort_order' => ++$order,
                ]);
            }
        }

        return redirect()->route('admin.tours.index')->with('success', __('app.updated_successfully'));
    }

    public function destroy(Tour $tour): RedirectResponse
    {
        $tour->delete();
        return redirect()->route('admin.tours.index')->with('success', __('app.deleted_successfully'));
    }

    public function storeSchedule(Request $request, Tour $tour): RedirectResponse
    {
        $data = $request->validate([
            'departure_date' => ['required', 'date', 'after_or_equal:today'],
            'total_seats' => ['required', 'integer', 'min:1', 'max:500'],
            'price_override' => ['nullable', 'numeric', 'min:1'],
        ]);

        $tour->schedules()->updateOrCreate(
            ['departure_date' => $data['departure_date']],
            [
                'total_seats' => (int) $data['total_seats'],
                'price_override' => $data['price_override'] ?: null,
                'is_active' => true,
            ]
        );

        return back()->with('success', __('app.saved_successfully'));
    }

    public function destroySchedule(TourSchedule $schedule): RedirectResponse
    {
        $schedule->delete();
        return back()->with('success', __('app.deleted_successfully'));
    }

    private function validateTour(Request $request): array
    {
        return $request->validate([
            'title_en' => ['required', 'string', 'max:200'],
            'title_ar' => ['required', 'string', 'max:200'],
            'destination_en' => ['required', 'string', 'max:120'],
            'destination_ar' => ['required', 'string', 'max:120'],
            'country_en' => ['required', 'string', 'max:120'],
            'country_ar' => ['required', 'string', 'max:120'],
            'category' => ['required', 'in:cultural,adventure,beach,luxury,family'],
            'duration_days' => ['required', 'integer', 'min:1', 'max:60'],
            'price_per_person' => ['required', 'numeric', 'min:1'],
            'discount_percent' => ['nullable', 'integer', 'min:0', 'max:90'],
            'max_travelers' => ['required', 'integer', 'min:1', 'max:200'],
            'description_en' => ['required', 'string'],
            'description_ar' => ['required', 'string'],
            'free_cancellation_hours' => ['required', 'integer', 'min:0', 'max:720'],
            'cancellation_policy_en' => ['nullable', 'string'],
            'cancellation_policy_ar' => ['nullable', 'string'],
            'cover_image' => ['nullable', 'image', 'max:4096'],
            'cover_image_url' => ['nullable', 'string', 'max:255'],
            'gallery.*' => ['nullable', 'image', 'max:4096'],
        ]);
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'tour';
        $slug = $base;
        $i = 1;
        while (Tour::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$i++;
        }
        return $slug;
    }

    private function parseLines(?string $text): array
    {
        if (!$text) {
            return [];
        }
        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $text))));
    }
}
