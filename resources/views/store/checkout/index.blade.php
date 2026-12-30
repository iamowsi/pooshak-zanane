@extends('layouts.app')

@section('title', 'تسویه حساب و ثبت سفارش | پوشاک راشل')

@section('content')
    <div class="container py-4">
        <nav aria-label="مسیر صفحه" class="mb-3">
            <ol class="breadcrumb small mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-muted">خانه</a></li>
                <li class="breadcrumb-item"><a href="{{ route('cart.index') }}" class="text-decoration-none text-muted">سبد خرید</a></li>
                <li class="breadcrumb-item active" aria-current="page">تسویه حساب</li>
            </ol>
        </nav>

        <h1 class="h3 fw-bold mb-4">ثبت نهایی سفارش</h1>

        @if ($errors->has('cart'))
            <div class="alert alert-danger mb-4" role="alert">{{ $errors->first('cart') }}</div>
        @endif

        <form method="POST" action="{{ route('checkout.store') }}" data-prevent-double-submit novalidate>
            @csrf

            <div class="row g-4 align-items-start">
                <div class="col-12 col-lg-7">
                    <section class="rachel-card p-4 mb-4">
                        <h2 class="h6 fw-bold mb-3 pb-2 border-bottom">اطلاعات گیرنده و ارسال</h2>

                        <div class="field-group mb-3">
                            <label for="phone" class="form-label mb-0 fw-medium">شماره تماس <span class="text-danger" aria-hidden="true">*</span></label>
                            <span id="checkout-phone-hint" class="field-hint">برای هماهنگی ارسال سفارش استفاده می‌شود.</span>
                            <input type="tel"
                                   id="phone"
                                   name="phone"
                                   class="form-control ltr-input @error('phone') is-invalid @enderror"
                                   value="{{ old('phone', auth()->user()->phone) }}"
                                   autocomplete="tel"
                                   inputmode="tel"
                                   aria-describedby="checkout-phone-hint"
                                   data-error="checkout-phone-error"
                                   required>
                            <div id="checkout-phone-error" class="field-error @error('phone') is-server-error @enderror">
                                @error('phone')
                                    {{ $message }}
                                @else
                                    وارد کردن شماره تماس الزامی است.
                                @enderror
                            </div>
                        </div>

                        <div class="field-group mb-3">
                            <label for="shipping_address" class="form-label mb-0 fw-medium">آدرس کامل پستی <span class="text-danger" aria-hidden="true">*</span></label>
                            <span id="checkout-address-hint" class="field-hint">استان، شهر، خیابان، پلاک، واحد و در صورت نیاز کد پستی</span>
                            <textarea id="shipping_address"
                                      name="shipping_address"
                                      class="form-control @error('shipping_address') is-invalid @enderror"
                                      autocomplete="street-address"
                                      rows="4"
                                      maxlength="1000"
                                      aria-describedby="checkout-address-hint"
                                      data-error="checkout-address-error"
                                      required>{{ old('shipping_address', auth()->user()->address) }}</textarea>
                            <div id="checkout-address-error" class="field-error @error('shipping_address') is-server-error @enderror">
                                @error('shipping_address')
                                    {{ $message }}
                                @else
                                    وارد کردن آدرس ارسال الزامی است.
                                @enderror
                            </div>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="1" id="save_profile" name="save_profile" @checked(old('save_profile', true))>
                            <label class="form-check-label small" for="save_profile">ذخیره این شماره و آدرس در پروفایل کاربری برای خریدهای بعدی</label>
                        </div>
                    </section>

                    <fieldset class="rachel-card p-4 border">
                        <legend class="h6 fw-bold float-none w-auto px-2 mb-3">روش پرداخت (نسخه دمو)</legend>
                        <div class="d-flex flex-column gap-2">
                            <label class="payment-option-card" for="pay-cod">
                                <input type="radio" id="pay-cod" name="payment_method" value="cod" class="form-check-input mt-1" @checked(old('payment_method', 'cod') === 'cod')>
                                <span>
                                    <strong class="d-block">پرداخت در محل</strong>
                                    <span class="small text-muted">سفارش با وضعیت «در انتظار بررسی» ثبت شده و مبلغ هنگام تحویل دریافت می‌شود.</span>
                                </span>
                            </label>
                            <label class="payment-option-card" for="pay-demo">
                                <input type="radio" id="pay-demo" name="payment_method" value="online_demo" class="form-check-input mt-1" @checked(old('payment_method') === 'online_demo')>
                                <span>
                                    <strong class="d-block">پرداخت آنلاین شبیه‌سازی‌شده (دمو)</strong>
                                    <span class="small text-muted">بدون اتصال به درگاه بانکی، وضعیت سفارش بلافاصله «پرداخت‌شده» ثبت می‌شود.</span>
                                </span>
                            </label>
                        </div>
                        @error('payment_method')
                            <div class="field-error is-server-error mt-2">{{ $message }}</div>
                        @enderror
                    </fieldset>
                </div>

                <aside class="col-12 col-lg-5" aria-label="خلاصه اقلام سفارش">
                    <div class="rachel-card p-4 sticky-lg-top" style="top: 84px;">
                        <h2 class="h6 fw-bold mb-3 pb-2 border-bottom">خلاصه سفارش ({{ $cart['total_quantity'] }} کالا)</h2>
                        <ul class="list-unstyled d-flex flex-column gap-3 mb-3">
                            @foreach ($cart['items'] as $item)
                                <li class="d-flex align-items-center justify-content-between gap-2 pb-2 border-bottom">
                                    <div class="d-flex align-items-center gap-2 min-w-0">
                                        <img src="{{ $item['product']->image_url }}" alt="{{ $item['product']->name }}" class="product-thumb" style="inline-size:46px;block-size:54px;">
                                        <div class="min-w-0">
                                            <div class="small fw-semibold text-truncate">{{ $item['product']->name }}</div>
                                            <div class="text-muted" style="font-size:.78rem;">
                                                {{ $item['quantity'] }} عدد
                                                @if ($item['color']) | {{ $item['color'] }} @endif
                                                @if ($item['size']) | {{ $item['size'] }} @endif
                                            </div>
                                        </div>
                                    </div>
                                    <span class="small fw-semibold flex-shrink-0">{{ number_format($item['subtotal']) }} تومان</span>
                                </li>
                            @endforeach
                        </ul>

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <span class="fw-bold">مبلغ نهایی:</span>
                            <span class="h5 fw-bold mb-0" style="color: var(--rachel-accent-hover);">{{ number_format($cart['total_price']) }} تومان</span>
                        </div>

                        <button type="submit" class="btn btn-rachel w-100 btn-touch">
                            <i class="bi bi-check2-circle ms-1" aria-hidden="true"></i>
                            ثبت نهایی سفارش ({{ number_format($cart['total_price']) }} تومان)
                        </button>
                    </div>
                </aside>
            </div>
        </form>
    </div>
@endsection
