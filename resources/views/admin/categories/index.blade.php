 @extends('layouts.admin')

@section('title', 'Categories')

@section('content')

<div class="container-fluid py-4 category-page">

    {{-- =====================================================
        HEADER
    ====================================================== --}}

    <div class="category-header d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">

        <div>

            <h3 class="category-title fw-bold mb-1">

                <i class="bi bi-grid-3x3-gap-fill"></i>
                Categories

            </h3>

            <p class="category-muted mb-0">

                Manage your product categories

            </p>

        </div>


        <a
            href="{{ route('admin.categories.create') }}"
            class="category-add-btn"
        >

            <i class="bi bi-plus-lg"></i>
            Add Category

        </a>

    </div>


    {{-- =====================================================
        STATISTICS
    ====================================================== --}}

    <div class="row g-3 mb-4">

        {{-- TOTAL --}}

        <div class="col-md-4">

            <div class="category-stat-card">

                <div class="category-stat-body">

                    <div>

                        <p class="category-stat-label mb-1">
                            Total Categories
                        </p>

                        <h3 class="category-stat-number mb-0">
                            {{ $totalCategories }}
                        </h3>

                    </div>


                    <div class="category-stat-icon category-icon-primary">

                        <i class="bi bi-grid-3x3-gap-fill"></i>

                    </div>

                </div>

            </div>

        </div>


        {{-- ACTIVE --}}

        <div class="col-md-4">

            <div class="category-stat-card">

                <div class="category-stat-body">

                    <div>

                        <p class="category-stat-label mb-1">
                            Active Categories
                        </p>

                        <h3 class="category-stat-number category-stat-success mb-0">
                            {{ $activeCategories }}
                        </h3>

                    </div>


                    <div class="category-stat-icon category-icon-success">

                        <i class="bi bi-check-circle-fill"></i>

                    </div>

                </div>

            </div>

        </div>


        {{-- DEACTIVE --}}

        <div class="col-md-4">

            <div class="category-stat-card">

                <div class="category-stat-body">

                    <div>

                        <p class="category-stat-label mb-1">
                            Deactive Categories
                        </p>

                        <h3 class="category-stat-number category-stat-danger mb-0">
                            {{ $deactiveCategories }}
                        </h3>

                    </div>


                    <div class="category-stat-icon category-icon-danger">

                        <i class="bi bi-x-circle-fill"></i>

                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- =====================================================
        SUCCESS MESSAGE
    ====================================================== --}}

    @if(session('success'))

        <div
            id="success-alert"
            class="alert category-alert-success alert-dismissible fade show"
        >

            <i class="bi bi-check-circle-fill"></i>

            {{ session('success') }}

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert"
            ></button>

        </div>

    @endif


    {{-- =====================================================
        TABLE CARD
    ====================================================== --}}

    <div class="category-table-card">


 <div class="category-table-header">

            <div class="d-flex justify-content-between align-items-center">

                <h5 class="category-table-title mb-0">

                    <i class="bi bi-list-ul"></i>
                    Category List

                </h5>


                <span class="category-table-count">

                    {{ $category->count() }} Categories

                </span>

            </div>

        </div>


        {{-- TABLE BODY --}}

        <div class="category-table-body">

            <div class="table-responsive">

                <table class="category-table">


                    {{-- TABLE HEAD --}}

                    <thead>

                        <tr>

                            <th class="px-3">#</th>

                            <th>Image</th>

                            <th>Name</th>

                            <th>Description</th>

                            <th>Status</th>

                            <th class="text-end px-4">Action</th>

                        </tr>

                    </thead>


                    {{-- TABLE BODY --}}

                    <tbody>
                        @forelse($category as $item)

                            <tr>


                                {{-- ID --}}

                                <td class="px-3">

                                    <span class="category-id">

                                        {{ str_pad($item->id, 2, '0', STR_PAD_LEFT) }}

                                    </span>

                                </td>


                                {{-- IMAGE --}}

                                <td>

                                    @if($item->image)

                                        <img
                                            src="{{ asset('storage/' . $item->image) }}"
                                            class="category-image"
                                            alt="{{ $item->name }}"
                                        >

                                    @else

                                        <div class="category-image-empty">

                                            <i class="bi bi-image"></i>

                                        </div>

                                    @endif

                                </td>


                                {{-- NAME --}}

                                <td>

                                    <span class="category-name">

                                        {{ $item->name }}

                                    </span>

                                </td>


                                {{-- DESCRIPTION --}}

                                <td>

                                    <span class="category-description">

                                        {{ \Illuminate\Support\Str::limit($item->description ?? '-', 50) }}

                                    </span>

                                </td>


                                {{-- STATUS --}}

                                <td>

                                    @if($item->status === 'active')

                                        <span class="category-status category-status-active">

                                            <span class="category-status-dot"></span>
                                            Active

                                        </span>

                                    @else

                                        <span class="category-status category-status-deactive">

                                            <span class="category-status-dot"></span>
                                            Deactive

                                        </span>

                                    @endif

                                </td>


                                {{-- ACTION --}}

                                <td class="text-end px-4">

                                    <div class="category-actions">


                                        {{-- EDIT --}}
 <a
                                            href="{{ route('admin.categories.edit', $item->id) }}"
                                            class="category-action-btn category-action-edit"
                                            title="Edit"
                                        >

                                            <i class="bi bi-pencil"></i>

                                        </a>


                                        {{-- DELETE --}}

                                        <form
                                            action="{{ route('admin.categories.destroy', $item->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Delete this category?');"
                                        >

                                            @csrf

                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="category-action-btn category-action-delete"
                                                title="Delete"
                                            >

                                                <i class="bi bi-trash"></i>

                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty


                            {{-- EMPTY STATE --}}

                            <tr>

                                <td colspan="6" class="text-center">

                                    <div class="category-empty">

                                        <div class="category-empty-icon">

                                            <i class="bi bi-inbox"></i>

                                        </div>

                                        <h6 class="category-empty-title">

                                            No categories found

                                        </h6>

                                        <p class="category-empty-text">

                                            Start by adding your first category.

                                        </p>

                                        <a
                                            href="{{ route('admin.categories.create') }}"
                                            class="category-empty-btn"
                                        >

                                            <i class="bi bi-plus-lg"></i>
                                            Add Category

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

