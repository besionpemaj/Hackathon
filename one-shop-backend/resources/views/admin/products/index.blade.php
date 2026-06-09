@extends('layouts.admin')

@section('title', 'Produktet')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-900">Produktet</h1>
    <a href="{{ route('admin.products.create') }}" class="bg-primary text-white px-4 py-2 rounded-lg text-sm hover:bg-primary-dark">+ Shto Produkt</a>
</div>

<div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="text-left px-4 py-3 font-medium text-gray-600">Imazhi</th>
                <th class="text-left px-4 py-3 font-medium text-gray-600">Emri</th>
                <th class="text-left px-4 py-3 font-medium text-gray-600">Marka</th>
                <th class="text-left px-4 py-3 font-medium text-gray-600">Kategoria</th>
                <th class="text-left px-4 py-3 font-medium text-gray-600">Cmimi</th>
                <th class="text-left px-4 py-3 font-medium text-gray-600">3D</th>
                <th class="text-left px-4 py-3 font-medium text-gray-600">Veprime</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($products as $product)
            <tr>
                <td class="px-4 py-3">
                    @if($product->image_2d)
                        <img src="{{ Storage::url($product->image_2d) }}" class="w-10 h-10 object-cover rounded" alt="">
                    @else
                        <div class="w-10 h-10 bg-gray-100 rounded flex items-center justify-center text-gray-400 text-xs">N/A</div>
                    @endif
                </td>
                <td class="px-4 py-3 font-medium text-gray-900">{{ $product->name }}</td>
                <td class="px-4 py-3 text-gray-600">{{ $product->brand }}</td>
                <td class="px-4 py-3 text-gray-600">{{ $product->category->name }}</td>
                <td class="px-4 py-3 text-gray-900 font-medium">{{ number_format($product->base_price, 0) }} L</td>
                <td class="px-4 py-3">
                    @if($product->model_3d_url)
                        <span class="text-green-600 text-xs font-medium bg-green-50 px-2 py-1 rounded">Po</span>
                    @else
                        <span class="text-gray-400 text-xs">Jo</span>
                    @endif
                </td>
                <td class="px-4 py-3">
                    <div class="flex items-center gap-2">
                        <a href="{{ route('admin.products.edit', $product) }}" class="inline-flex items-center px-3 py-1.5 bg-primary/10 text-primary text-xs font-medium rounded-lg hover:bg-primary/20 transition">Ndrysho</a>
                        <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline" onsubmit="return confirm('Jeni te sigurt?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center px-3 py-1.5 bg-red-50 text-red-600 text-xs font-medium rounded-lg hover:bg-red-100 transition">Fshi</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="px-4 py-8 text-center text-gray-400">Nuk ka produkte ende.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $products->links() }}
</div>
@endsection
