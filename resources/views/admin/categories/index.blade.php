@extends('layouts.admin')

@section('title', 'مدیریت دسته‌بندی‌ها')
@section('page_title', 'مدیریت دسته‌بندی‌ها')
@section('page_subtitle', 'افزودن، ویرایش و سازمان‌دهی دسته‌بندی‌های اصلی و زیرمجموعه‌ها')

@section('header_actions')
    <a href="{{ route('admin.categories.create') }}" class="btn btn-rachel btn-touch">
        <i class="bi bi-plus-lg" aria-hidden="true"></i>
        <span>دسته‌بندی جدید</span>
    </a>
@endsection

@section('content')
    <section class="rachel-card">
        <div class="d-flex align-items-center justify-content-between p-3 border-bottom">
            <h2 id="categories-table-heading" class="h6 fw-bold mb-0">فهرست دسته‌بندی‌ها ({{ number_format($categories->total()) }})</h2>
        </div>

        <div tabindex="0" role="region" aria-labelledby="categories-table-heading" class="table-wrapper">
            <table class="rachel-table">
                <thead>
                    <tr>
                        <th>نام دسته‌بندی</th>
                        <th>نامک (Slug)</th>
                        <th>دسته والد</th>
                        <th>تعداد زیرمجموعه</th>
                        <th>تعداد محصول</th>
                        <th>عملیات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <th scope="row">
                                @if ($category->parent)
                                    <i class="bi bi-arrow-return-left text-muted ms-1" aria-hidden="true"></i>
                                @endif
                                {{ $category->name }}
                            </th>
                            <td data-label="نامک (Slug)">
                                <code class="small">{{ $category->slug }}</code>
                            </td>
                            <td data-label="دسته والد">
                                @if ($category->parent)
                                    <span class="badge bg-light text-dark border">{{ $category->parent->name }}</span>
                                @else
                                    <span class="text-muted small">دسته اصلی</span>
                                @endif
                            </td>
                            <td data-label="زیرمجموعه‌ها">{{ number_format($category->children_count) }}</td>
                            <td data-label="محصولات">{{ number_format($category->products_count) }}</td>
                            <td data-label="عملیات">
                                <div class="d-inline-flex gap-2">
                                    <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-outline-secondary">
                                        <i class="bi bi-pencil ms-1" aria-hidden="true"></i>ویرایش
                                    </a>
                                    <form id="delete-category-{{ $category->id }}" method="POST" action="{{ route('admin.categories.destroy', $category) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button"
                                                class="btn btn-sm btn-outline-danger"
                                                data-delete-trigger
                                                data-delete-form="delete-category-{{ $category->id }}"
                                                data-delete-title="حذف دسته‌بندی"
                                                data-delete-message="آیا از حذف دسته‌بندی «{{ $category->name }}» اطمینان دارید؟">
                                            <i class="bi bi-trash ms-1" aria-hidden="true"></i>حذف
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-5">
                                هنوز دسته‌بندی ثبت نشده است. اولین دسته‌بندی را ایجاد کنید.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($categories->hasPages())
            <div class="p-3 border-top">
                {{ $categories->links('vendor.pagination.rachel') }}
            </div>
        @endif
    </section>
@endsection
