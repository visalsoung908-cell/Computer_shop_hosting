
@extends('layouts.admin')

@section('title', 'Brands')

@section('content')

<div class="container-fluid py-4 brand-page">

    {{-- PAGE HEADER --}}
    <div class="brand-header d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h3 class="brand-title fw-bold mb-1">
                <i class="bi bi-grid-3x3-gap-fill"></i>
                Brands
            </h3>
            <p class="brand-muted mb-0">Manage your product brands</p>
        </div>

        <a href="{{ route('admin.brands.create') }}" class="brand-add-btn">
            <i class="bi bi-plus-lg"></i>
            Add Brand
        </a>
    </div>

    {{-- STATISTICS --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="brand-stat-card">
                <div class="brand-stat-body">
                    <div>
                        <p class="brand-stat-label mb-1">Total Brands</p>
                        <h3 class="brand-stat-number mb-0">{{ $count }}</h3>
                    </div>
                    <div class="brand-stat-icon brand-icon-primary">
                        <i class="bi bi-grid-3x3-gap-fill"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="brand-stat-card">
                <div class="brand-stat-body">
                    <div>
                        <p class="brand-stat-label mb-1">Active Brands</p>
                        <h3 class="brand-stat-number brand-stat-success mb-0">
                            {{ $activeBrand }}
                        </h3>
                    </div>
                    <div class="brand-stat-icon brand-icon-success">
                        <i class="bi bi-check-circle-fill"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="brand-stat-card">
                <div class="brand-stat-body">
                    <div>
                        <p class="brand-stat-label mb-1">Deactive Brands</p>
                        <h3 class="brand-stat-number brand-stat-danger mb-0">
                            {{ $deactiveBrand }}
                        </h3>
                    </div>
                    <div class="brand-stat-icon brand-icon-danger">
                        <i class="bi bi-x-circle-fill"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- SUCCESS MESSAGE --}}
    @if(session('success'))
        <div id="success-alert"
             class="alert brand-alert-success alert-dismissible fade show"
             role="alert">

            <i class="bi bi-check-circle-fill"></i>
            <span>{{ session('success') }}</span>

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Close"></button>
        </div>
    @endif

    {{-- BRAND TABLE CARD --}}
    <div class="brand-table-card">

        {{-- TABLE HEADER --}}
        <div class="brand-table-header">
            <div class="brand-table-heading">
                <h5 class="brand-table-title mb-0">
                    <i class="bi bi-list-ul"></i>
                    Brand List
                </h5>

                <span class="brand-table-count">
                    {{ method_exists($brand, 'total') ? $brand->total() : $brand->count() }}
                    Brands
                </span>
            </div>
        </div>

        {{-- TABLE BODY --}}
        <div class="brand-table-body">
            <div class="table-responsive">

                <table class="brand-table">

                    <thead>
                        <tr>
                            <th class="column-id">#</th>
                            <th class="column-image">Image</th>
                            <th class="column-name">Name</th>
                            <th class="column-country">Country</th>
                            <th class="column-status">Status</th>
                            <th class="column-action">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($brand as $item)
                            <tr>

                                {{-- ID --}}
                                <td>
                                    <span class="brand-id">
                                        {{ str_pad(
                                            method_exists($brand, 'firstItem')
                                                ? ($brand->firstItem() + $loop->index)
                                                : ($loop->iteration),
                                            2,
                                            '0',
                                            STR_PAD_LEFT
                                        ) }}
                                    </span>
                                </td>

                                {{-- IMAGE --}}
                                <td>
                                    @if($item->logo)
                                        <img
                                            src="{{ asset('storage/' . $item->logo) }}"
                                            class="brand-image"
                                            alt="{{ $item->name }}"
                                            loading="lazy"
                                        >
                                    @else
                                        <div class="brand-image-empty">
                                            <i class="bi bi-image"></i>
                                        </div>
                                    @endif
                                </td>

                                {{-- NAME --}}
                                <td>
                                    <span class="brand-name">
                                        {{ $item->name }}
                                    </span>
                                </td>

                                {{-- COUNTRY --}}
                                <td>
                                    <span class="brand-country">
                                        {{ \Illuminate\Support\Str::limit($item->country ?? '-', 50) }}
                                    </span>
                                </td>

                                {{-- STATUS --}}
                                <td>
                                    @if($item->status === 'active')
                                        <span class="brand-status brand-status-active">
                                            <span class="brand-status-dot"></span>
                                            Active
                                        </span>
                                    @else
                                        <span class="brand-status brand-status-deactive">
                                            <span class="brand-status-dot"></span>
                                            Deactive
                                        </span>
                                    @endif
                                </td>

                                {{-- ACTION --}}
                                <td>
                                    <div class="brand-actions">

                                        <a
                                            href="{{ route('admin.brands.edit', $item->id) }}"
                                            class="brand-action-btn brand-action-edit"
                                            title="Edit"
                                            aria-label="Edit {{ $item->name }}"
                                        >
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        <form
                                            action="{{ route('admin.brands.destroy', $item->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Delete this Brand?');"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="brand-action-btn brand-action-delete"
                                                title="Delete"
                                                aria-label="Delete {{ $item->name }}"
                                            >
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>

                                    </div>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
                                    <div class="brand-empty">
                                        <div class="brand-empty-icon">
                                            <i class="bi bi-inbox"></i>
                                        </div>

                                        <h6 class="brand-empty-title">
                                            No Brand Found
                                        </h6>

                                        <p class="brand-empty-text">
                                            Start by adding your first brand.
                                        </p>

                                        <a
                                            href="{{ route('admin.brands.create') }}"
                                            class="brand-empty-btn"
                                        >
                                            <i class="bi bi-plus-lg"></i>
                                            Add Brand
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>

            </div>
        </div>

        {{-- PAGINATION --}}
        @if(method_exists($brand, 'links') && $brand->hasPages())
            <div class="brand-pagination">
                <div class="brand-pagination-info">
                    Showing
                    <strong>{{ $brand->firstItem() ?? 0 }}</strong>
                    to
                    <strong>{{ $brand->lastItem() ?? 0 }}</strong>
                    of
                    <strong>{{ $brand->total() }}</strong>
                    brands
                </div>

                <div class="brand-pagination-links">
                    {{ $brand->onEachSide(1)->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @endif

    </div>

</div>

@endsection

{{-- =====================================================
     PAGE CSS
===================================================== --}}
@push('styles')
<style>
/* PAGE */
.brand-page {
    width: 100%;
    max-width: 100%;
    min-width: 0;
    color: var(--text-main);
    animation: brandPageFade .4s ease both;
}

@keyframes brandPageFade {
    from { opacity: 0; transform: translateY(8px); }
    to { opacity: 1; transform: translateY(0); }
}

/* HEADER */
.brand-title {
    color: var(--text-main);
    font-size: 22px;
    font-weight: 700;
    letter-spacing: -.2px;
}

.brand-title i {
    color: var(--primary);
    margin-right: 6px;
    transition: transform .25s ease;
}

.brand-title:hover i {
    transform: scale(1.1) rotate(-5deg);
}

.brand-muted {
    color: var(--text-muted);
    font-size: 13px;
}

.brand-add-btn,
.brand-empty-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 10px 16px;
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

.brand-add-btn:hover,
.brand-empty-btn:hover {
    background: #4338ca;
    color: #fff;
    transform: translateY(-2px);
    box-shadow: 0 8px 18px rgba(79, 70, 229, .25);
}

/* STATISTICS */
.brand-stat-card {
    height: 100%;
    background: var(--bg-card);
    border: 1px solid var(--border-color);
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 4px 16px rgba(15, 23, 42, .04);
    transition: transform .3s ease, box-shadow .3s ease;
}

.brand-stat-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 24px rgba(15, 23, 42, .08);
}

.brand-stat-body {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 20px 22px;
}

.brand-stat-label {
    color: var(--text-muted);
    font-size: 13px;
    font-weight: 500;
}

.brand-stat-number {
    color: var(--text-main);
    font-size: 26px;
    font-weight: 700;
}

.brand-stat-success { color: #059669; }
.brand-stat-danger { color: #dc2626; }

.brand-stat-icon {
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

.brand-stat-card:hover .brand-stat-icon {
    transform: scale(1.08) rotate(3deg);
}

.brand-icon-primary {
    background: rgba(79, 70, 229, .12);
    color: #4f46e5;
}

.brand-icon-success {
    background: rgba(34, 197, 94, .12);
    color: #16a34a;
}

.brand-icon-danger {
    background: rgba(239, 68, 68, .12);
    color: #dc2626;
}

/* ALERT */
.brand-alert-success {
    display: flex;
    align-items: center;
    gap: 9px;
    background: #ecfdf5;
    color: #065f46;
    border: 1px solid #a7f3d0;
    border-radius: 10px;
    font-size: 13px;
    animation: brandAlert .35s ease both;
}

@keyframes brandAlert {
    from { opacity: 0; transform: translateY(-7px); }
    to { opacity: 1; transform: translateY(0); }
}

/* TABLE CARD — FULL WIDTH FIX */
.brand-table-card {
    display: block;
    width: 100%;
    max-width: 100%;
    min-width: 0;
    background: var(--bg-card);
    border: 1px solid var(--border-color);
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 4px 16px rgba(15, 23, 42, .04);
}

.brand-table-header {
    display: block;
    width: 100%;
    padding: 16px 22px;
    border-bottom: 1px solid var(--border-color);
}

.brand-table-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    width: 100%;
}

.brand-table-title {
    display: flex;
    align-items: center;
    gap: 8px;
    color: var(--text-main);
    font-size: 16px;
    font-weight: 700;
}

.brand-table-title i {
    color: var(--primary);
}

.brand-table-count {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 5px 10px;
    border-radius: 7px;
    background: var(--primary-soft);
    color: var(--primary);
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
}

.brand-table-body {
    display: block;
    width: 100%;
    max-width: 100%;
    min-width: 0;
}

.brand-table-body .table-responsive {
    display: block;
    width: 100%;
    max-width: 100%;
    margin: 0;
    overflow-x: auto;
}

/* TABLE FULL WIDTH */
.brand-table {
    display: table;
    width: 100% !important;
    min-width: 100%;
    table-layout: fixed;
    border-collapse: separate;
    border-spacing: 0;
    margin: 0;
    color: var(--text-main);
}

/* COLUMN WIDTHS */
.brand-table .column-id { width: 7%; }
.brand-table .column-image { width: 12%; }
.brand-table .column-name { width: 18%; }
.brand-table .column-country { width: 18%; }
.brand-table .column-status { width: 20%; }
.brand-table .column-action { width: 25%; }

/* TABLE HEADER */
.brand-table thead th {
    padding: 14px 12px;
    background: #f8fafc;
    color: #64748b;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .4px;
    white-space: nowrap;
    border-bottom: 1px solid var(--border-color);
}

/* TABLE ROWS */
.brand-table tbody td {
    padding: 14px 12px;
    vertical-align: middle;
    font-size: 13px;
    overflow-wrap: anywhere;
    background: var(--bg-card);
    color: var(--text-main);
    border-bottom: 1px solid var(--border-color);
    transition: background-color .2s ease;
}

.brand-table tbody tr:hover td {
    background: var(--primary-soft);
}

.brand-table tbody tr:last-child td {
    border-bottom: 0;
}

/* TABLE TEXT */
.brand-id {
    color: var(--text-muted);
    font-size: 12px;
    font-weight: 600;
}

.brand-name {
    color: var(--text-main);
    font-weight: 600;
}

.brand-country {
    color: var(--text-muted);
    font-size: 12px;
}

/* IMAGE */
.brand-image,
.brand-image-empty {
    width: 70px;
    height: 70px;
    border-radius: 10px;
}

.brand-image {
    display: block;
    max-width: 100%;
    object-fit: contain;
    border: 1px solid var(--border-color);
    background: #fff;
    transition: transform .25s ease, box-shadow .25s ease;
}

.brand-image:hover {
    transform: scale(1.05);
    box-shadow: 0 5px 12px rgba(15, 23, 42, .15);
}

.brand-image-empty {
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f1f5f9;
    color: #94a3b8;
    font-size: 22px;
}

/* STATUS */
.brand-status {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    border-radius: 7px;
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
}

.brand-status-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: currentColor;
}

.brand-status-active {
    background: #d1fae5;
    color: #047857;
}

.brand-status-deactive {
    background: #fee2e2;
    color: #b91c1c;
}

/* ACTIONS */
.brand-table th:last-child,
.brand-table td:last-child {
    text-align: right;
    padding-right: 22px;
}

.brand-actions {
    display: inline-flex;
    align-items: center;
    justify-content: flex-end;
    gap: 7px;
    white-space: nowrap;
}

.brand-actions form {
    margin: 0;
    padding: 0;
}

.brand-action-btn {
    width: 40px;
    height: 40px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    background: transparent;
    text-decoration: none;
    border: 1px solid;
    font-size: 15px;
    cursor: pointer;
    transition: all .2s ease;
}

.brand-action-btn:hover {
    transform: translateY(-2px);
}

.brand-action-edit {
    color: #4f46e5;
    border-color: #c7d2fe;
}

.brand-action-edit:hover {
    background: #e0e7ff;
    color: #4338ca;
    box-shadow: 0 4px 8px rgba(79, 70, 229, .15);
}

.brand-action-delete {
    color: #dc2626;
    border-color: #fecaca;
}

.brand-action-delete:hover {
    background: #fee2e2;
    color: #b91c1c;
    box-shadow: 0 4px 8px rgba(220, 38, 38, .15);
}

/* EMPTY STATE */
.brand-empty {
    padding: 50px 20px;
    text-align: center;
}

.brand-empty-icon {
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
    animation: brandEmptyFloat 2.5s ease-in-out infinite;
}

@keyframes brandEmptyFloat {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-5px); }
}

