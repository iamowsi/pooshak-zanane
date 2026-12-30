<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'پوشاک راشل')</title>
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/bootstrap.rtl.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/font/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/rachel-theme.css') }}?v={{ filemtime(public_path('css/rachel-theme.css')) }}">
</head>
<body>
    <div class="auth-split-shell">
        <aside class="auth-editorial-panel" aria-label="معرفی برند پوشاک راشل">
            <div>
                <a href="{{ route('home') }}" class="text-decoration-none text-white d-inline-block">
                    <div class="fs-3 fw-bold">پوشاک راشل</div>
                    <div class="small" style="letter-spacing:0.3em;color:#a3a3a3;direction:ltr;text-align:right;">RACHEL STUDIO</div>
                </a>
            </div>

            <div class="my-auto py-5">
                <div class="small mb-3" style="letter-spacing:0.2em;color:#a3a3a3;direction:ltr;text-align:right;">MINIMAL · MODERN · TIMELESS</div>
                <h2 class="display-5 fw-bold mb-3">استایل سیاه‌وسفید، همیشه به‌روز</h2>
                <p class="fs-6 mb-0" style="color:#c7c7c7;max-inline-size:44ch;">
                    وارد حساب کاربری خود شوید تا سبد خریدتان ذخیره شود، سفارش‌هایتان را پیگیری کنید و سریع‌تر خرید نمایید.
                </p>
            </div>

            <div class="d-flex justify-content-between small" style="color:#8f8f8f;border-top:1px solid #262626;padding-top:1rem;">
                <span>فروشگاه اینترنتی پوشاک مردانه و زنانه</span>
                <span style="direction:ltr;">© {{ date('Y') }}</span>
            </div>
        </aside>

        <main class="auth-form-panel">
            <div class="auth-card">
                <div class="mb-4 pb-3 border-bottom border-dark">
                    <a href="{{ route('home') }}" class="rachel-wordmark d-lg-none mb-3">
                        <span class="rachel-wordmark-fa">پوشاک راشل</span>
                        <span class="rachel-wordmark-en">RACHEL STUDIO</span>
                    </a>
                    <h1 class="h3 fw-bold mb-1">@yield('heading', 'خوش آمدید')</h1>
                    <p class="text-muted small mb-0">@yield('subtitle', 'فروشگاه اینترنتی پوشاک مردانه و زنانه')</p>
                </div>

                @if (session('success'))
                    <div class="alert alert-dark d-flex align-items-center gap-2 py-2" role="status">
                        <i class="bi bi-check2-circle flex-shrink-0" aria-hidden="true"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger d-flex align-items-center gap-2 py-2" role="alert">
                        <i class="bi bi-exclamation-triangle-fill flex-shrink-0" aria-hidden="true"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @yield('content')

                <div class="mt-4 pt-3 border-top text-center">
                    <a href="{{ route('home') }}" class="small text-muted text-decoration-none">
                        <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
                        بازگشت به فروشگاه
                    </a>
                </div>
            </div>
        </main>
    </div>

    <script src="{{ asset('vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('js/rachel-ui.js') }}"></script>
</body>
</html>
