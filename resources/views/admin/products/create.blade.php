@extends('layouts.admin')

@section('title', 'Create Product')

@section('content')

<div class="container-fluid py-4 product-create-page">

    {{-- =====================================================
        HEADER
    ====================================================== --}}
    <div class="product-create-header d-flex justify-content-between align-items-center mb-4">

        <div>

            <h3 class="product-create-title mb-1">

                <i class="bi bi-plus-circle"></i>
                Create Product

            </h3>

            <p class="product-create-muted mb-0">

                Add a new computer product

            </p>

        </div>
        <a
            href="{{ route('admin.products.index') }}"
            class="product-create-back-btn"
        >

            <i class="bi bi-arrow-left"></i>
            Back to Products

        </a>

    </div>


    {{-- =====================================================
        VALIDATION ERRORS
    ====================================================== --}}

    @if($errors->any())

        <div class="alert product-create-error-alert">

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
        action="{{ route('admin.products.store') }}"
        method="POST"
        enctype="multipart/form-data"
    >

        @csrf


        <div class="product-create-card">

            {{-- =================================================
                CARD BODY
            ================================================== --}}

            <div class="product-create-card-body">

                <div class="row g-4">


                    {{-- =================================================
                        BRAND
                    ================================================== --}}

                    <div class="col-md-4 product-form-group">

                        <label class="product-create-label">

                            Brand <span class="product-required">*</span>

                        </label>

                        <select
                            name="brand_id"
                            class="product-create-select @error('brand_id') product-create-invalid @enderror"
                            required
                        >

                            <option value="">
                                Select Brand
                            </option>

                            @foreach($brands as $brand)

                                <option
                                    value="{{ $brand->id }}"
                                    {{ old('brand_id') == $brand->id ? 'selected' : '' }}
                                >
                                    {{ $brand->name }}
                                </option>

                            @endforeach

                        </select>

                        @error('brand_id')

                            <div class="product-create-field-error">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- =================================================
                        CATEGORY
                    ================================================== --}}

                    <div class="col-md-4 product-form-group">

                        <label class="product-create-label">

                            Category <span class="product-required">*</span>

                        </label>

                        <select
                            name="category_id"
                            class="product-create-select @error('category_id') product-create-invalid @enderror"
                            required
                        >

                            <option value="">
                                Select Category
                            </option>

                            @foreach($categories as $category)

                                <option
                                    value="{{ $category->id }}"
                                    {{ old('category_id') == $category->id ? 'selected' : '' }}
                                >
                                    {{ $category->name }}
                                </option>

                            @endforeach

                        </select>

                        @error('category_id')

                            <div class="product-create-field-error">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- =================================================
                        MODEL
                    ================================================== --}}

                    <div class="col-md-4 product-form-group">

                        <label class="product-create-label">

                            Model <span class="product-required">*</span>

                        </label>

                        <select
                            name="model_id"
                            class="product-create-select @error('model_id') product-create-invalid @enderror"
                            required
                        >

                            <option value="">
                                Select Model
                            </option>

                            @foreach($models as $model)

                                <option
                                    value="{{ $model->id }}"
                                    {{ old('model_id') == $model->id ? 'selected' : '' }}
                                >
                                    {{ $model->name }}
                                </option>

                            @endforeach

                        </select>

                        @error('model_id')

                            <div class="product-create-field-error">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- =================================================
                        SKU
                    ================================================== --}}

                    <div class="col-md-6 product-form-group">

                        <label class="product-create-label">

                            SKU <span class="product-required">*</span>

                        </label>

                        <input
                            type="text"
                            name="Sku"
                            value="{{ old('Sku') }}"
                            class="product-create-input @error('Sku') product-create-invalid @enderror"
                            placeholder="e.g. LAP-001"
                            required
                        >

                        @error('Sku')

                            <div class="product-create-field-error">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- =================================================
                        PRODUCT NAME
                    ================================================== --}}

                    <div class="col-md-6 product-form-group">

                        <label class="product-create-label">

                            Product Name <span class="product-required">*</span>

                        </label>

                        <input
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            class="product-create-input @error('name') product-create-invalid @enderror"
                            placeholder="e.g. MacBook Pro 16"
                            required
                        >

                        @error('name')

                            <div class="product-create-field-error">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- =================================================
                        COST PRICE
                    ================================================== --}}

                    <div class="col-md-4 product-form-group">

                        <label class="product-create-label">

                            Cost Price ($) <span class="product-required">*</span>

                        </label>

                        <input
                            type="number"
                            name="cost_price"
                            id="costPrice"
                            step="0.01"
                            min="0"
                            value="{{ old('cost_price', 0) }}"
                            class="product-create-input @error('cost_price') product-create-invalid @enderror"
                            placeholder="0.00"
                            required
                        >

                        <small class="product-create-help">
                            Purchase price / original cost
                        </small>

                        @error('cost_price')

                            <div class="product-create-field-error">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- =================================================
                        SELLING PRICE
                    ================================================== --}}

                    <div class="col-md-4 product-form-group">

                        <label class="product-create-label">

                            Selling Price ($) <span class="product-required">*</span>

                        </label>

                        <input
                            type="number"
                            name="price"
                            id="sellingPrice"
                            step="0.01"
                            min="0"
                            value="{{ old('price', 0) }}"
                            class="product-create-input @error('price') product-create-invalid @enderror"
                            placeholder="0.00"
                            required
                        >

                        <small class="product-create-help">
                            Customer selling price
                        </small>

                        @error('price')

                            <div class="product-create-field-error">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- =================================================
                        STOCK
                    ================================================== --}}

                    <div class="col-md-4 product-form-group">

                        <label class="product-create-label">

                            Stock <span class="product-required">*</span>

                        </label>

                        <input
                            type="number"
                            name="stock"
                            min="0"
                            value="{{ old('stock', 0) }}"
                            class="product-create-input @error('stock') product-create-invalid @enderror"
                            placeholder="0"
                            required
                        >

                        @error('stock')

                            <div class="product-create-field-error">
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
                                    class="product-profit-preview-value"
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

                        <label class="product-create-label">

                            Status <span class="product-required">*</span>

                        </label>

                        <select
                            name="status"
                            class="product-create-select @error('status') product-create-invalid @enderror"
                            required
                        >

                            <option
                                value="active"
                                {{ old('status', 'active') == 'active' ? 'selected' : '' }}
                            >
                                Active
                            </option>

                            <option
                                value="deactive"
                                {{ old('status') == 'deactive' ? 'selected' : '' }}
                            >
                                Deactive
                            </option>

                        </select>

                        @error('status')

                            <div class="product-create-field-error">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- =================================================
                        PRODUCT IMAGE
                    ================================================== --}}

                    <div class="col-md-6 product-form-group">

                        <label class="product-create-label">
                            Product Image
                        </label>

                        <input
                            type="file"
                            name="image"
                            id="image"
                            class="product-create-file @error('image') product-create-invalid @enderror"
                            accept="image/*"
                        >

                        @error('image')

                            <div class="product-create-field-error">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- =================================================
                        IMAGE PREVIEW
                    ================================================== --}}

                    <div class="col-md-6 product-form-group">

                        <label class="product-create-label">
                            Preview
                        </label>

                        <div class="product-preview-area">

                            <div
                                id="previewEmpty"
                                class="product-preview-empty"
                            >

                                <i class="bi bi-image"></i>
                                <span>Image Preview</span>

                            </div>


                            <img
                                id="imagePreview"
                                src=""
                                class="product-create-preview d-none"
                                width="120"
                                height="120"
                                alt="Image Preview"
                            >

                        </div>

                    </div>


                    {{-- =================================================
                        DESCRIPTION
                    ================================================== --}}

                    <div class="col-12 product-form-group">

                        <label class="product-create-label">
                            Description
                        </label>

                        <textarea
                            name="description"
                            rows="5"
                            class="product-create-textarea @error('description') product-create-invalid @enderror"
                            placeholder="Product description..."
                        >{{ old('description') }}</textarea>

                        @error('description')

                            <div class="product-create-field-error">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>

                </div>

            </div>


            {{-- =================================================
                FOOTER
            ================================================== --}}

            <div class="product-create-footer">

                <a
                    href="{{ route('admin.products.index') }}"
                    class="product-create-cancel-btn"
                >

                    <i class="bi bi-arrow-left"></i>
                    Cancel

                </a>


                <button
                    type="submit"
                    class="product-create-save-btn"
                >

                    <i class="bi bi-save"></i>
                    Save Product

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