.brand-empty-title {
    color: var(--text-main);
    font-size: 15px;
    font-weight: 600;
    margin: 0 0 6px;
}

.brand-empty-text {
    color: var(--text-muted);
    font-size: 13px;
    margin: 0 0 16px;
}

/* PAGINATION */
.brand-pagination {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
    padding: 16px 22px;
    border-top: 1px solid var(--border-color);
}

.brand-pagination-info {
    color: var(--text-muted);
    font-size: 13px;
}

.brand-pagination-info strong {
    color: var(--text-main);
}

.brand-pagination-links nav p {
    margin-bottom: 0;
}

.brand-pagination-links .pagination {
    margin: 0;
    gap: 4px;
}

.brand-pagination-links .page-link {
    border-radius: 7px;
    color: var(--primary);
    border-color: var(--border-color);
    font-size: 13px;
}

.brand-pagination-links .page-item.active .page-link {
    background: var(--primary);
    border-color: var(--primary);
    color: #fff;
}

/* DARK MODE */
[data-theme="dark"] .brand-stat-card,
[data-theme="dark"] .brand-table-card {
    background: #1e293b;
    border-color: #334155;
}

[data-theme="dark"] .brand-table-header,
[data-theme="dark"] .brand-pagination {
    border-color: #334155;
}