.category-page {

    color: var(--text-main);

    animation: categoryPageFade .4s ease both;

}


@keyframes categoryPageFade {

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

.category-title {

    color: var(--text-main);

    font-size: 22px;

    font-weight: 700;

    letter-spacing: -.2px;

}


.category-title i {

    color: var(--primary);

    margin-right: 6px;

    transition: transform .25s ease;

}


.category-title:hover i {
[10/14/2026 2:12 PM] Soung Visal: transform: scale(1.1) rotate(-5deg);

}


.category-muted {

    color: var(--text-muted);

    font-size: 13px;

}


/* =========================================================
   ADD BUTTON
========================================================= */

.category-add-btn {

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

    transition: all .25s ease;

}


.category-add-btn:hover {

    background: #4338ca;

    color: #fff;

    transform: translateY(-2px);

    box-shadow: 0 8px 18px rgba(79, 70, 229, .3);

}


/* =========================================================
   STAT CARD
========================================================= */

.category-stat-card {

    background: var(--bg-card);

    border: 1px solid var(--border-color);

    border-radius: 14px;

    overflow: hidden;

    box-shadow: 0 4px 16px rgba(15, 23, 42, .04);

    transition: all .3s ease;

}


.category-stat-card:hover {

    transform: translateY(-3px);

    box-shadow: 0 8px 24px rgba(15, 23, 42, .08);

}


.category-stat-body {

    display: flex;

    align-items: center;

    justify-content: space-between;

    padding: 20px 22px;

}


.category-stat-label {

    color: var(--text-muted);

    font-size: 13px;

    font-weight: 500;

}


.category-stat-number {

    color: var(--text-main);

    font-size: 26px;

    font-weight: 700;

}


.category-stat-success {

    color: #059669;

}


.category-stat-danger {

    color: #dc2626;

}


/* =========================================================
   STAT ICON
========================================================= */

.category-stat-icon {

    width: 54px;

    height: 54px;

    display: flex;

    align-items: center;

    justify-content: center;

    border-radius: 50%;

    font-size: 22px;

    flex-shrink: 0;

    transition: transform .3s ease;

}


.category-stat-card:hover .category-stat-icon {

    transform: scale(1.08) rotate(3deg);

}


.category-icon-primary {

    background: rgba(79, 70, 229, .12);

    color: #4f46e5;

}


.category-icon-success {

    background: rgba(34, 197, 94, .12);

    color: #16a34a;

}


.category-icon-danger {

    background: rgba(239, 68, 68, .12);

    color: #dc2626;

}


/* =========================================================
   ALERT
========================================================= */

.category-alert-success {

    display: flex;

    align-items: center;

    gap: 9px;

    background: #ecfdf5;

    color: #065f46;

    border: 1px solid #a7f3d0;

    border-radius: 10px;

    font-size: 13px;

    animation: categoryAlert .35s ease both;

}


@keyframes categoryAlert {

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

.category-table-card {

    background: var(--bg-card);

    border: 1px solid var(--border-color);

    border-radius: 14px;

    overflow: hidden;

    box-shadow: 0 4px 16px rgba(15, 23, 42, .04);

    transition: box-shadow .3s ease;

}


.category-table-card:hover {

    box-shadow: 0 8px 25px rgba(15, 23, 42, .07);

}


.category-table-header {

    display: flex;

    align-items: center;

    justify-content: space-between;

    padding: 16px 22px;

    border-bottom: 1px solid var(--border-color);

}


.category-table-title {

    display: flex;

    align-items: center;

    gap: 8px;

    color: var(--text-main);

    font-size: 16px;

    font-weight: 700;

}


.category-table-title i {

    color: var(--primary);

}


.category-table-count {

    display: inline-flex;

    align-items: center;

    padding: 4px 10px;

    border-radius: 6px;
[10/14/2026 2:12 PM] Soung Visal: background: var(--primary-soft);

    color: var(--primary);

    font-size: 12px;

    font-weight: 700;

}


.category-table-body {

    padding: 0;

}


/* =========================================================
   TABLE
========================================================= */

.category-table {

    width: 100%;

    border-collapse: separate;

    border-spacing: 0;

    color: var(--text-main);

}


.category-table thead {

    background: #f8fafc;

}


.category-table thead th {

    padding: 12px;

    color: #64748b;

    font-size: 11px;

    font-weight: 700;

    text-transform: uppercase;

    letter-spacing: .4px;

    white-space: nowrap;

    border-bottom: 1px solid var(--border-color);

}


.category-table tbody td {

    padding: 12px;

    border-bottom: 1px solid var(--border-color);

    vertical-align: middle;

    font-size: 13px;

    background: var(--bg-card);

    transition: background-color .2s ease;

}


.category-table tbody tr:hover td {

    background: var(--primary-soft);

}


.category-table tbody tr:last-child td {

    border-bottom: 0;

}


/* =========================================================
   TABLE TEXT
========================================================= */

.category-id {

    color: var(--text-muted);

    font-size: 12px;

    font-weight: 600;

}


.category-name {

    color: var(--text-main);

    font-weight: 600;

}


.category-description {

    color: var(--text-muted);

    font-size: 12px;

}


/* =========================================================
   IMAGE
========================================================= */

.category-image {

    width: 52px;

    height: 52px;

    object-fit: cover;

    border-radius: 8px;

    border: 1px solid var(--border-color);

    background: #f8fafc;

    transition: transform .25s ease, box-shadow .25s ease;

}


.category-image:hover {

    transform: scale(1.08);

    box-shadow: 0 5px 12px rgba(15, 23, 42, .15);

}


.category-image-empty {

    width: 52px;

    height: 52px;

    display: flex;

    align-items: center;

    justify-content: center;

    border-radius: 8px;

    background: #f1f5f9;

    color: #94a3b8;

    font-size: 18px;

}


/* =========================================================
   STATUS
========================================================= */

.category-status {

    display: inline-flex;

    align-items: center;

    gap: 5px;

    padding: 4px 10px;

    border-radius: 6px;

    font-size: 11px;

    font-weight: 700;

    white-space: nowrap;

}


.category-status-dot {

    width: 6px;

    height: 6px;

    border-radius: 50%;

    background: currentColor;

}


.category-status-active {

    background: #d1fae5;

    color: #047857;

}


.category-status-deactive {

    background: #fee2e2;

    color: #b91c1c;

}


/* =========================================================
   ACTIONS
========================================================= */

.category-actions {

    display: inline-flex;

    align-items: center;

    justify-content: flex-end;

    gap: 5px;

}


.category-actions form {

    margin: 0;

    padding: 0;

}


.category-action-btn {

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

    transition: all .2s ease;

}


.category-action-btn:hover {

    transform: translateY(-2px);

}


.category-action-edit {

    color: #4f46e5;

    border-color: #c7d2fe;

}


.category-action-edit:hover {

    background: #e0e7ff;

    color: #4338ca;

    box-shadow: 0 4px 8px rgba(79, 70, 229, .15);

}


.category-action-delete {

    color: #dc2626;

    border-color: #fecaca;

}


.category-action-delete:hover {

    background: #fee2e2;

    color: #b91c1c;

    box-shadow: 0 4px 8px rgba(220, 38, 38, .15);

}
[10/14/2026 2:12 PM] Soung Visal: /* =========================================================
   EMPTY STATE
========================================================= */

.category-empty {

    padding: 50px 20px;

    text-align: center;

}


.category-empty-icon {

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

    animation: categoryEmptyFloat 2.5s ease-in-out infinite;

}


@keyframes categoryEmptyFloat {

    0%, 100% { transform: translateY(0); }

    50%      { transform: translateY(-5px); }

}


.category-empty-title {

    color: var(--text-main);

    font-size: 15px;

    font-weight: 600;

    margin: 0 0 6px;

}


.category-empty-text {

    color: var(--text-muted);

    font-size: 13px;

    margin: 0 0 16px;

}


.category-empty-btn {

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


.category-empty-btn:hover {

    background: #4338ca;

    color: #fff;

    transform: translateY(-2px);

    box-shadow: 0 6px 15px rgba(79, 70, 229, .25);

}


/* =========================================================
   DARK MODE
========================================================= */

[data-theme="dark"] .category-stat-card,
[data-theme="dark"] .category-table-card {

    background: #1e293b;

    border-color: #334155;

}


[data-theme="dark"] .category-table-header {

    border-color: #334155;

}


[data-theme="dark"] .category-table thead {

    background: #0b1120;

}


[data-theme="dark"] .category-table thead th {

    color: #94a3b8;

    border-color: #334155;

}


[data-theme="dark"] .category-table tbody td {

    background: #1e293b;

    color: #f1f5f9;

    border-color: #334155;

}


[data-theme="dark"] .category-table tbody tr:hover td {

    background: rgba(99, 102, 241, .12);

}


[data-theme="dark"] .category-name {

    color: #f1f5f9;

}


[data-theme="dark"] .category-image {

    background: #0f172a;

    border-color: #334155;

}


[data-theme="dark"] .category-image-empty {

    background: #0f172a;

    color: #64748b;

}


[data-theme="dark"] .category-status-active {

    background: rgba(16, 185, 129, .15);

    color: #6ee7b7;

}


[data-theme="dark"] .category-status-deactive {

    background: rgba(239, 68, 68, .15);

    color: #fca5a5;

}


[data-theme="dark"] .category-action-edit {

    color: #a5b4fc;

    border-color: #3730a3;

}


[data-theme="dark"] .category-action-edit:hover {

    background: rgba(99, 102, 241, .15);

    color: #c7d2fe;

}


[data-theme="dark"] .category-action-delete {

    color: #fca5a5;

    border-color: #7f1d1d;

}


[data-theme="dark"] .category-action-delete:hover {

    background: rgba(239, 68, 68, .15);

    color: #fecaca;

}


[data-theme="dark"] .category-empty-icon {

    background: #0f172a;

    color: #64748b;

}


[data-theme="dark"] .category-alert-success {

    background: rgba(16, 185, 129, .12);

    color: #6ee7b7;

    border-color: rgba(16, 185, 129, .3);

}


/* =========================================================
   RESPONSIVE
========================================================= */

@media (max-width: 992px) {

    .category-table {

        min-width: 900px;

    }

}


@media (max-width: 768px) {

    .category-header {

        align-items: flex-start !important;

        flex-direction: column;

        gap: 15px;

    }


    .category-title {

        font-size: 20px;

    }


    .category-add-btn {

        width: 100%;

    }


    .category-stat-body {

        padding: 16px 18px;

    }


    .category-stat-number {

        font-size: 22px;

    }

}


/* =========================================================
   REDUCE MOTION
========================================================= */
[10/14/2026 2:12 PM] Soung Visal: @media (prefers-reduced-motion: reduce) {

    .category-page,
    .category-alert-success,
    .category-empty-icon {

        animation: none;

    }


    .category-stat-card,
    .category-stat-icon,
    .category-table-card,
    .category-table tbody td,
    .category-action-btn,
    .category-add-btn,
    .category-empty-btn {

        transition: none;

    }

}

</style>

@endpush


{{-- =========================================================
    AUTO HIDE SUCCESS MESSAGE
========================================================= --}}

@push('scripts')

<script>

document.addEventListener('DOMContentLoaded', function () {

    setTimeout(function () {

        const alert =
            document.getElementById('success-alert');


        if (alert && typeof bootstrap !== 'undefined') {

            const bsAlert =
                bootstrap.Alert.getOrCreateInstance(alert);

            bsAlert.close();

        }

    }, 3000);

});

</script>

@endpush