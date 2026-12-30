<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Support\SlugHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $query = Product::query()->with(['category.parent', 'variants']);

        if ($search = trim((string) $request->string('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        if ($categoryId = $request->integer('category_id')) {
            $query->where('category_id', $categoryId);
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->string('status')->toString() === 'active');
        }

        $products = $query->latest()->paginate(12)->withQueryString();
        $categories = Category::query()->with('parent')->orderBy('name')->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create(): View
    {
        $categories = Category::query()
            ->with('parent')
            ->orderByRaw('parent_id IS NULL')
            ->orderBy('name')
            ->get();

        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateProduct($request);
        $variants = $this->normalizeVariants($request->input('variants', []));

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        $slugSource = filled($validated['slug'] ?? null) ? $validated['slug'] : $validated['name'];
        $slug = SlugHelper::unique(Product::class, $slugSource, null, 'product');

        $product = DB::transaction(function () use ($validated, $variants, $imagePath, $slug) {
            $product = Product::query()->create([
                'category_id' => $validated['category_id'],
                'name' => $validated['name'],
                'slug' => $slug,
                'description' => $validated['description'] ?? null,
                'price' => $validated['price'],
                'image' => $imagePath,
                'is_active' => $validated['is_active'],
            ]);

            if ($variants !== []) {
                $product->variants()->createMany($variants);
            }

            return $product;
        });

        return redirect()->route('admin.products.index')
            ->with('success', 'محصول «'.$product->name.'» با موفقیت به فروشگاه اضافه شد.');
    }

    public function edit(Product $product): View
    {
        $product->load('variants');
        $categories = Category::query()
            ->with('parent')
            ->orderByRaw('parent_id IS NULL')
            ->orderBy('name')
            ->get();

        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $this->validateProduct($request);
        $variants = $this->normalizeVariants($request->input('variants', []));

        $imagePath = $product->image;
        $oldImageToDelete = null;

        if ($request->boolean('remove_image') && $imagePath) {
            $oldImageToDelete = $imagePath;
            $imagePath = null;
        }

        if ($request->hasFile('image')) {
            if ($product->image) {
                $oldImageToDelete = $product->image;
            }
            $imagePath = $request->file('image')->store('products', 'public');
        }

        $slugSource = filled($validated['slug'] ?? null) ? $validated['slug'] : $validated['name'];
        $slug = SlugHelper::unique(Product::class, $slugSource, $product->id, 'product');

        DB::transaction(function () use ($product, $validated, $variants, $imagePath, $slug) {
            $product->update([
                'category_id' => $validated['category_id'],
                'name' => $validated['name'],
                'slug' => $slug,
                'description' => $validated['description'] ?? null,
                'price' => $validated['price'],
                'image' => $imagePath,
                'is_active' => $validated['is_active'],
            ]);

            $product->variants()->delete();
            if ($variants !== []) {
                $product->variants()->createMany($variants);
            }
        });

        if ($oldImageToDelete && $oldImageToDelete !== $imagePath && Storage::disk('public')->exists($oldImageToDelete)) {
            Storage::disk('public')->delete($oldImageToDelete);
        }

        return redirect()->route('admin.products.index')
            ->with('success', 'اطلاعات محصول «'.$product->name.'» با موفقیت به‌روزرسانی شد.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $name = $product->name;
        $image = $product->image;

        $product->delete();

        if ($image && Storage::disk('public')->exists($image)) {
            Storage::disk('public')->delete($image);
        }

        return redirect()->route('admin.products.index')
            ->with('success', 'محصول «'.$name.'» با موفقیت حذف شد.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateProduct(Request $request): array
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:180'],
            'slug' => ['nullable', 'string', 'max:180'],
            'price' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string', 'max:5000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'remove_image' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'variants' => ['nullable', 'array'],
            'variants.*.color' => ['nullable', 'string', 'max:60'],
            'variants.*.size' => ['nullable', 'string', 'max:30'],
            'variants.*.stock' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        return $validated;
    }

    /**
     * Filter out empty variant rows, validate completeness, and prevent duplicate color+size pairs.
     *
     * @param  mixed  $rawVariants
     * @return array<int, array{color:string, size:string, stock:int}>
     */
    private function normalizeVariants(mixed $rawVariants): array
    {
        if (! is_array($rawVariants)) {
            return [];
        }

        $variants = [];
        $seen = [];

        foreach ($rawVariants as $index => $row) {
            if (! is_array($row)) {
                continue;
            }

            $color = trim((string) ($row['color'] ?? ''));
            $size = trim((string) ($row['size'] ?? ''));
            $stockRaw = $row['stock'] ?? '';

            if ($color === '' && $size === '' && ($stockRaw === '' || $stockRaw === null)) {
                continue;
            }

            if ($color === '' || $size === '') {
                throw ValidationException::withMessages([
                    "variants.{$index}.color" => 'در هر ردیف تنوع محصول، وارد کردن هر دو مقدار رنگ و سایز الزامی است.',
                ]);
            }

            $key = mb_strtolower($color, 'UTF-8').'|'.mb_strtolower($size, 'UTF-8');
            if (isset($seen[$key])) {
                throw ValidationException::withMessages([
                    "variants.{$index}.color" => "ترکیب رنگ «{$color}» و سایز «{$size}» تکراری است.",
                ]);
            }

            $seen[$key] = true;
            $variants[] = [
                'color' => $color,
                'size' => $size,
                'stock' => max(0, (int) $stockRaw),
            ];
        }

        return $variants;
    }
}
