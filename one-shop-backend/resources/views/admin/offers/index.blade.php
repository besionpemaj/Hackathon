@extends('layouts.admin')

@section('title', 'Ofertat')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-900">Ofertat</h1>
    <a href="{{ route('admin.offers.create') }}" class="bg-primary text-white px-4 py-2 rounded-lg text-sm hover:bg-primary-dark">+ Krijo Oferte</a>
</div>

<div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="text-left px-4 py-3 font-medium text-gray-600">Produkti</th>
                <th class="text-left px-4 py-3 font-medium text-gray-600">Targetimi</th>
                <th class="text-left px-4 py-3 font-medium text-gray-600">Zbritja %</th>
                <th class="text-left px-4 py-3 font-medium text-gray-600">Periudha</th>
                <th class="text-left px-4 py-3 font-medium text-gray-600">Etiketa</th>
                <th class="text-left px-4 py-3 font-medium text-gray-600">Aktiv</th>
                <th class="text-left px-4 py-3 font-medium text-gray-600">Veprime</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($offers as $offer)
            <tr>
                <td class="px-4 py-3 font-medium text-gray-900">{{ $offer->product->name }}</td>
                <td class="px-4 py-3 text-xs">
                    <div class="space-y-1">
                        @if($offer->target_plan_type)
                            <span class="inline-block bg-primary/10 text-primary px-2 py-0.5 rounded">{{ ucfirst($offer->target_plan_type) }}</span>
                        @endif
                        @if($offer->min_loyalty_months > 0)
                            <span class="inline-block bg-amber-50 text-amber-700 px-2 py-0.5 rounded">{{ $offer->min_loyalty_months }}+ muaj</span>
                        @endif
                        @if(!$offer->target_plan_type && $offer->min_loyalty_months <= 0)
                            <span class="text-gray-400">Te gjithe</span>
                        @endif
                    </div>
                </td>
                <td class="px-4 py-3 text-primary font-medium">{{ $offer->custom_discount }}%</td>
                <td class="px-4 py-3 text-gray-600 text-xs">{{ $offer->start_date->format('d/m/Y') }} - {{ $offer->end_date->format('d/m/Y') }}</td>
                <td class="px-4 py-3">
                    @if($offer->label)
                        <span class="text-xs font-medium bg-orange-50 text-orange-600 px-2 py-1 rounded">{{ $offer->label }}</span>
                    @endif
                    @if($offer->is_hot)
                        <span class="text-orange-500 text-xs font-bold ml-1">HOT</span>
                    @endif
                </td>
                <td class="px-4 py-3">
                    <span class="{{ $offer->is_active ? 'text-green-600' : 'text-red-500' }} text-xs">{{ $offer->is_active ? 'Po' : 'Jo' }}</span>
                </td>
                <td class="px-4 py-3">
                    <div class="flex items-center gap-2">
                        <a href="{{ route('admin.offers.edit', $offer) }}" class="inline-flex items-center px-3 py-1.5 bg-primary/10 text-primary text-xs font-medium rounded-lg hover:bg-primary/20 transition">Ndrysho</a>
                        <form action="{{ route('admin.offers.destroy', $offer) }}" method="POST" class="inline" onsubmit="return confirm('Jeni te sigurt?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center px-3 py-1.5 bg-red-50 text-red-600 text-xs font-medium rounded-lg hover:bg-red-100 transition">Fshi</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="px-4 py-8 text-center text-gray-400">Nuk ka oferta ende.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $offers->links() }}
</div>
@endsection
