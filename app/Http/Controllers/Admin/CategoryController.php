<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Support\SlugHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::query()
            ->with('parent')
            ->withCount(['products', 'children'])
            ->orderByRaw('parent_id IS NOT NULL')
            ->orderBy('name')
            ->paginate(15);

        return view('admin.categories.index', compact('categories'));
    }

    public function create(): View
    {
        $parents = Category::query()
            ->roots()
            ->orderBy('name')
            ->get();

        return view('admin.categories.create', compact('parents'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['nullable', 'string', 'max:180'],
            'parent_id' => ['nullable', 'exists:categories,id'],
        ]);

        $slugSource = filled($validated['slug'] ?? null) ? $validated['slug'] : $validated['name'];
        $slug = SlugHelper::unique(Category::class, $slugSource, null, 'category');

        Category::query()->create([
            'name' => $validated['name'],
            'slug' => $slug,
            'parent_id' => $validated['parent_id'] ?? null,
        ]);

        return redirect()->route('admin.categories.index')
            ->with('success', 'دسته‌بندی «'.$validated['name'].'» با موفقیت ثبت شد.');
    }

    public function edit(Category $category): View
    {
        $parents = Category::query()
            ->roots()
            ->where('id', '!=', $category->id)
            ->orderBy('name')
            ->get();

        return view('admin.categories.edit', compact('category', 'parents'));
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['nullable', 'string', 'max:180'],
            'parent_id' => ['nullable', 'exists:categories,id'],
        ]);

        $parentId = $validated['parent_id'] ?? null;
        if ($parentId !== null && (int) $parentId === $category->id) {
            return back()
                ->withErrors(['parent_id' => 'یک دسته‌بندی نمی‌تواند والد خودش باشد.'])
                ->withInput();
        }

        if ($parentId !== null && $category->children()->exists()) {
            return back()
                ->withErrors(['parent_id' => 'این دسته‌بندی دارای زیرمجموعه است و نمی‌تواند زیرمجموعه دسته دیگری شود.'])
                ->withInput();
        }

        $slugSource = filled($validated['slug'] ?? null) ? $validated['slug'] : $validated['name'];
        $slug = SlugHelper::unique(Category::class, $slugSource, $category->id, 'category');

        $category->update([
            'name' => $validated['name'],
            'slug' => $slug,
            'parent_id' => $parentId,
        ]);

        return redirect()->route('admin.categories.index')
            ->with('success', 'دسته‌بندی «'.$category->name.'» با موفقیت ویرایش شد.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->children()->exists()) {
            return redirect()->route('admin.categories.index')
                ->with('error', 'ابتدا زیرمجموعه‌های دسته‌بندی «'.$category->name.'» را حذف یا منتقل کنید.');
        }

        if ($category->products()->exists()) {
            return redirect()->route('admin.categories.index')
                ->with('error', 'این دسته‌بندی دارای محصول است و قابل حذف نیست. ابتدا محصولات آن را به دسته دیگری منتقل کنید.');
        }

        $name = $category->name;
        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'دسته‌بندی «'.$name.'» با موفقیت حذف شد.');
    }
}
