@extends('layouts.admin')

@section('title', __('app.edit_room'))

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 p-6">
    <form method="POST" action="{{ route('admin.rooms.update', $room) }}" enctype="multipart/form-data" class="space-y-6">
        @csrf @method('PUT')
        @include('admin.rooms._form', ['room' => $room])
        <button type="submit" class="px-6 py-2.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-sm font-bold cursor-pointer">{{ __('app.save') }}</button>
    </form>
</div>
@endsection