[data-theme="dark"] .brand-table thead th {
    background: #0b1120;
    color: #94a3b8;
    border-color: #334155;
}

[data-theme="dark"] .brand-table tbody td {
    background: #1e293b;
    color: #f1f5f9;
    border-color: #334155;
}

[data-theme="dark"] .brand-table tbody tr:hover td {
    background: rgba(99, 102, 241, .12);
}

[data-theme="dark"] .brand-name,
[data-theme="dark"] .brand-pagination-info strong {
    color: #f1f5f9;
}

[data-theme="dark"] .brand-image {
    background: #fff;
    border-color: #334155;
}

[data-theme="dark"] .brand-image-empty,
[data-theme="dark"] .brand-empty-icon {
    background: #0f172a;
    color: #64748b;
}

[data-theme="dark"] .brand-status-active {
    background: rgba(16, 185, 129, .15);
    color: #6ee7b7;
}

[data-theme="dark"] .brand-status-deactive {
    background: rgba(239, 68, 68, .15);
    color: #fca5a5;
}

[data-theme="dark"] .brand-action-edit {
    color: #a5b4fc;
    border-color: #3730a3;
}

[data-theme="dark"] .brand-action-edit:hover {
    background: rgba(99, 102, 241, .15);
    color: #c7d2fe;
}

