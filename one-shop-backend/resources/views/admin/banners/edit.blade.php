@extends('layouts.admin')

@section('title', 'Ndrysho Baner')

@section('content')
<h1 class="text-2xl font-bold text-gray-900 mb-6">Ndrysho Baner</h1>

<form action="{{ route('admin.banners.update', $banner) }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-lg border border-gray-200 p-6 max-w-xl">
    @csrf
    @method('PUT')

    <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700 mb-1">Titulli</label>
        <input type="text" name="title" value="{{ old('title', $banner->title) }}" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-primary focus:border-primary">
    </div>

    <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700 mb-1">Nentitulli (opsional)</label>
        <input type="text" name="subtitle" value="{{ old('subtitle', $banner->subtitle) }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-primary focus:border-primary">
    </div>

    <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700 mb-1">Imazhi</label>
        @if($banner->image)
            <img src="{{ Storage::url($banner->image) }}" class="w-full h-32 object-cover rounded mb-2" alt="">
        @endif
        <input type="file" name="image" accept="image/*" class="w-full text-sm">
    </div>

    <div class="grid grid-cols-2 gap-4 mb-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">URL e linkut (opsional)</label>
            <input type="text" name="link_url" value="{{ old('link_url', $banner->link_url) }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-primary focus:border-primary">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Teksti i butonit</label>
            <input type="text" name="link_text" value="{{ old('link_text', $banner->link_text) }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-primary focus:border-primary">
        </div>
    </div>

    <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700 mb-1">Rendi i shfaqjes</label>
        <input type="number" name="sort_order" value="{{ old('sort_order', $banner->sort_order) }}" min="0" class="w-24 border border-gray-300 rounded-lg px-3 py-2 text-sm">
    </div>

    <div class="mb-6">
        <label class="flex items-center space-x-2">
            <input type="checkbox" name="is_active" value="1" {{ $banner->is_active ? 'checked' : '' }} class="rounded border-gray-300 text-primary">
            <span class="text-sm text-gray-700">Aktiv</span>
        </label>
    </div>

    <div class="flex space-x-3">
        <button type="submit" class="bg-primary text-white px-6 py-2 rounded-lg text-sm hover:bg-primary-dark">Perditeso</button>
        <a href="{{ route('admin.banners.index') }}" class="bg-gray-100 text-gray-700 px-6 py-2 rounded-lg text-sm hover:bg-gray-200">Anullo</a>
    </div>
</form>
@endsection
