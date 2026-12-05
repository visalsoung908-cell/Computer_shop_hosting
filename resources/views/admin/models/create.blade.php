@extends('layouts.admin')

@section('title', 'Create Model')

@section('content')

<div class="container-fluid py-4 model-create-page">

    {{-- =========================
         HEADER
    ========================== --}}

    <div class="model-create-header d-flex justify-content-between align-items-center mb-4">

        <div>

            <h3 class="model-create-title mb-1">

                <i class="bi bi-plus-circle"></i>
                Create Model

            </h3>

            <p class="model-create-muted mb-0">

                Add a new product model

            </p>

        </div>


        <a
            href="{{ route('admin.models.index') }}"
            class="model-create-back-btn"
        >

            <i class="bi bi-arrow-left"></i>
            Back

        </a>

    </div>


    {{-- =========================
         VALIDATION ERRORS
    ========================== --}}

    @if($errors->any())

        <div class="alert model-create-error">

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


    {{-- =========================
         CREATE CARD
    ========================== --}}

    <div class="model-create-card">

        {{-- Card Header --}}

        <div class="model-create-card-header">

            <h5 class="model-create-card-title mb-0">

                <i class="bi bi-box"></i>
                Model Information

            </h5>

        </div>


        {{-- Card Body --}}

        <div class="model-create-card-body">

            <form
                action="{{ route('admin.models.store') }}"
                method="POST"
            >

                @csrf


                {{-- =========================
                     BRAND
                ========================== --}}

                <div class="model-form-group">

                    <label class="model-create-label">

                        Brand <span class="model-required">*</span>

                    </label>


                    <select
                        name="brand_id"
                        class="model-create-select @error('brand_id') model-create-invalid @enderror"
                    >

                        <option value="">
                            -- Select Brand --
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

                        <div class="model-create-field-error">
                            {{ $message }}
                        </div>

                    @enderror

                </div>


                {{-- =========================
                     MODEL NAME
                ========================== --}}

                <div class="model-form-group">

                    <label class="model-create-label">

                        Model Name <span class="model-required">*</span>

                    </label>


                    <input
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        class="model-create-input @error('name') model-create-invalid @enderror"
                        placeholder="Enter model name"
                    >


                    @error('name')

                        <div class="model-create-field-error">
                            {{ $message }}
                        </div>

                    @enderror

                </div>


                {{-- =========================
                     RELEASE YEAR
                ========================== --}}

                <div class="model-form-group">

                    <label class="model-create-label">

                        Release Year

                    </label>


                    <input
                        type="number"
                        name="release_year"
                        value="{{ old('release_year') }}"
                        class="model-create-input @error('release_year') model-create-invalid @enderror"
                        placeholder="e.g. 2024"
                        min="1900"
                        max="2100"
                    >


                    @error('release_year')

                        <div class="model-create-field-error">
                            {{ $message }}
                        </div>

                    @enderror

                </div>


                {{-- =========================
                     STATUS
                ========================== --}}

                <div class="model-form-group">

                    <label class="model-create-label">

                        Status <span class="model-required">*</span>

                    </label>


                    <select
                        name="status"
                        class="model-create-select @error('status') model-create-invalid @enderror"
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

                        <div class="model-create-field-error">
                            {{ $message }}
                        </div>

                    @enderror

                </div>


                {{-- =========================
                     BUTTONS
                ========================== --}}

                <div class="model-create-button-area">

                    <div class="d-flex gap-2 flex-wrap">

                        <button
                            type="submit"
                            class="model-create-submit-btn"
                        >

                            <i class="bi bi-check-circle"></i>
                            Save Model

                        </button>


                        <a
                            href="{{ route('admin.models.index') }}"
                            class="model-create-cancel-btn"
                        >

                            <i class="bi bi-x-circle"></i>
                            Cancel

                        </a>

                    </div>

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

.model-create-page {

    color: var(--text-main);

    animation: modelCreateFadeIn .4s ease both;

}


@keyframes modelCreateFadeIn {

    from {

        opacity: 0;

        transform: translateY(8px);

    }

    to {

        opacity: 1;

        transform: translateY(0);

    }

}


/* =========================================================
   HEADER
========================================================= */

.model-create-header {

    gap: 20px;

}


.model-create-title {

    color: var(--text-main);

    font-size: 22px;

    font-weight: 700;

    letter-spacing: -.2px;

}


.model-create-title i {

    color: var(--primary);

    margin-right: 6px;

    transition: transform .25s ease;

}


.model-create-title:hover i {

    transform: scale(1.1) rotate(-5deg);

}


.model-create-muted {

    color: var(--text-muted);

    font-size: 13px;

}


/* =========================================================
   BACK BUTTON
========================================================= */

