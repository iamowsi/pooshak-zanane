@extends('layouts.auth')

@section('title', 'ورود به حساب | پوشاک راشل')
@section('heading', 'ورود به حساب کاربری')
@section('subtitle', 'ایمیل و رمز عبور خود را وارد کنید')

@section('content')
    <form method="POST" action="{{ route('login.submit') }}" data-prevent-double-submit novalidate>
        @csrf

        <div class="field-group mb-3">
            <label for="email" class="form-label mb-0 fw-medium">ایمیل</label>
            <span id="email-hint" class="field-hint">مثال: name@example.com</span>
            <input type="email"
                   id="email"
                   name="email"
                   class="form-control ltr-input @error('email') is-invalid @enderror"
                   value="{{ old('email') }}"
                   autocomplete="username"
                   spellcheck="false"
                   enterkeyhint="next"
                   aria-describedby="email-hint"
                   data-error="email-error"
                   required>
            <div id="email-error" class="field-error @error('email') is-server-error @enderror">
                @error('email')
                    {{ $message }}
                @else
                    لطفاً یک ایمیل معتبر وارد کنید.
                @enderror
            </div>
        </div>

        <div class="field-group mb-3">
            <label for="password" class="form-label mb-0 fw-medium">رمز عبور</label>
            <div class="password-field-wrap">
                <input type="password"
                       id="password"
                       name="password"
                       class="form-control ltr-input @error('password') is-invalid @enderror"
                       autocomplete="current-password"
                       enterkeyhint="done"
                       data-error="password-error"
                       required>
                <button type="button"
                        class="password-toggle-btn"
                        data-toggle-password="password"
                        aria-pressed="false"
                        aria-label="نمایش رمز عبور">
                    <i class="bi bi-eye" aria-hidden="true"></i>
                </button>
            </div>
            <div id="password-error" class="field-error @error('password') is-server-error @enderror">
                @error('password')
                    {{ $message }}
                @else
                    وارد کردن رمز عبور الزامی است.
                @enderror
            </div>
        </div>

        <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" value="1" id="remember" name="remember" @checked(old('remember'))>
            <label class="form-check-label small" for="remember">مرا به خاطر بسپار</label>
        </div>

        <button type="submit" class="btn btn-rachel w-100">ورود به حساب</button>

        <p class="text-center small text-muted mt-4 mb-0">
            حساب کاربری ندارید؟
            <a href="{{ route('register') }}" class="text-decoration-underline fw-semibold text-dark">ثبت‌نام کنید</a>
        </p>
    </form>
@endsection
