@extends('layouts.admin')

@section('title', 'داشبورد')
@section('page_title', 'داشبورد مدیریت')
@section('page_subtitle', 'خلاصه وضعیت فروشگاه اینترنتی «پوشاک راشل»')

@section('header_actions')
    <a href="{{ route('admin.products.create') }}" class="btn btn-rachel btn-touch">
        <i class="bi bi-plus-lg" aria-hidden="true"></i>
        <span class="d-none d-sm-inline">افزودن محصول</span>
    </a>
@endsection

@section('content')
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div>
                    <div class="small text-muted mb-1">کل محصولات</div>
                    <div class="h3 fw-bold mb-1">{{ number_format($stats['total_products']) }}</div>
                    <div class="small text-success">{{ number_format($stats['active_products']) }} محصول فعال</div>
                </div>
                <span class="stat-icon" style="background: #0a0a0a; color: #ffffff; border-color: #0a0a0a;" aria-hidden="true">
                    <i class="bi bi-bag-check"></i>
                </span>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div>
                    <div class="small text-muted mb-1">دسته‌بندی‌ها</div>
                    <div class="h3 fw-bold mb-1">{{ number_format($stats['total_categories']) }}</div>
                    <a href="{{ route('admin.categories.index') }}" class="small text-decoration-none" style="color: var(--rachel-accent);">مدیریت دسته‌ها</a>
                </div>
                <span class="stat-icon" aria-hidden="true">
                    <i class="bi bi-grid"></i>
                </span>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div>
                    <div class="small text-muted mb-1">سفارش‌های جدید</div>
                    <div class="h3 fw-bold mb-1">{{ number_format($stats['pending_orders']) }}</div>
                    <div class="small text-muted">از {{ number_format($stats['total_orders']) }} سفارش کل</div>
                </div>
                <span class="stat-icon" aria-hidden="true">
                    <i class="bi bi-receipt"></i>
                </span>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div>
                    <div class="small text-muted mb-1">مجموع فروش تاییدشده</div>
                    <div class="h4 fw-bold mb-1">{{ number_format($stats['total_sales']) }} <span class="fs-6 fw-normal text-muted">تومان</span></div>
                    <div class="small text-muted">{{ number_format($stats['total_users']) }} مشتری ثبت‌نام‌شده</div>
                </div>
                <span class="stat-icon" style="background: #0a0a0a; color: #ffffff; border-color: #0a0a0a;" aria-hidden="true">
                    <i class="bi bi-cash-stack"></i>
                </span>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-12 col-xl-7">
            <section class="rachel-card h-100">
                <div class="d-flex align-items-center justify-content-between p-3 border-bottom">
                    <h2 id="recent-orders-heading" class="h6 fw-bold mb-0">آخرین سفارش‌ها</h2>
                    <a href="{{ route('admin.orders.index') }}" class="small text-decoration-none" style="color: var(--rachel-accent);">مشاهده همه</a>
                </div>
                <div tabindex="0" role="region" aria-labelledby="recent-orders-heading" class="table-wrapper">
                    <table class="rachel-table">
                        <thead>
                            <tr>
                                <th>شماره سفارش</th>
                                <th>مشتری</th>
                                <th>مبلغ کل</th>
                                <th>وضعیت</th>
                                <th>جزئیات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentOrders as $order)
                                <tr>
                                    <th scope="row">#{{ $order->id }}</th>
                                    <td data-label="مشتری">{{ $order->user?->name ?? 'کاربر حذف‌شده' }}</td>
                                    <td data-label="مبلغ کل">{{ $order->formatted_total_price }}</td>
                                    <td data-label="وضعیت">
                                        <span class="badge bg-{{ $order->statusBadgeClass() }}">{{ $order->statusLabel() }}</span>
                                    </td>
                                    <td data-label="جزئیات">
                                        <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-secondary">بررسی</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">هنوز سفارشی ثبت نشده است.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        <div class="col-12 col-xl-5">
            <section class="rachel-card h-100">
                <div class="d-flex align-items-center justify-content-between p-3 border-bottom">
                    <h2 id="low-stock-heading" class="h6 fw-bold mb-0">هشدار موجودی کم (۵ عدد یا کمتر)</h2>
                    <a href="{{ route('admin.products.index') }}" class="small text-decoration-none" style="color: var(--rachel-accent);">محصولات</a>
                </div>
                <div class="p-3 d-flex flex-column gap-2">
                    @forelse ($lowStockVariants as $variant)
                        <div class="d-flex align-items-center justify-content-between gap-2 p-2 border" style="background: var(--rachel-surface-soft);">
                            <div class="min-w-0">
                                <a href="{{ route('admin.products.edit', $variant->product_id) }}" class="fw-medium text-decoration-none text-dark d-block text-truncate">
                                    {{ $variant->product?->name ?? 'محصول' }}
                                </a>
                                <div class="small text-muted">رنگ: {{ $variant->color }} | سایز: {{ $variant->size }}</div>
                            </div>
                            <span class="badge {{ $variant->stock === 0 ? 'bg-danger' : 'bg-warning text-dark' }} flex-shrink-0">
                                {{ $variant->stock === 0 ? 'ناموجود' : $variant->stock.' عدد' }}
                            </span>
                        </div>
                    @empty
                        <div class="text-center text-muted py-4">
                            <i class="bi bi-check-circle text-success fs-3 d-block mb-2" aria-hidden="true"></i>
                            موجودی همه تنوع‌های محصول در وضعیت مناسب است.
                        </div>
                    @endforelse
                </div>
            </section>
        </div>

        <div class="col-12">
            <section class="rachel-card">
                <div class="d-flex align-items-center justify-content-between p-3 border-bottom">
                    <h2 id="recent-products-heading" class="h6 fw-bold mb-0">آخرین محصولات اضافه‌شده</h2>
                    <a href="{{ route('admin.products.index') }}" class="small text-decoration-none" style="color: var(--rachel-accent);">مدیریت همه محصولات</a>
                </div>
                <div tabindex="0" role="region" aria-labelledby="recent-products-heading" class="table-wrapper">
                    <table class="rachel-table">
                        <thead>
                            <tr>
                                <th>محصول</th>
                                <th>دسته‌بندی</th>
                                <th>قیمت</th>
                                <th>موجودی کل</th>
                                <th>وضعیت</th>
                                <th>عملیات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentProducts as $product)
                                <tr>
                                    <th scope="row">
                                        <div class="d-flex align-items-center gap-2">
                                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="product-thumb">
                                            <span>{{ $product->name }}</span>
                                        </div>
                                    </th>
                                    <td data-label="دسته‌بندی">{{ $product->category?->name ?? '—' }}</td>
                                    <td data-label="قیمت">{{ $product->formatted_price }}</td>
                                    <td data-label="موجودی کل">{{ number_format($product->total_stock) }} عدد</td>
                                    <td data-label="وضعیت">
                                        <span class="badge {{ $product->is_active ? 'bg-success' : 'bg-secondary' }}">
                                            {{ $product->is_active ? 'فعال' : 'غیرفعال' }}
                                        </span>
                                    </td>
                                    <td data-label="عملیات">
                                        <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-outline-secondary">ویرایش</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">هنوز محصولی ثبت نشده است.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
@endsection
