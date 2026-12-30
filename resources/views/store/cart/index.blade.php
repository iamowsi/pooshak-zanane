@extends('layouts.app')

@section('title', 'سبد خرید | پوشاک راشل')

@section('content')
    <div class="container py-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
            <h1 class="h3 fw-bold mb-0">سبد خرید شما</h1>
            @if ($cart['items']->isNotEmpty())
                <form id="clear-cart-form" method="POST" action="{{ route('cart.clear') }}">
                    @csrf
                    @method('DELETE')
                    <button type="button"
                            class="btn btn-outline-danger btn-sm btn-touch"
                            data-delete-trigger
                            data-delete-form="clear-cart-form"
                            data-delete-title="خالی کردن سبد خرید"
                            data-delete-message="آیا مطمئن هستید می‌خواهید همه اقلام سبد خرید را حذف کنید؟">
                        <i class="bi bi-trash ms-1" aria-hidden="true"></i>
                        خالی کردن سبد
                    </button>
                </form>
            @endif
        </div>

        <div id="cart-ajax-feedback" class="alert py-2 mb-3" role="status" hidden></div>

        @if ($cart['items']->isEmpty())
            <div class="rachel-card p-5 text-center">
                <i class="bi bi-bag-x display-3 text-muted d-block mb-3" aria-hidden="true"></i>
                <h2 class="h5 fw-bold mb-2">سبد خرید شما فعلاً خالی است</h2>
                <p class="text-muted small mb-4">برای شروع خرید، نگاهی به جدیدترین پوشاک زنانه و مردانه راشل بیندازید.</p>
                <a href="{{ route('products.index') }}" class="btn btn-rachel btn-touch px-4">مشاهده محصولات</a>
            </div>
        @else
            <div class="row g-4 align-items-start">
                <div class="col-12 col-lg-8">
                    <div class="rachel-card">
                        <div tabindex="0" role="region" aria-label="اقلام سبد خرید" class="table-wrapper">
                            <table class="rachel-table">
                                <caption class="visually-hidden">لیست کالاهای انتخاب‌شده در سبد خرید</caption>
                                <thead>
                                    <tr>
                                        <th scope="col">محصول</th>
                                        <th scope="col">قیمت واحد</th>
                                        <th scope="col">تعداد</th>
                                        <th scope="col">جمع جزء</th>
                                        <th scope="col">حذف</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($cart['items'] as $item)
                                        <tr data-cart-item-row data-update-url="{{ route('cart.update', $item['key']) }}">
                                            <th scope="row">
                                                <div class="d-flex align-items-center gap-3">
                                                    <a href="{{ route('products.show', $item['product']->slug) }}" class="flex-shrink-0">
                                                        <img src="{{ $item['product']->image_url }}" alt="{{ $item['product']->name }}" class="product-thumb">
                                                    </a>
                                                    <div>
                                                        <a href="{{ route('products.show', $item['product']->slug) }}" class="text-dark text-decoration-none fw-semibold d-block">
                                                            {{ $item['product']->name }}
                                                        </a>
                                                        @if ($item['color'] || $item['size'])
                                                            <div class="small text-muted fw-normal">
                                                                @if ($item['color']) رنگ: {{ $item['color'] }} @endif
                                                                @if ($item['color'] && $item['size']) | @endif
                                                                @if ($item['size']) سایز: {{ $item['size'] }} @endif
                                                            </div>
                                                        @endif
                                                        @if ($item['stock_issue'])
                                                            <div class="small text-danger mt-1 fw-medium" data-cart-item-issue>
                                                                <i class="bi bi-exclamation-circle ms-1" aria-hidden="true"></i>{{ $item['stock_issue'] }}
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </th>
                                            <td data-label="قیمت واحد">{{ number_format($item['unit_price']) }} تومان</td>
                                            <td data-label="تعداد">
                                                <form method="POST" action="{{ route('cart.update', $item['key']) }}" data-cart-qty-form class="d-inline-flex align-items-center gap-1">
                                                    @csrf
                                                    @method('PATCH')
                                                    <div class="qty-stepper">
                                                        <button type="button" data-cart-qty="dec" aria-label="کاهش تعداد {{ $item['product']->name }}">
                                                            <i class="bi bi-dash" aria-hidden="true"></i>
                                                        </button>
                                                        <input type="number"
                                                               name="quantity"
                                                               value="{{ $item['quantity'] }}"
                                                               min="0"
                                                               max="{{ $item['available_stock'] !== null ? max(1, $item['available_stock']) : 99 }}"
                                                               aria-label="تعداد {{ $item['product']->name }}"
                                                               data-cart-qty-input>
                                                        <button type="button" data-cart-qty="inc" aria-label="افزایش تعداد {{ $item['product']->name }}">
                                                            <i class="bi bi-plus" aria-hidden="true"></i>
                                                        </button>
                                                    </div>
                                                    <noscript>
                                                        <button type="submit" class="btn btn-sm btn-outline-secondary">ثبت</button>
                                                    </noscript>
                                                </form>
                                            </td>
                                            <td data-label="جمع جزء" class="fw-semibold" data-cart-item-subtotal>
                                                {{ number_format($item['subtotal']) }} تومان
                                            </td>
                                            <td data-label="حذف">
                                                <form id="remove-cart-{{ $item['key'] }}" method="POST" action="{{ route('cart.destroy', $item['key']) }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button"
                                                            class="btn btn-sm btn-outline-danger"
                                                            data-delete-trigger
                                                            data-delete-form="remove-cart-{{ $item['key'] }}"
                                                            data-delete-title="حذف از سبد خرید"
                                                            data-delete-message="آیا از حذف «{{ $item['product']->name }}» از سبد خرید اطمینان دارید؟"
                                                            aria-label="حذف {{ $item['product']->name }}">
                                                        <i class="bi bi-trash" aria-hidden="true"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <aside class="col-12 col-lg-4" aria-label="خلاصه سبد خرید">
                    <div class="rachel-card p-4 sticky-lg-top" style="top: 84px;">
                        <h2 class="h6 fw-bold mb-3 pb-2 border-bottom">خلاصه سفارش</h2>
                        <dl class="mb-3">
                            <div class="d-flex justify-content-between mb-2 small">
                                <dt class="text-muted fw-normal">تعداد کل اقلام</dt>
                                <dd class="mb-0 fw-semibold"><span id="cart-summary-count">{{ $cart['total_quantity'] }}</span> عدد</dd>
                            </div>
                            <div class="d-flex justify-content-between mb-2 small">
                                <dt class="text-muted fw-normal">هزینه ارسال</dt>
                                <dd class="mb-0 text-success fw-medium">رایگان (نسخه دمو)</dd>
                            </div>
                            <div class="d-flex justify-content-between pt-3 mt-2 border-top align-items-center">
                                <dt class="fw-bold">مبلغ قابل پرداخت</dt>
                                <dd class="mb-0 h5 fw-bold" style="color: var(--rachel-accent-hover);" id="cart-summary-total">
                                    {{ number_format($cart['total_price']) }} تومان
                                </dd>
                            </div>
                        </dl>

                        @if ($cart['has_issues'])
                            <div class="alert alert-warning small py-2 mb-3">
                                لطفاً پیش از ادامه خرید، اقلام دارای هشدار موجودی را اصلاح یا حذف کنید.
                            </div>
                        @endif

                        <a href="{{ route('checkout.create') }}"
                           id="cart-checkout-btn"
                           class="btn btn-rachel w-100 btn-touch {{ $cart['has_issues'] ? 'disabled' : '' }}"
                           @if($cart['has_issues']) aria-disabled="true" @endif>
                            ادامه و ثبت سفارش
                            <i class="bi bi-arrow-left ms-1" aria-hidden="true"></i>
                        </a>

                        @guest
                            <p class="small text-muted text-center mt-2 mb-0">
                                برای ثبت نهایی سفارش، پس از کلیک وارد حساب خود می‌شوید و سبد شما حفظ خواهد شد.
                            </p>
                        @endguest
                    </div>
                </aside>
            </div>
        @endif
    </div>
@endsection
