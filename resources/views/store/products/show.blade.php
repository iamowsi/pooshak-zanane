@extends('layouts.app')

@section('title', $product->name.' | پوشاک راشل')
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags((string) $product->description), 150))

@section('content')
    @php
        $colors = $product->variants->pluck('color')->unique()->values();
        $sizes = $product->variants->pluck('size')->unique()->values();
        $hasVariants = $product->variants->isNotEmpty();
        $totalStock = (int) $product->variants->sum('stock');
    @endphp

    <div class="container py-4">
        <nav aria-label="مسیر صفحه" class="mb-4">
            <ol class="breadcrumb small mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-muted">خانه</a></li>
                <li class="breadcrumb-item"><a href="{{ route('products.index') }}" class="text-decoration-none text-muted">محصولات</a></li>
                @if ($product->category?->parent)
                    <li class="breadcrumb-item">
                        <a href="{{ route('products.index', ['category' => $product->category->parent->slug]) }}" class="text-decoration-none text-muted">
                            {{ $product->category->parent->name }}
                        </a>
                    </li>
                @endif
                @if ($product->category)
                    <li class="breadcrumb-item">
                        <a href="{{ route('products.index', ['category' => $product->category->slug]) }}" class="text-decoration-none text-muted">
                            {{ $product->category->name }}
                        </a>
                    </li>
                @endif
                <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
            </ol>
        </nav>

        <div class="rachel-card p-3 p-md-4 mb-5">
            <div class="row g-4 align-items-start">
                {{-- Product Image --}}
                <div class="col-12 col-md-6 col-lg-5">
                    <div class="product-detail-media">
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
                    </div>
                </div>

                {{-- Product Info & Purchase Form --}}
                <div class="col-12 col-md-6 col-lg-7">
                    @if ($product->category)
                        <a href="{{ route('products.index', ['category' => $product->category->slug]) }}"
                           class="badge badge-mono-light text-decoration-none mb-3 px-3 py-2">
                            {{ $product->category->parent ? $product->category->parent->name.' / '.$product->category->name : $product->category->name }}
                        </a>
                    @endif

                    <h1 class="h2 fw-bold mb-2">{{ $product->name }}</h1>

                    <div class="d-flex flex-wrap align-items-center gap-3 mb-4 pb-3 border-bottom">
                        <span class="h3 fw-bold mb-0" style="color: var(--rachel-accent-hover);">{{ $product->formatted_price }}</span>
                        @if ($hasVariants)
                            <span id="variant-stock-status" class="badge bg-secondary-subtle text-secondary-emphasis px-3 py-2" aria-live="polite">
                                در حال بررسی موجودی...
                            </span>
                        @else
                            <span class="badge badge-mono-dark px-3 py-2">موجود</span>
                        @endif
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger py-2 mb-3" role="alert">
                            @foreach ($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    @endif

                    <form id="add-to-cart-form" method="POST" action="{{ route('cart.store') }}" class="mb-4">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">

                        @if ($hasVariants)
                            <input type="hidden" id="selected-variant-id" name="variant_id" value="">

                            <fieldset class="mb-4">
                                <legend class="form-label fw-semibold small mb-2">انتخاب رنگ</legend>
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach ($colors as $idx => $color)
                                        <div>
                                            <input type="radio"
                                                   class="variant-radio visually-hidden"
                                                   name="selected_color"
                                                   id="color-opt-{{ $idx }}"
                                                   value="{{ $color }}">
                                            <label class="variant-option-label" for="color-opt-{{ $idx }}">{{ $color }}</label>
                                        </div>
                                    @endforeach
                                </div>
                            </fieldset>

                            <fieldset class="mb-4">
                                <legend class="form-label fw-semibold small mb-2">انتخاب سایز</legend>
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach ($sizes as $idx => $size)
                                        <div>
                                            <input type="radio"
                                                   class="variant-radio visually-hidden"
                                                   name="selected_size"
                                                   id="size-opt-{{ $idx }}"
                                                   value="{{ $size }}">
                                            <label class="variant-option-label ltr-input" for="size-opt-{{ $idx }}">{{ $size }}</label>
                                        </div>
                                    @endforeach
                                </div>
                            </fieldset>
                        @endif

                        <div class="d-flex flex-wrap align-items-end gap-3">
                            <div>
                                <label for="product-qty-input" class="form-label fw-semibold small mb-2 d-block">تعداد</label>
                                <div class="qty-stepper">
                                    <button type="button" data-detail-qty="dec" aria-label="کاهش تعداد">
                                        <i class="bi bi-dash" aria-hidden="true"></i>
                                    </button>
                                    <input type="number"
                                           id="product-qty-input"
                                           name="quantity"
                                           value="1"
                                           min="1"
                                           max="{{ $hasVariants ? max(1, $totalStock) : 99 }}"
                                           inputmode="numeric">
                                    <button type="button" data-detail-qty="inc" aria-label="افزایش تعداد">
                                        <i class="bi bi-plus" aria-hidden="true"></i>
                                    </button>
                                </div>
                            </div>

                            <button type="submit"
                                    id="add-to-cart-submit"
                                    class="btn btn-rachel btn-touch px-4 flex-grow-1 flex-sm-grow-0"
                                    @disabled($hasVariants && $totalStock === 0)>
                                <i class="bi bi-bag-plus ms-2" aria-hidden="true"></i>
                                {{ $hasVariants && $totalStock === 0 ? 'ناموجود' : 'افزودن به سبد خرید' }}
                            </button>
                        </div>
                    </form>

                    @if ($product->description)
                        <div class="pt-3 border-top">
                            <h2 class="h6 fw-bold mb-2">توضیحات محصول</h2>
                            <p class="text-muted mb-0" style="white-space: pre-line;">{{ $product->description }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        @if ($relatedProducts->isNotEmpty())
            <section>
                <h2 class="h4 fw-bold mb-3">محصولات مرتبط</h2>
                <div class="row g-3">
                    @foreach ($relatedProducts as $related)
                        <div class="col-6 col-md-4 col-lg-3">
                            @include('store.partials.product-card', ['product' => $related])
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    </div>

    <script type="application/json" id="product-variants-data">@json($variantsPayload)</script>
@endsection
