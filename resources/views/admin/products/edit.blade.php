@extends('layouts.admin')

@section('title', 'Edit Product')

@section('content')

<div class="container-fluid py-4 product-edit-page">

    {{-- =====================================================
        HEADER
    ====================================================== --}}

    <div class="product-edit-header d-flex justify-content-between align-items-center mb-4">

        <div>

            <h3 class="product-edit-title mb-1">

                <i class="bi bi-pencil-square"></i>
                Edit Product

            </h3>

            <p class="product-edit-muted mb-0">

                Update product information

            </p>

        </div>


        <a
            href="{{ route('admin.products.index') }}"
            class="product-edit-back-btn"
        >

            <i class="bi bi-arrow-left"></i>
            Back to Products

        </a>

    </div>


    {{-- =====================================================
        VALIDATION ERRORS
    ====================================================== --}}

    @if($errors->any())

        <div class="alert product-edit-error-alert">

            <strong>
                Please fix the following errors:
            </strong>

            <ul class="mb-0 mt-2">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif


    {{-- =====================================================
        FORM
    ====================================================== --}}

    <form
        action="{{ route('admin.products.update', $product->id) }}"
        method="POST"
        enctype="multipart/form-data"
    >

        @csrf
        @method('PUT')


        <div class="product-edit-card">

            {{-- =================================================
                CARD BODY
            ================================================== --}}

            <div class="product-edit-card-body">

                <div class="row g-4">


                    {{-- =================================================
                        BRAND
                    ================================================== --}}

                    <div class="col-md-4 product-form-group">

                        <label class="product-edit-label">

                            Brand <span class="product-required">*</span>

                        </label>

                        <select
                            name="brand_id"
                            class="product-edit-select @error('brand_id') product-edit-invalid @enderror"
                            required
                        >

                            <option value="">
                                Select Brand
                            </option>

                            @foreach($brands as $brand)

                                <option
                                    value="{{ $brand->id }}"
                                    {{ old('brand_id', $product->brand_id) == $brand->id ? 'selected' : '' }}
                                >
                                    {{ $brand->name }}
                                </option>

                            @endforeach

                        </select>

                        @error('brand_id')

                            <div class="product-edit-field-error">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- =================================================
                        CATEGORY
                    ================================================== --}}

                    <div class="col-md-4 product-form-group">

                        <label class="product-edit-label">

                            Category <span class="product-required">*</span>

                        </label>

                        <select
                            name="category_id"
                            class="product-edit-select @error('category_id') product-edit-invalid @enderror"
                            required
                        >

                            <option value="">
                                Select Category
                            </option>

                            @foreach($categories as $category)

                                <option
                                    value="{{ $category->id }}"
                                    {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}
                                >
                                    {{ $category->name }}
                                </option>

                            @endforeach

                        </select>

                        @error('category_id')

                            <div class="product-edit-field-error">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- =================================================
                        MODEL
                    ================================================== --}}

                    <div class="col-md-4 product-form-group">

                        <label class="product-edit-label">

                            Model <span class="product-required">*</span>

                        </label>

                        <select
                            name="model_id"
                            class="product-edit-select @error('model_id') product-edit-invalid @enderror"
                            required
                        >

                            <option value="">
                                Select Model
                            </option>

                            @foreach($models as $model)

                                <option
                                    value="{{ $model->id }}"
                                    {{ old('model_id', $product->model_id) == $model->id ? 'selected' : '' }}
                                >
                                    {{ $model->name }}
                                </option>

                            @endforeach

                        </select>

                        @error('model_id')

                            <div class="product-edit-field-error">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- =================================================
                        SKU
                    ================================================== --}}

                    <div class="col-md-6 product-form-group">

                        <label class="product-edit-label">

                            SKU <span class="product-required">*</span>

                        </label>

                        <input
                            type="text"
                            name="Sku"
                            value="{{ old('Sku', $product->Sku) }}"
                            class="product-edit-input @error('Sku') product-edit-invalid @enderror"
                            placeholder="e.g. LAP-001"
                            required
                        >

                        @error('Sku')

                            <div class="product-edit-field-error">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- =================================================
                        PRODUCT NAME
                    ================================================== --}}

                    <div class="col-md-6 product-form-group">

                        <label class="product-edit-label">

                            Product Name <span class="product-required">*</span>

                        </label>

                        <input
                            type="text"
                            name="name"
                            value="{{ old('name', $product->name) }}"
                            class="product-edit-input @error('name') product-edit-invalid @enderror"
                            placeholder="e.g. MacBook Pro 16"
                            required
                        >

                        @error('name')

                            <div class="product-edit-field-error">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- =================================================
                        COST PRICE
                    ================================================== --}}

                    <div class="col-md-4 product-form-group">

                        <label class="product-edit-label">

                            Cost Price ($) <span class="product-required">*</span>

                        </label>

                        <input
                            type="number"
                            name="cost_price"
                            id="costPrice"
                            step="0.01"
                            min="0"
                            value="{{ old('cost_price', $product->cost_price ?? 0) }}"
                            class="product-edit-input @error('cost_price') product-edit-invalid @enderror"
                            placeholder="0.00"
                            required
                        >

                        <small class="product-edit-help">
                            Purchase price / original cost
                        </small>

                        @error('cost_price')

                            <div class="product-edit-field-error">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- =================================================
                        SELLING PRICE
                    ================================================== --}}

                    <div class="col-md-4 product-form-group">

                        <label class="product-edit-label">

                            Selling Price ($) <span class="product-required">*</span>

                        </label>

                        <input
                            type="number"
                            name="price"
                            id="sellingPrice"
                            step="0.01"
                            min="0"
                            value="{{ old('price', $product->price) }}"
                            class="product-edit-input @error('price') product-edit-invalid @enderror"
                            placeholder="0.00"
                            required
                        >

                        <small class="product-edit-help">
                            Customer selling price
                        </small>

                        @error('price')

                            <div class="product-edit-field-error">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- =================================================
                        STOCK
                    ================================================== --}}

                    <div class="col-md-4 product-form-group">

                        <label class="product-edit-label">

                            Stock <span class="product-required">*</span>

                        </label>

                        <input
                            type="number"
                            name="stock"
                            min="0"
                            value="{{ old('stock', $product->stock) }}"
                            class="product-edit-input @error('stock') product-edit-invalid @enderror"
                            placeholder="0"
                            required
                        >

                        @error('stock')

                            <div class="product-edit-field-error">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- =================================================
                        PROFIT PREVIEW
                    ================================================== --}}

                    <div class="col-12">

                        <div class="product-profit-preview">

                            <div class="product-profit-preview-icon">

                                <i class="bi bi-graph-up-arrow"></i>

                            </div>

                            <div>

                                <div class="product-profit-preview-label">

                                    Estimated Profit Per Unit

                                </div>

                                <div
                                    id="profitPreview"
                                    class="product-profit-preview-value profit-zero"
                                >

                                    $0.00

                                </div>

                            </div>

                        </div>

                    </div>


                    {{-- =================================================
                        STATUS
                    ================================================== --}}

                    <div class="col-md-4 product-form-group">

                        <label class="product-edit-label">

                            Status <span class="product-required">*</span>

                        </label>

                        <select
                            name="status"
                            class="product-edit-select @error('status') product-edit-invalid @enderror"
                            required
                        >

                            <option
                                value="active"
                                {{ old('status', $product->status) == 'active' ? 'selected' : '' }}
                            >
                                Active
                            </option>

                            <option
                                value="deactive"
                                {{ old('status', $product->status) == 'deactive' ? 'selected' : '' }}
                            >
                                Deactive
                            </option>

                        </select>

                        @error('status')

                            <div class="product-edit-field-error">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- =================================================
                        CURRENT IMAGE
                    ================================================== --}}

                    <div class="col-md-6 product-form-group">

                        <label class="product-edit-label">
                            Current Image
                        </label>

                        <div class="current-product-image-wrapper">

                            @if($product->image)

                                <img
                                    src="{{ asset('products/' . $product->image) }}"
                                    alt="{{ $product->name }}"
                                    class="current-product-image"
                                >

                            @else

                                <div class="product-no-image">

                                    <i class="bi bi-image"></i>
                                    <span>No image</span>

                                </div>

                            @endif

                        </div>

                    </div>


                    {{-- =================================================
                        NEW IMAGE
                    ================================================== --}}

                    <div class="col-md-6 product-form-group">

                        <label class="product-edit-label">
                            Change Image
                        </label>

                        <input
                            type="file"
                            name="image"
                            id="image"
                            class="product-edit-file @error('image') product-edit-invalid @enderror"
                            accept="image/*"
                        >

                        @error('image')

                            <div class="product-edit-field-error">
                                {{ $message }}
                            </div>

                        @enderror


                        <div class="new-image-preview-wrapper">

                            <img
                                id="imagePreview"
                                class="new-image-preview d-none"
                                width="140"
                                height="140"
                                alt="Image Preview"
                            >

                        </div>

                    </div>


                    {{-- =================================================
                        DESCRIPTION
                    ================================================== --}}

                    <div class="col-12 product-form-group">

                        <label class="product-edit-label">
                            Description
                        </label>

                        <textarea
                            name="description"
                            rows="5"
                            class="product-edit-textarea @error('description') product-edit-invalid @enderror"
                            placeholder="Product description..."
                        >{{ old('description', $product->description) }}</textarea>

                        @error('description')

                            <div class="product-edit-field-error">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>

                </div>

            </div>


            {{-- =================================================
                FOOTER
            ================================================== --}}

            <div class="product-edit-footer">

                <a
                    href="{{ route('admin.products.index') }}"
                    class="product-edit-cancel-btn"
                >

                    <i class="bi bi-arrow-left"></i>
                    Cancel

                </a>


                <button
                    type="submit"
                    class="product-edit-update-btn"
                >

                    <i class="bi bi-check-lg"></i>
                    Update Product

                </button>

            </div>

        </div>

    </form>

