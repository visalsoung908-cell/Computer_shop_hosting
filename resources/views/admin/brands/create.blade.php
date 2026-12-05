[10/14/2026 2:23 PM] Soung Visal: @extends('layouts.admin')

@section('title', 'Create Brand')

@section('content')

<div class="container-fluid py-4 brand-create-page">

    {{-- =====================================================
        HEADER
    ====================================================== --}}

    <div class="brand-create-header d-flex justify-content-between align-items-center mb-4">

        <div>

            <h3 class="brand-create-title mb-1">

                <i class="bi bi-plus-circle"></i>
                Create Brand

            </h3>

            <p class="brand-create-muted mb-0">

                Add a new Brand to your store.

            </p>

        </div>


        <a
            href="{{ route('admin.brands.index') }}"
            class="brand-create-back-btn"
        >

            <i class="bi bi-arrow-left"></i>
            Back to Brands

        </a>

    </div>


    {{-- =====================================================
        VALIDATION ERRORS
    ====================================================== --}}

    @if($errors->any())

        <div class="alert brand-create-error-alert">

            <strong>
                Please check the following errors:
            </strong>

            <ul class="mb-0 mt-2">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif


    {{-- =====================================================
        FORM CARD
    ====================================================== --}}

    <div class="brand-create-card">

        {{-- CARD HEADER --}}

        <div class="brand-create-card-header">

            <h5 class="brand-create-card-title mb-0">

                <i class="bi bi-bookmark-plus"></i>
                Brand Information

            </h5>

            <p class="brand-create-card-subtitle mb-0">

                Fill in the details below to create a new brand.

            </p>

        </div>


        {{-- CARD BODY --}}

        <div class="brand-create-card-body">

            <form
                action="{{ route('admin.brands.store') }}"
                method="POST"
                enctype="multipart/form-data"
            >

                @csrf


                <div class="row g-4">


                    {{-- BRAND NAME --}}

                    <div class="col-md-6 brand-form-group">

                        <label
                            for="name"
                            class="brand-create-label"
                        >

                            Brand Name <span class="brand-required">*</span>

                        </label>


                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            class="brand-create-input @error('name') brand-create-invalid @enderror"
                            placeholder="Enter brand name"
                        >


                        @error('name')

                            <div class="brand-create-field-error">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- COUNTRY --}}

                    <div class="col-md-6 brand-form-group">

                        <label
                            for="country"
                            class="brand-create-label"
                        >

                            Country

                        </label>


                        <textarea
                            id="country"
                            name="country"
                            rows="1"
                            class="brand-create-textarea @error('country') brand-create-invalid @enderror"
                            placeholder="Enter brand country"
                        >{{ old('country') }}</textarea>


                        @error('country')
 <div class="brand-create-field-error">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- LOGO --}}

                    <div class="col-md-6 brand-form-group">

                        <label
                            for="logo"
                            class="brand-create-label"
                        >

                            Brand Logo

                        </label>


                        <input
                            type="file"
                            id="logo"
                            name="logo"
                            accept=".jpg,.jpeg,.png,.webp"
                            class="brand-create-file @error('logo') brand-create-invalid @enderror"
                        >


                        @error('logo')

                            <div class="brand-create-field-error">
                                {{ $message }}
                            </div>

                        @enderror


                        <div class="brand-create-hint">

                            <i class="bi bi-info-circle"></i>
                            JPG, JPEG, PNG or WEBP. Maximum size: 2MB.

                        </div>

                    </div>


                    {{-- STATUS --}}

                    <div class="col-md-6 brand-form-group">

                        <label
                            for="status"
                            class="brand-create-label"
                        >

                            Status

                        </label>


                        <select
                            id="status"
                            name="status"
                            class="brand-create-select @error('status') brand-create-invalid @enderror"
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

                            <div class="brand-create-field-error">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>

                </div>


                {{-- BUTTONS --}}

                <div class="brand-create-footer">

                    <a
                        href="{{ route('admin.brands.index') }}"
                        class="brand-create-cancel-btn"
                    >

                        <i class="bi bi-x-lg"></i>
                        Cancel

                    </a>


                    <button
                        type="submit"
                        class="brand-create-submit-btn"
                    >

                        <i class="bi bi-save"></i>
                        Create Brand

                    </button>

                </div>

            </form>

        </div>

    </div>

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

.brand-create-page {

    color: var(--text-main);

    animation: brandCreateFade .4s ease both;

}


@keyframes brandCreateFade {

    from { opacity: 0; transform: translateY(8px); }

    to   { opacity: 1; transform: translateY(0); }

}
[10/14/2026 2:23 PM] Soung Visal: /* =========================================================
   HEADER
========================================================= */

.brand-create-header {

    gap: 20px;

}


.brand-create-title {

    color: var(--text-main);

    font-size: 22px;

    font-weight: 700;

}


.brand-create-title i {

    color: var(--primary);

    margin-right: 6px;

}


.brand-create-muted {

    color: var(--text-muted);

    font-size: 13px;

}


/* =========================================================
   BACK BUTTON
========================================================= */

