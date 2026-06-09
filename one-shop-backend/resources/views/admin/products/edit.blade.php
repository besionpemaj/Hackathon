@extends('layouts.admin')

@section('title', 'Ndrysho Produkt')

@section('content')
<h1 class="text-2xl font-bold text-gray-900 mb-6">Ndrysho: {{ $product->name }}</h1>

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

<form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-lg border border-gray-200 p-6 max-w-2xl">
    @csrf
    @method('PUT')

    {{-- Basic info --}}
    <div class="grid grid-cols-2 gap-4 mb-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Emri</label>
            <input type="text" name="name" value="{{ old('name', $product->name) }}" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary/30 focus:border-primary outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Marka</label>
            <input type="text" name="brand" value="{{ old('brand', $product->brand) }}" list="brand-suggestions" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary/30 focus:border-primary outline-none">
        </div>
    </div>

    <div class="grid grid-cols-2 gap-4 mb-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Kategoria</label>
            <select name="category_id" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary/30 focus:border-primary outline-none">
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ $product->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Cmimi baze (L)</label>
            <input type="number" name="base_price" value="{{ old('base_price', $product->base_price) }}" step="1" min="0" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary/30 focus:border-primary outline-none">
        </div>
    </div>

    <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700 mb-1">Pershkrimi</label>
        <textarea name="description" rows="3" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary/30 focus:border-primary outline-none">{{ old('description', $product->description) }}</textarea>
    </div>

    <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700 mb-1">Imazhi 2D</label>
        @if($product->image_2d)
            <img src="{{ Storage::url($product->image_2d) }}" class="w-14 h-14 object-cover rounded-lg mb-2 border border-gray-200" alt="">
        @endif
        <input type="file" name="image_2d" accept="image/*" class="w-full text-sm text-gray-500 file:mr-3 file:py-1.5 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-primary/10 file:text-primary hover:file:bg-primary/20">
    </div>

    <div class="grid grid-cols-3 gap-4 mb-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Vleresimi</label>
            <input type="number" name="rating" value="{{ old('rating', $product->rating) }}" step="0.1" min="0" max="5" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary/30 focus:border-primary outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nr. Reviewsh</label>
            <input type="number" name="review_count" value="{{ old('review_count', $product->review_count) }}" min="0" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary/30 focus:border-primary outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Viti</label>
            <input type="number" name="year" value="{{ old('year', $product->year) }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary/30 focus:border-primary outline-none">
        </div>
    </div>

    <div class="grid grid-cols-2 gap-4 mb-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Sistemi Operativ</label>
            <select name="os" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary/30 focus:border-primary outline-none">
                <option value="">Asnje</option>
                <option value="Android" {{ $product->os == 'Android' ? 'selected' : '' }}>Android</option>
                <option value="iOS" {{ $product->os == 'iOS' ? 'selected' : '' }}>iOS</option>
            </select>
        </div>
        <div class="flex items-end gap-4 pb-0.5">
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="is_featured" value="1" {{ $product->is_featured ? 'checked' : '' }} class="w-4 h-4 rounded border-gray-300 text-primary">
                <span class="text-sm text-gray-700">I vecante</span>
            </label>
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="is_trending" value="1" {{ $product->is_trending ? 'checked' : '' }} class="w-4 h-4 rounded border-gray-300 text-primary">
                <span class="text-sm text-gray-700">Ne trend</span>
            </label>
        </div>
    </div>

    {{-- Variants (colors + storage) --}}
    @php
        $colorString = collect($product->colors ?? [])
            ->map(fn($c) => is_array($c) ? ($c['name'] . ':' . ($c['hex'] ?? '#888')) : $c)
            ->implode(', ');
        $storageString = collect($product->storage_options ?? [])->implode(', ');
    @endphp
    <div class="border-t pt-5 mb-5">
        <p class="text-sm font-semibold text-gray-800 mb-0.5">Variantet</p>
        <p class="text-xs text-gray-400 mb-3">Perdoruesi do te zgjedhe ngjyren dhe hapesiren para se te blej.</p>

        <div class="grid grid-cols-1 gap-4">
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Ngjyrat e disponueshme</label>
                <p class="text-[11px] text-gray-400 mb-2">Format: <span class="font-mono">Emri:HEX</span> ndare me presje.</p>
                <input type="text" name="colors_input" value="{{ old('colors_input', $colorString) }}"
                       placeholder="Black:#111111, Silver:#C0C0C0"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary/30 focus:border-primary outline-none">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Hapesirat e disponueshme</label>
                <p class="text-[11px] text-gray-400 mb-2">Ndare me presje.</p>
                <input type="text" name="storage_options_input" value="{{ old('storage_options_input', $storageString) }}"
                       placeholder="128 GB, 256 GB, 512 GB"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary/30 focus:border-primary outline-none">
            </div>
        </div>
    </div>

    {{-- Comparison specs --}}
    <div class="border-t pt-5 mb-4">
        <p class="text-sm font-semibold text-gray-800 mb-0.5">Specifikimet per krahasim</p>
        <p class="text-xs text-gray-400 mb-4">Perdoren ne faqen e krahasimit. Lini bosh fushat qe nuk aplikohen — shfaqen si "—".</p>
        <div class="grid grid-cols-2 gap-3">
            @foreach($comparisonSpecs as $key => $label)
            <div>
                <label class="text-xs font-medium text-gray-500 block mb-1">{{ $label }}</label>
                <input type="text" name="specs[{{ $key }}]" value="{{ old('specs.' . $key, $currentSpecs[$key] ?? '') }}" placeholder="—" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary/30 focus:border-primary outline-none">
            </div>
            @endforeach
        </div>
    </div>

    {{-- Accessory recommendations --}}
    @if($accessoryProducts->count() > 0)
    <div class="mb-4 border-t pt-4">
        <div class="flex items-center justify-between mb-2">
            <label class="block text-sm font-medium text-gray-700">Rekomandime aksesoresh</label>
            <span id="acc-count" class="text-xs text-gray-500">0 / 3 te zgjedhura</span>
        </div>
        <p class="text-xs text-gray-400 mb-2">Vetem aksesore. Maksimumi 3 per produkt.</p>
        <input type="text" id="acc-search" placeholder="Kerko aksesor..." class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm mb-2 focus:ring-2 focus:ring-primary/30 focus:border-primary outline-none">
        <div id="acc-list" class="grid grid-cols-1 gap-1 max-h-48 overflow-y-auto border border-gray-200 rounded-lg p-3">
            @foreach($accessoryProducts as $acc)
                <label class="acc-item flex items-center gap-2 text-sm py-1 cursor-pointer" data-name="{{ strtolower($acc->brand . ' ' . $acc->name) }}">
                    <input type="checkbox" name="accessories[]" value="{{ $acc->id }}" {{ in_array($acc->id, $currentAccessories) ? 'checked' : '' }} class="acc-cb w-4 h-4 rounded border-gray-300 text-primary">
                    <span class="text-xs text-gray-400 uppercase tracking-wide">{{ $acc->brand }}</span>
                    <span class="text-gray-700">{{ $acc->name }}</span>
                </label>
            @endforeach
        </div>
    </div>

    <script>
        (function() {
            const search = document.getElementById('acc-search');
            const items = Array.from(document.querySelectorAll('.acc-item'));
            const checkboxes = Array.from(document.querySelectorAll('.acc-cb'));
            const counter = document.getElementById('acc-count');
            const MAX = 3;
            function updateCount() {
                const checked = checkboxes.filter(c => c.checked);
                counter.textContent = checked.length + ' / ' + MAX + ' te zgjedhura';
                checkboxes.forEach(c => { c.disabled = !c.checked && checked.length >= MAX; });
            }
            search.addEventListener('input', () => {
                const q = search.value.trim().toLowerCase();
                items.forEach(item => { item.style.display = item.dataset.name.includes(q) ? '' : 'none'; });
            });
            checkboxes.forEach(c => c.addEventListener('change', updateCount));
            updateCount();
        })();
    </script>
    @endif

    <div class="flex gap-3 mt-6">
        <button type="submit" class="bg-primary text-white px-6 py-2 rounded-lg text-sm font-medium hover:bg-primary-dark transition">Perditeso</button>
        <a href="{{ route('admin.products.index') }}" class="bg-gray-100 text-gray-700 px-6 py-2 rounded-lg text-sm font-medium hover:bg-gray-200 transition">Anullo</a>
    </div>
</form>
@endsection