</div>

@endsection


{{-- =========================================================
    CSS
========================================================= --}}

@push('styles')

<style>

/* =========================================================
   PAGE
========================================================= */

.product-edit-page {

    color: var(--text-main);

    animation: productEditFade .4s ease both;

}


@keyframes productEditFade {

    from { opacity: 0; transform: translateY(8px); }

    to   { opacity: 1; transform: translateY(0); }

}


/* =========================================================
   HEADER
========================================================= */

.product-edit-header {

    gap: 20px;

}


.product-edit-title {

    color: var(--text-main);

    font-size: 22px;

    font-weight: 700;

    letter-spacing: -.2px;

}


.product-edit-title i {

    color: var(--primary);

    margin-right: 6px;

    transition: transform .25s ease;

}


.product-edit-title:hover i {

    transform: scale(1.1) rotate(-5deg);

}


.product-edit-muted {

    color: var(--text-muted);

    font-size: 13px;

}


/* =========================================================
   BACK BUTTON
========================================================= */

.product-edit-back-btn {

    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 7px;

    padding: 9px 16px;

    min-height: 40px;

    border-radius: 9px;

    background: #64748b;

    color: #fff;

    text-decoration: none;

    font-size: 13px;

    font-weight: 600;

    transition: all .25s ease;

}


