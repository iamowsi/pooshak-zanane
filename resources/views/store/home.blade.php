@extends('layouts.app')

@section('title', 'پوشاک راشل | استایل مدرن و مینیمال مردانه و زنانه')

@section('content')
    {{-- Full-Bleed Monochrome Editorial Hero --}}
    <section class="store-hero">
        <div class="container py-5">
            <div class="row align-items-center g-5 py-lg-3">
                <div class="col-12 col-lg-6">
                    <div class="hero-eyebrow mb-4">NEW SEASON · MONOCHROME COLLECTION</div>
                    <h1 class="hero-title mb-4">سادگی جسورانه در پوشش مدرن</h1>
                    <p class="hero-copy mb-4">
                        مجموعه منتخب پوشاک زنانه و مردانه «پوشاک راشل» با تمرکز بر سیلوئت‌های مینیمال، دوخت دقیق و رنگ‌بندی ماندگار.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="{{ route('products.index') }}" class="btn btn-rachel-white btn-touch">
                            خرید کالکشن جدید
                            <i class="bi bi-arrow-left ms-1" aria-hidden="true"></i>
                        </a>
                        @foreach ($rootCategories->take(2) as $cat)
                            <a href="{{ route('products.index', ['category' => $cat->slug]) }}"
                               class="btn btn-rachel-ghost-light btn-touch">
                                {{ $cat->name }}
                            </a>
                        @endforeach
                    </div>

                    <div class="hero-index-strip">
                        <div>
                            <div class="h5 fw-bold text-white mb-0">01</div>
                            <div class="small" style="color:#b8b8b8;">برش استاندارد و مینیمال</div>
                        </div>
                        <div>
                            <div class="h5 fw-bold text-white mb-0">02</div>
                            <div class="small" style="color:#b8b8b8;">تنوع کامل رنگ و سایز</div>
                        </div>
                        <div>
                            <div class="h5 fw-bold text-white mb-0">03</div>
                            <div class="small" style="color:#b8b8b8;">ارسال سریع و تعویض آسان</div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-lg-6">
                    @if ($latestProducts->isNotEmpty())
                        <div class="hero-mosaic">
                            @foreach ($latestProducts->take(4) as $featured)
                                <a href="{{ route('products.show', $featured->slug) }}"
                                   class="hero-mosaic-item text-decoration-none"
                                   aria-label="مشاهده {{ $featured->name }}">
                                    <img src="{{ $featured->image_url }}" alt="{{ $featured->name }}">
                                    <span class="hero-mosaic-caption">{{ $featured->name }}</span>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <div class="border border-secondary p-5 text-center" style="background:#141414;">
                            <div class="h3 fw-bold mb-2">RACHEL</div>
                            <p class="small mb-0" style="color:#b8b8b8;">کالکشن جدید به‌زودی منتشر می‌شود.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- Minimal Hairline Values Band --}}
    <section class="editorial-values" aria-label="ویژگی‌های فروشگاه">
        <div class="container">
            <div class="row g-0">
                <div class="col-6 col-lg-3 border-bottom border-lg-bottom-0 border-start">
                    <div class="editorial-value-cell">
                        <i class="bi bi-truck fs-4" aria-hidden="true"></i>
                        <div>
                            <div class="fw-semibold small">ارسال سریع</div>
                            <div class="text-muted" style="font-size:.78rem;">به سراسر کشور</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3 border-bottom border-lg-bottom-0 border-start">
                    <div class="editorial-value-cell">
                        <i class="bi bi-arrow-left-right fs-4" aria-hidden="true"></i>
                        <div>
                            <div class="fw-semibold small">تعویض سایز</div>
                            <div class="text-muted" style="font-size:.78rem;">تا ۷ روز پس از تحویل</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3 border-start">
                    <div class="editorial-value-cell">
                        <i class="bi bi-award fs-4" aria-hidden="true"></i>
                        <div>
                            <div class="fw-semibold small">کیفیت دوخت</div>
                            <div class="text-muted" style="font-size:.78rem;">پارچه‌های منتخب</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="editorial-value-cell">
                        <i class="bi bi-shield-check fs-4" aria-hidden="true"></i>
                        <div>
                            <div class="fw-semibold small">خرید مطمئن</div>
                            <div class="text-muted" style="font-size:.78rem;">پرداخت در محل و آنلاین</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="container py-5">
        {{-- Latest Products Gallery --}}
        <section class="mb-5 pb-lg-3">
            <div class="section-header">
                <div>
                    <span class="section-kicker">LATEST ARRIVALS</span>
                    <h2 class="h3 fw-bold mb-0">جدیدترین محصولات</h2>
                </div>
                <a href="{{ route('products.index') }}" class="editorial-link">
                    مشاهده همه
                    <i class="bi bi-arrow-left" aria-hidden="true"></i>
                </a>
            </div>

            @if ($latestProducts->isNotEmpty())
                <div class="row g-4">
                    @foreach ($latestProducts as $product)
                        <div class="col-6 col-md-4 col-lg-3">
                            @include('store.partials.product-card', ['product' => $product])
                        </div>
                    @endforeach
                </div>
            @else
                <div class="rachel-card p-5 text-center text-muted">
                    در حال حاضر محصول فعالی برای نمایش وجود ندارد.
                </div>
            @endif
        </section>

        {{-- Stark Noir / Blanc Split Showcase --}}
        @if ($rootCategories->count() >= 2)
            <section class="mb-5 pb-lg-3" aria-label="کالکشن‌های اصلی">
                <div class="row g-3">
                    @foreach ($rootCategories->take(2) as $index => $rootCat)
                        <div class="col-12 col-md-6">
                            <a href="{{ route('products.index', ['category' => $rootCat->slug]) }}"
                               class="split-collection-card {{ $index === 0 ? 'split-women' : 'split-men' }}">
                                <div class="d-flex justify-content-between align-items-start gap-2">
                                    <span class="small fw-semibold" style="letter-spacing:0.14em;direction:ltr;">
                                        0{{ $index + 1 }} / EDIT
                                    </span>
                                    <span class="split-arrow fs-4" aria-hidden="true">
                                        <i class="bi bi-arrow-left"></i>
                                    </span>
                                </div>
                                <div class="split-watermark" aria-hidden="true">
                                    {{ $index === 0 ? 'WOMEN' : 'MEN' }}
                                </div>
                                <div>
                                    <h2 class="h3 fw-bold mb-1">پوشاک {{ $rootCat->name }}</h2>
                                    <span class="small opacity-75">مشاهده کامل دسته‌بندی</span>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Minimal Typographic Categories Grid --}}
        @if ($popularCategories->isNotEmpty())
            <section class="mb-4">
                <div class="section-header">
                    <div>
                        <span class="section-kicker">CATEGORIES</span>
                        <h2 class="h3 fw-bold mb-0">دسته‌بندی‌های محبوب</h2>
                    </div>
                    <a href="{{ route('products.index') }}" class="editorial-link">
                        کاتالوگ کامل
                        <i class="bi bi-arrow-left" aria-hidden="true"></i>
                    </a>
                </div>

                <div class="row g-3">
                    @foreach ($popularCategories as $cat)
                        <div class="col-6 col-md-4 col-lg-2">
                            <a href="{{ route('products.index', ['category' => $cat->slug]) }}" class="category-tile">
                                <div>
                                    <div class="fw-bold mb-1">{{ $cat->name }}</div>
                                    <div class="category-tile-meta">{{ number_format($cat->products_count) }} محصول</div>
                                </div>
                                <i class="bi bi-arrow-left category-tile-arrow" aria-hidden="true"></i>
                            </a>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    </div>

    {{-- Noir Editorial Manifesto Band --}}
    <section class="editorial-band mt-4">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-12 col-lg-8">
                    <span class="small d-block mb-2" style="letter-spacing:0.2em;color:#a3a3a3;direction:ltr;text-align:right;">RACHEL DESIGN PHILOSOPHY</span>
                    <h2 class="h2 fw-bold mb-2">طراحی بی‌زمان، فراتر از فصل‌ها</h2>
                    <p class="mb-0" style="color:#c7c7c7;max-inline-size:60ch;">
                        هر قطعه در پوشاک راشل با تکیه بر سادگی فرم، دوام پارچه و جزئیات دقیق انتخاب می‌شود تا به‌راحتی در استایل روزمره و رسمی شما بنشیند.
                    </p>
                </div>
                <div class="col-12 col-lg-4 text-lg-start">
                    <a href="{{ route('products.index') }}" class="btn btn-rachel-white btn-touch">
                        شروع خرید
                        <i class="bi bi-arrow-left ms-1" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
