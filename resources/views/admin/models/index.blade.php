@extends('layouts.admin')

@section('title', 'Models')

@section('content')

<div class="container-fluid py-4 model-page">

    {{-- ========================================
         PAGE HEADER
    ======================================== --}}

    <div class="model-header d-flex justify-content-between align-items-center mb-4">

        <div>

            <h3 class="model-title mb-1">

                <i class="bi bi-box"></i>

                Models

            </h3>

            <p class="model-muted mb-0">

                Manage product models

            </p>

        </div>


        <a href="{{ route('admin.models.create') }}"
           class="model-add-btn">

            <i class="bi bi-plus-lg"></i>

            Add Model

        </a>

    </div>


    {{-- ========================================
         STATISTICS
    ======================================== --}}

    <div class="row g-3 mb-4">


        {{-- TOTAL --}}

        <div class="col-md-4">

            <div class="model-stat-card">

                <div class="model-stat-body">

                    <div>

                        <p class="model-stat-label mb-1">

                            Total Models

                        </p>

                        <h3 class="model-stat-number mb-0">

                            {{ $modelCount }}

                        </h3>

                    </div>


                    <div class="model-stat-icon model-icon-primary">

                        <i class="bi bi-box"></i>

                    </div>

                </div>

            </div>

        </div>


        {{-- ACTIVE --}}

        <div class="col-md-4">

            <div class="model-stat-card">

                <div class="model-stat-body">

                    <div>

                        <p class="model-stat-label mb-1">

                            Active

                        </p>

                        <h3 class="model-stat-number model-stat-success mb-0">

                            {{ $modelActive }}

                        </h3>

                    </div>


                    <div class="model-stat-icon model-icon-success">

                        <i class="bi bi-check-circle"></i>

                    </div>

                </div>

            </div>

        </div>


        {{-- DEACTIVE --}}

        <div class="col-md-4">

            <div class="model-stat-card">

                <div class="model-stat-body">

                    <div>

                        <p class="model-stat-label mb-1">

                            Deactive

                        </p>

                        <h3 class="model-stat-number model-stat-danger mb-0">

                            {{ $modelDactive }}

                        </h3>

                    </div>


                    <div class="model-stat-icon model-icon-danger">

                        <i class="bi bi-x-circle"></i>

                    </div>

                </div>

            </div>

        </div>


    </div>


    {{-- ========================================
         SUCCESS MESSAGE
    ======================================== --}}

    @if(session('success'))

        <div class="alert model-alert-success alert-dismissible fade show">

            <i class="bi bi-check-circle-fill"></i>

            {{ session('success') }}


            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert"
            ></button>

        </div>

    @endif


    {{-- ========================================
         MODEL TABLE
    ======================================== --}}

    <div class="model-table-card">


        {{-- TABLE HEADER --}}

        <div class="model-table-header">

            <div class="d-flex justify-content-between align-items-center">

                <h5 class="model-table-title mb-0">

                    <i class="bi bi-list-ul"></i>

                    Model List

                </h5>


                <span class="model-table-count">

                    {{ $modelCount }} Models

                </span>

            </div>

        </div>


        {{-- TABLE BODY --}}

        <div class="model-table-body">

            <div class="table-responsive">

                <table class="model-table">


                    {{-- TABLE HEAD --}}

                    <thead>

                        <tr>

                            <th class="px-3">
                                #
                            </th>

                            <th>
                                Brand
                            </th>

                            <th>
                                Model Name
                            </th>

                            <th>
                                Release Year
                            </th>

                            <th>
                                Status
                            </th>

                            <th width="160">
                                Action
                            </th>

                        </tr>

                    </thead>


                    {{-- TABLE BODY --}}

                    <tbody>

                        @forelse($models as $model)

                            <tr>


                                {{-- ID --}}

                                <td class="px-3">

                                    <span class="model-id">

                                        {{ $model->id }}

                                    </span>

                                </td>


                                {{-- BRAND --}}

                                <td>

                                    @if($model->brand)

                                        <span class="model-brand">

                                            {{ $model->brand->name }}

                                        </span>

                                    @else

                                        <span class="model-muted">

                                            No Brand

                                        </span>

                                    @endif

                                </td>


                                {{-- MODEL NAME --}}

                                <td>

                                    <span class="model-name">

                                        {{ $model->name }}

                                    </span>

                                </td>


                                {{-- RELEASE YEAR --}}

                                <td>

                                    @if($model->release_year)

                                        <span class="model-release-year">

                                            {{ $model->release_year }}

                                        </span>

                                    @else

                                        <span class="model-muted">

                                            N/A

                                        </span>

                                    @endif

                                </td>


                                {{-- STATUS --}}

                                <td>

                                    @if($model->status === 'active')

                                        <span class="model-status model-status-active">

                                            <i class="bi bi-check-circle-fill"></i>

                                            Active

                                        </span>

                                    @else

                                        <span class="model-status model-status-deactive">

                                            <i class="bi bi-x-circle-fill"></i>

                                            Deactive

                                        </span>

                                    @endif

                                </td>


                                {{-- ACTIONS --}}

                                <td>

                                    <div class="model-actions">


                                        {{-- EDIT --}}

                                        <a
                                            href="{{ route('admin.models.edit', $model->id) }}"
                                            class="model-action-btn model-action-edit"
                                            title="Edit"
                                        >

                                            <i class="bi bi-pencil"></i>

                                        </a>


                                        {{-- DELETE --}}

                                        <form
                                            action="{{ route('admin.models.destroy', $model->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this model?');"
                                        >

                                            @csrf

                                            @method('DELETE')


                                            <button
                                                type="submit"
                                                class="model-action-btn model-action-delete"
                                                title="Delete"
                                            >

                                                <i class="bi bi-trash"></i>

                                            </button>

                                        </form>


                                    </div>

                                </td>


                            </tr>


                        @empty


                            <tr>

                                <td
                                    colspan="6"
                                    class="text-center"
                                >

                                    <div class="model-empty">

                                        <div class="model-empty-icon">

                                            <i class="bi bi-box-seam"></i>

                                        </div>

                                        <h5 class="model-empty-title">

                                            No Models Found

                                        </h5>

                                        <p class="model-empty-text">

                                            There are no product models yet.

                                        </p>


                                        <a
                                            href="{{ route('admin.models.create') }}"
                                            class="model-empty-btn"
                                        >

                                            <i class="bi bi-plus-lg"></i>

                                            Add Model

                                        </a>

                                    </div>

                                </td>

                            </tr>

                        @endforelse


                    </tbody>

                </table>

            </div>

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

