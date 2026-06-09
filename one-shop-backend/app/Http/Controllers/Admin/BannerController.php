<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BannerController extends Controller
{
    public function __construct(private ImageService $imageService) {}

    public function index()
    {
        $banners = Banner::orderBy('sort_order')->orderBy('created_at', 'desc')->paginate(15);
        return view('admin.banners.index', compact('banners'));
    }

    public function create()
    {
        return view('admin.banners.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'image' => 'nullable|image|max:15360',
            'link_url' => 'nullable|string|max:500',
            'link_text' => 'nullable|string|max:100',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        if ($request->hasFile('image')) {
            try {
                $validated['image'] = $this->imageService->storeAsWebp(
                    $request->file('image'), 'banners', 1200
                );
            } catch (\Throwable $e) {
                return back()->withInput()
                    ->withErrors(['image' => 'Nuk u mund te konvertohej imazhi: ' . $e->getMessage()]);
            }
        }

        $validated['is_active'] = true;
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        Banner::create($validated);

        return redirect()->route('admin.banners.index')->with('success', 'Baneri u krijua me sukses.');
    }

    public function edit(Banner $banner)
    {
        return view('admin.banners.edit', compact('banner'));
    }

    public function update(Request $request, Banner $banner)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'image' => 'nullable|image|max:15360',
            'link_url' => 'nullable|string|max:500',
            'link_text' => 'nullable|string|max:100',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('image')) {
            try {
                $newPath = $this->imageService->storeAsWebp(
                    $request->file('image'), 'banners', 1200
                );
            } catch (\Throwable $e) {
                return back()->withInput()
                    ->withErrors(['image' => 'Nuk u mund te konvertohej imazhi: ' . $e->getMessage()]);
            }

            if ($banner->image && !str_starts_with($banner->image, 'http')) {
                Storage::disk('public')->delete($banner->image);
            }
            $validated['image'] = $newPath;
        }

        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        $banner->update($validated);

        return redirect()->route('admin.banners.index')->with('success', 'Baneri u perditesua me sukses.');
    }

    public function destroy(Banner $banner)
    {
        if ($banner->image) {
            Storage::disk('public')->delete($banner->image);
        }

        $banner->delete();

        return redirect()->route('admin.banners.index')->with('success', 'Baneri u fshi me sukses.');
    }
}
