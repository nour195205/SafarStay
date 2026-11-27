@extends('layouts.admin')

@section('title', __('app.edit_hotel'))

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-6">
    <form method="POST" action="{{ route('admin.hotels.update', $hotel) }}" enctype="multipart/form-data" class="space-y-6">
        @csrf @method('PUT')
        @include('admin.hotels._form', ['hotel' => $hotel])
        <button type="submit" class="px-6 py-2.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-sm font-bold cursor-pointer">{{ __('app.save') }}</button>
    </form>

    @if($hotel->images->isNotEmpty())
        <div class="border-t border-slate-100 pt-5">
            <h3 class="text-sm font-extrabold text-slate-900 mb-3">{{ __('app.gallery_images') }}</h3>
            <div class="flex flex-wrap gap-3">
                @foreach($hotel->images as $img)
                    <div class="relative w-32 h-24 rounded-xl overflow-hidden border border-slate-200">
                        <img src="{{ $img->image_path }}" class="w-full h-full object-cover">
                        <form method="POST" action="{{ route('admin.hotel-images.destroy', $img) }}" class="absolute top-1 end-1">
                            @csrf @method('DELETE')
                            <button type="submit" class="px-2 py-0.5 rounded bg-rose-600 text-white text-xs font-bold cursor-pointer">&times;</button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
