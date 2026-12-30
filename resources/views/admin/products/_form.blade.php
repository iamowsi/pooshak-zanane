@php
    $isEdit = isset($product);
    $existingVariants = old('variants');
    if ($existingVariants === null) {
        $existingVariants = $isEdit
            ? $product->variants->map(fn ($v) => [
                'color' => $v->color,
                'size' => $v->size,
                'stock' => $v->stock,
            ])->toArray()
            : [['color' => '', 'size' => '', 'stock' => 0]];
    }
    if (! is_array($existingVariants) || count($existingVariants) === 0) {
        $existingVariants = [['color' => '', 'size' => '', 'stock' => 0]];
    }
@endphp

<div class="row g-4">
    <div class="col-12 col-lg-8">
        <div class="rachel-card p-4 mb-4">
            <h2 class="h6 fw-bold mb-3 pb-2 border-bottom">اطلاعات اصلی محصول</h2>

            <div class="row g-3">
                <div class="col-12 col-md-7">
                    <div class="field-group">
                        <label for="name" class="form-label mb-0 fw-medium">نام محصول <span class="text-danger" aria-hidden="true">*</span></label>
                        <input type="text"
                               id="name"
                               name="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', $isEdit ? $product->name : '') }}"
                               maxlength="180"
                               data-error="prod-name-error"
                               required>
                        <div id="prod-name-error" class="field-error @error('name') is-server-error @enderror">
                            @error('name')
                                {{ $message }}
                            @else
                                وارد کردن نام محصول الزامی است.
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-5">
                    <div class="field-group">
                        <label for="category_id" class="form-label mb-0 fw-medium">دسته‌بندی <span class="text-danger" aria-hidden="true">*</span></label>
                        <select id="category_id"
                                name="category_id"
                                class="form-select @error('category_id') is-invalid @enderror"
                                data-error="prod-cat-error"
                                required>
                            <option value="">انتخاب دسته‌بندی...</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected((string) old('category_id', $isEdit ? $product->category_id : '') === (string) $category->id)>
                                    {{ $category->parent ? $category->parent->name.' ← '.$category->name : $category->name }}
                                </option>
                            @endforeach
                        </select>
                        <div id="prod-cat-error" class="field-error @error('category_id') is-server-error @enderror">
                            @error('category_id')
                                {{ $message }}
                            @else
                                انتخاب دسته‌بندی الزامی است.
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <div class="field-group">
                        <label for="price" class="form-label mb-0 fw-medium">قیمت (تومان) <span class="text-danger" aria-hidden="true">*</span></label>
                        <span id="price-hint" class="field-hint">مبلغ را فقط به عدد وارد کنید؛ مثال: 1250000</span>
                        <input type="number"
                               id="price"
                               name="price"
                               class="form-control ltr-input @error('price') is-invalid @enderror"
                               value="{{ old('price', $isEdit ? $product->price : '') }}"
                               min="0"
                               step="1000"
                               inputmode="numeric"
                               aria-describedby="price-hint"
                               data-error="prod-price-error"
                               required>
                        <div id="prod-price-error" class="field-error @error('price') is-server-error @enderror">
                            @error('price')
                                {{ $message }}
                            @else
                                قیمت محصول باید عددی نامنفی باشد.
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <div class="field-group">
                        <label for="slug" class="form-label mb-0 fw-medium">نامک (Slug) <span class="text-muted small fw-normal">(اختیاری)</span></label>
                        <span id="prod-slug-hint" class="field-hint">در صورت خالی بودن، خودکار از نام محصول ساخته می‌شود.</span>
                        <input type="text"
                               id="slug"
                               name="slug"
                               class="form-control ltr-input @error('slug') is-invalid @enderror"
                               value="{{ old('slug', $isEdit ? $product->slug : '') }}"
                               maxlength="180"
                               spellcheck="false"
                               aria-describedby="prod-slug-hint">
                        @error('slug')
                            <div class="field-error is-server-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-12">
                    <div class="field-group">
                        <label for="description" class="form-label mb-0 fw-medium">توضیحات محصول</label>
                        <span id="desc-hint" class="field-hint">جنس پارچه، تنخور، راهنمای شستشو یا جزئیات دوخت را بنویسید.</span>
                        <textarea id="description"
                                  name="description"
                                  class="form-control @error('description') is-invalid @enderror"
                                  rows="5"
                                  maxlength="5000"
                                  aria-describedby="desc-hint">{{ old('description', $isEdit ? $product->description : '') }}</textarea>
                        @error('description')
                            <div class="field-error is-server-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <fieldset class="rachel-card p-4 border">
            <legend class="h6 fw-bold float-none w-auto px-2 mb-0">تنوع رنگ، سایز و موجودی</legend>
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pb-3 mb-3 border-bottom">
                <p class="small text-muted mb-0">
                    هر ردیف یک ترکیب رنگ و سایز را مشخص می‌کند. مجموع موجودی:
                    <strong id="variants-total-stock">۰</strong> عدد
                </p>
                <button type="button" id="add-variant-btn" class="btn btn-rachel-outline btn-sm btn-touch">
                    <i class="bi bi-plus-circle" aria-hidden="true"></i>
                    <span>افزودن ردیف رنگ/سایز</span>
                </button>
            </div>

            <div id="variants-rows" class="d-flex flex-column gap-2">
                @foreach (array_values($existingVariants) as $idx => $variant)
                    <div class="row g-2 align-items-end p-2 border" style="background: var(--rachel-surface-soft);" data-variant-row>
                        <div class="col-12 col-sm-4">
                            <label class="form-label small mb-1" for="variant-color-{{ $idx }}">رنگ</label>
                            <input type="text"
                                   id="variant-color-{{ $idx }}"
                                   class="form-control"
                                   name="variants[{{ $idx }}][color]"
                                   data-name-template="variants[__INDEX__][color]"
                                   value="{{ $variant['color'] ?? '' }}"
                                   placeholder="مثلاً مشکی، کرمی"
                                   maxlength="60">
                        </div>
                        <div class="col-6 col-sm-3">
                            <label class="form-label small mb-1" for="variant-size-{{ $idx }}">سایز</label>
                            <input type="text"
                                   id="variant-size-{{ $idx }}"
                                   class="form-control ltr-input text-center"
                                   name="variants[{{ $idx }}][size]"
                                   data-name-template="variants[__INDEX__][size]"
                                   value="{{ $variant['size'] ?? '' }}"
                                   placeholder="S, M, L, 38"
                                   maxlength="30">
                        </div>
                        <div class="col-6 col-sm-3">
                            <label class="form-label small mb-1" for="variant-stock-{{ $idx }}">موجودی</label>
                            <input type="number"
                                   id="variant-stock-{{ $idx }}"
                                   class="form-control ltr-input text-center"
                                   name="variants[{{ $idx }}][stock]"
                                   data-name-template="variants[__INDEX__][stock]"
                                   data-variant-stock
                                   value="{{ $variant['stock'] ?? 0 }}"
                                   min="0"
                                   inputmode="numeric">
                        </div>
                        <div class="col-12 col-sm-2 d-grid">
                            <button type="button" class="btn btn-outline-danger btn-touch" data-remove-variant aria-label="حذف این ردیف تنوع">
                                <i class="bi bi-trash" aria-hidden="true"></i>
                                <span class="d-sm-none">حذف ردیف</span>
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        </fieldset>
    </div>

    <div class="col-12 col-lg-4">
        <div class="rachel-card p-4 mb-4">
            <h2 class="h6 fw-bold mb-3 pb-2 border-bottom">تصویر اصلی محصول</h2>

            <div class="upload-preview-box mb-3">
                <img src="{{ $isEdit ? $product->image_url : asset('images/product-placeholder.svg') }}"
                     alt="پیش‌نمایش تصویر محصول"
                     class="upload-preview-img"
                     data-image-preview>
                <div class="small text-muted mt-2" data-image-status>
                    فرمت‌های مجاز: JPG، PNG، WebP (حداکثر ۴ مگابایت)
                </div>
            </div>

            <div class="field-group mb-3">
                <label for="image" class="form-label mb-0 fw-medium">آپلود تصویر جدید</label>
                <input type="file"
                       id="image"
                       name="image"
                       class="form-control @error('image') is-invalid @enderror"
                       accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                       data-image-input>
                @error('image')
                    <div class="field-error is-server-error">{{ $message }}</div>
                @enderror
            </div>

            @if ($isEdit && $product->image)
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="1" id="remove_image" name="remove_image" @checked(old('remove_image'))>
                    <label class="form-check-label small text-danger" for="remove_image">حذف تصویر فعلی محصول</label>
                </div>
            @endif
        </div>

        <div class="rachel-card p-4">
            <h2 class="h6 fw-bold mb-3 pb-2 border-bottom">انتشار در فروشگاه</h2>
            <div class="form-check form-switch d-flex align-items-center gap-3 ps-0">
                <input class="form-check-input ms-0 float-none"
                       type="checkbox"
                       role="switch"
                       value="1"
                       id="is_active"
                       name="is_active"
                       @checked(old('is_active', $isEdit ? $product->is_active : true))>
                <label class="form-check-label fw-medium" for="is_active">
                    محصول فعال باشد و در فروشگاه نمایش داده شود
                </label>
            </div>
        </div>
    </div>
