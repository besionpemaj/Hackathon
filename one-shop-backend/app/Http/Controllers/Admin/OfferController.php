<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Offer;
use App\Models\Product;
use Illuminate\Http\Request;

class OfferController extends Controller
{
    public function index()
    {
        $offers = Offer::with('product')->orderBy('created_at', 'desc')->paginate(15);
        return view('admin.offers.index', compact('offers'));
    }

    public function create()
    {
        $products = Product::all();
        return view('admin.offers.create', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id'         => 'required|exists:products,id',
            'target_plan_type'   => 'nullable|in:prepaid,postpaid',
            'min_loyalty_months' => 'nullable|integer|min:0',
            'custom_discount'    => 'required|numeric|min:0|max:50',
            'start_date'         => 'required|date',
            'end_date'           => 'required|date|after_or_equal:start_date',
            'is_hot'             => 'boolean',
            'label'              => 'nullable|string|max:255',
        ]);

        $validated['is_hot']             = $request->boolean('is_hot');
        $validated['is_active']          = true;
        $validated['min_loyalty_months'] = $validated['min_loyalty_months'] ?? 0;

        Offer::create($validated);

        return redirect()->route('admin.offers.index')->with('success', 'Oferta u krijua me sukses.');
    }

    public function edit(Offer $offer)
    {
        $products = Product::all();
        return view('admin.offers.edit', compact('offer', 'products'));
    }

    public function update(Request $request, Offer $offer)
    {
        $validated = $request->validate([
            'product_id'         => 'required|exists:products,id',
            'target_plan_type'   => 'nullable|in:prepaid,postpaid',
            'min_loyalty_months' => 'nullable|integer|min:0',
            'custom_discount'    => 'required|numeric|min:0|max:50',
            'start_date'         => 'required|date',
            'end_date'           => 'required|date|after_or_equal:start_date',
            'is_hot'             => 'boolean',
            'label'              => 'nullable|string|max:255',
            'is_active'          => 'boolean',
        ]);

        $validated['is_hot']             = $request->boolean('is_hot');
        $validated['is_active']          = $request->boolean('is_active');
        $validated['min_loyalty_months'] = $validated['min_loyalty_months'] ?? 0;

        $offer->update($validated);

        return redirect()->route('admin.offers.index')->with('success', 'Oferta u perditesua me sukses.');
    }

    public function destroy(Offer $offer)
    {
        $offer->delete();
        return redirect()->route('admin.offers.index')->with('success', 'Oferta u fshi me sukses.');
    }
}
