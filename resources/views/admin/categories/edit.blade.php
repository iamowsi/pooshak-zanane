@extends('layouts.admin')

@section('title', 'ویرایش دسته‌بندی')
@section('page_title', 'ویرایش دسته‌بندی: '.$category->name)
@section('page_subtitle', 'تغییر نام، نامک یا دسته والد')

@section('content')
    <div class="rachel-card p-4" style="max-inline-size: 860px;">
        <form method="POST" action="{{ route('admin.categories.update', $category) }}" data-prevent-double-submit novalidate>
            @csrf
            @method('PUT')
            @include('admin.categories._form', ['category' => $category])

            <div class="d-flex flex-wrap gap-2 mt-4 pt-3 border-top">
                <button type="submit" class="btn btn-rachel btn-touch">
                    <i class="bi bi-check2" aria-hidden="true"></i>
                    <span>ذخیره تغییرات</span>
                </button>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary btn-touch">بازگشت</a>
            </div>
        </form>
    </div>
@endsection