.model-create-back-btn {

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


.model-create-back-btn:hover {

    background: #475569;

    color: #fff;

    transform: translateY(-2px);

    box-shadow: 0 6px 16px rgba(100, 116, 139, .25);

}


/* =========================================================
   ERROR ALERT
========================================================= */

.model-create-error {

    margin-bottom: 20px;

    border: 1px solid #fecaca;

    border-radius: 10px;

    background: #fef2f2;

    color: #991b1b;

    font-size: 13px;

    animation: modelCreateAlert .35s ease both;

}


@keyframes modelCreateAlert {

    from {

        opacity: 0;

        transform: translateY(-7px);

    }

    to {

        opacity: 1;

        transform: translateY(0);

    }

}


/* =========================================================
   CARD
========================================================= */

.model-create-card {

    background: var(--bg-card);

    border: 1px solid var(--border-color);

    border-radius: 14px;

    overflow: hidden;

    box-shadow: 0 4px 16px rgba(15, 23, 42, .04);

    transition:
        background-color .3s ease,
        border-color .3s ease,
        box-shadow .3s ease;

}


.model-create-card:hover {

    box-shadow: 0 8px 25px rgba(15, 23, 42, .07);

}


.model-create-card-header {

    padding: 16px 22px;

    background: var(--bg-card);

    border-bottom: 1px solid var(--border-color);

}


.model-create-card-title {

    display: flex;

    align-items: center;

    gap: 8px;

    color: var(--text-main);

    font-size: 16px;

    font-weight: 700;

}


.model-create-card-title i {

    color: var(--primary);

}


.model-create-card-body {

    padding: 24px;

}


/* =========================================================
   FORM GROUP
========================================================= */

.model-form-group {

    margin-bottom: 20px;

}


.model-create-label {

    display: block;

    margin-bottom: 8px;

    color: var(--text-main);

    font-size: 13px;

    font-weight: 600;

}


.model-required {

    color: #dc2626;

}


/* =========================================================
   INPUTS
========================================================= */

.model-create-input,
.model-create-select {

    width: 100%;

    min-height: 44px;

    padding: 8px 14px;

    border: 1px solid var(--border-color);

    border-radius: 10px;

    background: var(--bg-card);

    color: var(--text-main);

    font-size: 13px;

    outline: none;

    transition:
        border-color .25s ease,
        box-shadow .25s ease,
        background-color .3s ease;

}


.model-create-input::placeholder {

    color: var(--text-muted);

}


.model-create-input:focus,
.model-create-select:focus {

    border-color: var(--primary);

    box-shadow: 0 0 0 3px var(--primary-soft);

}


.model-create-select {

    cursor: pointer;

}


.model-create-select option {

    background: var(--bg-card);

    color: var(--text-main);

}


/* =========================================================
   INVALID
========================================================= */

.model-create-invalid {

    border-color: #dc2626 !important;

}


.model-create-invalid:focus {

    box-shadow:
        0 0 0 3px rgba(220, 38, 38, .12) !important;

}


.model-create-field-error {

    margin-top: 6px;

    color: #dc2626;

    font-size: 12px;

}


/* =========================================================
   BUTTON AREA
========================================================= */

.model-create-button-area {

    margin-top: 8px;

    padding-top: 20px;

    border-top: 1px solid var(--border-color);

}


/* =========================================================
   BUTTONS
========================================================= */

.model-create-submit-btn,
.model-create-cancel-btn {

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


.model-create-submit-btn {

    background: var(--primary);

    color: #fff;

}


.model-create-submit-btn:hover {

    background: #4338ca;

    color: #fff;

    transform: translateY(-2px);

    box-shadow: 0 6px 16px rgba(79, 70, 229, .25);

}


.model-create-cancel-btn {

    background: #64748b;

    color: #fff;

}


.model-create-cancel-btn:hover {

    background: #475569;

    color: #fff;

    transform: translateY(-2px);

}


/* =========================================================
   DARK MODE
========================================================= */

[data-theme="dark"] .model-create-card {

    background: #1e293b;

    border-color: #334155;

}


[data-theme="dark"] .model-create-card-header {

    background: #1e293b;

    border-color: #334155;

}


[data-theme="dark"] .model-create-input,
[data-theme="dark"] .model-create-select {

    background: #0f172a;

    color: #f1f5f9;

    border-color: #334155;

}


[data-theme="dark"] .model-create-input:focus,
[data-theme="dark"] .model-create-select:focus {

    border-color: #6366f1;

    background: #0f172a;

}


[data-theme="dark"] .model-create-select option {

    background: #0f172a;

    color: #f1f5f9;

}


[data-theme="dark"] .model-create-error {

    background: rgba(239, 68, 68, .12);

    border-color: rgba(239, 68, 68, .3);

    color: #fca5a5;

}


[data-theme="dark"] .model-create-field-error {

    color: #fca5a5;

}


[data-theme="dark"] .model-create-button-area {

    border-color: #334155;

}


/* =========================================================
   RESPONSIVE
========================================================= */

@media (max-width: 768px) {

    .model-create-header {

        align-items: flex-start !important;

        flex-direction: column;

        gap: 15px;

    }


    .model-create-title {

        font-size: 20px;

    }


    .model-create-back-btn {

        width: 100%;

    }


    .model-create-card-body {

        padding: 18px;

    }


    .model-create-submit-btn,
    .model-create-cancel-btn {

        width: 100%;

    }

}


/* =========================================================
   REDUCE MOTION
========================================================= */

@media (prefers-reduced-motion: reduce) {

    .model-create-page,
    .model-create-error {

        animation: none;

    }


    .model-create-card,
    .model-create-back-btn,
    .model-create-submit-btn,
    .model-create-cancel-btn {

        transition: none;

    }

}

</style>

@endpush