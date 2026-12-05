 @extends('layouts.admin')

@section('title', 'Add Customer')

@section('content')

<div class="container-fluid py-4 customer-create-page">

    {{-- ========================================
         PAGE HEADER
    ======================================== --}}

    <div class="customer-create-header d-flex justify-content-between align-items-center mb-4">

        <div>

            <h3 class="customer-create-title mb-1">

                <i class="bi bi-person-plus-fill"></i>
                Add Customer

            </h3>

            <p class="customer-create-muted mb-0">

                Create a new user or administrator account

            </p>

        </div>


        <a
            href="{{ route('admin.customers.index') }}"
            class="customer-create-back-btn"
        >

            <i class="bi bi-arrow-left"></i>
            Back

        </a>

    </div>


    {{-- ========================================
         VALIDATION ERRORS
    ======================================== --}}

    @if($errors->any())

        <div class="alert customer-create-error-alert">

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


    {{-- ========================================
         CREATE CARD
    ======================================== --}}

    <div class="customer-create-card">

        {{-- CARD HEADER --}}

        <div class="customer-create-card-header">

            <h5 class="customer-create-card-title mb-0">

                <i class="bi bi-person-vcard"></i>
                Customer Information

            </h5>

        </div>


        {{-- CARD BODY --}}

        <div class="customer-create-card-body">

            <form
                action="{{ route('admin.customers.store') }}"
                method="POST"
            >

                @csrf


                <div class="row">


                    {{-- ========================================
                         NAME
                    ======================================== --}}

                    <div class="col-md-6 customer-form-group">

                        <label
                            for="name"
                            class="customer-create-label"
                        >

                            Name <span class="customer-required">*</span>

                        </label>


                        <div class="customer-input-group">

                            <span class="customer-input-icon">

                                <i class="bi bi-person"></i>

                            </span>


                            <input
                                type="text"
                                name="name"
                                id="name"
                                class="customer-create-input @error('name') customer-create-invalid @enderror"
                                value="{{ old('name') }}"
                                placeholder="Enter full name"
                                required
                            >

                        </div>


                        @error('name')

                            <div class="customer-create-field-error">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- ========================================
                         EMAIL
                    ======================================== --}}

                    <div class="col-md-6 customer-form-group">

                        <label
                            for="email"
                            class="customer-create-label"
                        >

                            Email <span class="customer-required">*</span>

                        </label>
 <div class="customer-input-group">

                            <span class="customer-input-icon">

                                <i class="bi bi-envelope"></i>

                            </span>


                            <input
                                type="email"
                                name="email"
                                id="email"
                                class="customer-create-input @error('email') customer-create-invalid @enderror"
                                value="{{ old('email') }}"
                                placeholder="example@gmail.com"
                                required
                            >

                        </div>


                        @error('email')

                            <div class="customer-create-field-error">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- ========================================
                         PHONE
                    ======================================== --}}

                    <div class="col-md-6 customer-form-group">

                        <label
                            for="phone"
                            class="customer-create-label"
                        >

                            Phone <span class="customer-required">*</span>

                        </label>


                        <div class="customer-input-group">

                            <span class="customer-input-icon">

                                <i class="bi bi-telephone"></i>

                            </span>


                            <input
                                type="text"
                                name="phone"
                                id="phone"
                                class="customer-create-input @error('phone') customer-create-invalid @enderror"
                                value="{{ old('phone') }}"
                                placeholder="012 345 678"
                                required
                            >

                        </div>


                        @error('phone')

                            <div class="customer-create-field-error">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- ========================================
                         ADDRESS
                    ======================================== --}}

                    <div class="col-md-6 customer-form-group">

                        <label
                            for="address"
                            class="customer-create-label"
                        >

                            Address <span class="customer-required">*</span>

                        </label>


                        <div class="customer-input-group">

                            <span class="customer-input-icon">

                                <i class="bi bi-geo-alt"></i>

                            </span>


                            <input
                                type="text"
                                name="address"
                                id="address"
                                class="customer-create-input @error('address') customer-create-invalid @enderror"
                                value="{{ old('address') }}"
                                placeholder="Enter address"
                                required
                            >

                        </div>


                        @error('address')

                            <div class="customer-create-field-error">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>
 {{-- ========================================
                         PASSWORD
                    ======================================== --}}

                    <div class="col-md-6 customer-form-group">

                        <label
                            for="password"
                            class="customer-create-label"
                        >

                            Password <span class="customer-required">*</span>

                        </label>


                        <div class="customer-input-group">

                            <span class="customer-input-icon">

                                <i class="bi bi-lock"></i>

                            </span>


                            <input
                                type="password"
                                name="password"
                                id="password"
                                class="customer-create-input @error('password') customer-create-invalid @enderror"
                                placeholder="Enter password"
                                required
                            >

                        </div>


                        @error('password')

                            <div class="customer-create-field-error">
                                {{ $message }}
                            </div>

                        @enderror


                        <small class="customer-create-hint">

                            Minimum 6 characters

                        </small>

                    </div>


                    {{-- ========================================
                         ROLE
                    ======================================== --}}

                    <div class="col-md-3 customer-form-group">

                        <label
                            for="role"
                            class="customer-create-label"
                        >

                            Role <span class="customer-required">*</span>

                        </label>


                        <select
                            name="role"
                            id="role"
                            class="customer-create-select @error('role') customer-create-invalid @enderror"
                            required
                        >

                            <option value="">
                                Select Role
                            </option>


                            <option
                                value="user"
                                {{ old('role') == 'user' ? 'selected' : '' }}
                            >

                                User

                            </option>


                            <option
                                value="admin"
                                {{ old('role') == 'admin' ? 'selected' : '' }}
                            >

                                Admin

                            </option>

                        </select>


                        @error('role')

                            <div class="customer-create-field-error">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- ========================================
                         STATUS
                    ======================================== --}}

                    <div class="col-md-3 customer-form-group">

                        <label
                            for="status"
                            class="customer-create-label"
                        >

                            Status <span class="customer-required">*</span>

                        </label>


                        <select
                            name="status"
                            id="status"
                            class="customer-create-select @error('status') customer-create-invalid @enderror"
                            required
                        >
