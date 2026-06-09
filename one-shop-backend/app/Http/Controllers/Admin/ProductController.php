<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function __construct(private ImageService $imageService) {}

    /**
     * Stored as specs["Karakteristikat"][key] = value so ComparePage.tsx
     * buildSpecMatrix renders them under one "Karakteristikat" section.
     */
    private string $specGroup = 'Karakteristikat';

    private array $comparisonSpecs = [
        'ekrani'    => 'Ekrani',
        'procesori' => 'Procesori',
        'ram'       => 'RAM',
        'ruajtja'   => 'Hapesira',
        'bateria'   => 'Bateria',
        'pesha'     => 'Pesha',
    ];

    /** "Black:#111111, Silver:#C0C0C0" → [['name'=>'Black','hex'=>'#111111'], …] */
    private function parseColorInput(?string $raw): array
    {
        if (!$raw) return [];
        $out = [];
        foreach (explode(',', $raw) as $piece) {
            $piece = trim($piece);
            if ($piece === '') continue;
            if (str_contains($piece, ':')) {
                [$name, $hex] = array_map('trim', explode(':', $piece, 2));
            } else {
                $name = $piece;
                $hex  = '#888888';
            }
            if ($name === '') continue;
            // Normalise hex
            if ($hex !== '' && $hex[0] !== '#') $hex = '#' . $hex;
            $out[] = ['name' => $name, 'hex' => $hex];
        }
        return $out;
    }

    /** "128 GB, 256 GB" → ['128 GB','256 GB'] */
    private function parseStorageInput(?string $raw): array
    {
        if (!$raw) return [];
        return array_values(array_filter(array_map('trim', explode(',', $raw)), fn($s) => $s !== ''));
    }

    public function index()
    {
        $products = Product::with('category')->orderBy('created_at', 'desc')->paginate(15);
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        $comparisonSpecs = $this->comparisonSpecs;
        return view('admin.products.create', compact('categories', 'comparisonSpecs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'brand'        => 'required|string|max:255',
            'category_id'  => 'required|exists:categories,id',
            'base_price'   => 'required|numeric|min:0',
            'description'  => 'nullable|string',
            'image_2d'     => 'nullable|image|max:15360',
            'rating'       => 'nullable|numeric|min:0|max:5',
            'review_count' => 'nullable|integer|min:0',
            'year'         => 'nullable|integer',
            'os'           => 'nullable|string|max:50',
            'is_featured'  => 'boolean',
            'is_trending'  => 'boolean',
        ]);

        if ($request->hasFile('image_2d')) {
            try {
                $validated['image_2d'] = $this->imageService->storeAsWebp(
                    $request->file('image_2d'), 'products/images'
                );
            } catch (\Throwable $e) {
                return back()->withInput()
                    ->withErrors(['image_2d' => 'Nuk u mund te konvertohej imazhi: ' . $e->getMessage()]);
            }
        }

        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_trending'] = $request->boolean('is_trending');

        $raw = array_filter($request->input('specs', []), fn($v) => $v !== null && $v !== '');
        $validated['specs'] = !empty($raw) ? [$this->specGroup => $raw] : null;

        $validated['colors']          = $this->parseColorInput($request->input('colors_input'));
        $validated['storage_options'] = $this->parseStorageInput($request->input('storage_options_input'));

        Product::create($validated);

        return redirect()->route('admin.products.index')->with('success', 'Produkti u krijua me sukses.');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        $comparisonSpecs = $this->comparisonSpecs;
        $currentSpecs = ($product->specs ?? [])[$this->specGroup] ?? [];
        $accessoryCategory = Category::where('slug', 'accessories')->first();
        $accessoryProducts = $accessoryCategory
            ? Product::where('category_id', $accessoryCategory->id)
                ->where('id', '!=', $product->id)
                ->orderBy('brand')->orderBy('name')->get()
            : collect();
        $currentAccessories = $product->accessories()->pluck('products.id')->toArray();

        return view('admin.products.edit', compact(
            'product', 'categories', 'comparisonSpecs', 'currentSpecs',
            'accessoryProducts', 'currentAccessories'
        ));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'brand'        => 'required|string|max:255',
            'category_id'  => 'required|exists:categories,id',
            'base_price'   => 'required|numeric|min:0',
            'description'  => 'nullable|string',
            'image_2d'     => 'nullable|image|max:15360',
            'rating'       => 'nullable|numeric|min:0|max:5',
            'review_count' => 'nullable|integer|min:0',
            'year'         => 'nullable|integer',
            'os'           => 'nullable|string|max:50',
            'is_featured'  => 'boolean',
            'is_trending'  => 'boolean',
            'accessories'  => 'nullable|array',
            'accessories.*'=> 'exists:products,id',
        ]);

        if ($request->hasFile('image_2d')) {
            try {
                $newPath = $this->imageService->storeAsWebp(
                    $request->file('image_2d'), 'products/images'
                );
            } catch (\Throwable $e) {
                return back()->withInput()
                    ->withErrors(['image_2d' => 'Nuk u mund te konvertohej imazhi: ' . $e->getMessage()]);
            }

            // Only delete the old image AFTER the new one has been successfully stored.
            if ($product->image_2d && !str_starts_with($product->image_2d, 'http')) {
                Storage::disk('public')->delete($product->image_2d);
            }
            $validated['image_2d'] = $newPath;
        }

        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_trending'] = $request->boolean('is_trending');

        $raw = array_filter($request->input('specs', []), fn($v) => $v !== null && $v !== '');
        $validated['specs'] = !empty($raw) ? [$this->specGroup => $raw] : null;

        $validated['colors']          = $this->parseColorInput($request->input('colors_input'));
        $validated['storage_options'] = $this->parseStorageInput($request->input('storage_options_input'));

        unset($validated['accessories']);
        $product->update($validated);

        if ($request->has('accessories')) {
            $product->accessories()->sync($request->input('accessories', []));
        } else {
            $product->accessories()->detach();
        }

        return redirect()->route('admin.products.index')->with('success', 'Produkti u perditesua me sukses.');
    }

    public function destroy(Product $product)
    {
        if ($product->image_2d) {
            Storage::disk('public')->delete($product->image_2d);
        }

        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Produkti u fshi me sukses.');
    }
}
