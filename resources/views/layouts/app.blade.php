<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'پوشاک راشل | فروشگاه پوشاک مردانه و زنانه')</title>
    <meta name="description" content="@yield('meta_description', 'فروشگاه اینترنتی پوشاک راشل، استایل مدرن و مینیمال مردانه و زنانه')">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/bootstrap.rtl.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/font/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/rachel-theme.css') }}">
</head>
<body class="d-flex flex-column min-vh-100">
    <a href="#main-content" class="skip-link visually-hidden">پرش به محتوای اصلی</a>

    <div class="announcement-bar" role="note">
        کالکشن مدرن زنانه و مردانه راشل — ارسال سریع به سراسر کشور و تعویض سایز تا ۷ روز
    </div>

    <header class="store-header">
        <div class="container py-2">
            <nav class="navbar navbar-expand-lg p-0" aria-label="منوی اصلی">
                <a class="rachel-wordmark m-0" href="{{ route('home') }}">
                    <span class="rachel-wordmark-fa">پوشاک راشل</span>
                    <span class="rachel-wordmark-en">RACHEL STUDIO</span>
                </a>

                <div class="d-flex align-items-center gap-2 order-lg-3">
                    <a href="{{ route('cart.index') }}"
                       class="btn btn-outline-dark position-relative btn-touch px-3"
                       aria-label="سبد خرید ({{ $cartCount }} کالا)">
                        <i class="bi bi-bag fs-5" aria-hidden="true"></i>
                        <span class="d-none d-sm-inline small">سبد خرید</span>
                        <span class="cart-badge-pill" data-cart-badge @if($cartCount <= 0) hidden @endif>{{ $cartCount }}</span>
                    </a>

                    @auth
                        <div class="dropdown">
                            <button type="button"
                                    class="btn btn-rachel dropdown-toggle btn-touch px-3"
                                    data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                <i class="bi bi-person" aria-hidden="true"></i>
                                <span class="d-none d-md-inline small">{{ auth()->user()->name }}</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm border border-dark">
                                <li>
                                    <a class="dropdown-item py-2" href="{{ route('profile.index') }}">
                                        <i class="bi bi-person ms-2" aria-hidden="true"></i>حساب کاربری و سفارش‌ها
                                    </a>
                                </li>
                                @if (auth()->user()->isAdmin())
                                    <li>
                                        <a class="dropdown-item py-2" href="{{ route('admin.dashboard') }}">
                                            <i class="bi bi-speedometer2 ms-2" aria-hidden="true"></i>پنل مدیریت فروشگاه
                                        </a>
                                    </li>
                                @endif
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item py-2 text-danger">
                                            <i class="bi bi-box-arrow-right ms-2" aria-hidden="true"></i>خروج
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-rachel btn-touch px-3">
                            <i class="bi bi-person d-sm-none" aria-hidden="true"></i>
                            <span class="d-none d-sm-inline small">ورود / ثبت‌نام</span>
                        </a>
                    @endauth

                    <button class="navbar-toggler btn-touch px-2 border-dark"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#storeNavbarCollapse"
                            aria-controls="storeNavbarCollapse"
                            aria-expanded="false"
                            aria-label="باز کردن منوی ناوبری">
                        <i class="bi bi-list fs-4 text-dark" aria-hidden="true"></i>
                    </button>
                </div>

                <div class="collapse navbar-collapse order-lg-2 my-3 my-lg-0 mx-lg-4" id="storeNavbarCollapse">
                    <ul class="navbar-nav mx-auto gap-lg-1 mb-3 mb-lg-0">
                        <li class="nav-item">
                            <a href="{{ route('home') }}"
                               class="store-nav-link"
                               @if(request()->routeIs('home')) aria-current="page" @endif>
                                صفحه اصلی
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('products.index') }}"
                               class="store-nav-link"
                               @if(request()->routeIs('products.index') && !request('category')) aria-current="page" @endif>
                                همه محصولات
                            </a>
                        </li>
                        @foreach ($navCategories as $rootCat)
                            <li class="nav-item">
                                <a href="{{ route('products.index', ['category' => $rootCat->slug]) }}"
                                   class="store-nav-link"
                                   @if(request('category') === $rootCat->slug) aria-current="page" @endif>
                                    {{ $rootCat->name }}
                                </a>
                            </li>
                        @endforeach
                    </ul>

                    <search>
                        <form method="GET" action="{{ route('products.index') }}" class="nav-search-form">
                            <label for="nav-search" class="visually-hidden">جست‌وجوی محصول</label>
                            <input type="search"
                                   id="nav-search"
                                   name="q"
                                   value="{{ request('q') }}"
                                   class="nav-search-input"
                                   placeholder="جست‌وجو در کالکشن..."
                                   enterkeyhint="search">
                            <button type="submit" class="nav-search-btn" aria-label="جست‌وجو">
                                <i class="bi bi-search" aria-hidden="true"></i>
                            </button>
                        </form>
                    </search>
                </div>
            </nav>
        </div>
    </header>

    <main id="main-content" class="flex-grow-1" tabindex="-1">
        @if (session('success') || session('error'))
            <div class="container pt-3">
                @if (session('success'))
                    <div class="alert alert-dark alert-dismissible fade show d-flex align-items-center gap-2 border-0 mb-0" role="status">
                        <i class="bi bi-check2-circle flex-shrink-0" aria-hidden="true"></i>
                        <div class="flex-grow-1">{{ session('success') }}</div>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="بستن"></button>
                    </div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 mb-0" role="alert">
                        <i class="bi bi-exclamation-octagon-fill flex-shrink-0" aria-hidden="true"></i>
                        <div class="flex-grow-1">{{ session('error') }}</div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="بستن"></button>
                    </div>
                @endif
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="store-footer pt-5 pb-4">
        <div class="container">
            <div class="row g-4 pb-5 border-bottom" style="border-color: #262626 !important;">
                <div class="col-12 col-md-4">
                    <div class="text-white mb-3">
                        <div class="fs-4 fw-bold">پوشاک راشل</div>
                        <div class="small" style="letter-spacing:0.26em;color:#8f8f8f;direction:ltr;text-align:right;">RACHEL STUDIO</div>
                    </div>
                    <p class="small mb-0" style="color:#a6a6a6;max-inline-size:38ch;">
                        طراحی مینیمال، برش دقیق و کیفیت ماندگار برای کمد لباس زنانه و مردانه معاصر.
                    </p>
                </div>

                <div class="col-6 col-md-3">
                    <h2 class="h6 text-white fw-semibold mb-3">دسترسی سریع</h2>
                    <nav aria-label="لینک‌های فوتر">
                        <ul class="list-unstyled small d-flex flex-column gap-2 mb-0">
                            <li><a href="{{ route('home') }}">صفحه اصلی</a></li>
                            <li><a href="{{ route('products.index') }}">همه محصولات</a></li>
                            <li><a href="{{ route('cart.index') }}">سبد خرید</a></li>
                            <li><a href="{{ route('profile.index') }}">حساب کاربری</a></li>
                        </ul>
                    </nav>
                </div>

                <div class="col-6 col-md-2">
                    <h2 class="h6 text-white fw-semibold mb-3">کالکشن‌ها</h2>
                    <ul class="list-unstyled small d-flex flex-column gap-2 mb-0">
                        @foreach ($navCategories as $rootCat)
                            <li><a href="{{ route('products.index', ['category' => $rootCat->slug]) }}">{{ $rootCat->name }}</a></li>
                        @endforeach
                    </ul>
                </div>

                <div class="col-12 col-md-3">
                    <h2 class="h6 text-white fw-semibold mb-3">تماس و پشتیبانی</h2>
                    <ul class="list-unstyled small d-flex flex-column gap-2 mb-0" style="color:#a6a6a6;">
                        <li><i class="bi bi-geo-alt ms-2 text-white" aria-hidden="true"></i>تهران، خیابان ولیعصر، فروشگاه مرکزی راشل</li>
                        <li class="ltr-input text-end"><i class="bi bi-telephone ms-2 text-white" aria-hidden="true"></i>021-88001234</li>
                        <li><i class="bi bi-clock ms-2 text-white" aria-hidden="true"></i>همه‌روزه از ۱۰ صبح تا ۲۱</li>
                    </ul>
                </div>
            </div>

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-3 small" style="color:#8f8f8f;">
                <span>© {{ date('Y') }} پوشاک راشل — تمامی حقوق محفوظ است.</span>
                <span style="letter-spacing:0.16em;direction:ltr;">MONOCHROME EDITION</span>
            </div>
        </div>
    </footer>

    <dialog id="confirm-delete-dialog" closedby="any" aria-labelledby="confirm-delete-title">
        <div class="dialog-body">
            <h1 id="confirm-delete-title" class="h5 fw-bold mb-2">تایید حذف</h1>
            <p id="confirm-delete-message" class="text-muted mb-4">آیا از انجام این کار اطمینان دارید؟</p>
            <form method="dialog" class="d-flex justify-content-end gap-2">
                <button type="submit" value="cancel" class="btn btn-outline-dark btn-touch" autofocus>انصراف</button>
                <button type="submit" value="confirm" class="btn btn-dark btn-touch">بله، حذف شود</button>
            </form>
        </div>
    </dialog>

    <script src="{{ asset('vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('js/rachel-ui.js') }}"></script>
    <script src="{{ asset('js/rachel-store.js') }}"></script>
    @stack('scripts')
</body>
</html>
