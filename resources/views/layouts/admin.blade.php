<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'پنل مدیریت') | پوشاک راشل</title>
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/bootstrap.rtl.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/font/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/rachel-theme.css') }}">
</head>
<body>
    <div class="admin-shell">
        <div id="admin-sidebar-backdrop" class="admin-sidebar-backdrop"></div>

        <aside id="admin-sidebar" class="admin-sidebar" aria-label="منوی پنل مدیریت">
            <div class="d-flex align-items-center justify-content-between">
                <a href="{{ route('admin.dashboard') }}" class="admin-brand flex-grow-1 mb-0">
                    <span class="admin-brand-mark" aria-hidden="true">ر</span>
                    <span class="d-flex flex-column lh-sm">
                        <strong class="fs-6">پوشاک راشل</strong>
                        <small style="color:#8f8f8f;font-size:.7rem;letter-spacing:.18em;direction:ltr;text-align:right;">ADMIN PANEL</small>
                    </span>
                </a>
                <button type="button" class="btn btn-sm text-light d-lg-none" data-sidebar-close aria-label="بستن منو">
                    <i class="bi bi-x-lg fs-5" aria-hidden="true"></i>
                </button>
            </div>

            <hr class="my-3" style="border-color: var(--rachel-sidebar-border); opacity: 1;">

            <nav class="d-flex flex-column gap-1 flex-grow-1" aria-label="بخش‌های مدیریت">
                <a href="{{ route('admin.dashboard') }}"
                   class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}"
                   @if(request()->routeIs('admin.dashboard')) aria-current="page" @endif>
                    <i class="bi bi-speedometer2" aria-hidden="true"></i>
                    <span>داشبورد</span>
                </a>

                <a href="{{ route('admin.categories.index') }}"
                   class="admin-nav-link {{ request()->routeIs('admin.categories.*') ? 'is-active' : '' }}"
                   @if(request()->routeIs('admin.categories.*')) aria-current="page" @endif>
                    <i class="bi bi-grid" aria-hidden="true"></i>
                    <span>مدیریت دسته‌بندی‌ها</span>
                </a>

                <a href="{{ route('admin.products.index') }}"
                   class="admin-nav-link {{ request()->routeIs('admin.products.*') ? 'is-active' : '' }}"
                   @if(request()->routeIs('admin.products.*')) aria-current="page" @endif>
                    <i class="bi bi-bag-check" aria-hidden="true"></i>
                    <span>مدیریت محصولات</span>
                </a>

                <a href="{{ route('admin.orders.index') }}"
                   class="admin-nav-link {{ request()->routeIs('admin.orders.*') ? 'is-active' : '' }}"
                   @if(request()->routeIs('admin.orders.*')) aria-current="page" @endif>
                    <i class="bi bi-receipt" aria-hidden="true"></i>
                    <span>مدیریت سفارش‌ها</span>
                </a>

                <a href="{{ route('admin.users.index') }}"
                   class="admin-nav-link {{ request()->routeIs('admin.users.*') ? 'is-active' : '' }}"
                   @if(request()->routeIs('admin.users.*')) aria-current="page" @endif>
                    <i class="bi bi-people" aria-hidden="true"></i>
                    <span>مدیریت کاربران</span>
                </a>
            </nav>

            <hr class="my-3" style="border-color: var(--rachel-sidebar-border); opacity: 1;">

            <div class="d-flex flex-column gap-1">
                <a href="{{ route('home') }}" class="admin-nav-link">
                    <i class="bi bi-shop" aria-hidden="true"></i>
                    <span>مشاهده فروشگاه</span>
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="admin-nav-link w-100 border-0 bg-transparent text-start" style="color: #f8a5a5;">
                        <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
                        <span>خروج از حساب</span>
                    </button>
                </form>
            </div>
        </aside>

        <div class="admin-main">
            <header class="admin-topbar">
                <div class="d-flex align-items-center gap-2 min-w-0">
                    <button type="button"
                            class="btn btn-outline-dark d-lg-none btn-touch px-2"
                            data-sidebar-toggle
                            aria-controls="admin-sidebar"
                            aria-expanded="false"
                            aria-label="باز کردن منوی مدیریت">
                        <i class="bi bi-list fs-4" aria-hidden="true"></i>
                    </button>
                    <div class="min-w-0">
                        <h1 class="h5 fw-bold mb-0 text-truncate">@yield('page_title', 'داشبورد')</h1>
                        @hasSection('page_subtitle')
                            <p class="small text-muted mb-0 text-truncate">@yield('page_subtitle')</p>
                        @endif
                    </div>
                </div>

                <div class="d-flex align-items-center gap-3 flex-shrink-0">
                    @yield('header_actions')
                    <div class="d-none d-sm-flex align-items-center gap-2 border-start ps-3">
                        <span class="text-white fw-bold"
                              style="inline-size:36px;block-size:36px;background:#0a0a0a;display:grid;place-items:center;"
                              aria-hidden="true">
                            {{ mb_substr(auth()->user()->name, 0, 1, 'UTF-8') }}
                        </span>
                        <div class="lh-sm">
                            <div class="small fw-semibold">{{ auth()->user()->name }}</div>
                            <div class="text-muted" style="font-size:.75rem;">{{ auth()->user()->roleLabel() }}</div>
                        </div>
                    </div>
                </div>
            </header>

            <main class="admin-content">
                @if (session('success'))
                    <div class="alert alert-dark alert-dismissible fade show d-flex align-items-center gap-2 border-0 mb-4" role="status">
                        <i class="bi bi-check2-circle flex-shrink-0" aria-hidden="true"></i>
                        <div class="flex-grow-1">{{ session('success') }}</div>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="بستن"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 mb-4" role="alert">
                        <i class="bi bi-exclamation-octagon-fill flex-shrink-0" aria-hidden="true"></i>
                        <div class="flex-grow-1">{{ session('error') }}</div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="بستن"></button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger mb-4" role="alert">
                        <div class="fw-semibold mb-1 d-flex align-items-center gap-2">
                            <i class="bi bi-exclamation-triangle-fill" aria-hidden="true"></i>
                            <span>لطفاً خطاهای زیر را بررسی و اصلاح کنید:</span>
                        </div>
                        <ul class="mb-0 pe-3 small">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <dialog id="confirm-delete-dialog" closedby="any" aria-labelledby="confirm-delete-title">
        <div class="dialog-body">
            <h1 id="confirm-delete-title" class="h5 fw-bold mb-2">تایید حذف</h1>
            <p id="confirm-delete-message" class="text-muted mb-4">آیا از حذف این مورد اطمینان دارید؟</p>
            <form method="dialog" class="d-flex justify-content-end gap-2">
                <button type="submit" value="cancel" class="btn btn-outline-dark btn-touch" autofocus>انصراف</button>
                <button type="submit" value="confirm" class="btn btn-dark btn-touch">بله، حذف شود</button>
            </form>
        </div>
    </dialog>

    <script src="{{ asset('vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('js/rachel-ui.js') }}"></script>
    @stack('scripts')
</body>
</html>
