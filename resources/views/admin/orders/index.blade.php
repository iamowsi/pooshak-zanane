@extends('layouts.admin')

@section('title', 'مدیریت سفارش‌ها')
@section('page_title', 'مدیریت سفارش‌ها')
@section('page_subtitle', 'بررسی سفارش‌های مشتریان و تغییر وضعیت ارسال')

@section('content')
    <section class="rachel-card p-3 mb-4">
        <div class="d-flex flex-wrap gap-2 align-items-center">
            <a href="{{ route('admin.orders.index') }}"
               class="btn btn-sm {{ !request('status') ? 'btn-rachel' : 'btn-outline-secondary' }}">همه سفارش‌ها</a>
            @foreach (\App\Models\Order::STATUSES as $key => $meta)
                <a href="{{ route('admin.orders.index', ['status' => $key]) }}"
                   class="btn btn-sm {{ request('status') === $key ? 'btn-rachel' : 'btn-outline-secondary' }}">
                    {{ $meta['label'] }}
                </a>
            @endforeach
        </div>
    </section>

    <section class="rachel-card">
        <div class="d-flex align-items-center justify-content-between p-3 border-bottom">
            <h2 id="orders-table-heading" class="h6 fw-bold mb-0">فهرست سفارش‌ها ({{ number_format($orders->total()) }})</h2>
        </div>

        <div tabindex="0" role="region" aria-labelledby="orders-table-heading" class="table-wrapper">
            <table class="rachel-table">
                <thead>
                    <tr>
                        <th>شماره</th>
                        <th>مشتری</th>
                        <th>شماره تماس</th>
                        <th>تعداد اقلام</th>
                        <th>مبلغ کل</th>
                        <th>وضعیت</th>
                        <th>تاریخ ثبت</th>
                        <th>عملیات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr>
                            <th scope="row">#{{ $order->id }}</th>
                            <td data-label="مشتری">{{ $order->user?->name ?? 'کاربر حذف‌شده' }}</td>
                            <td data-label="شماره تماس" class="ltr-input">{{ $order->phone }}</td>
                            <td data-label="تعداد اقلام">{{ number_format($order->items->sum('quantity')) }} عدد</td>
                            <td data-label="مبلغ کل" class="fw-medium">{{ $order->formatted_total_price }}</td>
                            <td data-label="وضعیت">
                                <span class="badge bg-{{ $order->statusBadgeClass() }}">{{ $order->statusLabel() }}</span>
                            </td>
                            <td data-label="تاریخ ثبت" class="small text-muted">{{ $order->created_at?->format('Y/m/d H:i') }}</td>
                            <td data-label="عملیات">
                                <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-secondary">مشاهده و تغییر وضعیت</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-5">سفارشی در این وضعیت ثبت نشده است.</td>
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
@endsection
