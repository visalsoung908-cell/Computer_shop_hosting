[10/14/2026 2:57 PM] Soung Visal: @extends('layouts.admin')

@section('title', 'Edit Customer')

@section('content')

<div class="container-fluid py-4 customer-edit-page">

    {{-- ========================================
         PAGE HEADER
    ======================================== --}}

    <div class="customer-edit-header d-flex justify-content-between align-items-center mb-4">

        <div>

            <h3 class="customer-edit-title mb-1">

                <i class="bi bi-person-gear"></i>
                Edit Customer

            </h3>

            <p class="customer-edit-muted mb-0">

                Update customer information

            </p>

        </div>


        <a
            href="{{ route('admin.customers.index') }}"
            class="customer-edit-back-btn"
        >

            <i class="bi bi-arrow-left"></i>
            Back

        </a>

    </div>


    {{-- ========================================
         VALIDATION ERRORS
    ======================================== --}}

    @if($errors->any())

        <div class="alert customer-edit-error-alert">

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
         EDIT CARD
    ======================================== --}}

    <div class="customer-edit-card">

        {{-- CARD HEADER --}}

        <div class="customer-edit-card-header">

            <h5 class="customer-edit-card-title mb-0">

                <i class="bi bi-person"></i>
                Customer Information

            </h5>

        </div>


        {{-- CARD BODY --}}

        <div class="customer-edit-card-body">

            <form
                action="{{ route('admin.customers.update', $customer->id) }}"
                method="POST"
            >

                @csrf

                @method('PUT')


                {{-- ========================================
                     NAME
                ======================================== --}}

                <div class="customer-form-group">

                    <label
                        for="name"
                        class="customer-edit-label"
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
                            class="customer-edit-input @error('name') customer-edit-invalid @enderror"
                            value="{{ old('name', $customer->name) }}"
                            placeholder="Enter customer name"
                            required
                        >

                    </div>


                    @error('name')

                        <div class="customer-edit-field-error">
                            {{ $message }}
                        </div>

                    @enderror

                </div>


                {{-- ========================================
                     EMAIL
                ======================================== --}}

                <div class="customer-form-group">

                    <label
                        for="email"
                        class="customer-edit-label"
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
                            class="customer-edit-input @error('email') customer-edit-invalid @enderror"
                            value="{{ old('email', $customer->email) }}"
                            placeholder="Enter customer email"
                            required
                        >

                    </div>


                    @error('email')

                        <div class="customer-edit-field-error">
                            {{ $message }}
                        </div>

                    @enderror

                </div>


                {{-- ========================================
                     PHONE
                ======================================== --}}

                <div class="customer-form-group">

                    <label
                        for="phone"
                        class="customer-edit-label"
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
                            class="customer-edit-input @error('phone') customer-edit-invalid @enderror"
                            value="{{ old('phone', $customer->phone) }}"
                            placeholder="Enter phone number"
                            required
                        >

                    </div>


                    @error('phone')

                        <div class="customer-edit-field-error">
                            {{ $message }}
                        </div>

                    @enderror

                </div>


                {{-- ========================================
                     ADDRESS
                ======================================== --}}

                <div class="customer-form-group">

                    <label
                        for="address"
                        class="customer-edit-label"
                    >

                        Address <span class="customer-required">*</span>

                    </label>


                    <div class="customer-input-group customer-input-group-top">

                        <span class="customer-input-icon">

                            <i class="bi bi-geo-alt"></i>

                        </span>


                        <textarea
                            name="address"
                            id="address"
                            rows="3"
                            class="customer-edit-input @error('address') customer-edit-invalid @enderror"
                            placeholder="Enter customer address"
                            required
                        >{{ old('address', $customer->address) }}</textarea>

                    </div>


                    @error('address')

                        <div class="customer-edit-field-error">
                            {{ $message }}
                        </div>

                    @enderror

                </div>


                {{-- ========================================
                     ROLE
                ======================================== --}}

                <div class="customer-form-group">

                    <label
                        for="role"
                        class="customer-edit-label"
                    >

                        Role <span class="customer-required">*</span>

                    </label>
 <select
                        name="role"
                        id="role"
                        class="customer-edit-select @error('role') customer-edit-invalid @enderror"
                        required
                    >

                        <option
                            value="user"
                            {{ old('role', $customer->role) === 'user' ? 'selected' : '' }}
                        >

                            User

                        </option>


                        <option
                            value="admin"
                            {{ old('role', $customer->role) === 'admin' ? 'selected' : '' }}
                        >

                            Admin

                        </option>

                    </select>


                    @error('role')

                        <div class="customer-edit-field-error">
                            {{ $message }}
                        </div>

                    @enderror

                </div>


                {{-- ========================================
                     STATUS
                ======================================== --}}

                <div class="customer-form-group">

                    <label
                        for="status"
                        class="customer-edit-label"
                    >

                        Status <span class="customer-required">*</span>

                    </label>


                    <select
                        name="status"
                        id="status"
                        class="customer-edit-select @error('status') customer-edit-invalid @enderror"
                        required
                    >

                        <option
                            value="active"
                            {{ old('status', $customer->status) === 'active' ? 'selected' : '' }}
                        >

                            Active

                        </option>


                        <option
                            value="deactivated"
                            {{ old('status', $customer->status) === 'deactivated' ? 'selected' : '' }}
                        >

                            Deactivated

                        </option>

                    </select>


                    @error('status')

                        <div class="customer-edit-field-error">
                            {{ $message }}
                        </div>

                    @enderror

                </div>


                {{-- ========================================
                     BUTTONS
                ======================================== --}}

                <div class="customer-edit-footer">

                    <a
                        href="{{ route('admin.customers.index') }}"
                        class="customer-edit-cancel-btn"
                    >

                        <i class="bi bi-x-circle"></i>
                        Cancel

                    </a>


                    <button
                        type="submit"
                        class="customer-edit-update-btn"
                    >

                        <i class="bi bi-check-circle"></i>
                        Update Customer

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

