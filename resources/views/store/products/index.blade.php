@extends('layouts.app')

@section('title', ($activeCategory ? $activeCategory->name.' | ' : '').'محصولات | پوشاک راشل')

@section('content')
    <div class="container py-4">
        <nav aria-label="مسیر صفحه" class="mb-3">
            <ol class="breadcrumb small mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-muted">خانه</a></li>
                @if ($activeCategory)
                    <li class="breadcrumb-item"><a href="{{ route('products.index') }}" class="text-decoration-none text-muted">محصولات</a></li>
                    @if ($activeCategory->parent)
                        <li class="breadcrumb-item">
                            <a href="{{ route('products.index', ['category' => $activeCategory->parent->slug]) }}" class="text-decoration-none text-muted">
                                {{ $activeCategory->parent->name }}
                            </a>
                        </li>
                    @endif
                    <li class="breadcrumb-item active" aria-current="page">{{ $activeCategory->name }}</li>
                @else
                    <li class="breadcrumb-item active" aria-current="page">همه محصولات</li>
                @endif
            </ol>
        </nav>

        <div class="section-header">
            <div>
                <span class="section-kicker">{{ $activeCategory ? 'COLLECTION' : 'ALL PRODUCTS' }}</span>
                <h1 class="h2 fw-bold mb-1">
                    {{ $activeCategory ? 'پوشاک '.$activeCategory->name : 'همه محصولات' }}
                </h1>
                <p class="small text-muted mb-0">
                    {{ number_format($products->total()) }} محصول در این مجموعه
                </p>
            </div>

            <button class="btn btn-rachel-outline d-lg-none btn-touch"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#filtersCollapse"
                    aria-expanded="false"
                    aria-controls="filtersCollapse">
                <i class="bi bi-sliders" aria-hidden="true"></i>
                فیلترها و جست‌وجو
            </button>
        </div>

        <div class="row g-4">
            {{-- Filter Sidebar --}}
            <aside class="col-12 col-lg-3" aria-label="فیلترهای محصولات">
                <div class="collapse d-lg-block" id="filtersCollapse">
                    <search>
                        <form method="GET" action="{{ route('products.index') }}" class="rachel-card p-3 p-md-4 sticky-lg-top" style="top: 84px;">
                            <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                                <h2 class="h6 fw-bold mb-0">فیلتر محصولات</h2>
                                @if (request()->hasAny(['q', 'category', 'min_price', 'max_price', 'color', 'size', 'in_stock', 'sort']))
                                    <a href="{{ route('products.index') }}" class="small text-danger text-decoration-none">حذف فیلترها</a>
                                @endif
                            </div>

                            <div class="field-group mb-3">
                                <label for="catalog-q" class="form-label small fw-medium mb-0">جست‌وجو</label>
                                <input type="search" id="catalog-q" name="q" class="form-control" value="{{ request('q') }}" placeholder="نام یا ویژگی محصول...">
                            </div>

                            <div class="field-group mb-3">
                                <label for="catalog-category" class="form-label small fw-medium mb-0">دسته‌بندی</label>
                                <select id="catalog-category" name="category" class="form-select">
                                    <option value="">همه دسته‌بندی‌ها</option>
                                    @foreach ($categories as $root)
                                        <option value="{{ $root->slug }}" @selected(request('category') === $root->slug)>
                                            {{ $root->name }} (همه)
                                        </option>
                                        @foreach ($root->children as $child)
                                            <option value="{{ $child->slug }}" @selected(request('category') === $child->slug)>
                                                — {{ $child->name }} ({{ $child->products_count }})
                                            </option>
                                        @endforeach
                                    @endforeach
                                </select>
                            </div>

                            <fieldset class="mb-3">
                                <legend class="form-label small fw-medium mb-2">محدوده قیمت (تومان)</legend>
                                <div class="row g-2">
                                    <div class="col-6">
                                        <label for="min_price" class="visually-hidden">حداقل قیمت</label>
                                        <input type="number" id="min_price" name="min_price" min="0" step="50000" inputmode="numeric" class="form-control ltr-input" value="{{ request('min_price') }}" placeholder="از">
                                    </div>
                                    <div class="col-6">
                                        <label for="max_price" class="visually-hidden">حداکثر قیمت</label>
                                        <input type="number" id="max_price" name="max_price" min="0" step="50000" inputmode="numeric" class="form-control ltr-input" value="{{ request('max_price') }}" placeholder="تا">
                                    </div>
                                </div>
                            </fieldset>

                            @if ($availableColors->isNotEmpty())
                                <div class="field-group mb-3">
                                    <label for="catalog-color" class="form-label small fw-medium mb-0">رنگ</label>
                                    <select id="catalog-color" name="color" class="form-select">
                                        <option value="">همه رنگ‌ها</option>
                                        @foreach ($availableColors as $c)
                                            <option value="{{ $c }}" @selected(request('color') === $c)>{{ $c }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            @endif

                            @if ($availableSizes->isNotEmpty())
                                <div class="field-group mb-3">
                                    <label for="catalog-size" class="form-label small fw-medium mb-0">سایز</label>
                                    <select id="catalog-size" name="size" class="form-select">
                                        <option value="">همه سایزها</option>
                                        @foreach ($availableSizes as $s)
                                            <option value="{{ $s }}" @selected(request('size') === $s)>{{ $s }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            @endif

                            <div class="field-group mb-3">
                                <label for="catalog-sort" class="form-label small fw-medium mb-0">مرتب‌سازی</label>
                                <select id="catalog-sort" name="sort" class="form-select">
                                    <option value="newest" @selected($sort === '' || $sort === 'newest')>جدیدترین</option>
                                    <option value="price_asc" @selected($sort === 'price_asc')>ارزان‌ترین</option>
                                    <option value="price_desc" @selected($sort === 'price_desc')>گران‌ترین</option>
                                </select>
                            </div>

                            <div class="form-check mb-4">
                                <input class="form-check-input" type="checkbox" value="1" id="in_stock" name="in_stock" @checked(request()->boolean('in_stock'))>
                                <label class="form-check-label small" for="in_stock">فقط کالاهای موجود</label>
                            </div>

                            <button type="submit" class="btn btn-rachel w-100">اعمال فیلترها</button>
                        </form>
                    </search>
                </div>
            </aside>

            {{-- Products Grid --}}
            <section class="col-12 col-lg-9" aria-label="لیست محصولات">
                @if ($products->isNotEmpty())
                    <div class="row g-3">
                        @foreach ($products as $product)
                            <div class="col-6 col-md-4">
                                @include('store.partials.product-card', ['product' => $product])
                            </div>
                        @endforeach
                    </div>

                    @if ($products->hasPages())
                        <div class="mt-4 d-flex justify-content-center">
                            {{ $products->links('vendor.pagination.rachel') }}
                        </div>
                    @endif
                @else
                    <div class="rachel-card p-5 text-center">
                        <i class="bi bi-search fs-1 text-muted d-block mb-2" aria-hidden="true"></i>
                        <h2 class="h5 fw-bold mb-2">محصولی مطابق فیلترها پیدا نشد</h2>
                        <p class="text-muted small mb-3">فیلترها را تغییر دهید یا همه محصولات فروشگاه را مشاهده کنید.</p>
                        <a href="{{ route('products.index') }}" class="btn btn-rachel btn-touch">نمایش همه محصولات</a>
                    </div>
                @endif
            </section>
        </div>
    </div>
@endsection