.product-edit-back-btn:hover {

    background: #475569;

    color: #fff;

    transform: translateY(-2px);

    box-shadow: 0 6px 16px rgba(100, 116, 139, .25);

}


/* =========================================================
   ERROR ALERT
========================================================= */

.product-edit-error-alert {

    margin-bottom: 20px;

    border: 1px solid #fecaca;

    border-radius: 10px;

    background: #fef2f2;

    color: #991b1b;

    font-size: 13px;

    animation: productEditAlert .35s ease both;

}


@keyframes productEditAlert {

    from { opacity: 0; transform: translateY(-7px); }

    to   { opacity: 1; transform: translateY(0); }

}


/* =========================================================
   CARD
========================================================= */

.product-edit-card {

    background: var(--bg-card);

    border: 1px solid var(--border-color);

    border-radius: 14px;

    overflow: hidden;

    box-shadow: 0 4px 16px rgba(15, 23, 42, .04);

    transition: box-shadow .3s ease;

}


.product-edit-card:hover {

    box-shadow: 0 8px 25px rgba(15, 23, 42, .07);

}


.product-edit-card-body {

    padding: 24px;

}


/* =========================================================
   FORM GROUP
========================================================= */

.product-form-group {

    margin-bottom: 20px;

}


.product-edit-label {

    display: block;

    margin-bottom: 8px;

    color: var(--text-main);

    font-size: 13px;

    font-weight: 600;

}


.product-required {

    color: #dc2626;

}


/* =========================================================
   INPUTS
========================================================= */

.product-edit-input,
.product-edit-select,
.product-edit-file,
.product-edit-textarea {

    width: 100%;

    min-height: 44px;

    padding: 8px 14px;

    border: 1px solid var(--border-color);

    border-radius: 10px;

    background: var(--bg-card);

    color: var(--text-main);

    font-size: 13px;

    outline: none;

    transition: all .25s ease;

}


.product-edit-input::placeholder,
.product-edit-textarea::placeholder {

    color: var(--text-muted);

}


.product-edit-file {

    cursor: pointer;

}


.product-edit-textarea {

    min-height: 130px;

    padding: 12px;

    resize: vertical;

}


.product-edit-input:focus,
.product-edit-select:focus,
.product-edit-file:focus,
.product-edit-textarea:focus {

    border-color: var(--primary);

    box-shadow: 0 0 0 3px var(--primary-soft);

}