</div>

<template id="variant-row-template">
    <div class="row g-2 align-items-end p-2 border" style="background: var(--rachel-surface-soft);" data-variant-row>
        <div class="col-12 col-sm-4">
            <label class="form-label small mb-1">رنگ</label>
            <input type="text"
                   class="form-control"
                   name="variants[__INDEX__][color]"
                   data-name-template="variants[__INDEX__][color]"
                   placeholder="مثلاً مشکی، کرمی"
                   maxlength="60">
        </div>
        <div class="col-6 col-sm-3">
            <label class="form-label small mb-1">سایز</label>
            <input type="text"
                   class="form-control ltr-input text-center"
                   name="variants[__INDEX__][size]"
                   data-name-template="variants[__INDEX__][size]"
                   placeholder="S, M, L, 38"
                   maxlength="30">
        </div>
        <div class="col-6 col-sm-3">
            <label class="form-label small mb-1">موجودی</label>
            <input type="number"
                   class="form-control ltr-input text-center"
                   name="variants[__INDEX__][stock]"
                   data-name-template="variants[__INDEX__][stock]"
                   data-variant-stock
                   value="0"
                   min="0"
                   inputmode="numeric">
        </div>
        <div class="col-12 col-sm-2 d-grid">
            <button type="button" class="btn btn-outline-danger btn-touch" data-remove-variant aria-label="حذف این ردیف تنوع">
                <i class="bi bi-trash" aria-hidden="true"></i>
                <span class="d-sm-none">حذف ردیف</span>
            </button>
        </div>
    </div>
</template>
