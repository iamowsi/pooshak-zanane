@extends('layouts.admin')

@section('title', 'افزودن محصول جدید')
@section('page_title', 'افزودن محصول جدید')
@section('page_subtitle', 'ثبت مشخصات کالا، قیمت، تصویر و موجودی رنگ و سایز')

@section('content')
    <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" data-prevent-double-submit novalidate>
        @csrf
        @include('admin.products._form')

        <div class="d-flex flex-wrap gap-2 mt-4">
            <button type="submit" class="btn btn-rachel btn-touch">
                <i class="bi bi-check2" aria-hidden="true"></i>
                <span>ثبت محصول</span>
            </button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary btn-touch">انصراف و بازگشت</a>
        </div>
    </form>
@endsection
