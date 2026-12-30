@extends('layouts.app')

@section('title', 'حساب کاربری و سفارش‌ها | پوشاک راشل')

@section('content')
    <div class="container py-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
            <div>
                <h1 class="h3 fw-bold mb-1">حساب کاربری</h1>
                <p class="small text-muted mb-0">مدیریت اطلاعات تماس، آدرس ارسال و مشاهده تاریخچه سفارش‌ها</p>
            </div>
            @if ($user->isAdmin())
                <a href="{{ route('admin.dashboard') }}" class="btn btn-rachel-outline btn-touch">
                    <i class="bi bi-speedometer2" aria-hidden="true"></i>
                    ورود به پنل مدیریت
                </a>
            @endif
        </div>

        <div class="row g-4 align-items-start">
            <div class="col-12 col-lg-4">
                <section class="rachel-card p-4">
                    <h2 class="h6 fw-bold mb-3 pb-2 border-bottom">اطلاعات حساب</h2>
                    <form method="POST" action="{{ route('profile.update') }}" data-prevent-double-submit novalidate>
                        @csrf
                        @method('PUT')

                        <div class="field-group mb-3">
                            <label for="profile-email" class="form-label mb-0 small fw-medium">ایمیل</label>
                            <input type="email" id="profile-email" class="form-control ltr-input bg-light" value="{{ $user->email }}" readonly disabled>
                        </div>

                        <div class="field-group mb-3">
                            <label for="profile-name" class="form-label mb-0 small fw-medium">نام و نام خانوادگی</label>
                            <input type="text" id="profile-name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" autocomplete="name" required>
                            @error('name')
                                <div class="field-error is-server-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="field-group mb-3">
                            <label for="profile-phone" class="form-label mb-0 small fw-medium">شماره تماس</label>
                            <input type="tel" id="profile-phone" name="phone" class="form-control ltr-input @error('phone') is-invalid @enderror" value="{{ old('phone', $user->phone) }}" autocomplete="tel" inputmode="tel">
                            @error('phone')
                                <div class="field-error is-server-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="field-group mb-4">
                            <label for="profile-address" class="form-label mb-0 small fw-medium">آدرس پیش‌فرض ارسال</label>
                            <textarea id="profile-address" name="address" class="form-control @error('address') is-invalid @enderror" autocomplete="street-address" rows="3">{{ old('address', $user->address) }}</textarea>
                            @error('address')
                                <div class="field-error is-server-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-rachel w-100">ذخیره اطلاعات</button>
                    </form>
                </section>
            </div>

            <div class="col-12 col-lg-8">
                <section class="rachel-card">
                    <div class="d-flex align-items-center justify-content-between p-3 border-bottom">
                        <h2 id="my-orders-heading" class="h6 fw-bold mb-0">تاریخچه سفارش‌های من ({{ number_format($orders->total()) }})</h2>
                    </div>

                    <div tabindex="0" role="region" aria-labelledby="my-orders-heading" class="table-wrapper">
                        <table class="rachel-table">
                            <thead>
                                <tr>
                                    <th scope="col">شماره سفارش</th>
                                    <th scope="col">تاریخ ثبت</th>
                                    <th scope="col">تعداد اقلام</th>
                                    <th scope="col">مبلغ کل</th>
                                    <th scope="col">وضعیت</th>
                                    <th scope="col">جزئیات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($orders as $order)
                                    <tr>
                                        <th scope="row">#{{ $order->id }}</th>
                                        <td data-label="تاریخ ثبت" class="small text-muted">{{ $order->created_at?->format('Y/m/d H:i') }}</td>
                                        <td data-label="تعداد اقلام">{{ number_format($order->items->sum('quantity')) }} عدد</td>
                                        <td data-label="مبلغ کل" class="fw-medium">{{ $order->formatted_total_price }}</td>
                                        <td data-label="وضعیت">
                                            <span class="badge bg-{{ $order->statusBadgeClass() }}">{{ $order->statusLabel() }}</span>
                                        </td>
                                        <td data-label="جزئیات">
                                            <a href="{{ route('profile.orders.show', $order) }}" class="btn btn-sm btn-outline-secondary">مشاهده</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-5">
                                            شما هنوز سفارشی ثبت نکرده‌اید.
                                            <div class="mt-3">
                                                <a href="{{ route('products.index') }}" class="btn btn-sm btn-rachel">شروع خرید</a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if ($orders->hasPages())
                        <div class="p-3 border-top">
                            {{ $orders->links('vendor.pagination.rachel') }}
                        </div>
                    @endif
                </section>
            </div>
        </div>
    </div>
@endsection