[data-theme="dark"] .brand-action-delete {
    color: #fca5a5;
    border-color: #7f1d1d;
}

[data-theme="dark"] .brand-action-delete:hover {
    background: rgba(239, 68, 68, .15);
    color: #fecaca;
}

[data-theme="dark"] .brand-alert-success {
    background: rgba(16, 185, 129, .12);
    color: #6ee7b7;
    border-color: rgba(16, 185, 129, .3);
}

/* RESPONSIVE */
@media (max-width: 768px) {
    .brand-header {
        align-items: flex-start !important;
        flex-direction: column;
        gap: 15px;
    }

    .brand-title {
        font-size: 20px;
    }

    .brand-add-btn {
        width: 100%;
    }

    .brand-stat-body {
        padding: 16px 18px;
    }

    .brand-stat-number {
        font-size: 22px;
    }

    .brand-table {
        min-width: 760px;
    }

    .brand-pagination {
        align-items: flex-start;
        flex-direction: column;
        padding: 16px;
    }
}

/* REDUCE MOTION */
@media (prefers-reduced-motion: reduce) {
    .brand-page,
    .brand-alert-success,
    .brand-empty-icon {
        animation: none;
    }

    .brand-stat-card,
    .brand-stat-icon,
    .brand-image,
    .brand-action-btn,
    .brand-add-btn,
    .brand-empty-btn {
        transition: none;
    }
}
</style>
@endpush

{{-- AUTO HIDE SUCCESS MESSAGE --}}
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    setTimeout(function () {
        const alertElement = document.getElementById('success-alert');

        if (alertElement && typeof bootstrap !== 'undefined') {
            bootstrap.Alert.getOrCreateInstance(alertElement).close();
        }
    }, 3000);
});
</script>
@endpush
