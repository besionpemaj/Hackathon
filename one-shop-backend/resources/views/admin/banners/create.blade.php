@extends('layouts.admin')

@section('title', 'Krijo Baner')

@section('content')
<h1 class="text-2xl font-bold text-gray-900 mb-6">Krijo Baner te Ri</h1>

<form action="{{ route('admin.banners.store') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-lg border border-gray-200 p-6 max-w-xl">
    @csrf

    <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700 mb-1">Titulli</label>
        <input type="text" name="title" value="{{ old('title') }}" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-primary focus:border-primary">
    </div>

    <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700 mb-1">Nentitulli (opsional)</label>
        <input type="text" name="subtitle" value="{{ old('subtitle') }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-primary focus:border-primary">
    </div>

    <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700 mb-1">Imazhi</label>
        <input type="file" name="image" accept="image/*" class="w-full text-sm">
        <p class="text-xs text-gray-400 mt-1">Rekomandohet: 1200x400px</p>
    </div>

    <div class="grid grid-cols-2 gap-4 mb-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">URL e linkut (opsional)</label>
            <input type="text" name="link_url" value="{{ old('link_url') }}" placeholder="/products/1" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-primary focus:border-primary">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Teksti i butonit</label>
            <input type="text" name="link_text" value="{{ old('link_text', 'Shiko tani') }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-primary focus:border-primary">
        </div>
    </div>

    <div class="mb-6">
        <label class="block text-sm font-medium text-gray-700 mb-1">Rendi i shfaqjes</label>
        <input type="number" name="sort_order" value="{{ old('sort_order', '0') }}" min="0" class="w-24 border border-gray-300 rounded-lg px-3 py-2 text-sm">
        <p class="text-xs text-gray-400 mt-1">Numri me i vogel shfaqet i pari</p>
    </div>

    <div class="flex space-x-3">
        <button type="submit" class="bg-primary text-white px-6 py-2 rounded-lg text-sm hover:bg-primary-dark">Ruaj</button>
        <a href="{{ route('admin.banners.index') }}" class="bg-gray-100 text-gray-700 px-6 py-2 rounded-lg text-sm hover:bg-gray-200">Anullo</a>
    </div>
</form>
@endsection
