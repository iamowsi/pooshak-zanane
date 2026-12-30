@extends('layouts.admin')

@section('title', 'مدیریت محصولات')
@section('page_title', 'مدیریت محصولات')
@section('page_subtitle', 'افزودن، ویرایش، آپلود تصویر و مدیریت موجودی رنگ و سایز')

@section('header_actions')
    <a href="{{ route('admin.products.create') }}" class="btn btn-rachel btn-touch">
        <i class="bi bi-plus-lg" aria-hidden="true"></i>
        <span>افزودن محصول جدید</span>
    </a>
@endsection

@section('content')
    <section class="rachel-card p-3 mb-4">
        <search>
            <form method="GET" action="{{ route('admin.products.index') }}" class="row g-2 align-items-end">
                <div class="col-12 col-md-4">
                    <label for="filter-q" class="form-label small fw-medium mb-1">جست‌وجو</label>
                    <input type="search" id="filter-q" name="q" class="form-control" value="{{ request('q') }}" placeholder="نام یا نامک محصول...">
                </div>
                <div class="col-12 col-sm-6 col-md-3">
                    <label for="filter-category" class="form-label small fw-medium mb-1">دسته‌بندی</label>
                    <select id="filter-category" name="category_id" class="form-select">
                        <option value="">همه دسته‌بندی‌ها</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected((string) request('category_id') === (string) $category->id)>
                                {{ $category->parent ? $category->parent->name.' ← '.$category->name : $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-sm-6 col-md-2">
                    <label for="filter-status" class="form-label small fw-medium mb-1">وضعیت</label>
                    <select id="filter-status" name="status" class="form-select">
                        <option value="">همه</option>
                        <option value="active" @selected(request('status') === 'active')>فعال</option>
                        <option value="inactive" @selected(request('status') === 'inactive')>غیرفعال</option>
                    </select>
                </div>
                <div class="col-12 col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-rachel btn-touch flex-grow-1">اعمال فیلتر</button>
                    @if (request()->hasAny(['q', 'category_id', 'status']))
                        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary btn-touch">پاک کردن</a>
                    @endif
                </div>
            </form>
        </search>
    </section>

    <section class="rachel-card">
        <div class="d-flex align-items-center justify-content-between p-3 border-bottom">
            <h2 id="products-table-heading" class="h6 fw-bold mb-0">فهرست محصولات ({{ number_format($products->total()) }})</h2>
        </div>

        <div tabindex="0" role="region" aria-labelledby="products-table-heading" class="table-wrapper">
            <table class="rachel-table">
                <thead>
                    <tr>
                        <th>محصول</th>
                        <th>دسته‌بندی</th>
                        <th>قیمت</th>
                        <th>تنوع‌ها و موجودی</th>
                        <th>وضعیت</th>
                        <th>عملیات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <th scope="row">
                                <div class="d-flex align-items-center gap-3">
                                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="product-thumb flex-shrink-0">
                                    <div class="min-w-0">
                                        <div class="fw-semibold">{{ $product->name }}</div>
                                        <div class="small text-muted fw-normal"><code>{{ $product->slug }}</code></div>
                                    </div>
                                </div>
                            </th>
                            <td data-label="دسته‌بندی">
                                @if ($product->category)
                                    <span class="badge bg-light text-dark border">
                                        {{ $product->category->parent ? $product->category->parent->name.' / '.$product->category->name : $product->category->name }}
                                    </span>
                                @else
                                    —
                                @endif
                            </td>
                            <td data-label="قیمت" class="fw-medium">{{ $product->formatted_price }}</td>
                            <td data-label="موجودی">
                                <div class="fw-medium">{{ number_format($product->total_stock) }} عدد</div>
                                <div class="small text-muted">{{ $product->variants->count() }} ترکیب رنگ/سایز</div>
                            </td>
                            <td data-label="وضعیت">
                                <span class="badge {{ $product->is_active ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $product->is_active ? 'فعال در فروشگاه' : 'غیرفعال' }}
                                </span>
                            </td>
                            <td data-label="عملیات">
                                <div class="d-inline-flex gap-2">
                                    @if ($product->is_active)
                                        <a href="{{ route('products.show', $product->slug) }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-primary" title="مشاهده در فروشگاه" aria-label="مشاهده {{ $product->name }} در فروشگاه">
                                            <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i>
                                        </a>
                                    @endif
                                    <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-outline-secondary">
                                        <i class="bi bi-pencil ms-1" aria-hidden="true"></i>ویرایش
                                    </a>
                                    <form id="delete-product-{{ $product->id }}" method="POST" action="{{ route('admin.products.destroy', $product) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button"
                                                class="btn btn-sm btn-outline-danger"
                                                data-delete-trigger
                                                data-delete-form="delete-product-{{ $product->id }}"
                                                data-delete-title="حذف محصول"
                                                data-delete-message="آیا از حذف محصول «{{ $product->name }}» و تصویر آن اطمینان دارید؟">
                                            <i class="bi bi-trash ms-1" aria-hidden="true"></i>حذف
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-5">
                                محصولی مطابق جست‌وجو یا فیلتر شما پیدا نشد.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($products->hasPages())
            <div class="p-3 border-top">
                {{ $products->links('vendor.pagination.rachel') }}
            </div>
        @endif
    </section>
@endsection
