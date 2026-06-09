@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

<div class="flex items-center justify-between mb-8">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
        <p class="text-sm text-gray-400 mt-0.5">Mire se erdhet ne ONE Shop Admin</p>
    </div>
    <span class="text-xs text-gray-400 bg-white border border-gray-200 px-3 py-1.5 rounded-lg">{{ now()->format('d M Y, H:i') }}</span>
</div>

{{-- Stat cards --}}
<div class="grid grid-cols-3 gap-4 mb-8">
    <div class="bg-white rounded-2xl border border-gray-200 p-5 flex items-center gap-4">
        <div class="w-11 h-11 flex items-center justify-center rounded-xl bg-primary/10 text-primary text-xl flex-shrink-0">&#128241;</div>
        <div>
            <p class="text-2xl font-bold text-gray-900 leading-tight">{{ $stats['products'] }}</p>
            <p class="text-xs text-gray-400 mt-0.5">Produkte totale</p>
            <a href="{{ route('admin.products.index') }}" class="text-xs text-primary font-medium hover:underline">Shiko &rarr;</a>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 p-5 flex items-center gap-4">
        <div class="w-11 h-11 flex items-center justify-center rounded-xl bg-orange-50 text-orange-500 text-xl flex-shrink-0">&#9889;</div>
        <div>
            <p class="text-2xl font-bold text-gray-900 leading-tight">{{ $stats['active_offers'] }}</p>
            <p class="text-xs text-gray-400 mt-0.5">Oferta aktive</p>
            <a href="{{ route('admin.offers.index') }}" class="text-xs text-primary font-medium hover:underline">Shiko &rarr;</a>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 p-5 flex items-center gap-4">
        <div class="w-11 h-11 flex items-center justify-center rounded-xl bg-green-50 text-green-600 text-xl flex-shrink-0">&#128101;</div>
        <div>
            <p class="text-2xl font-bold text-gray-900 leading-tight">{{ $stats['users'] }}</p>
            <p class="text-xs text-gray-400 mt-0.5">Perdorues demo</p>
            <a href="{{ route('admin.users.index') }}" class="text-xs text-primary font-medium hover:underline">Shiko &rarr;</a>
        </div>
    </div>
</div>

{{-- Quick actions --}}
<div class="bg-white rounded-2xl border border-gray-200 p-6">
    <p class="text-sm font-semibold text-gray-700 mb-4">Veprime te shpejta</p>
    <div class="grid grid-cols-3 gap-3">
        <a href="{{ route('admin.products.create') }}"
           class="group flex items-center gap-3 p-4 rounded-xl border border-gray-200 hover:border-primary/40 hover:bg-primary/5 transition">
            <span class="w-9 h-9 flex-shrink-0 flex items-center justify-center rounded-lg bg-primary/10 text-primary font-bold text-lg group-hover:bg-primary group-hover:text-white transition">+</span>
            <div>
                <p class="text-sm font-semibold text-gray-800">Shto Produkt</p>
                <p class="text-xs text-gray-400">Produkt i ri ne katalog</p>
            </div>
        </a>

        <a href="{{ route('admin.offers.create') }}"
           class="group flex items-center gap-3 p-4 rounded-xl border border-gray-200 hover:border-orange-200 hover:bg-orange-50 transition">
            <span class="w-9 h-9 flex-shrink-0 flex items-center justify-center rounded-lg bg-orange-50 text-orange-500 text-lg group-hover:bg-orange-500 group-hover:text-white transition">&#9889;</span>
            <div>
                <p class="text-sm font-semibold text-gray-800">Krijo Oferte</p>
                <p class="text-xs text-gray-400">Oferte e re per klientet</p>
            </div>
        </a>

        <a href="{{ route('admin.users.create') }}"
           class="group flex items-center gap-3 p-4 rounded-xl border border-gray-200 hover:border-green-200 hover:bg-green-50 transition">
            <span class="w-9 h-9 flex-shrink-0 flex items-center justify-center rounded-lg bg-green-50 text-green-600 font-bold text-lg group-hover:bg-green-600 group-hover:text-white transition">+</span>
            <div>
                <p class="text-sm font-semibold text-gray-800">Shto Perdorues</p>
                <p class="text-xs text-gray-400">Perdorues demo i ri</p>
            </div>
        </a>
    </div>
</div>

@endsection
