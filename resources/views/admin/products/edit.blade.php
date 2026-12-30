@extends('layouts.admin')

@section('title', 'ویرایش محصول')
@section('page_title', 'ویرایش محصول: '.$product->name)
@section('page_subtitle', 'به‌روزرسانی اطلاعات، تصویر و موجودی تنوع‌ها')

@section('content')
    <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data" data-prevent-double-submit novalidate>
        @csrf
        @method('PUT')
        @include('admin.products._form', ['product' => $product])

        <div class="d-flex flex-wrap gap-2 mt-4">
            <button type="submit" class="btn btn-rachel btn-touch">
                <i class="bi bi-check2" aria-hidden="true"></i>
                <span>ذخیره تغییرات</span>
            </button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary btn-touch">بازگشت به لیست محصولات</a>
        </div>
    </form>
@endsection
