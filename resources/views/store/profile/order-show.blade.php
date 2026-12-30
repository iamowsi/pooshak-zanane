@extends('layouts.app')

@section('title', 'جزئیات سفارش #'.$order->id.' | پوشاک راشل')

@section('content')
    <div class="container py-4">
        <nav aria-label="مسیر صفحه" class="mb-3">
            <ol class="breadcrumb small mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-muted">خانه</a></li>
                <li class="breadcrumb-item"><a href="{{ route('profile.index') }}" class="text-decoration-none text-muted">حساب کاربری</a></li>
                <li class="breadcrumb-item active" aria-current="page">سفارش #{{ $order->id }}</li>
            </ol>
        </nav>

        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
            <div>
                <h1 class="h3 fw-bold mb-1">سفارش #{{ $order->id }}</h1>
                <p class="small text-muted mb-0">ثبت‌شده در {{ $order->created_at?->format('Y/m/d H:i') }}</p>
            </div>
            <span class="badge bg-{{ $order->statusBadgeClass() }} fs-6 px-3 py-2">{{ $order->statusLabel() }}</span>
        </div>

        <div class="row g-4 align-items-start">
            <div class="col-12 col-lg-8">
                <section class="rachel-card">
                    <div class="p-3 border-bottom">
                        <h2 id="order-detail-items-heading" class="h6 fw-bold mb-0">اقلام سفارش</h2>
                    </div>
                    <div tabindex="0" role="region" aria-labelledby="order-detail-items-heading" class="table-wrapper">
                        <table class="rachel-table">
                            <thead>
                                <tr>
                                    <th scope="col">محصول</th>
                                    <th scope="col">رنگ / سایز</th>
                                    <th scope="col">تعداد</th>
                                    <th scope="col">قیمت واحد</th>
                                    <th scope="col">جمع جزء</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($order->items as $item)
                                    <tr>
                                        <th scope="row">
                                            @if ($item->product && $item->product->is_active)
                                                <a href="{{ route('products.show', $item->product->slug) }}" class="text-dark text-decoration-none">
                                                    {{ $item->product_name ?? $item->product->name }}
                                                </a>
                                            @else
                                                {{ $item->product_name ?? 'محصول حذف‌شده' }}
                                            @endif
                                        </th>
                                        <td data-label="رنگ / سایز">{{ $item->color ?? '—' }} / {{ $item->size ?? '—' }}</td>
                                        <td data-label="تعداد">{{ number_format($item->quantity) }}</td>
                                        <td data-label="قیمت واحد">{{ number_format($item->price) }} تومان</td>
                                        <td data-label="جمع جزء" class="fw-semibold">{{ number_format($item->subtotal) }} تومان</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex justify-content-between align-items-center p-3 border-top" style="background: var(--rachel-surface-soft);">
                        <span class="fw-semibold">مبلغ کل سفارش:</span>
                        <span class="h5 fw-bold mb-0" style="color: var(--rachel-accent-hover);">{{ $order->formatted_total_price }}</span>
                    </div>
                </section>
            </div>

            <aside class="col-12 col-lg-4">
                <section class="rachel-card p-4">
                    <h2 class="h6 fw-bold mb-3 pb-2 border-bottom">اطلاعات ارسال</h2>
                    <dl class="small mb-4">
                        <dt class="text-muted">شماره تماس</dt>
                        <dd class="mb-3 ltr-input text-end">{{ $order->phone }}</dd>

                        <dt class="text-muted">آدرس</dt>
                        <dd class="mb-0">{{ $order->shipping_address }}</dd>
                    </dl>
                    <a href="{{ route('profile.index') }}" class="btn btn-outline-secondary w-100 btn-touch">بازگشت به سفارش‌های من</a>
                </section>
            </aside>
        </div>
    </div>
@endsection