.brand-create-back-btn {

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


.brand-create-back-btn:hover {

    background: #475569;

    color: #fff;

    transform: translateY(-2px);

    box-shadow: 0 6px 16px rgba(100, 116, 139, .25);

}


/* =========================================================
   ERROR ALERT
========================================================= */

.brand-create-error-alert {

    margin-bottom: 20px;

    border: 1px solid #fecaca;

    border-radius: 10px;

    background: #fef2f2;

    color: #991b1b;

    font-size: 13px;

    animation: brandCreateAlert .35s ease both;

}


@keyframes brandCreateAlert {

    from { opacity: 0; transform: translateY(-7px); }

    to   { opacity: 1; transform: translateY(0); }

}


/* =========================================================
   CARD
========================================================= */

.brand-create-card {

    background: var(--bg-card);

    border: 1px solid var(--border-color);

    border-radius: 14px;

    overflow: hidden;

    box-shadow: 0 4px 16px rgba(15, 23, 42, .04);

    transition: box-shadow .3s ease;

}


.brand-create-card:hover {

    box-shadow: 0 8px 25px rgba(15, 23, 42, .07);

}


.brand-create-card-header {

    padding: 18px 22px;

    border-bottom: 1px solid var(--border-color);

}


.brand-create-card-title {

    display: flex;

    align-items: center;

    gap: 8px;

    color: var(--text-main);

    font-size: 16px;

    font-weight: 700;

}


.brand-create-card-title i {

    color: var(--primary);

}


.brand-create-card-subtitle {

    margin-top: 3px;

    color: var(--text-muted);

    font-size: 12px;

}


.brand-create-card-body {

    padding: 24px;

}


/* =========================================================
   FORM GROUP
========================================================= */

.brand-form-group {

    margin-bottom: 20px;

}


.brand-create-label {

    display: block;

    margin-bottom: 8px;

    color: var(--text-main);

    font-size: 13px;

    font-weight: 600;

}


.brand-required {

    color: #dc2626;

}


/* =========================================================
   INPUTS
========================================================= */

.brand-create-input,
.brand-create-textarea,
.brand-create-file,
.brand-create-select {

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


.brand-create-input::placeholder,
.brand-create-textarea::placeholder {

    color: var(--text-muted);

}


.brand-create-textarea {

    resize: vertical;

    min-height: 44px;

}


.brand-create-file {

    cursor: pointer;

}


.brand-create-input:focus,
.brand-create-textarea:focus,
.brand-create-file:focus,
.brand-create-select:focus {

    border-color: var(--primary);

    box-shadow: 0 0 0 3px var(--primary-soft);

}


.brand-create-select {

    cursor: pointer;

}


.brand-create-select option {

    background: var(--bg-card);

    color: var(--text-main);

}
[10/14/2026 2:23 PM] Soung Visal: /* =========================================================
   INVALID
========================================================= */

.brand-create-invalid {

    border-color: #dc2626 !important;

}


.brand-create-field-error {

    margin-top: 6px;

    color: #dc2626;

    font-size: 12px;

}


/* =========================================================
   HINT
========================================================= */

.brand-create-hint {

    display: flex;

    align-items: center;

    gap: 6px;

    margin-top: 8px;

    padding: 8px 12px;

    background: #f8fafc;

    border: 1px solid var(--border-color);

    border-radius: 8px;

    color: var(--text-muted);

    font-size: 12px;

}


/* =========================================================
   FOOTER
========================================================= */

.brand-create-footer {

    display: flex;

    align-items: center;

    justify-content: flex-end;

    gap: 10px;

    margin-top: 8px;

    padding-top: 20px;

    border-top: 1px solid var(--border-color);

}


/* =========================================================
   BUTTONS
========================================================= */

.brand-create-submit-btn,
.brand-create-cancel-btn {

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


.brand-create-submit-btn {

    background: var(--primary);

    color: #fff;

}


.brand-create-submit-btn:hover {

    background: #4338ca;

    color: #fff;

    transform: translateY(-2px);

    box-shadow: 0 6px 16px rgba(79, 70, 229, .25);

}


.brand-create-cancel-btn {

    background: #64748b;

    color: #fff;

}


.brand-create-cancel-btn:hover {

    background: #475569;

    color: #fff;

    transform: translateY(-2px);

}


/* =========================================================
   DARK MODE
========================================================= */

[data-theme="dark"] .brand-create-card {

    background: #1e293b;

    border-color: #334155;

}


[data-theme="dark"] .brand-create-card-header {

    border-color: #334155;

}


[data-theme="dark"] .brand-create-input,
[data-theme="dark"] .brand-create-textarea,
[data-theme="dark"] .brand-create-file,
[data-theme="dark"] .brand-create-select {

    background: #0f172a;

    color: #f1f5f9;

    border-color: #334155;

}


[data-theme="dark"] .brand-create-select option {

    background: #0f172a;

    color: #f1f5f9;

}


[data-theme="dark"] .brand-create-hint {

    background: #0f172a;

    border-color: #334155;

    color: #94a3b8;

}


[data-theme="dark"] .brand-create-error-alert {

    background: rgba(239, 68, 68, .12);

    border-color: rgba(239, 68, 68, .3);

    color: #fca5a5;

}


[data-theme="dark"] .brand-create-field-error {

    color: #fca5a5;

}


/* =========================================================
   RESPONSIVE
========================================================= */

@media (max-width: 768px) {

    .brand-create-header {

        align-items: flex-start !important;

        flex-direction: column;

        gap: 15px;

    }


    .brand-create-title {

        font-size: 20px;

    }


    .brand-create-back-btn {

        width: 100%;

    }


    .brand-create-card-body {

        padding: 18px;

    }


    .brand-create-footer {

        flex-direction: column-reverse;

        align-items: stretch;

    }


    .brand-create-submit-btn,
    .brand-create-cancel-btn {

        width: 100%;

    }

}


/* =========================================================
   REDUCE MOTION
========================================================= */

@media (prefers-reduced-motion: reduce) {

    .brand-create-page,
    .brand-create-error-alert {

        animation: none;

    }
[10/14/2026 2:23 PM] Soung Visal: .brand-create-card,
    .brand-create-back-btn,
    .brand-create-submit-btn,
    .brand-create-cancel-btn {

        transition: none;

    }

}

</style>

@endpush