.model-page {

    color: var(--text-main);

    animation: modelPageFade .4s ease both;

}


@keyframes modelPageFade {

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

.model-header {

    gap: 20px;

}


.model-title {

    color: var(--text-main);

    font-size: 22px;

    font-weight: 700;

    letter-spacing: -.2px;

}


.model-title i {

    color: var(--primary);

    margin-right: 6px;

    transition: transform .25s ease;

}


.model-title:hover i {

    transform: scale(1.1) rotate(-5deg);

}


.model-muted {

    color: var(--text-muted);

    font-size: 13px;

}


/* =========================================================
   ADD BUTTON
========================================================= */

.model-add-btn {

    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 7px;

    padding: 9px 16px;

    min-height: 40px;

    border-radius: 9px;

    background: var(--primary);

    color: #fff;

    text-decoration: none;

    font-size: 13px;

    font-weight: 600;

    box-shadow: 0 4px 12px rgba(79, 70, 229, .2);

    transition:
        background-color .25s ease,
        transform .25s ease,
        box-shadow .25s ease;

}


.model-add-btn:hover {

    background: #4338ca;

    color: #fff;

    transform: translateY(-2px);

    box-shadow: 0 8px 18px rgba(79, 70, 229, .3);

}


.model-add-btn:active {

    transform: translateY(0) scale(.97);

}


/* =========================================================
   STAT CARDS
========================================================= */

.model-stat-card {

    background: var(--bg-card);

    border: 1px solid var(--border-color);

    border-radius: 14px;

    overflow: hidden;

    box-shadow: 0 4px 16px rgba(15, 23, 42, .04);

    transition:
        background-color .3s ease,
        border-color .3s ease,
        box-shadow .3s ease,
        transform .25s ease;

}


.model-stat-card:hover {

    transform: translateY(-3px);

    box-shadow: 0 8px 24px rgba(15, 23, 42, .08);

}


.model-stat-body {

    display: flex;

    align-items: center;

    justify-content: space-between;

    padding: 20px 22px;

}


.model-stat-label {

    color: var(--text-muted);

    font-size: 13px;

    font-weight: 500;

}


.model-stat-number {

    color: var(--text-main);

    font-size: 26px;

    font-weight: 700;

}


.model-stat-success {

    color: #059669;

}


.model-stat-danger {

    color: #dc2626;

}


/* =========================================================
   STAT ICON
========================================================= */

.model-stat-icon {

    width: 54px;

    height: 54px;

    display: flex;

    align-items: center;

    justify-content: center;

    border-radius: 50%;

    font-size: 24px;

    flex-shrink: 0;

    transition: transform .3s ease;

}


.model-stat-card:hover .model-stat-icon {

    transform: scale(1.08) rotate(3deg);

}


.model-icon-primary {

    background: rgba(79, 70, 229, .12);

    color: #4f46e5;

}


.model-icon-success {

    background: rgba(34, 197, 94, .12);

    color: #16a34a;

}


.model-icon-danger {

    background: rgba(239, 68, 68, .12);

    color: #dc2626;

}


/* =========================================================
   ALERT
========================================================= */

.model-alert-success {

    display: flex;

    align-items: center;

    gap: 9px;

    background: #ecfdf5;

    color: #065f46;

    border: 1px solid #a7f3d0;

    border-radius: 10px;

    font-size: 13px;

    box-shadow: 0 4px 12px rgba(16, 185, 129, .08);

    animation: modelAlert .35s ease both;

}


@keyframes modelAlert {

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
   TABLE CARD
========================================================= */

.model-table-card {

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


.model-table-card:hover {

    box-shadow: 0 8px 25px rgba(15, 23, 42, .07);

}


.model-table-header {

    display: flex;

    align-items: center;

    justify-content: space-between;

    padding: 16px 22px;

    border-bottom: 1px solid var(--border-color);

    background: var(--bg-card);

}


.model-table-title {

    display: flex;

    align-items: center;

    gap: 8px;

    color: var(--text-main);

    font-size: 16px;

    font-weight: 700;

}


.model-table-title i {

    color: var(--primary);

}


.model-table-count {

    display: inline-flex;

    align-items: center;

    padding: 4px 10px;

    border-radius: 6px;

    background: var(--primary-soft);

    color: var(--primary);

    font-size: 12px;

    font-weight: 700;

}


.model-table-body {

    padding: 0;

}


/* =========================================================
   TABLE
========================================================= */

.model-table {

    width: 100%;

    border-collapse: separate;

    border-spacing: 0;

    color: var(--text-main);

}


.model-table thead {

    background: #f8fafc;

}


.model-table thead th {

    padding: 12px;

    color: #64748b;

    font-size: 11px;

    font-weight: 700;

    text-transform: uppercase;

    letter-spacing: .4px;

    white-space: nowrap;

    border-bottom: 1px solid var(--border-color);

}


.model-table tbody td {

    padding: 12px;

    border-bottom: 1px solid var(--border-color);

    vertical-align: middle;

    font-size: 13px;

    background: var(--bg-card);

    transition: background-color .2s ease;

}


.model-table tbody tr {

    transition: background-color .2s ease;

}


.model-table tbody tr:hover td {

    background: var(--primary-soft);

}


.model-table tbody tr:last-child td {

    border-bottom: 0;

}


/* =========================================================
   TABLE TEXT
========================================================= */

.model-id {

    color: var(--text-muted);

    font-size: 12px;

    font-weight: 600;

}


.model-brand {

    color: var(--text-main);

    font-weight: 600;

}


.model-name {

    color: var(--text-main);

    font-weight: 600;

}


.model-release-year {

    color: var(--text-main);

}


/* =========================================================
   STATUS
========================================================= */

.model-status {

    display: inline-flex;

    align-items: center;

    gap: 5px;

    padding: 4px 10px;

    border-radius: 6px;

    font-size: 11px;

    font-weight: 700;

    white-space: nowrap;

}


.model-status-active {

    background: #d1fae5;

    color: #047857;

}


.model-status-deactive {

    background: #fee2e2;

    color: #b91c1c;

}


/* =========================================================
   ACTIONS
========================================================= */

.model-actions {

    display: inline-flex;

    align-items: center;

    gap: 5px;

}


.model-actions form {

    margin: 0;

    padding: 0;

}


.model-action-btn {

    width: 30px;

    height: 30px;

    display: inline-flex;

    align-items: center;

    justify-content: center;

    border-radius: 7px;

    background: transparent;

    text-decoration: none;

    border: 1px solid;

    font-size: 12px;

    cursor: pointer;

    transition:
        background-color .2s ease,
        color .2s ease,
        border-color .2s ease,
        transform .2s ease,
        box-shadow .2s ease;

}


.model-action-btn:hover {

    transform: translateY(-2px);

}


.model-action-btn:active {

    transform: translateY(0) scale(.94);

}


.model-action-edit {

    color: #d97706;

    border-color: #fde68a;

}


.model-action-edit:hover {

    background: #fef3c7;

    color: #b45309;

    box-shadow: 0 4px 8px rgba(217, 119, 6, .15);

}


.model-action-delete {

    color: #dc2626;

    border-color: #fecaca;

}


.model-action-delete:hover {

    background: #fee2e2;

    color: #b91c1c;

    box-shadow: 0 4px 8px rgba(220, 38, 38, .15);

}


/* =========================================================
   EMPTY STATE
========================================================= */

.model-empty {

    padding: 50px 20px;

    text-align: center;

}


.model-empty-icon {

    width: 64px;

    height: 64px;

    margin: 0 auto 14px;

    display: flex;

    align-items: center;

    justify-content: center;

    border-radius: 50%;

    background: #f1f5f9;

    color: #94a3b8;

    font-size: 26px;

    animation: modelEmptyFloat 2.5s ease-in-out infinite;

}


@keyframes modelEmptyFloat {

    0%, 100% { transform: translateY(0); }

    50%      { transform: translateY(-5px); }

}


.model-empty-title {

    color: var(--text-main);

    font-size: 15px;

    font-weight: 600;

    margin: 0 0 6px;

}


.model-empty-text {

    color: var(--text-muted);

    font-size: 13px;

    margin: 0 0 16px;

}


.model-empty-btn {

    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 7px;

    padding: 9px 16px;

    border-radius: 9px;

    background: var(--primary);

    color: #fff;

    text-decoration: none;

    font-size: 13px;

    font-weight: 600;

    transition: all .25s ease;

}


.model-empty-btn:hover {

    background: #4338ca;

    color: #fff;

    transform: translateY(-2px);

    box-shadow: 0 6px 15px rgba(79, 70, 229, .25);

}


/* =========================================================
   DARK MODE
========================================================= */

[data-theme="dark"] .model-stat-card {

    background: #1e293b;

    border-color: #334155;

}


[data-theme="dark"] .model-table-card {

    background: #1e293b;

    border-color: #334155;

    box-shadow: 0 4px 16px rgba(0, 0, 0, .15);

}


[data-theme="dark"] .model-table-header {

    background: #1e293b;

    border-color: #334155;

}


[data-theme="dark"] .model-table thead {

    background: #0b1120;

}


[data-theme="dark"] .model-table thead th {

    color: #94a3b8;

    border-color: #334155;

}


[data-theme="dark"] .model-table tbody td {

    background: #1e293b;

    color: #f1f5f9;

    border-color: #334155;

}


[data-theme="dark"] .model-table tbody tr:hover td {

    background: rgba(99, 102, 241, .12);

}


[data-theme="dark"] .model-brand,
[data-theme="dark"] .model-name,
[data-theme="dark"] .model-release-year {

    color: #f1f5f9;

}


[data-theme="dark"] .model-id {

    color: #94a3b8;

}


[data-theme="dark"] .model-status-active {

    background: rgba(16, 185, 129, .15);

    color: #6ee7b7;

}


[data-theme="dark"] .model-status-deactive {

    background: rgba(239, 68, 68, .15);

    color: #fca5a5;

}


[data-theme="dark"] .model-alert-success {

    background: rgba(16, 185, 129, .12);

    color: #6ee7b7;

    border-color: rgba(16, 185, 129, .3);

}


[data-theme="dark"] .model-action-edit {

    color: #fbbf24;

    border-color: #78350f;

}


[data-theme="dark"] .model-action-edit:hover {

    background: rgba(245, 158, 11, .15);

    color: #fcd34d;

}


[data-theme="dark"] .model-action-delete {

    color: #fca5a5;

    border-color: #7f1d1d;

}


[data-theme="dark"] .model-action-delete:hover {

    background: rgba(239, 68, 68, .15);

    color: #fecaca;

}


[data-theme="dark"] .model-empty-icon {

    background: #0f172a;

    color: #64748b;

}


/* =========================================================
   RESPONSIVE
========================================================= */

@media (max-width: 992px) {

    .model-table {

        min-width: 850px;

    }

}


@media (max-width: 768px) {

    .model-header {

        align-items: flex-start !important;

        flex-direction: column;

        gap: 15px;

    }


    .model-title {

        font-size: 20px;

    }


    .model-add-btn {

        width: 100%;

    }


    .model-stat-body {

        padding: 16px 18px;

    }


    .model-stat-number {

        font-size: 22px;

    }


    .model-stat-icon {

        width: 48px;

        height: 48px;

        font-size: 20px;

    }

}


/* =========================================================
   REDUCE MOTION
========================================================= */

@media (prefers-reduced-motion: reduce) {

    .model-page,
    .model-alert-success,
    .model-empty-icon {

        animation: none;

    }


    .model-stat-card,
    .model-stat-icon,
    .model-table-card,
    .model-table tbody tr,
    .model-table tbody td,
    .model-action-btn,
    .model-add-btn,
    .model-empty-btn {

        transition: none;

    }

}

</style>

@endpush