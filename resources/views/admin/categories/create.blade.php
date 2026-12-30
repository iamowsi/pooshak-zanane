@extends('layouts.admin')

@section('title', 'ایجاد دسته‌بندی جدید')
@section('page_title', 'ایجاد دسته‌بندی جدید')
@section('page_subtitle', 'تعریف دسته اصلی یا زیرمجموعه برای محصولات پوشاک راشل')

@section('content')
    <div class="rachel-card p-4" style="max-inline-size: 860px;">
        <form method="POST" action="{{ route('admin.categories.store') }}" data-prevent-double-submit novalidate>
            @csrf
            @include('admin.categories._form')

            <div class="d-flex flex-wrap gap-2 mt-4 pt-3 border-top">
                <button type="submit" class="btn btn-rachel btn-touch">
                    <i class="bi bi-check2" aria-hidden="true"></i>
                    <span>ثبت دسته‌بندی</span>
                </button>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary btn-touch">بازگشت</a>
            </div>
        </form>
    </div>
@endsection