[10/14/2026 2:58 PM] Soung Visal: <option value="">
                                Select Status
                            </option>


                            <option
                                value="active"
                                {{ old('status', 'active') == 'active' ? 'selected' : '' }}
                            >

                                Active

                            </option>


                            <option
                                value="deactivated"
                                {{ old('status') == 'deactivated' ? 'selected' : '' }}
                            >

                                Deactivated

                            </option>

                        </select>


                        @error('status')

                            <div class="customer-create-field-error">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                </div>


                {{-- ========================================
                     BUTTONS
                ======================================== --}}

                <div class="customer-create-footer">

                    <a
                        href="{{ route('admin.customers.index') }}"
                        class="customer-create-cancel-btn"
                    >

                        <i class="bi bi-x-circle"></i>
                        Cancel

                    </a>


                    <button
                        type="submit"
                        class="customer-create-submit-btn"
                    >

                        <i class="bi bi-person-plus-fill"></i>
                        Create Customer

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

.customer-create-page {

    color: var(--text-main);

    animation: customerCreateFade .4s ease both;

}


@keyframes customerCreateFade {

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

.customer-create-header {

    gap: 20px;

}


.customer-create-title {

    color: var(--text-main);

    font-size: 22px;

    font-weight: 700;

    letter-spacing: -.2px;

}


.customer-create-title i {

    color: var(--primary);

    margin-right: 6px;

    transition: transform .25s ease;

}


.customer-create-title:hover i {

    transform: scale(1.1) rotate(-5deg);

}


.customer-create-muted {

    color: var(--text-muted);

    font-size: 13px;

}


/* =========================================================
   BACK BUTTON
========================================================= */

.customer-create-back-btn {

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


.customer-create-back-btn:hover {

    background: #475569;

    color: #fff;

    transform: translateY(-2px);

    box-shadow: 0 6px 16px rgba(100, 116, 139, .25);

}


/* =========================================================
   ERROR ALERT
========================================================= */

.customer-create-error-alert {

    margin-bottom: 20px;

    border: 1px solid #fecaca;

    border-radius: 10px;

    background: #fef2f2;

    color: #991b1b;

    font-size: 13px;

    animation: customerCreateAlert .35s ease both;

}
[10/14/2026 2:58 PM] Soung Visal: @keyframes customerCreateAlert {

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

.customer-create-card {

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


.customer-create-card:hover {

    box-shadow: 0 8px 25px rgba(15, 23, 42, .07);

}


.customer-create-card-header {

    padding: 16px 22px;

    background: var(--bg-card);

    border-bottom: 1px solid var(--border-color);

}


.customer-create-card-title {

    display: flex;

    align-items: center;

    gap: 8px;

    color: var(--text-main);

    font-size: 16px;

    font-weight: 700;

}


.customer-create-card-title i {

    color: var(--primary);

}


.customer-create-card-body {

    padding: 24px;

}


/* =========================================================
   FORM GROUP
========================================================= */

.customer-form-group {

    margin-bottom: 20px;

}


.customer-create-label {

    display: block;

    margin-bottom: 8px;

    color: var(--text-main);

    font-size: 13px;

    font-weight: 600;

}


.customer-required {

    color: #dc2626;

}


/* =========================================================
   INPUT GROUP
========================================================= */

.customer-input-group {

    display: flex;

    align-items: stretch;

    border: 1px solid var(--border-color);

    border-radius: 10px;

    overflow: hidden;

    background: var(--bg-card);

    transition:
        border-color .25s ease,
        box-shadow .25s ease,
        background-color .3s ease;

}


.customer-input-group:focus-within {

    border-color: var(--primary);

    box-shadow: 0 0 0 3px var(--primary-soft);

}


.customer-input-icon {

    width: 44px;

    display: flex;

    align-items: center;

    justify-content: center;

    background: var(--primary-soft);

    color: var(--primary);

    font-size: 14px;

    flex-shrink: 0;

}


/* =========================================================
   INPUTS
========================================================= */

.customer-create-input,
.customer-create-select {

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


.customer-input-group .customer-create-input {

    border: 0;

    border-radius: 0;

    background: transparent;

}


.customer-create-input::placeholder {

    color: var(--text-muted);

}


.customer-create-input:focus,
.customer-create-select:focus {

    border-color: var(--primary);

    box-shadow: 0 0 0 3px var(--primary-soft);

}


.customer-input-group .customer-create-input:focus {

    box-shadow: none;

}


.customer-create-select {

    cursor: pointer;

}


.customer-create-select option {

    background: var(--bg-card);

    color: var(--text-main);

}


/* =========================================================
   INVALID
========================================================= */

.customer-create-invalid {

    border-color: #dc2626 !important;

}


.customer-input-group:has(.customer-create-invalid) {

    border-color: #dc2626 !important;

}


.customer-create-field-error {

    margin-top: 6px;

    color: #dc2626;

    font-size: 12px;

}


.customer-create-hint {

    display: block;

    margin-top: 6px;

    color: var(--text-muted);

    font-size: 12px;

}
 /* =========================================================
   FOOTER
========================================================= */

.customer-create-footer {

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

.customer-create-submit-btn,
.customer-create-cancel-btn {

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


.customer-create-submit-btn {

    background: var(--primary);

    color: #fff;

}


.customer-create-submit-btn:hover {

    background: #4338ca;

    color: #fff;

    transform: translateY(-2px);

    box-shadow: 0 6px 16px rgba(79, 70, 229, .25);

}


.customer-create-cancel-btn {

    background: #64748b;

    color: #fff;

}


.customer-create-cancel-btn:hover {

    background: #475569;

    color: #fff;

    transform: translateY(-2px);

}


/* =========================================================
   DARK MODE
========================================================= */

[data-theme="dark"] .customer-create-card {

    background: #1e293b;

    border-color: #334155;

}


[data-theme="dark"] .customer-create-card-header {

    background: #1e293b;

    border-color: #334155;

}


[data-theme="dark"] .customer-input-group {

    background: #0f172a;

    border-color: #334155;

}


[data-theme="dark"] .customer-input-icon {

    background: rgba(99, 102, 241, .15);

    color: #a5b4fc;

}


[data-theme="dark"] .customer-create-input,
[data-theme="dark"] .customer-create-select {

    background: #0f172a;

    color: #f1f5f9;

    border-color: #334155;

}


[data-theme="dark"] .customer-input-group .customer-create-input {

    background: transparent;

}


[data-theme="dark"] .customer-create-select option {

    background: #0f172a;

    color: #f1f5f9;

}


[data-theme="dark"] .customer-create-error-alert {

    background: rgba(239, 68, 68, .12);

    border-color: rgba(239, 68, 68, .3);

    color: #fca5a5;

}


[data-theme="dark"] .customer-create-field-error {

    color: #fca5a5;

}


/* =========================================================
   RESPONSIVE
========================================================= */

@media (max-width: 768px) {

    .customer-create-header {

        align-items: flex-start !important;

        flex-direction: column;

        gap: 15px;

    }


    .customer-create-title {

        font-size: 20px;

    }


    .customer-create-back-btn {

        width: 100%;

    }


    .customer-create-card-body {

        padding: 18px;

    }


    .customer-create-footer {

        flex-direction: column-reverse;

        align-items: stretch;

    }


    .customer-create-submit-btn,
    .customer-create-cancel-btn {

        width: 100%;

    }

}


/* =========================================================
   REDUCE MOTION
========================================================= */

@media (prefers-reduced-motion: reduce) {

    .customer-create-page,
    .customer-create-error-alert {

        animation: none;

    }


    .customer-create-card,
    .customer-create-back-btn,
    .customer-create-submit-btn,
    .customer-create-cancel-btn,
    .customer-input-group {

        transition: none;

    }

}

</style>

@endpush