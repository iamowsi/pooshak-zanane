@extends('layouts.auth')

@section('title', 'عدم دسترسی | پوشاک راشل')
@section('heading', 'دسترسی محدود است')
@section('subtitle', 'خطای ۴۰۳ - عدم مجوز دسترسی')

@section('content')
    <div class="text-center">
        <div class="border border-dark d-inline-flex align-items-center justify-content-center mb-3 bg-dark text-white"
             style="inline-size:64px;block-size:64px;">
            <i class="bi bi-shield-exclamation fs-2" aria-hidden="true"></i>
        </div>
        <h1 class="h5 fw-bold mb-2">اجازه دسترسی به این بخش را ندارید</h1>
        <p class="text-muted small mb-4">
            {{ $exception->getMessage() ?: 'این صفحه فقط برای مدیر فروشگاه پوشاک راشل در دسترس است.' }}
        </p>
        <div class="d-flex justify-content-center gap-2">
            <a href="{{ route('home') }}" class="btn btn-rachel btn-touch">بازگشت به صفحه اصلی</a>
        </div>
    </div>
@endsection
