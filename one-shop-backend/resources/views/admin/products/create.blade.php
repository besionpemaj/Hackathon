@extends('layouts.admin')

@section('title', 'Shto Produkt')

@section('content')
<h1 class="text-2xl font-bold text-gray-900 mb-6">Shto Produkt te Ri</h1>

<form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-lg border border-gray-200 p-6 max-w-2xl">
    @csrf

    <datalist id="brand-suggestions">
        <option value="Samsung">
        <option value="Apple">
        <option value="Google">
        <option value="Xiaomi">
        <option value="Anker">
        <option value="Nomad">
        <option value="Belkin">
        <option value="Sony">
        <option value="JBL">
    </datalist>

    {{-- Basic info --}}
    <div class="grid grid-cols-2 gap-4 mb-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Emri</label>
            <input type="text" name="name" value="{{ old('name') }}" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary/30 focus:border-primary outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Marka</label>
            <input type="text" name="brand" value="{{ old('brand') }}" list="brand-suggestions" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary/30 focus:border-primary outline-none">
        </div>
    </div>

    <div class="grid grid-cols-2 gap-4 mb-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Kategoria</label>
            <select name="category_id" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary/30 focus:border-primary outline-none">
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Cmimi baze (L)</label>
            <input type="number" name="base_price" value="{{ old('base_price') }}" step="1" min="0" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary/30 focus:border-primary outline-none">
        </div>
    </div>

    <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700 mb-1">Pershkrimi</label>
        <textarea name="description" rows="3" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary/30 focus:border-primary outline-none">{{ old('description') }}</textarea>
    </div>

    <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700 mb-1">Imazhi 2D</label>
        <input type="file" name="image_2d" accept="image/*" class="w-full text-sm text-gray-500 file:mr-3 file:py-1.5 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-primary/10 file:text-primary hover:file:bg-primary/20">
    </div>

    <div class="grid grid-cols-3 gap-4 mb-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Vleresimi</label>
            <input type="number" name="rating" value="{{ old('rating', '4.5') }}" step="0.1" min="0" max="5" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary/30 focus:border-primary outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nr. Reviewsh</label>
            <input type="number" name="review_count" value="{{ old('review_count', '0') }}" min="0" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary/30 focus:border-primary outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Viti</label>
            <input type="number" name="year" value="{{ old('year', date('Y')) }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary/30 focus:border-primary outline-none">
        </div>
    </div>

    <div class="grid grid-cols-2 gap-4 mb-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Sistemi Operativ</label>
            <select name="os" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary/30 focus:border-primary outline-none">
                <option value="">Asnje</option>
                <option value="Android">Android</option>
                <option value="iOS">iOS</option>
            </select>
        </div>
        <div class="flex items-end gap-4 pb-0.5">
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="is_featured" value="1" class="w-4 h-4 rounded border-gray-300 text-primary">
                <span class="text-sm text-gray-700">I vecante</span>
            </label>
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="is_trending" value="1" class="w-4 h-4 rounded border-gray-300 text-primary">
                <span class="text-sm text-gray-700">Ne trend</span>
            </label>
        </div>
    </div>

    {{-- Variants (colors + storage) --}}
    <div class="border-t pt-5 mb-5">
        <p class="text-sm font-semibold text-gray-800 mb-0.5">Variantet</p>
        <p class="text-xs text-gray-400 mb-3">Perdoruesi do te zgjedhe ngjyren dhe hapesiren para se te blej.</p>

        <div class="grid grid-cols-1 gap-4">
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Ngjyrat e disponueshme</label>
                <p class="text-[11px] text-gray-400 mb-2">Format: <span class="font-mono">Emri:HEX</span> ndare me presje. P.sh. <span class="font-mono">Black:#111111, Silver:#C0C0C0, Titanium:#5b6268</span></p>
                <input type="text" name="colors_input" value="{{ old('colors_input') }}"
                       placeholder="Black:#111111, Silver:#C0C0C0"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary/30 focus:border-primary outline-none">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Hapesirat e disponueshme</label>
                <p class="text-[11px] text-gray-400 mb-2">Ndare me presje. P.sh. <span class="font-mono">128 GB, 256 GB, 512 GB, 1 TB</span></p>
                <input type="text" name="storage_options_input" value="{{ old('storage_options_input') }}"
                       placeholder="128 GB, 256 GB, 512 GB"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary/30 focus:border-primary outline-none">
            </div>
        </div>
    </div>

    {{-- Comparison specs --}}
    <div class="border-t pt-5 mb-6">
        <p class="text-sm font-semibold text-gray-800 mb-0.5">Specifikimet per krahasim</p>
        <p class="text-xs text-gray-400 mb-4">Perdoren ne faqen e krahasimit. Lini bosh fushat qe nuk aplikohen.</p>
        <div class="grid grid-cols-2 gap-3">
            @foreach($comparisonSpecs as $key => $label)
            <div>
                <label class="text-xs font-medium text-gray-500 block mb-1">{{ $label }}</label>
                <input type="text" name="specs[{{ $key }}]" value="{{ old('specs.' . $key) }}" placeholder="—" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary/30 focus:border-primary outline-none">
            </div>
            @endforeach
        </div>
    </div>

    <p class="text-xs text-gray-400 mb-4">Pas krijimit, mund te lidhni rekomandime te aksesoreve nga faqja e ndryshimit.</p>

    <div class="flex gap-3">
        <button type="submit" class="bg-primary text-white px-6 py-2 rounded-lg text-sm font-medium hover:bg-primary-dark transition">Ruaj</button>
        <a href="{{ route('admin.products.index') }}" class="bg-gray-100 text-gray-700 px-6 py-2 rounded-lg text-sm font-medium hover:bg-gray-200 transition">Anullo</a>
    </div>
</form>
@endsection
