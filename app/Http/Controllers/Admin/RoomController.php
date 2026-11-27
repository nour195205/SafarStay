<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use App\Models\Room;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RoomController extends Controller
{
    public function index(Request $request): View
    {
        $hotelId = $request->input('hotel_id');
        $rooms = Room::with('hotel')
            ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $hotels = Hotel::orderBy('name_en')->get();

        return view('admin.rooms.index', compact('rooms', 'hotels', 'hotelId'));
    }

    public function create(): View
    {
        $hotels = Hotel::orderBy('name_en')->get();
        return view('admin.rooms.create', compact('hotels'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateRoom($request);

        $imagePath = '/images/rooms/default-room.svg';
        if ($request->hasFile('image_path')) {
            $imagePath = '/storage/'.$request->file('image_path')->store('rooms', 'public');
        } elseif (!empty($data['image_url'])) {
            $imagePath = $data['image_url'];
        }

        Room::create([
            'hotel_id' => $data['hotel_id'],
            'name_en' => $data['name_en'],
            'name_ar' => $data['name_ar'],
            'room_type' => $data['room_type'],
            'description_en' => $data['description_en'] ?? null,
            'description_ar' => $data['description_ar'] ?? null,
            'price_per_night' => $data['price_per_night'],
            'discount_percent' => (int) ($data['discount_percent'] ?? 0),
            'max_guests' => (int) $data['max_guests'],
            'total_units' => (int) $data['total_units'],
            'bed_type_en' => $data['bed_type_en'] ?? null,
            'bed_type_ar' => $data['bed_type_ar'] ?? null,
            'size_sqm' => $data['size_sqm'] ?? null,
            'image_path' => $imagePath,
            'amenities' => $this->parseLines($request->input('amenities_text')),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.rooms.index')->with('success', __('app.saved_successfully'));
    }

    public function edit(Room $room): View
    {
        $hotels = Hotel::orderBy('name_en')->get();
        return view('admin.rooms.edit', compact('room', 'hotels'));
    }

    public function update(Request $request, Room $room): RedirectResponse
    {
        $data = $this->validateRoom($request);

        $imagePath = $room->image_path;
        if ($request->hasFile('image_path')) {
            $imagePath = '/storage/'.$request->file('image_path')->store('rooms', 'public');
        } elseif (!empty($data['image_url'])) {
            $imagePath = $data['image_url'];
        }

        $room->update([
            'hotel_id' => $data['hotel_id'],
            'name_en' => $data['name_en'],
            'name_ar' => $data['name_ar'],
            'room_type' => $data['room_type'],
            'description_en' => $data['description_en'] ?? null,
            'description_ar' => $data['description_ar'] ?? null,
            'price_per_night' => $data['price_per_night'],
            'discount_percent' => (int) ($data['discount_percent'] ?? 0),
            'max_guests' => (int) $data['max_guests'],
            'total_units' => (int) $data['total_units'],
            'bed_type_en' => $data['bed_type_en'] ?? null,
            'bed_type_ar' => $data['bed_type_ar'] ?? null,
            'size_sqm' => $data['size_sqm'] ?? null,
            'image_path' => $imagePath,
            'amenities' => $this->parseLines($request->input('amenities_text')),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.rooms.index')->with('success', __('app.updated_successfully'));
    }

    public function destroy(Room $room): RedirectResponse
    {
        $room->delete();
        return redirect()->route('admin.rooms.index')->with('success', __('app.deleted_successfully'));
    }

    private function validateRoom(Request $request): array
    {
        return $request->validate([
            'hotel_id' => ['required', 'exists:hotels,id'],
            'name_en' => ['required', 'string', 'max:200'],
            'name_ar' => ['required', 'string', 'max:200'],
            'room_type' => ['required', 'string', 'max:50'],
            'description_en' => ['nullable', 'string'],
            'description_ar' => ['nullable', 'string'],
            'price_per_night' => ['required', 'numeric', 'min:1'],
            'discount_percent' => ['nullable', 'integer', 'min:0', 'max:90'],
            'max_guests' => ['required', 'integer', 'min:1', 'max:20'],
            'total_units' => ['required', 'integer', 'min:1', 'max:500'],
            'bed_type_en' => ['nullable', 'string', 'max:120'],
            'bed_type_ar' => ['nullable', 'string', 'max:120'],
            'size_sqm' => ['nullable', 'integer', 'min:5', 'max:1000'],
            'image_path' => ['nullable', 'image', 'max:4096'],
            'image_url' => ['nullable', 'string', 'max:255'],
        ]);
    }

    private function parseLines(?string $text): array
    {
        if (!$text) {
            return [];
        }
        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n|,/', $text))));
    }
}
