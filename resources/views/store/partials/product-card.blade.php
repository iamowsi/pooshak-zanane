@php
    $totalStock = $product->relationLoaded('variants') && $product->variants->isNotEmpty()
        ? (int) $product->variants->sum('stock')
        : null;
    $uniqueColors = $product->relationLoaded('variants')
        ? $product->variants->pluck('color')->unique()->values()
        : collect();
@endphp

<article class="product-card">
    <a href="{{ route('products.show', $product->slug) }}" class="product-card-media" tabindex="-1" aria-hidden="true">
        <img src="{{ $product->image_url }}" alt="" loading="lazy">
        @if ($totalStock === 0)
            <span class="badge badge-mono-dark product-card-badge">ناموجود</span>
        @elseif ($totalStock !== null && $totalStock <= 5)
            <span class="badge badge-mono-light product-card-badge">موجودی محدود</span>
        @endif
        <span class="product-card-quick">مشاهده و انتخاب سایز</span>
    </a>

    <div class="product-card-body">
        @if ($product->category)
            <div class="product-card-category">{{ $product->category->name }}</div>
        @endif

        <h3 class="h6 mb-0">
            <a href="{{ route('products.show', $product->slug) }}" class="product-card-title">
                {{ $product->name }}
            </a>
        </h3>

        <div class="product-card-price-row">
            <span class="product-card-price">{{ $product->formatted_price }}</span>
            @if ($uniqueColors->isNotEmpty())
                <span class="product-card-colors">{{ $uniqueColors->count() }} رنگ</span>
            @endif
        </div>
    </div>
</article>
