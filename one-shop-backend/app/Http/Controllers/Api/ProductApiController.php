<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Category;
use App\Models\DemoUser;
use App\Models\Offer;
use App\Models\Product;
use App\Services\DiscountService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductApiController extends Controller
{
    public function __construct(private DiscountService $discountService) {}

    /** Return the image_2d value as a usable URL. External URLs pass through; local paths get the storage prefix. */
    private function imgUrl(?string $path): ?string
    {
        if (!$path) return null;
        return str_starts_with($path, 'http') ? $path : asset('storage/' . $path);
    }

    public function index(Request $request): JsonResponse
    {
        $query = Product::with('category');

        if ($request->has('category')) {
            $query->whereHas('category', fn($q) => $q->where('slug', $request->category));
        }
        if ($request->has('brand')) {
            $query->where('brand', $request->brand);
        }
        if ($request->has('os')) {
            $query->where('os', $request->os);
        }
        if ($request->has('year')) {
            $query->where('year', $request->year);
        }
        if ($request->has('max_price')) {
            $query->where('base_price', '<=', $request->max_price);
        }
        if ($request->boolean('trending')) {
            $query->where('is_trending', true);
        }
        if ($request->boolean('featured')) {
            $query->where('is_featured', true);
        }

        $products = $query->orderBy('created_at', 'desc')->get();
        $user = $request->has('user_id') ? DemoUser::find($request->user_id) : null;

        $result = $products->map(function ($product) use ($user) {
            $pricing = $this->discountService->computePrice($product, $user);
            return [
                'id' => $product->id,
                'name' => $product->name,
                'brand' => $product->brand,
                'category' => $product->category->name,
                'category_slug' => $product->category->slug,
                'image_2d' => $this->imgUrl($product->image_2d),
                'has_3d' => $product->has3dModel(),
                'rating' => (float) $product->rating,
                'review_count' => $product->review_count,
                'year' => $product->year,
                'os' => $product->os,
                'is_featured' => $product->is_featured,
                'is_trending' => $product->is_trending,
                'pricing' => $pricing,
            ];
        });

        return response()->json(['data' => $result]);
    }

    public function show(Request $request, Product $product): JsonResponse
    {
        $product->load(['category', 'accessories.category']);
        $user = $request->has('user_id') ? DemoUser::find($request->user_id) : null;

        $pricing = $this->discountService->computePrice($product, $user);

        // For prepaid users show what they would pay as postpaid (teaser)
        $postpaidTeaser = null;
        if ($user && $user->plan_type === 'prepaid') {
            $postpaidSegment = \App\Models\UserSegment::where('slug', 'postpaid')->first();
            if ($postpaidSegment) {
                // Simulate a postpaid user with the same loyalty duration
                $fakePostpaid = new \App\Models\DemoUser([
                    'plan_type'       => 'postpaid',
                    'loyalty_months'  => $user->loyalty_months,
                    'account_created_at' => $user->account_created_at,
                ]);
                $postpaidTeaser = $this->discountService->computePrice($product, $fakePostpaid);
            }
        }

        $accessories = $product->accessories->take(3)->map(function ($acc) use ($user) {
            $accPricing = $this->discountService->computePrice($acc, $user);
            return [
                'id' => $acc->id,
                'name' => $acc->name,
                'brand' => $acc->brand,
                'image_2d' => $this->imgUrl($acc->image_2d),
                'pricing' => $accPricing,
            ];
        });

        $specs = $product->specs ?? [];

        return response()->json([
            'data' => [
                'id' => $product->id,
                'name' => $product->name,
                'brand' => $product->brand,
                'category' => $product->category->name,
                'description' => $product->description,
                'image_2d' => $this->imgUrl($product->image_2d),
                'model_3d_url' => $product->model_3d_url ? $this->imgUrl($product->model_3d_url) : null,
                'has_3d' => $product->has3dModel(),
                'rating' => (float) $product->rating,
                'review_count' => $product->review_count,
                'year' => $product->year,
                'os' => $product->os,
                'specs' => $specs,
                'colors' => $product->colors ?? [],
                'storage_options' => $product->storage_options ?? [],
                'pricing' => $pricing,
                'postpaid_teaser' => $postpaidTeaser,
                'accessories' => $accessories,
            ],
        ]);
    }

    public function categories(): JsonResponse
    {
        $categories = Category::withCount('products')->get()->map(fn($cat) => [
            'id' => $cat->id,
            'name' => $cat->name,
            'slug' => $cat->slug,
            'icon' => $cat->icon,
            'items_count' => $cat->products_count,
        ]);

        return response()->json(['data' => $categories]);
    }

    public function offers(Request $request): JsonResponse
    {
        $query = Offer::with('product')
            ->where('is_active', true)
            ->where('start_date', '<=', now())
            ->where('end_date', '>=', now());

        if ($request->has('segment')) {
            $query->where(function ($q) use ($request) {
                $q->whereHas('segment', fn($sq) => $sq->where('slug', $request->segment))
                    ->orWhereNull('segment_id');
            });
        }

        $offers = $query->orderBy('is_hot', 'desc')->get();
        $user = $request->has('user_id') ? DemoUser::find($request->user_id) : null;

        $result = $offers
            ->filter(fn($offer) => $offer->appliesToUser($user))
            ->values()
            ->map(function ($offer) use ($user) {
                $pricing = $this->discountService->computePrice($offer->product, $user);
                return [
                    'id' => $offer->id,
                    'product' => [
                        'id' => $offer->product->id,
                        'name' => $offer->product->name,
                        'brand' => $offer->product->brand,
                        'image_2d' => $this->imgUrl($offer->product->image_2d),
                    ],
                    'custom_discount' => (float) $offer->custom_discount,
                    'is_hot' => $offer->is_hot,
                    'label' => $offer->label,
                    'target_plan_type' => $offer->target_plan_type,
                    'min_loyalty_months' => $offer->min_loyalty_months,
                    'end_date' => $offer->end_date->format('Y-m-d'),
                    'pricing' => $pricing,
                ];
            });

        return response()->json(['data' => $result]);
    }

    public function featured(Request $request): JsonResponse
    {
        $products = Product::where('is_featured', true)->with('category')->get();
        $user = $request->has('user_id') ? DemoUser::find($request->user_id) : null;

        $result = $products->map(function ($product) use ($user) {
            $pricing = $this->discountService->computePrice($product, $user);
            return [
                'id' => $product->id,
                'name' => $product->name,
                'brand' => $product->brand,
                'image_2d' => $this->imgUrl($product->image_2d),
                'pricing' => $pricing,
            ];
        });

        return response()->json(['data' => $result]);
    }

    public function banners(): JsonResponse
    {
        $banners = Banner::where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->map(fn($b) => [
                'id' => $b->id,
                'title' => $b->title,
                'subtitle' => $b->subtitle,
                'image' => $this->imgUrl($b->image),
                'link_url' => $b->link_url,
                'link_text' => $b->link_text,
            ]);

        return response()->json(['data' => $banners]);
    }

    public function userProfile(DemoUser $user): JsonResponse
    {
        return response()->json([
            'data' => [
                'id' => $user->id,
                'name' => $user->name,
                'phone_number' => $user->phone_number,
                'plan_type' => $user->plan_type,
                'account_created_at' => $user->account_created_at->format('Y-m-d'),
                'loyalty_months' => $user->loyalty_months,
            ],
        ]);
    }

    public function demoUsers(): JsonResponse
    {
        $users = DemoUser::all()->map(fn($u) => [
            'id' => $u->id,
            'name' => $u->name,
            'phone_number' => $u->phone_number,
            'plan_type' => $u->plan_type,
            'account_type' => $u->account_type ?? 'personal',
            'loyalty_months' => $u->loyalty_months,
        ]);

        return response()->json(['data' => $users]);
    }

    /**
     * Single-call image manifest. The frontend hits this once on app boot
     * and preloads everything in parallel so subsequent <img> renders are
     * served from the browser cache instantly.
     */
    public function imageManifest(): JsonResponse
    {
        $products = Product::whereNotNull('image_2d')
            ->get(['id', 'name', 'brand', 'image_2d'])
            ->map(fn($p) => [
                'id'     => $p->id,
                'kind'   => 'product',
                'name'   => $p->brand . ' ' . $p->name,
                'url'    => $this->imgUrl($p->image_2d),
            ]);

        $banners = Banner::whereNotNull('image')
            ->where('is_active', true)
            ->get(['id', 'title', 'image'])
            ->map(fn($b) => [
                'id'     => $b->id,
                'kind'   => 'banner',
                'name'   => $b->title,
                'url'    => $this->imgUrl($b->image),
            ]);

        $images = $products->concat($banners)->values();

        return response()->json([
            'data'  => $images,
            'count' => $images->count(),
        ]);
    }
}
