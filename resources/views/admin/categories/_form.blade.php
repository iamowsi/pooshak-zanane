@php
    $isEdit = isset($category);
@endphp

<div class="row g-3">
    <div class="col-12 col-md-6">
        <div class="field-group">
            <label for="name" class="form-label mb-0 fw-medium">نام دسته‌بندی <span class="text-danger" aria-hidden="true">*</span></label>
            <input type="text"
                   id="name"
                   name="name"
                   class="form-control @error('name') is-invalid @enderror"
                   value="{{ old('name', $isEdit ? $category->name : '') }}"
                   maxlength="120"
                   data-error="cat-name-error"
                   required>
            <div id="cat-name-error" class="field-error @error('name') is-server-error @enderror">
                @error('name')
                    {{ $message }}
                @else
                    وارد کردن نام دسته‌بندی الزامی است.
                @enderror
            </div>
        </div>
    </div>

    <div class="col-12 col-md-6">
        <div class="field-group">
            <label for="slug" class="form-label mb-0 fw-medium">نامک (Slug) <span class="text-muted small fw-normal">(اختیاری)</span></label>
            <span id="cat-slug-hint" class="field-hint">اگر خالی بماند، به‌صورت خودکار از روی نام ساخته می‌شود.</span>
            <input type="text"
                   id="slug"
                   name="slug"
                   class="form-control ltr-input @error('slug') is-invalid @enderror"
                   value="{{ old('slug', $isEdit ? $category->slug : '') }}"
                   maxlength="180"
                   spellcheck="false"
                   aria-describedby="cat-slug-hint">
            @error('slug')
                <div class="field-error is-server-error">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="col-12 col-md-6">
        <div class="field-group">
            <label for="parent_id" class="form-label mb-0 fw-medium">دسته‌بندی والد <span class="text-muted small fw-normal">(اختیاری)</span></label>
            <span id="cat-parent-hint" class="field-hint">برای ایجاد زیرمجموعه (مثلاً مانتو زیر زنانه)، دسته اصلی را انتخاب کنید.</span>
            <select id="parent_id"
                    name="parent_id"
                    class="form-select @error('parent_id') is-invalid @enderror"
                    aria-describedby="cat-parent-hint">
                <option value="">بدون والد (دسته اصلی)</option>
                @foreach ($parents as $parent)
                    <option value="{{ $parent->id }}" @selected((string) old('parent_id', $isEdit ? $category->parent_id : '') === (string) $parent->id)>
                        {{ $parent->name }}
                    </option>
                @endforeach
            </select>
            @error('parent_id')
                <div class="field-error is-server-error">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>
