@extends('layouts.auth')

@section('title', 'ثبت‌نام | پوشاک راشل')
@section('heading', 'ساخت حساب کاربری')
@section('subtitle', 'به خانواده پوشاک راشل بپیوندید')

@section('content')
    <form method="POST" action="{{ route('register.submit') }}" data-prevent-double-submit novalidate>
        @csrf

        <div class="field-group mb-3">
            <label for="name" class="form-label mb-0 fw-medium">نام و نام خانوادگی</label>
            <input type="text"
                   id="name"
                   name="name"
                   class="form-control @error('name') is-invalid @enderror"
                   value="{{ old('name') }}"
                   autocomplete="name"
                   enterkeyhint="next"
                   data-error="name-error"
                   required>
            <div id="name-error" class="field-error @error('name') is-server-error @enderror">
                @error('name')
                    {{ $message }}
                @else
                    لطفاً نام و نام خانوادگی خود را وارد کنید.
                @enderror
            </div>
        </div>

        <div class="field-group mb-3">
            <label for="email" class="form-label mb-0 fw-medium">ایمیل</label>
            <span id="register-email-hint" class="field-hint">برای ورود به حساب و پیگیری سفارش‌ها استفاده می‌شود.</span>
            <input type="email"
                   id="email"
                   name="email"
                   class="form-control ltr-input @error('email') is-invalid @enderror"
                   value="{{ old('email') }}"
                   autocomplete="username"
                   spellcheck="false"
                   enterkeyhint="next"
                   aria-describedby="register-email-hint"
                   data-error="register-email-error"
                   required>
            <div id="register-email-error" class="field-error @error('email') is-server-error @enderror">
                @error('email')
                    {{ $message }}
                @else
                    لطفاً یک ایمیل معتبر وارد کنید.
                @enderror
            </div>
        </div>

        <div class="field-group mb-3">
            <label for="phone" class="form-label mb-0 fw-medium">شماره تماس <span class="text-muted fw-normal small">(اختیاری)</span></label>
            <input type="tel"
                   id="phone"
                   name="phone"
                   class="form-control ltr-input @error('phone') is-invalid @enderror"
                   value="{{ old('phone') }}"
                   autocomplete="tel"
                   inputmode="tel"
                   enterkeyhint="next">
            @error('phone')
                <div class="field-error is-server-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="field-group mb-4">
            <label for="password" class="form-label mb-0 fw-medium">رمز عبور</label>
            <span id="register-password-hint" class="field-hint">حداقل ۸ کاراکتر انتخاب کنید.</span>
            <div class="password-field-wrap">
                <input type="password"
                       id="password"
                       name="password"
                       class="form-control ltr-input @error('password') is-invalid @enderror"
                       autocomplete="new-password"
                       minlength="8"
                       enterkeyhint="done"
                       aria-describedby="register-password-hint"
                       data-error="register-password-error"
                       required>
                <button type="button"
                        class="password-toggle-btn"
                        data-toggle-password="password"
                        aria-pressed="false"
                        aria-label="نمایش رمز عبور">
                    <i class="bi bi-eye" aria-hidden="true"></i>
                </button>
            </div>
            <div id="register-password-error" class="field-error @error('password') is-server-error @enderror">
                @error('password')
                    {{ $message }}
                @else
                    رمز عبور باید حداقل ۸ کاراکتر باشد.
                @enderror
            </div>
        </div>

        <button type="submit" class="btn btn-rachel w-100">ایجاد حساب کاربری</button>

        <p class="text-center small text-muted mt-4 mb-0">
            قبلاً ثبت‌نام کرده‌اید؟
            <a href="{{ route('login') }}" class="text-decoration-underline fw-semibold text-dark">وارد شوید</a>
        </p>
    </form>
@endsection
