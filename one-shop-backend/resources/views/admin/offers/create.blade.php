@extends('layouts.admin')
@section('title', 'Krijo Oferte')

@section('content')

<div class="flex items-center justify-between mb-6">
    <div>
        <p class="text-xs text-gray-400 font-medium mb-0.5"><a href="{{ route('admin.offers.index') }}" class="hover:text-primary">Ofertat</a> / Krijo</p>
        <h1 class="text-xl font-bold text-gray-900">Krijo Oferte te Re</h1>
    </div>
</div>

<form action="{{ route('admin.offers.store') }}" method="POST" class="space-y-4 max-w-xl">
    @csrf

    {{-- Produkti --}}
    <div class="form-section">
        <div class="form-section-header">
            <p class="text-sm font-semibold text-gray-700">Produkti</p>
        </div>
        <div class="form-section-body">
            <label class="field-label">Zgjidh produktin</label>
            <select name="product_id" required class="field-input">
                @foreach($products as $product)
                    <option value="{{ $product->id }}">{{ $product->brand }} {{ $product->name }} &mdash; {{ number_format($product->base_price, 0) }} L</option>
                @endforeach
            </select>
        </div>
    </div>

    {{-- Targetimi --}}
    <div class="form-section">
        <div class="form-section-header">
            <p class="text-sm font-semibold text-gray-700">Targetimi i perdoruesve</p>
            <p class="text-xs text-gray-400 mt-0.5">Lini bosh per te targetuar te gjithe perdoruesit</p>
        </div>
        <div class="form-section-body space-y-4">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="field-label">Tipi i planit</label>
                    <select name="target_plan_type" class="field-input">
                        <option value="">Te gjithe planet</option>
                        <option value="prepaid"  {{ old('target_plan_type') === 'prepaid'  ? 'selected' : '' }}>Prepaid</option>
                        <option value="postpaid" {{ old('target_plan_type') === 'postpaid' ? 'selected' : '' }}>Postpaid</option>
                    </select>
                </div>
                <div>
                    <label class="field-label">Min. muaj besnikerie</label>
                    <input type="number" name="min_loyalty_months" value="{{ old('min_loyalty_months', '0') }}" min="0" class="field-input">
                    <p class="text-xs text-gray-400 mt-1">0 = pa kusht besnikerie</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Detajet e ofertes --}}
    <div class="form-section">
        <div class="form-section-header">
            <p class="text-sm font-semibold text-gray-700">Detajet e ofertes</p>
        </div>
        <div class="form-section-body space-y-4">
            <div>
                <label class="field-label">Zbritja (%)</label>
                <div class="relative">
                    <input type="number" name="custom_discount" value="{{ old('custom_discount', '10') }}" step="1" min="0" max="50" required class="field-input pr-10">
                    <span class="absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-sm font-medium">%</span>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="field-label">Data Fillimit</label>
                    <input type="date" name="start_date" value="{{ old('start_date', now()->format('Y-m-d')) }}" required class="field-input">
                </div>
                <div>
                    <label class="field-label">Data Mbarimit</label>
                    <input type="date" name="end_date" value="{{ old('end_date', now()->addMonth()->format('Y-m-d')) }}" required class="field-input">
                </div>
            </div>
            <div>
                <label class="field-label">Etiketa</label>
                <input type="text" name="label" value="{{ old('label') }}" placeholder="p.sh. Vetem per ty" class="field-input">
                <p class="text-xs text-gray-400 mt-1">Shfaqet mbi oferten ne app</p>
            </div>
            <div class="pt-1">
                <label class="flex items-center gap-3 cursor-pointer group">
                    <span class="relative flex items-center">
                        <input type="checkbox" name="is_hot" value="1" class="sr-only peer">
                        <div class="w-9 h-5 bg-gray-200 peer-checked:bg-orange-500 rounded-full transition"></div>
                        <div class="absolute left-0.5 top-0.5 w-4 h-4 bg-white rounded-full shadow transition peer-checked:translate-x-4"></div>
                    </span>
                    <div>
                        <p class="text-sm font-medium text-gray-700">Oferte HOT</p>
                        <p class="text-xs text-gray-400">Shfaqet me prioritet ne seksionin e ofertave</p>
                    </div>
                </label>
            </div>
        </div>
    </div>

    <div class="flex gap-3 pt-2">
        <button type="submit" class="btn-primary">Ruaj Oferten</button>
        <a href="{{ route('admin.offers.index') }}" class="btn-ghost">Anullo</a>
    </div>
</form>

@endsection