.product-create-page {

    color: var(--text-main);

    animation: productCreateFade .4s ease both;

}


@keyframes productCreateFade {

    from { opacity: 0; transform: translateY(8px); }

    to   { opacity: 1; transform: translateY(0); }

}


/* =========================================================
   HEADER
========================================================= */

.product-create-header {

    gap: 20px;

}


.product-create-title {

    color: var(--text-main);

    font-size: 22px;

    font-weight: 700;

    letter-spacing: -.2px;

}


.product-create-title i {

    color: var(--primary);

    margin-right: 6px;

    transition: transform .25s ease;

}


.product-create-title:hover i {

    transform: scale(1.1) rotate(-5deg);

}


.product-create-muted {

    color: var(--text-muted);

    font-size: 13px;

}


/* =========================================================
   BACK BUTTON
========================================================= */

.product-create-back-btn {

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


.product-create-back-btn:hover {

    background: #475569;

    color: #fff;

    transform: translateY(-2px);

    box-shadow: 0 6px 16px rgba(100, 116, 139, .25);

}


/* =========================================================
   ERROR ALERT
========================================================= */

.product-create-error-alert {

    margin-bottom: 20px;

    border: 1px solid #fecaca;

    border-radius: 10px;

    background: #fef2f2;

    color: #991b1b;

    font-size: 13px;

    animation: productCreateAlert .35s ease both;

}


@keyframes productCreateAlert {

    from { opacity: 0; transform: translateY(-7px); }

    to   { opacity: 1; transform: translateY(0); }

}


/* =========================================================
   CARD
========================================================= */

.product-create-card {

    background: var(--bg-card);

    border: 1px solid var(--border-color);

    border-radius: 14px;

    overflow: hidden;

    box-shadow: 0 4px 16px rgba(15, 23, 42, .04);

    transition: box-shadow .3s ease;

}


.product-create-card:hover {

    box-shadow: 0 8px 25px rgba(15, 23, 42, .07);

}


.product-create-card-body {

    padding: 24px;

}


/* =========================================================
   FORM GROUP
========================================================= */

.product-form-group {

    margin-bottom: 20px;

}


.product-create-label {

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

.product-create-input,
.product-create-select,
.product-create-file,
.product-create-textarea {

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


.product-create-input::placeholder,
.product-create-textarea::placeholder {

    color: var(--text-muted);

}


.product-create-file {

    cursor: pointer;

}


.product-create-textarea {

    min-height: 130px;

    padding: 12px;

    resize: vertical;

}


.product-create-input:focus,
.product-create-select:focus,
.product-create-file:focus,
.product-create-textarea:focus {

    border-color: var(--primary);

    box-shadow: 0 0 0 3px var(--primary-soft);

}


.product-create-select {

    cursor: pointer;

}


.product-create-select option {

    background: var(--bg-card);

    color: var(--text-main);

}


/* =========================================================
   INVALID
========================================================= */

.product-create-invalid {

    border-color: #dc2626 !important;

}


.product-create-invalid:focus {

    box-shadow:
        0 0 0 3px rgba(220, 38, 38, .12) !important;

}


.product-create-field-error {

    margin-top: 6px;

    color: #dc2626;

    font-size: 12px;

}


.product-create-help {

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

    color: #16a34a;

    font-size: 18px;

    font-weight: 700;

}


/* =========================================================
   IMAGE PREVIEW
========================================================= */

.product-preview-area {

    min-height: 125px;

    display: flex;

    align-items: center;

}


.product-preview-empty {

    width: 120px;

    height: 120px;

    display: flex;

    flex-direction: column;

    align-items: center;

    justify-content: center;

    gap: 6px;

    border: 1px dashed #cbd5e1;

    border-radius: 10px;

    background: #f8fafc;

    color: #94a3b8;

}


.product-preview-empty i {

    font-size: 28px;

}


.product-preview-empty span {

    font-size: 12px;

}


.product-create-preview {

    width: 120px;

    height: 120px;

    object-fit: cover;

    border: 1px solid var(--border-color);

    border-radius: 10px;

    animation: productImagePreview .3s ease;

}


@keyframes productImagePreview {

    from { opacity: 0; transform: scale(.94); }

    to   { opacity: 1; transform: scale(1); }

}


/* =========================================================
   FOOTER
========================================================= */

.product-create-footer {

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

.product-create-cancel-btn,
.product-create-save-btn {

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


.product-create-cancel-btn {

    background: #64748b;

    color: #fff;

}


.product-create-cancel-btn:hover {

    background: #475569;

    color: #fff;

    transform: translateY(-2px);

}


.product-create-save-btn {

    background: var(--primary);

    color: #fff;

}


.product-create-save-btn:hover {

    background: #4338ca;

    color: #fff;

    transform: translateY(-2px);

    box-shadow: 0 6px 16px rgba(79, 70, 229, .25);

}


/* =========================================================
   DARK MODE
========================================================= */

[data-theme="dark"] .product-create-card {

    background: #1e293b;

    border-color: #334155;

}


[data-theme="dark"] .product-create-input,
[data-theme="dark"] .product-create-select,
[data-theme="dark"] .product-create-file,
[data-theme="dark"] .product-create-textarea {

    background: #0f172a;

    color: #f1f5f9;

    border-color: #334155;

}


[data-theme="dark"] .product-create-select option {

    background: #0f172a;

    color: #f1f5f9;

}


[data-theme="dark"] .product-preview-empty {

    background: #0f172a;

    border-color: #334155;

    color: #64748b;

}


[data-theme="dark"] .product-create-preview {

    background: #0f172a;

    border-color: #334155;

}


[data-theme="dark"] .product-profit-preview {

    background: #0f172a;

    border-color: #334155;

}


[data-theme="dark"] .product-create-footer {

    background: #1e293b;

    border-color: #334155;

}


[data-theme="dark"] .product-create-error-alert {

    background: rgba(239, 68, 68, .12);

    border-color: rgba(239, 68, 68, .3);

    color: #fca5a5;

}


[data-theme="dark"] .product-create-field-error {

    color: #fca5a5;

}


/* =========================================================
   RESPONSIVE
========================================================= */

@media (max-width: 768px) {

    .product-create-header {

        align-items: flex-start !important;

        flex-direction: column;

        gap: 15px;

    }


    .product-create-title {

        font-size: 20px;

    }


    .product-create-back-btn {

        width: 100%;

    }


    .product-create-card-body {

        padding: 18px;

    }


    .product-create-footer {

        flex-direction: column-reverse;

        align-items: stretch;

        padding: 14px 18px;

    }


    .product-create-cancel-btn,
    .product-create-save-btn {

        width: 100%;

    }

}


/* =========================================================
   REDUCE MOTION
========================================================= */

@media (prefers-reduced-motion: reduce) {

    .product-create-page,
    .product-create-error-alert,
    .product-create-preview {

        animation: none;

    }


    .product-create-card,
    .product-create-back-btn,
    .product-create-cancel-btn,
    .product-create-save-btn {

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

    const previewEmpty =
        document.getElementById('previewEmpty');


    if (imageInput && imagePreview) {

        imageInput.addEventListener('change', function (event) {

            if (event.target.files.length > 0) {

                const file = event.target.files[0];

                imagePreview.src = URL.createObjectURL(file);

                imagePreview.classList.remove('d-none');


                if (previewEmpty) {

                    previewEmpty.classList.add('d-none');

                }

            } else {

                imagePreview.classList.add('d-none');

                imagePreview.removeAttribute('src');


                if (previewEmpty) {

                    previewEmpty.classList.remove('d-none');

                }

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


            if (profit > 0) {

                profitPreview.textContent =
                    '+$' + profit.toFixed(2);

                profitPreview.style.color = '#16a34a';

            } else if (profit < 0) {

                profitPreview.textContent =
                    '-$' + Math.abs(profit).toFixed(2);

                profitPreview.style.color = '#dc2626';

            } else {

                profitPreview.textContent = '$0.00';

                profitPreview.style.color = '#64748b';

            }

        }


        costPriceInput.addEventListener('input', updateProfit);

        sellingPriceInput.addEventListener('input', updateProfit);

        updateProfit();

    }

});

</script>

@endpush