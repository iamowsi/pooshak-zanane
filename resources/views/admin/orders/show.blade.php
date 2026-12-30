@extends('layouts.admin')

@section('title', 'جزئیات سفارش #'.$order->id)
@section('page_title', 'جزئیات سفارش #'.$order->id)
@section('page_subtitle', 'مشاهده اقلام، اطلاعات ارسال و تغییر وضعیت')

@section('header_actions')
    <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary btn-touch">بازگشت به سفارش‌ها</a>
@endsection

@section('content')
    <div class="row g-4">
        <div class="col-12 col-lg-8">
            <section class="rachel-card">
                <div class="d-flex align-items-center justify-content-between p-3 border-bottom">
                    <h2 id="order-items-heading" class="h6 fw-bold mb-0">اقلام سفارش</h2>
                    <span class="badge bg-{{ $order->statusBadgeClass() }}">{{ $order->statusLabel() }}</span>
                </div>
                <div tabindex="0" role="region" aria-labelledby="order-items-heading" class="table-wrapper">
                    <table class="rachel-table">
                        <thead>
                            <tr>
                                <th>محصول</th>
                                <th>رنگ / سایز</th>
                                <th>تعداد</th>
                                <th>قیمت واحد</th>
                                <th>جمع جزء</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($order->items as $item)
                                <tr>
                                    <th scope="row">{{ $item->product_name ?? $item->product?->name ?? 'محصول حذف‌شده' }}</th>
                                    <td data-label="رنگ / سایز">{{ $item->color ?? '—' }} / {{ $item->size ?? '—' }}</td>
                                    <td data-label="تعداد">{{ number_format($item->quantity) }}</td>
                                    <td data-label="قیمت واحد">{{ number_format($item->price) }} تومان</td>
                                    <td data-label="جمع جزء" class="fw-medium">{{ number_format($item->subtotal) }} تومان</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="d-flex justify-content-between align-items-center p-3 border-top" style="background: var(--rachel-surface-soft);">
                    <span class="fw-semibold">مبلغ کل سفارش:</span>
                    <span class="h5 fw-bold mb-0" style="color: var(--rachel-accent);">{{ $order->formatted_total_price }}</span>
                </div>
            </section>
        </div>

        <div class="col-12 col-lg-4">
            <section class="rachel-card p-4 mb-4">
                <h2 class="h6 fw-bold mb-3 pb-2 border-bottom">اطلاعات مشتری و ارسال</h2>
                <dl class="mb-0 small">
                    <dt class="text-muted">نام مشتری</dt>
                    <dd class="mb-3 fw-medium">{{ $order->user?->name ?? 'کاربر حذف‌شده' }}</dd>

                    <dt class="text-muted">ایمیل</dt>
                    <dd class="mb-3 ltr-input">{{ $order->user?->email ?? '—' }}</dd>

                    <dt class="text-muted">شماره تماس</dt>
                    <dd class="mb-3 ltr-input">{{ $order->phone }}</dd>

                    <dt class="text-muted">آدرس ارسال</dt>
                    <dd class="mb-0">{{ $order->shipping_address }}</dd>
                </dl>
            </section>

            <section class="rachel-card p-4">
                <h2 class="h6 fw-bold mb-3 pb-2 border-bottom">تغییر وضعیت سفارش</h2>
                <form method="POST" action="{{ route('admin.orders.update-status', $order) }}" data-prevent-double-submit>
                    @csrf
                    @method('PATCH')
                    <div class="field-group mb-3">
                        <label for="status" class="form-label mb-0 fw-medium">وضعیت جدید</label>
                        <select id="status" name="status" class="form-select">
                            @foreach (\App\Models\Order::STATUSES as $key => $meta)
                                <option value="{{ $key }}" @selected($order->status === $key)>{{ $meta['label'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-rachel w-100">ذخیره وضعیت</button>
                </form>
            </section>
        </div>
    </div>
@endsection
