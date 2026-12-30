@extends('layouts.admin')

@section('title', 'مدیریت کاربران')
@section('page_title', 'مدیریت کاربران')
@section('page_subtitle', 'فهرست مشتریان و مدیران ثبت‌نام‌شده در پوشاک راشل')

@section('content')
    <section class="rachel-card p-3 mb-4">
        <search>
            <form method="GET" action="{{ route('admin.users.index') }}" class="row g-2 align-items-end">
                <div class="col-12 col-md-6">
                    <label for="users-q" class="form-label small fw-medium mb-1">جست‌وجو</label>
                    <input type="search" id="users-q" name="q" class="form-control" value="{{ request('q') }}" placeholder="نام، ایمیل یا شماره تماس...">
                </div>
                <div class="col-12 col-sm-6 col-md-3">
                    <label for="users-role" class="form-label small fw-medium mb-1">نقش کاربری</label>
                    <select id="users-role" name="role" class="form-select">
                        <option value="">همه نقش‌ها</option>
                        <option value="customer" @selected(request('role') === 'customer')>مشتری</option>
                        <option value="admin" @selected(request('role') === 'admin')>مدیر فروشگاه</option>
                    </select>
                </div>
                <div class="col-12 col-sm-6 col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-rachel btn-touch flex-grow-1">جست‌وجو</button>
                    @if (request()->hasAny(['q', 'role']))
                        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary btn-touch">پاک کردن</a>
                    @endif
                </div>
            </form>
        </search>
    </section>

    <section class="rachel-card">
        <div class="d-flex align-items-center justify-content-between p-3 border-bottom">
            <h2 id="users-table-heading" class="h6 fw-bold mb-0">فهرست کاربران ({{ number_format($users->total()) }})</h2>
        </div>

        <div tabindex="0" role="region" aria-labelledby="users-table-heading" class="table-wrapper">
            <table class="rachel-table">
                <thead>
                    <tr>
                        <th>نام و نام خانوادگی</th>
                        <th>ایمیل</th>
                        <th>شماره تماس</th>
                        <th>نقش</th>
                        <th>تعداد سفارش</th>
                        <th>تاریخ عضویت</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <th scope="row">{{ $user->name }}</th>
                            <td data-label="ایمیل" class="ltr-input">{{ $user->email }}</td>
                            <td data-label="شماره تماس" class="ltr-input">{{ $user->phone ?: '—' }}</td>
                            <td data-label="نقش">
                                <span class="badge {{ $user->isAdmin() ? 'bg-dark' : 'bg-light text-dark border' }}">
                                    {{ $user->roleLabel() }}
                                </span>
                            </td>
                            <td data-label="تعداد سفارش">{{ number_format($user->orders_count) }}</td>
                            <td data-label="تاریخ عضویت" class="small text-muted">{{ $user->created_at?->format('Y/m/d') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-5">کاربری با این مشخصات پیدا نشد.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($users->hasPages())
            <div class="p-3 border-top">
                {{ $users->links('vendor.pagination.rachel') }}
            </div>
        @endif
    </section>
@endsection