.product-edit-select {

    cursor: pointer;

}


.product-edit-select option {

    background: var(--bg-card);

    color: var(--text-main);

}


/* =========================================================
   INVALID
========================================================= */

.product-edit-invalid {

    border-color: #dc2626 !important;

}


.product-edit-invalid:focus {

    box-shadow:
        0 0 0 3px rgba(220, 38, 38, .12) !important;

}


.product-edit-field-error {

    margin-top: 6px;

    color: #dc2626;

    font-size: 12px;

}


.product-edit-help {

    display: block;

    margin-top: 6px;

    color: var(--text-muted);

    font-size: 12px;

}


/* =========================================================
   PROFIT PREVIEW
========================================================= */

.product-profit-preview {

    display: flex;

    align-items: center;

    gap: 14px;

    padding: 14px 16px;

    border: 1px solid var(--border-color);

    border-radius: 10px;

    background: var(--bg-card);

    transition: all .25s ease;

}


.product-profit-preview:hover {

    transform: translateY(-1px);

    box-shadow: 0 5px 15px rgba(15, 23, 42, .05);

}


.product-profit-preview-icon {

    width: 42px;

    height: 42px;

    display: flex;

    align-items: center;

    justify-content: center;

    border-radius: 10px;

    background: var(--primary-soft);

    color: var(--primary);

    font-size: 20px;

}


.product-profit-preview-label {

    margin-bottom: 2px;

    color: var(--text-muted);

    font-size: 12px;

}


.product-profit-preview-value {

    font-size: 18px;

    font-weight: 700;

    transition: color .25s ease;

}


.product-profit-preview-value.profit-positive {

    color: #16a34a;

}


.product-profit-preview-value.profit-negative {

    color: #dc2626;

}


.product-profit-preview-value.profit-zero {

    color: #64748b;

}


/* =========================================================
   CURRENT IMAGE
========================================================= */

.current-product-image-wrapper {

    min-height: 145px;

    display: flex;

    align-items: center;

}


.current-product-image {

    width: 140px;

    height: 140px;

    object-fit: cover;

    border-radius: 10px;

    border: 1px solid var(--border-color);

    background: #f8fafc;

    transition:
        transform .25s ease,
        border-color .25s ease;

}


.current-product-image:hover {

    transform: scale(1.02);

}


.product-no-image {

    width: 140px;

    height: 140px;

    display: flex;

    flex-direction: column;

    align-items: center;

    justify-content: center;

    gap: 6px;

    border-radius: 10px;

    border: 1px dashed #cbd5e1;

    background: #f8fafc;

    color: #94a3b8;

}


.product-no-image i {

    font-size: 28px;

}


.product-no-image span {

    font-size: 13px;

}


/* =========================================================
   NEW IMAGE PREVIEW
========================================================= */

.new-image-preview-wrapper {

    min-height: 145px;

    margin-top: 12px;

}


.new-image-preview {

    width: 140px;

    height: 140px;

    object-fit: cover;

    border-radius: 10px;

    border: 1px solid var(--border-color);

    background: #f8fafc;

    animation: imagePreviewFade .3s ease;

}


@keyframes imagePreviewFade {

    from { opacity: 0; transform: scale(.95); }

    to   { opacity: 1; transform: scale(1); }

}


/* =========================================================
   FOOTER
========================================================= */

.product-edit-footer {

    display: flex;

    align-items: center;

    justify-content: flex-end;

    gap: 10px;

    padding: 16px 24px;

    border-top: 1px solid var(--border-color);

    background: var(--bg-card);

}


/* =========================================================
   BUTTONS
========================================================= */

.product-edit-cancel-btn,
.product-edit-update-btn {

    min-height: 42px;

    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 7px;

    padding: 9px 20px;

    border: 0;

    border-radius: 9px;

    font-size: 13px;

    font-weight: 600;

    cursor: pointer;

    text-decoration: none;

    transition: all .25s ease;

}


.product-edit-cancel-btn {

    background: #64748b;

    color: #fff;

}


.product-edit-cancel-btn:hover {

    background: #475569;

    color: #fff;

    transform: translateY(-2px);

}


.product-edit-update-btn {

    background: var(--primary);

    color: #fff;

}


.product-edit-update-btn:hover {

    background: #4338ca;

    color: #fff;

    transform: translateY(-2px);

    box-shadow: 0 6px 16px rgba(79, 70, 229, .25);

}


/* =========================================================
   DARK MODE
========================================================= */

[data-theme="dark"] .product-edit-card {

    background: #1e293b;

    border-color: #334155;

}


