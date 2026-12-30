<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StoreController extends Controller
{
    public function home(): View
    {
        $rootCategories = Category::query()
            ->roots()
            ->with(['children' => fn ($q) => $q->withCount([
                'products' => fn ($pq) => $pq->where('is_active', true),
            ])->orderBy('name')])
            ->orderBy('name')
            ->get();

        $popularCategories = Category::query()
            ->whereNotNull('parent_id')
            ->with('parent')
            ->withCount([
                'products' => fn ($q) => $q->where('is_active', true),
            ])
            ->orderByDesc('products_count')
            ->orderBy('name')
            ->take(6)
            ->get();

        $latestProducts = Product::query()
            ->with(['category.parent', 'variants'])
            ->where('is_active', true)
            ->latest()
            ->take(8)
            ->get();

        return view('store.home', compact('rootCategories', 'popularCategories', 'latestProducts'));
    }

    public function index(Request $request): View
    {
        $query = Product::query()
            ->with(['category.parent', 'variants'])
            ->where('is_active', true);

        $activeCategory = null;
        if ($categorySlug = trim((string) $request->string('category'))) {
            $activeCategory = Category::query()
                ->with('children', 'parent')
                ->where('slug', $categorySlug)
                ->first();

            if ($activeCategory) {
                $categoryIds = collect([$activeCategory->id])
                    ->merge($activeCategory->children->pluck('id'))
                    ->all();
                $query->whereIn('category_id', $categoryIds);
            }
        }

        if ($search = trim((string) $request->string('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('min_price') && is_numeric($request->input('min_price'))) {
            $query->where('price', '>=', max(0, (int) $request->input('min_price')));
        }

        if ($request->filled('max_price') && is_numeric($request->input('max_price'))) {
            $query->where('price', '<=', max(0, (int) $request->input('max_price')));
        }

        $color = trim((string) $request->string('color'));
        $size = trim((string) $request->string('size'));
        $inStockOnly = $request->boolean('in_stock');

        if ($color !== '' || $size !== '' || $inStockOnly) {
            $query->whereHas('variants', function ($vq) use ($color, $size, $inStockOnly) {
                if ($color !== '') {
                    $vq->where('color', $color);
                }
                if ($size !== '') {
                    $vq->where('size', $size);
                }
                if ($inStockOnly) {
                    $vq->where('stock', '>', 0);
                }
            });
        }

        $sort = $request->string('sort')->toString();
        match ($sort) {
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            default => $query->latest(),
        };

        $products = $query->paginate(12)->withQueryString();

        $categories = Category::query()
            ->roots()
            ->with(['children' => fn ($q) => $q->withCount([
                'products' => fn ($pq) => $pq->where('is_active', true),
            ])->orderBy('name')])
            ->orderBy('name')
            ->get();

        $availableColors = ProductVariant::query()
            ->whereHas('product', fn ($q) => $q->where('is_active', true))
            ->distinct()
            ->orderBy('color')
            ->pluck('color');

        $availableSizes = ProductVariant::query()
            ->whereHas('product', fn ($q) => $q->where('is_active', true))
            ->distinct()
            ->orderBy('size')
            ->pluck('size');

        return view('store.products.index', compact(
            'products',
            'categories',
            'activeCategory',
            'availableColors',
            'availableSizes',
            'sort',
        ));
    }

    public function show(string $slug): View
    {
        $product = Product::query()
            ->with(['category.parent', 'variants' => fn ($q) => $q->orderBy('color')->orderBy('size')])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $relatedCategoryIds = collect([$product->category_id]);
        if ($product->category?->parent_id) {
            $siblingIds = Category::query()
                ->where('parent_id', $product->category->parent_id)
                ->pluck('id');
            $relatedCategoryIds = $relatedCategoryIds->merge($siblingIds);
        }

        $relatedProducts = Product::query()
            ->with(['category', 'variants'])
            ->where('is_active', true)
            ->where('id', '!=', $product->id)
            ->whereIn('category_id', $relatedCategoryIds->unique()->all())
            ->latest()
            ->take(4)
            ->get();

        $variantsPayload = $product->variants->map(fn (ProductVariant $v) => [
            'id' => $v->id,
            'color' => $v->color,
            'size' => $v->size,
            'stock' => (int) $v->stock,
        ])->values();

        return view('store.products.show', compact('product', 'relatedProducts', 'variantsPayload'));
    }
}
