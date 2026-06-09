@extends('layouts.admin')

@section('title', 'Banerat')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-900">Banerat</h1>
    <a href="{{ route('admin.banners.create') }}" class="bg-primary text-white px-4 py-2 rounded-lg text-sm hover:bg-primary-dark">+ Krijo Baner</a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
    @forelse($banners as $banner)
    <div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
        @if($banner->image)
            <img src="{{ Storage::url($banner->image) }}" class="w-full h-40 object-cover" alt="{{ $banner->title }}">
        @else
            <div class="w-full h-40 bg-gradient-to-r from-primary to-primary-dark flex items-center justify-center">
                <span class="text-white text-lg font-bold">{{ $banner->title }}</span>
            </div>
        @endif
        <div class="p-4">
            <div class="flex justify-between items-start mb-2">
                <div>
                    <h3 class="font-semibold text-gray-900">{{ $banner->title }}</h3>
                    @if($banner->subtitle)
                        <p class="text-sm text-gray-500">{{ $banner->subtitle }}</p>
                    @endif
                </div>
                <div class="flex items-center gap-1">
                    <span class="text-xs {{ $banner->is_active ? 'bg-green-50 text-green-600' : 'bg-red-50 text-red-500' }} px-2 py-0.5 rounded">{{ $banner->is_active ? 'Aktiv' : 'Joaktiv' }}</span>
                    <span class="text-xs bg-gray-100 text-gray-500 px-2 py-0.5 rounded">#{{ $banner->sort_order }}</span>
                </div>
            </div>
            @if($banner->link_url)
                <p class="text-xs text-gray-400 truncate mb-3">{{ $banner->link_url }}</p>
            @endif
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.banners.edit', $banner) }}" class="inline-flex items-center px-3 py-1.5 bg-primary/10 text-primary text-xs font-medium rounded-lg hover:bg-primary/20 transition">Ndrysho</a>
                <form action="{{ route('admin.banners.destroy', $banner) }}" method="POST" class="inline" onsubmit="return confirm('Jeni te sigurt?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center px-3 py-1.5 bg-red-50 text-red-600 text-xs font-medium rounded-lg hover:bg-red-100 transition">Fshi</button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="col-span-full bg-white rounded-lg border border-gray-200 p-8 text-center text-gray-400">
        Nuk ka banera ende. Krijoni banerin e pare.
    </div>
    @endforelse
</div>

<div class="mt-4">
    {{ $banners->links() }}
</div>
@endsection