[data-theme="dark"] .product-edit-input,
[data-theme="dark"] .product-edit-select,
[data-theme="dark"] .product-edit-file,
[data-theme="dark"] .product-edit-textarea {

    background: #0f172a;

    color: #f1f5f9;

    border-color: #334155;

}


[data-theme="dark"] .product-edit-select option {

    background: #0f172a;

    color: #f1f5f9;

}


[data-theme="dark"] .product-edit-file::file-selector-button {

    background: #334155;

    color: #f1f5f9;

    border-color: #475569;

}


[data-theme="dark"] .product-edit-file::file-selector-button:hover {

    background: var(--primary);

    color: #fff;

}


[data-theme="dark"] .product-profit-preview {

    background: #0f172a;

    border-color: #334155;

}


[data-theme="dark"] .current-product-image {

    background: #0f172a;

    border-color: #334155;

}


[data-theme="dark"] .product-no-image {

    background: #0f172a;

    color: #64748b;

    border-color: #334155;

}


[data-theme="dark"] .new-image-preview {

    background: #0f172a;

    border-color: #334155;

}


[data-theme="dark"] .product-edit-footer {

    background: #1e293b;

    border-color: #334155;

}


[data-theme="dark"] .product-edit-error-alert {

    background: rgba(239, 68, 68, .12);

    border-color: rgba(239, 68, 68, .3);

    color: #fca5a5;

}


[data-theme="dark"] .product-edit-field-error {

    color: #fca5a5;

}


/* =========================================================
   RESPONSIVE
========================================================= */

@media (max-width: 768px) {

    .product-edit-header {

        align-items: flex-start !important;

        flex-direction: column;

        gap: 15px;

    }


    .product-edit-title {

        font-size: 20px;

    }


    .product-edit-back-btn {

        width: 100%;

    }


    .product-edit-card-body {

        padding: 18px;

    }


    .product-edit-footer {

        flex-direction: column-reverse;

        align-items: stretch;

        padding: 14px 18px;

    }


    .product-edit-cancel-btn,
    .product-edit-update-btn {

        width: 100%;

    }

}


/* =========================================================
   REDUCE MOTION
========================================================= */

@media (prefers-reduced-motion: reduce) {

    .product-edit-page,
    .product-edit-error-alert,
    .new-image-preview {

        animation: none;

    }


    .product-edit-card,
    .product-edit-back-btn,
    .product-edit-cancel-btn,
    .product-edit-update-btn,
    .current-product-image {

        transition: none;

    }

}

</style>

@endpush


{{-- =========================================================
    JAVASCRIPT
========================================================= --}}

@push('scripts')

<script>

document.addEventListener('DOMContentLoaded', function () {

    /* =========================================================
       IMAGE PREVIEW
    ========================================================= */

    const imageInput =
        document.getElementById('image');

    const imagePreview =
        document.getElementById('imagePreview');


    if (imageInput && imagePreview) {

        imageInput.addEventListener('change', function (event) {

            if (event.target.files.length > 0) {

                imagePreview.src =
                    URL.createObjectURL(event.target.files[0]);

                imagePreview.classList.remove('d-none');

            } else {

                imagePreview.classList.add('d-none');

                imagePreview.removeAttribute('src');

            }

        });

    }


    /* =========================================================
       PROFIT PREVIEW
    ========================================================= */

    const costPriceInput =
        document.getElementById('costPrice');

    const sellingPriceInput =
        document.getElementById('sellingPrice');

    const profitPreview =
        document.getElementById('profitPreview');


    if (costPriceInput && sellingPriceInput && profitPreview) {

        function updateProfit() {

            const costPrice =
                parseFloat(costPriceInput.value) || 0;

            const sellingPrice =
                parseFloat(sellingPriceInput.value) || 0;

            const profit = sellingPrice - costPrice;


            /* Remove all state classes */

            profitPreview.classList.remove(
                'profit-positive',
                'profit-negative',
                'profit-zero'
            );


            if (profit > 0) {

                profitPreview.textContent =
                    '+$' + profit.toFixed(2);

                profitPreview.classList.add('profit-positive');

            } else if (profit < 0) {

                profitPreview.textContent =
                    '-$' + Math.abs(profit).toFixed(2);

                profitPreview.classList.add('profit-negative');

            } else {

                profitPreview.textContent = '$0.00';

                profitPreview.classList.add('profit-zero');

            }

        }


        costPriceInput.addEventListener('input', updateProfit);

        sellingPriceInput.addEventListener('input', updateProfit);

        updateProfit();

    }

});

</script>

@endpush