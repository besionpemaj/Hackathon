@extends('layouts.admin')
@section('title', 'Ndrysho Oferte')

@section('content')

<div class="flex items-center justify-between mb-6">
    <div>
        <p class="text-xs text-gray-400 font-medium mb-0.5"><a href="{{ route('admin.offers.index') }}" class="hover:text-primary">Ofertat</a> / Ndrysho</p>
        <h1 class="text-xl font-bold text-gray-900">{{ $offer->product->name }}</h1>
    </div>
    <span class="text-xs font-medium px-3 py-1.5 rounded-full {{ $offer->is_active ? 'bg-green-50 text-green-600' : 'bg-gray-100 text-gray-500' }}">
        {{ $offer->is_active ? 'Aktive' : 'Joaktive' }}
    </span>
</div>

<form action="{{ route('admin.offers.update', $offer) }}" method="POST" class="space-y-4 max-w-xl">
    @csrf
    @method('PUT')

    {{-- Produkti --}}
    <div class="form-section">
        <div class="form-section-header">
            <p class="text-sm font-semibold text-gray-700">Produkti</p>
        </div>
        <div class="form-section-body">
            <label class="field-label">Zgjidh produktin</label>
            <select name="product_id" required class="field-input">
                @foreach($products as $product)
                    <option value="{{ $product->id }}" {{ $offer->product_id == $product->id ? 'selected' : '' }}>{{ $product->brand }} {{ $product->name }}</option>
                @endforeach
            </select>
        </div>
    </div>

    {{-- Targetimi --}}
    <div class="form-section">
        <div class="form-section-header">
            <p class="text-sm font-semibold text-gray-700">Targetimi i perdoruesve</p>
        </div>
        <div class="form-section-body space-y-4">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="field-label">Tipi i planit</label>
                    <select name="target_plan_type" class="field-input">
                        <option value="">Te gjithe planet</option>
                        <option value="prepaid"  {{ old('target_plan_type', $offer->target_plan_type) === 'prepaid'  ? 'selected' : '' }}>Prepaid</option>
                        <option value="postpaid" {{ old('target_plan_type', $offer->target_plan_type) === 'postpaid' ? 'selected' : '' }}>Postpaid</option>
                    </select>
                </div>
                <div>
                    <label class="field-label">Min. muaj besnikerie</label>
                    <input type="number" name="min_loyalty_months" value="{{ old('min_loyalty_months', $offer->min_loyalty_months) }}" min="0" class="field-input">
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
                    <input type="number" name="custom_discount" value="{{ old('custom_discount', $offer->custom_discount) }}" step="1" min="0" max="50" required class="field-input pr-10">
                    <span class="absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-sm font-medium">%</span>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="field-label">Data Fillimit</label>
                    <input type="date" name="start_date" value="{{ old('start_date', $offer->start_date->format('Y-m-d')) }}" required class="field-input">
                </div>
                <div>
                    <label class="field-label">Data Mbarimit</label>
                    <input type="date" name="end_date" value="{{ old('end_date', $offer->end_date->format('Y-m-d')) }}" required class="field-input">
                </div>
            </div>
            <div>
                <label class="field-label">Etiketa</label>
                <input type="text" name="label" value="{{ old('label', $offer->label) }}" placeholder="p.sh. Vetem per ty" class="field-input">
            </div>
            <div class="grid grid-cols-2 gap-4 pt-1">
                <label class="flex items-center gap-3 cursor-pointer">
                    <span class="relative flex items-center">
                        <input type="checkbox" name="is_hot" value="1" {{ $offer->is_hot ? 'checked' : '' }} class="sr-only peer">
                        <div class="w-9 h-5 bg-gray-200 peer-checked:bg-orange-500 rounded-full transition"></div>
                        <div class="absolute left-0.5 top-0.5 w-4 h-4 bg-white rounded-full shadow transition peer-checked:translate-x-4"></div>
                    </span>
                    <div>
                        <p class="text-sm font-medium text-gray-700">HOT</p>
                        <p class="text-xs text-gray-400">Prioritet ne liste</p>
                    </div>
                </label>
                <label class="flex items-center gap-3 cursor-pointer">
                    <span class="relative flex items-center">
                        <input type="checkbox" name="is_active" value="1" {{ $offer->is_active ? 'checked' : '' }} class="sr-only peer">
                        <div class="w-9 h-5 bg-gray-200 peer-checked:bg-green-500 rounded-full transition"></div>
                        <div class="absolute left-0.5 top-0.5 w-4 h-4 bg-white rounded-full shadow transition peer-checked:translate-x-4"></div>
                    </span>
                    <div>
                        <p class="text-sm font-medium text-gray-700">Aktive</p>
                        <p class="text-xs text-gray-400">E dukshme ne app</p>
                    </div>
                </label>
            </div>
        </div>
    </div>

    <div class="flex gap-3 pt-2">
        <button type="submit" class="btn-primary">Ruaj Ndryshimet</button>
        <a href="{{ route('admin.offers.index') }}" class="btn-ghost">Anullo</a>
    </div>
</form>

@endsection
