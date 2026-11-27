@extends('layouts.admin')

@section('title', __('app.add_hotel'))

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 p-6">
    <form method="POST" action="{{ route('admin.hotels.store') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @include('admin.hotels._form')
        <button type="submit" class="px-6 py-2.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-sm font-bold cursor-pointer">{{ __('app.create') }}</button>
    </form>
</div>
@endsection