.customer-edit-page {

    color: var(--text-main);

    animation: customerEditFade .4s ease both;

}


@keyframes customerEditFade {

    from {

        opacity: 0;

        transform: translateY(8px);

    }

    to {

        opacity: 1;

        transform: translateY(0);

    }

}
[10/14/2026 2:57 PM] Soung Visal: /* =========================================================
   HEADER
========================================================= */

.customer-edit-header {

    gap: 20px;

}


.customer-edit-title {

    color: var(--text-main);

    font-size: 22px;

    font-weight: 700;

    letter-spacing: -.2px;

}


.customer-edit-title i {

    color: var(--primary);

    margin-right: 6px;

    transition: transform .25s ease;

}


.customer-edit-title:hover i {

    transform: scale(1.1) rotate(-5deg);

}


.customer-edit-muted {

    color: var(--text-muted);

    font-size: 13px;

}


/* =========================================================
   BACK BUTTON
========================================================= */

.customer-edit-back-btn {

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


.customer-edit-back-btn:hover {

    background: #475569;

    color: #fff;

    transform: translateY(-2px);

    box-shadow: 0 6px 16px rgba(100, 116, 139, .25);

}


/* =========================================================
   ERROR ALERT
========================================================= */

.customer-edit-error-alert {

    margin-bottom: 20px;

    border: 1px solid #fecaca;

    border-radius: 10px;

    background: #fef2f2;

    color: #991b1b;

    font-size: 13px;

    animation: customerEditAlert .35s ease both;

}


@keyframes customerEditAlert {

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

.customer-edit-card {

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


.customer-edit-card:hover {

    box-shadow: 0 8px 25px rgba(15, 23, 42, .07);

}


.customer-edit-card-header {

    padding: 16px 22px;

    background: var(--bg-card);

    border-bottom: 1px solid var(--border-color);

}


.customer-edit-card-title {

    display: flex;

    align-items: center;

    gap: 8px;

    color: var(--text-main);

    font-size: 16px;

    font-weight: 700;

}


.customer-edit-card-title i {

    color: var(--primary);

}


.customer-edit-card-body {

    padding: 24px;

}


/* =========================================================
   FORM GROUP
========================================================= */

.customer-form-group {

    margin-bottom: 20px;

}


.customer-edit-label {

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


.customer-input-group-top {

    align-items: flex-start;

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


.customer-input-group-top .customer-input-icon {

    min-height: 100%;
[10/14/2026 2:57 PM] Soung Visal: padding-top: 12px;

}


/* =========================================================
   INPUTS
========================================================= */

.customer-edit-input,
.customer-edit-select {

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


.customer-input-group .customer-edit-input {

    border: 0;

    border-radius: 0;

    background: transparent;

}


.customer-edit-input::placeholder {

    color: var(--text-muted);

}


textarea.customer-edit-input {

    resize: vertical;

    min-height: 90px;

}


.customer-edit-input:focus,
.customer-edit-select:focus {

    border-color: var(--primary);

    box-shadow: 0 0 0 3px var(--primary-soft);

}


.customer-input-group .customer-edit-input:focus {

    box-shadow: none;

}


.customer-edit-select {

    cursor: pointer;

}


.customer-edit-select option {

    background: var(--bg-card);

    color: var(--text-main);

}


/* =========================================================
   INVALID
========================================================= */

.customer-edit-invalid {

    border-color: #dc2626 !important;

}


.customer-input-group:has(.customer-edit-invalid) {

    border-color: #dc2626 !important;

}


.customer-edit-field-error {

    margin-top: 6px;

    color: #dc2626;

    font-size: 12px;

}


/* =========================================================
   FOOTER
========================================================= */

.customer-edit-footer {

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

.customer-edit-update-btn,
.customer-edit-cancel-btn {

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


.customer-edit-update-btn {

    background: var(--primary);

    color: #fff;

}


.customer-edit-update-btn:hover {

    background: #4338ca;

    color: #fff;

    transform: translateY(-2px);

    box-shadow: 0 6px 16px rgba(79, 70, 229, .25);

}


.customer-edit-cancel-btn {

    background: #64748b;

    color: #fff;

}


.customer-edit-cancel-btn:hover {

    background: #475569;

    color: #fff;

    transform: translateY(-2px);

}


/* =========================================================
   DARK MODE
========================================================= */

[data-theme="dark"] .customer-edit-card {

    background: #1e293b;

    border-color: #334155;

}


[data-theme="dark"] .customer-edit-card-header {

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


[data-theme="dark"] .customer-edit-input,
[data-theme="dark"] .customer-edit-select {

    background: #0f172a;

    color: #f1f5f9;

    border-color: #334155;

}


[data-theme="dark"] .customer-input-group .customer-edit-input {

    background: transparent;

}


[data-theme="dark"] .customer-edit-select option {

    background: #0f172a;

    color: #f1f5f9;

}


[data-theme="dark"] .customer-edit-error-alert {

    background: rgba(239, 68, 68, .12);

    border-color: rgba(239, 68, 68, .3);

    color: #fca5a5;

}


[data-theme="dark"] .customer-edit-field-error {

    color: #fca5a5;

}
[10/14/2026 2:57 PM] Soung Visal: /* =========================================================
   RESPONSIVE
========================================================= */

@media (max-width: 768px) {

    .customer-edit-header {

        align-items: flex-start !important;

        flex-direction: column;

        gap: 15px;

    }


    .customer-edit-title {

        font-size: 20px;

    }


    .customer-edit-back-btn {

        width: 100%;

    }


    .customer-edit-card-body {

        padding: 18px;

    }


    .customer-edit-footer {

        flex-direction: column-reverse;

        align-items: stretch;

    }


    .customer-edit-update-btn,
    .customer-edit-cancel-btn {

        width: 100%;

    }

}


/* =========================================================
   REDUCE MOTION
========================================================= */

@media (prefers-reduced-motion: reduce) {

    .customer-edit-page,
    .customer-edit-error-alert {

        animation: none;

    }


    .customer-edit-card,
    .customer-edit-back-btn,
    .customer-edit-update-btn,
    .customer-edit-cancel-btn,
    .customer-input-group {

        transition: none;

    }

}

</style>

@endpush