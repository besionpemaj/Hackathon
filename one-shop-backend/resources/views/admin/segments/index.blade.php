@extends('layouts.admin')

@section('title', 'Segmentet dhe Zbritjet')

@section('content')
<h1 class="text-2xl font-bold text-gray-900 mb-2">Segmentet dhe Zbritjet</h1>
<p class="text-sm text-gray-500 mb-6">
    Cmimi final = cmimi baze - (formula plan/besnikeri + zbritja e llogarise + oferta speciale).
    Kufiri max: 50%.
</p>

{{-- ─── Plan segments (Prepaid / Postpaid) — formula only ─────────────── --}}
<h2 class="text-lg font-semibold text-gray-900 mb-3">Sipas planit</h2>

@foreach($planSegments as $segment)
@php $formula = $segment->discountFormula; @endphp
<div class="bg-white rounded-lg border border-gray-200 p-6 mb-6">
    <div class="flex justify-between items-center mb-4">
        <div>
            <h3 class="text-base font-semibold text-gray-900">{{ $segment->name }}</h3>
            <p class="text-sm text-gray-500">{{ $segment->description }}</p>
        </div>
        <span class="text-xs bg-primary/10 text-primary px-3 py-1 rounded-full font-medium">{{ $segment->slug }}</span>
    </div>

    <h4 class="text-sm font-semibold text-gray-700 mb-3">Formula e zbritjes (plan + besnikeri)</h4>
    @if($formula)
        <div class="bg-primary/5 rounded-lg p-4 mb-3">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-3">
                <div>
                    <p class="text-xs text-gray-500">Baze %</p>
                    <p class="text-lg font-bold text-primary">{{ (float)$formula->base_percentage }}%</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Rritje / vit</p>
                    <p class="text-lg font-bold text-gray-900">+{{ (float)$formula->yearly_increment }}%</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Max vite</p>
                    <p class="text-lg font-bold text-gray-900">{{ $formula->max_years }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Max zbritje</p>
                    <p class="text-lg font-bold text-gray-900">{{ (float)$formula->max_discount }}%</p>
                </div>
            </div>
            <p class="text-xs text-gray-500 mb-3">
                Formula: <span class="font-mono text-gray-700">zbritja = {{ (float)$formula->base_percentage }}% + (vite * {{ (float)$formula->yearly_increment }}%)</span>, max {{ (float)$formula->max_discount }}%
            </p>
            <div class="flex flex-wrap gap-2 mb-3">
                @for($y = 0; $y <= $formula->max_years; $y++)
                    @php $calc = min($formula->base_percentage + ($y * $formula->yearly_increment), $formula->max_discount); @endphp
                    <span class="text-xs bg-white border border-gray-200 px-2 py-1 rounded">{{ $y }}v = {{ round($calc, 1) }}%</span>
                @endfor
            </div>
            <div class="flex gap-2">
                <button type="button" onclick="document.getElementById('formula-edit-{{ $segment->id }}').classList.toggle('hidden')" class="inline-flex items-center px-3 py-1.5 bg-primary/10 text-primary text-xs font-medium rounded-lg hover:bg-primary/20 transition">Ndrysho</button>
                <form action="{{ route('admin.segments.formula.destroy', $formula) }}" method="POST" class="inline" onsubmit="return confirm('Jeni te sigurt?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center px-3 py-1.5 bg-red-50 text-red-600 text-xs font-medium rounded-lg hover:bg-red-100 transition">Fshi formulen</button>
                </form>
            </div>
        </div>
        <div id="formula-edit-{{ $segment->id }}" class="hidden">
    @endif

    <form action="{{ route('admin.segments.formula.store') }}" method="POST" class="grid grid-cols-2 md:grid-cols-5 gap-3 items-end">
        @csrf
        <input type="hidden" name="segment_id" value="{{ $segment->id }}">
        <div>
            <label class="text-xs text-gray-500 block mb-1">Baze %</label>
            <input type="number" name="base_percentage" value="{{ $formula ? (float)$formula->base_percentage : '5' }}" step="0.5" min="0" max="50" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
        </div>
        <div>
            <label class="text-xs text-gray-500 block mb-1">Rritje per vit %</label>
            <input type="number" name="yearly_increment" value="{{ $formula ? (float)$formula->yearly_increment : '2' }}" step="0.5" min="0" max="20" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
        </div>
        <div>
            <label class="text-xs text-gray-500 block mb-1">Max vite</label>
            <input type="number" name="max_years" value="{{ $formula ? $formula->max_years : '10' }}" min="1" max="50" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
        </div>
        <div>
            <label class="text-xs text-gray-500 block mb-1">Max zbritje %</label>
            <input type="number" name="max_discount" value="{{ $formula ? (float)$formula->max_discount : '30' }}" step="0.5" min="0" max="50" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
        </div>
        <div>
            <button type="submit" class="bg-primary text-white px-4 py-2 rounded-lg text-sm hover:bg-primary-dark w-full">{{ $formula ? 'Perditeso' : 'Ruaj formulen' }}</button>
        </div>
    </form>

    @if($formula)
        </div>
    @endif
</div>
@endforeach

{{-- ─── Account-type segments (Personal / Business) — manual % per group ── --}}
<h2 class="text-lg font-semibold text-gray-900 mt-8 mb-3">Sipas tipit te llogarise</h2>
<p class="text-xs text-gray-500 mb-4">
    Kjo zbritje shtohet mbi formulen e mesiperme dhe aplikohet automatikisht
    ne bazen e tipit te llogarise se perdoruesit (personal ose biznes).
</p>

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    @foreach($accountSegments as $segment)
    <div class="bg-white rounded-lg border border-gray-200 p-5">
        <div class="flex justify-between items-center mb-3">
            <div>
                <h3 class="text-base font-semibold text-gray-900">{{ $segment->name }}</h3>
                <p class="text-xs text-gray-500">{{ $segment->description }}</p>
            </div>
            <span class="text-xs bg-primary/10 text-primary px-3 py-1 rounded-full font-medium">{{ $segment->slug }}</span>
        </div>

        <form action="{{ route('admin.segments.account.update', $segment) }}" method="POST" class="flex items-end gap-3">
            @csrf
            @method('PATCH')
            <div class="flex-1">
                <label class="text-xs text-gray-500 block mb-1">Zbritje per kete grup (%)</label>
                <input type="number" name="account_discount_percent"
                       value="{{ (float)$segment->account_discount_percent }}"
                       step="0.5" min="0" max="50" required
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
            </div>
            <button type="submit" class="bg-primary text-white px-4 py-2 rounded-lg text-sm hover:bg-primary-dark whitespace-nowrap">Ruaj</button>
        </form>
    </div>
    @endforeach
</div>
@endsection
