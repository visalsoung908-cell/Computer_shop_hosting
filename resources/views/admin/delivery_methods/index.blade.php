@extends('layouts.admin')

@section('title', 'Delivery Methods')

@section('content')
    <div class="container-fluid py-4 delivery-methods-page">

        {{-- HEADER --}}
        <div class="delivery-methods-header d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="delivery-methods-title mb-1">
                    <i class="bi bi-truck"></i>
                    Delivery Methods
                </h3>
                <p class="delivery-methods-muted mb-0">Manage the delivery options available to customers</p>
            </div>

            <a href="{{ route('admin.delivery-methods.create') }}" class="delivery-add-btn">
                <i class="bi bi-plus-lg"></i>
                <span>Add Delivery Method</span>
            </a>
        </div>

        {{-- SUCCESS MESSAGE --}}
        @if (session('success'))
            <div class="alert delivery-alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill"></i>
                <span>{{ session('success') }}</span>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- ERROR MESSAGE --}}
        @if (session('error'))
            <div class="alert delivery-alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <span>{{ session('error') }}</span>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- VALIDATION ERRORS --}}
        @if ($errors->any())
            <div class="alert delivery-alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <div>
                    <strong>Please check the following:</strong>
                    <ul class="mb-0 mt-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- STATISTICS --}}
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="delivery-stat-card">
                    <div class="delivery-stat-body">
                        <div>
                            <p class="delivery-stat-label mb-1">Total Methods</p>
                            <h3 class="delivery-stat-number mb-0">{{ $deliveryMethods->total() }}</h3>
                        </div>
                        <div class="delivery-stat-icon delivery-icon-primary">
                            <i class="bi bi-truck"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="delivery-stat-card">
                    <div class="delivery-stat-body">
                        <div>
                            <p class="delivery-stat-label mb-1">Showing On This Page</p>
                            <h3 class="delivery-stat-number delivery-stat-success mb-0">{{ $deliveryMethods->count() }}</h3>
                        </div>
                        <div class="delivery-stat-icon delivery-icon-success">
                            <i class="bi bi-list-check"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="delivery-stat-card">
                    <div class="delivery-stat-body">
                        <div>
                            <p class="delivery-stat-label mb-1">Total Pages</p>
                            <h3 class="delivery-stat-number delivery-stat-warning mb-0">{{ $deliveryMethods->lastPage() }}</h3>
                        </div>
                        <div class="delivery-stat-icon delivery-icon-warning">
                            <i class="bi bi-files"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- DELIVERY METHODS TABLE --}}
        <div class="delivery-table-card">
            <div class="delivery-table-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="delivery-table-title mb-0">
                        <i class="bi bi-list-ul"></i>
                        Delivery Method List
                    </h5>
                    <span class="delivery-table-count">
                        {{ $deliveryMethods->total() }} Methods
                    </span>
                </div>
            </div>

            <div class="delivery-table-body">
                <div class="table-responsive">
                    <table class="delivery-table">
                        <thead>
                            <tr>
                                <th class="px-3">#</th>
                                <th>Method</th>
                                <th>Description</th>
                                <th>Status</th>
                                <th>Created Date</th>
                                <th class="text-end px-4">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($deliveryMethods as $deliveryMethod)
                                @php
                                    $methodStatus = $deliveryMethod->status ?? 'inactive';
                                    $methodStatusClass = $methodStatus === 'active'
                                        ? 'delivery-status-active'
                                        : 'delivery-status-inactive';
                                    $methodIcon = match (strtolower($deliveryMethod->name ?? '')) {
                                        'standard delivery' => 'bi-truck',
                                        'express delivery' => 'bi-lightning-charge',
                                        'store pickup' => 'bi-shop',
                                        'third-party courier' => 'bi-box-seam',
                                        default => 'bi-truck',
                                    };
                                @endphp

                                <tr>
                                    <td class="px-3">
                                        <span class="delivery-number">
                                            {{ $loop->iteration + ($deliveryMethods->currentPage() - 1) * $deliveryMethods->perPage() }}
                                        </span>
                                    </td>

                                    <td>
                                        <div class="delivery-method-cell">
                                            <div class="delivery-method-icon">
                                                <i class="bi {{ $methodIcon }}"></i>
                                            </div>
                                            <div>
                                                <div class="delivery-method-name">{{ $deliveryMethod->name }}</div>
                                                <small class="delivery-method-id">ID: {{ $deliveryMethod->id }}</small>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <span class="delivery-description">
                                            {{ $deliveryMethod->description ?: 'No description provided' }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="delivery-status-badge {{ $methodStatusClass }}">
                                            <span class="delivery-status-dot"></span>
                                            <i class="bi {{ $methodStatus === 'active' ? 'bi-check-circle-fill' : 'bi-pause-circle-fill' }}"></i>
                                            {{ ucfirst($methodStatus) }}
                                        </span>
                                    </td>

                                    <td>
                                        <div class="delivery-date">
                                            <i class="bi bi-calendar3"></i>
                                            {{ $deliveryMethod->created_at?->format('d M Y') ?? '-' }}
                                        </div>
                                        <small class="delivery-time">
                                            {{ $deliveryMethod->created_at?->format('H:i') ?? '' }}
                                        </small>
                                    </td>

                                    <td class="text-end px-4">
                                        <div class="delivery-actions">
                                            

                                            <a href="{{ route('admin.delivery-methods.edit', $deliveryMethod) }}"
                                               class="delivery-action-btn delivery-action-edit"
                                               title="Edit Delivery Method"
                                               aria-label="Edit Delivery Method">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>

                                            @if ($methodStatus === 'active')
                                                <form action="{{ route('admin.delivery-methods.destroy', $deliveryMethod) }}"
                                                      method="POST"
                                                      class="delivery-delete-form"
                                                      onsubmit="return confirm('Are you sure you want to deactivate this delivery method?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="delivery-action-btn delivery-action-disable"
                                                            title="Deactivate Delivery Method"
                                                            aria-label="Deactivate Delivery Method">
                                                        <i class="bi bi-slash-circle"></i>
                                                    </button>
                                                </form>
                                            @else
                                                <span class="delivery-action-btn delivery-action-disabled"
                                                      title="This method is inactive"
                                                      aria-label="This method is inactive">
                                                    <i class="bi bi-pause-circle"></i>
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">
                                        <div class="delivery-empty">
                                            <div class="delivery-empty-icon">
                                                <i class="bi bi-truck"></i>
                                            </div>
                                            <h6 class="delivery-empty-title">No Delivery Methods Found</h6>
                                            <p class="delivery-empty-text">Create a delivery method to make it available for your checkout.</p>
                                            <a href="{{ route('admin.delivery-methods.create') }}" class="delivery-empty-btn">
                                                <i class="bi bi-plus-lg"></i>
                                                Add First Method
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
            @if ($deliveryMethods->hasPages())
                <div class="delivery-table-footer">
                    <div class="delivery-pagination-info">
                        Showing
                        <strong>{{ $deliveryMethods->firstItem() }}</strong>
                        –
                        <strong>{{ $deliveryMethods->lastItem() }}</strong>
                        of
                        <strong>{{ $deliveryMethods->total() }}</strong>
                        methods
                    </div>

                    <div class="delivery-pagination">
                        {{ $deliveryMethods->onEachSide(1)->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection

@push('styles')
    <style>
        /* PAGE */
        .delivery-methods-page {
            color: var(--text-main);
            animation: deliveryPageFade .4s ease both;
        }

        @keyframes deliveryPageFade {
            from { opacity: 0; transform: translateY(8px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* HEADER */
        .delivery-methods-header { gap: 20px; }

        .delivery-methods-title {
            color: var(--text-main);
            font-size: 22px;
            font-weight: 700;
            letter-spacing: -.2px;
        }

        .delivery-methods-title i {
            color: var(--primary);
            margin-right: 6px;
            transition: transform .25s ease;
        }

        .delivery-methods-title:hover i { transform: scale(1.1) rotate(-5deg); }

        .delivery-methods-muted {
            color: var(--text-muted);
            font-size: 13px;
        }

        .delivery-add-btn,
        .delivery-empty-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 15px;
            border: 1px solid var(--primary);
            border-radius: 9px;
            background: var(--primary);
            color: #fff;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            box-shadow: 0 4px 12px rgba(124, 58, 237, .18);
            transition: all .25s ease;
            white-space: nowrap;
        }

        .delivery-add-btn:hover,
        .delivery-empty-btn:hover {
            color: #fff;
            filter: brightness(1.07);
            transform: translateY(-2px);
            box-shadow: 0 7px 16px rgba(124, 58, 237, .24);
        }

        /* ALERTS */
        .delivery-alert-success,
        .delivery-alert-danger {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            border-radius: 10px;
            font-size: 13px;
            animation: deliveryAlert .35s ease both;
        }

        .delivery-alert-success {
            background: #ecfdf5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        .delivery-alert-danger {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        @keyframes deliveryAlert {
            from { opacity: 0; transform: translateY(-7px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* STATISTICS */
        .delivery-stat-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 4px 16px rgba(15, 23, 42, .04);
            transition: all .3s ease;
        }

        .delivery-stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 24px rgba(15, 23, 42, .08);
        }

        .delivery-stat-body {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 20px 22px;
        }

        .delivery-stat-label {
            color: var(--text-muted);
            font-size: 13px;
            font-weight: 500;
        }

        .delivery-stat-number {
            color: var(--text-main);
            font-size: 26px;
            font-weight: 700;
        }

        .delivery-stat-success { color: #059669; }
        .delivery-stat-warning { color: #d97706; }

        .delivery-stat-icon {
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

        .delivery-stat-card:hover .delivery-stat-icon { transform: scale(1.08) rotate(3deg); }

        .delivery-icon-primary { background: rgba(124, 58, 237, .12); color: #7c3aed; }
        .delivery-icon-success { background: rgba(34, 197, 94, .12); color: #16a34a; }
        .delivery-icon-warning { background: rgba(245, 158, 11, .12); color: #d97706; }

        /* TABLE CARD */
        .delivery-table-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 4px 16px rgba(15, 23, 42, .04);
            transition: box-shadow .3s ease;
        }

        .delivery-table-card:hover { box-shadow: 0 8px 25px rgba(15, 23, 42, .07); }

        .delivery-table-header {
            padding: 16px 22px;
            border-bottom: 1px solid var(--border-color);
        }

        .delivery-table-header > div { gap: 12px; }

        .delivery-table-title {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--text-main);
            font-size: 16px;
            font-weight: 700;
        }

        .delivery-table-title i { color: var(--primary); }

        .delivery-table-count {
            display: inline-flex;
            align-items: center;
            padding: 4px 10px;
            border-radius: 6px;
            background: var(--primary-soft);
            color: var(--primary);
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .delivery-table-body { padding: 0; }

        .delivery-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            color: var(--text-main);
        }

        .delivery-table thead { background: #f8fafc; }

        .delivery-table thead th {
            padding: 12px;
            color: #64748b;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .4px;
            white-space: nowrap;
            border-bottom: 1px solid var(--border-color);
        }

        .delivery-table tbody td {
            padding: 13px 12px;
            border-bottom: 1px solid var(--border-color);
            vertical-align: middle;
            font-size: 13px;
            background: var(--bg-card);
            transition: background-color .2s ease;
        }

        .delivery-table tbody tr:hover td { background: var(--primary-soft); }
        .delivery-table tbody tr:last-child td { border-bottom: 0; }

        .delivery-number {
            color: var(--text-muted);
            font-size: 12px;
            font-weight: 600;
        }

        /* METHOD */
        .delivery-method-cell {
            display: flex;
            align-items: center;
            gap: 11px;
            min-width: 190px;
        }

        .delivery-method-icon {
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            border-radius: 12px;
            background: rgba(124, 58, 237, .12);
            color: #7c3aed;
            font-size: 18px;
        }

        .delivery-method-name {
            color: var(--text-main);
            font-size: 13px;
            font-weight: 700;
        }

        .delivery-method-id {
            display: block;
            margin-top: 3px;
            color: var(--text-muted);
            font-size: 11px;
        }

        .delivery-description {
            display: inline-block;
            max-width: 340px;
            color: var(--text-muted);
            font-size: 12px;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        /* STATUS */
        .delivery-status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 9px;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .delivery-status-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        .delivery-status-active { background: #d1fae5; color: #047857; }
        .delivery-status-inactive { background: #e2e8f0; color: #475569; }

        /* DATE */
        .delivery-date {
            display: flex;
            align-items: center;
            gap: 5px;
            color: var(--text-main);
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        .delivery-date i { color: var(--text-muted); font-size: 11px; }

        .delivery-time {
            display: block;
            margin-top: 3px;
            color: var(--text-muted);
            font-size: 11px;
        }

        /* ACTIONS */
        .delivery-actions {
            display: inline-flex;
            align-items: center;
            justify-content: flex-end;
            gap: 6px;
        }

        .delivery-delete-form { display: inline-flex; margin: 0; }

        .delivery-action-btn {
            width: 34px;
            height: 34px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            padding: 0;
            border-radius: 8px;
            background: transparent;
            text-decoration: none;
            border: 1px solid;
            font-size: 13px;
            cursor: pointer;
            transition: all .2s ease;
        }

        .delivery-action-btn:hover { transform: translateY(-2px); }

        .delivery-action-view { color: #0891b2; border-color: #a5f3fc; }
        .delivery-action-view:hover {
            background: #cffafe;
            color: #0e7490;
            box-shadow: 0 4px 8px rgba(6, 182, 212, .15);
        }

        .delivery-action-edit { color: #7c3aed; border-color: #ddd6fe; }
        .delivery-action-edit:hover {
            background: #ede9fe;
            color: #6d28d9;
            box-shadow: 0 4px 8px rgba(124, 58, 237, .15);
        }

        .delivery-action-disable { color: #dc2626; border-color: #fecaca; }
        .delivery-action-disable:hover {
            background: #fee2e2;
            color: #b91c1c;
            box-shadow: 0 4px 8px rgba(239, 68, 68, .12);
        }

        .delivery-action-disabled {
            color: var(--text-muted);
            border-color: var(--border-color);
            opacity: .55;
            cursor: not-allowed;
        }

        /* EMPTY STATE */
        .delivery-empty { padding: 50px 20px; text-align: center; }

        .delivery-empty-icon {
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
            animation: deliveryEmptyFloat 2.5s ease-in-out infinite;
        }

        @keyframes deliveryEmptyFloat {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-5px); }
        }

        .delivery-empty-title {
            color: var(--text-main);
            font-size: 15px;
            font-weight: 600;
            margin: 0 0 6px;
        }

        .delivery-empty-text {
            color: var(--text-muted);
            font-size: 13px;
            margin: 0 0 16px;
        }

        /* PAGINATION */
        .delivery-table-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 16px 22px;
            border-top: 1px solid var(--border-color);
            background: var(--bg-card);
        }

        .delivery-pagination-info {
            color: var(--text-muted);
            font-size: 12px;
            white-space: nowrap;
        }

        .delivery-pagination-info strong { color: var(--text-main); font-weight: 700; }

        .delivery-pagination { display: flex; align-items: center; justify-content: flex-end; }
        .delivery-pagination nav { margin: 0; }
        .delivery-pagination .pagination { margin: 0; gap: 5px; }
        .delivery-pagination .page-item { margin: 0; }

        .delivery-pagination .page-link {
            min-width: 34px;
            height: 34px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 8px;
            border-radius: 8px !important;
            border: 1px solid var(--border-color);
            background: var(--bg-card);
            color: var(--text-muted);
            font-size: 12px;
            font-weight: 600;
            box-shadow: none;
            transition: all .2s ease;
        }

        .delivery-pagination .page-link:hover {
            background: var(--primary-soft);
            color: var(--primary);
            border-color: var(--primary);
            transform: translateY(-1px);
        }

        .delivery-pagination .page-item.active .page-link {
            background: var(--primary);
            border-color: var(--primary);
            color: #fff;
            box-shadow: 0 4px 10px rgba(124, 58, 237, .20);
        }

        .delivery-pagination .page-item.disabled .page-link {
            background: var(--bg-card);
            border-color: var(--border-color);
            color: var(--text-muted);
            opacity: .45;
            cursor: not-allowed;
            transform: none;
        }

        .delivery-pagination .page-item:first-child .page-link,
        .delivery-pagination .page-item:last-child .page-link { padding: 0 12px; }

        /* DARK MODE - follows layouts.admin [data-theme="dark"] */
        [data-theme="dark"] .delivery-stat-card,
        [data-theme="dark"] .delivery-table-card {
            background: #1e293b;
            border-color: #334155;
        }

        [data-theme="dark"] .delivery-table-header,
        [data-theme="dark"] .delivery-table-footer { border-color: #334155; }

        [data-theme="dark"] .delivery-table-footer { background: #1e293b; }
        [data-theme="dark"] .delivery-table thead { background: #0b1120; }

        [data-theme="dark"] .delivery-table thead th {
            color: #94a3b8;
            border-color: #334155;
        }

        [data-theme="dark"] .delivery-table tbody td {
            background: #1e293b;
            color: #f1f5f9;
            border-color: #334155;
        }

        [data-theme="dark"] .delivery-table tbody tr:hover td { background: rgba(124, 58, 237, .15); }

        [data-theme="dark"] .delivery-method-name,
        [data-theme="dark"] .delivery-date { color: #f1f5f9; }

        [data-theme="dark"] .delivery-method-icon {
            background: rgba(167, 139, 250, .15);
            color: #c4b5fd;
        }

        [data-theme="dark"] .delivery-description,
        [data-theme="dark"] .delivery-method-id,
        [data-theme="dark"] .delivery-time { color: #94a3b8; }

        [data-theme="dark"] .delivery-status-active {
            background: rgba(16, 185, 129, .15);
            color: #6ee7b7;
        }

        [data-theme="dark"] .delivery-status-inactive {
            background: #334155;
            color: #cbd5e1;
        }

        [data-theme="dark"] .delivery-action-view { color: #67e8f9; border-color: #164e63; }
        [data-theme="dark"] .delivery-action-view:hover {
            background: rgba(6, 182, 212, .15);
            color: #a5f3fc;
        }

        [data-theme="dark"] .delivery-action-edit { color: #c4b5fd; border-color: #4c1d95; }
        [data-theme="dark"] .delivery-action-edit:hover {
            background: rgba(124, 58, 237, .15);
            color: #ddd6fe;
        }

        [data-theme="dark"] .delivery-action-disable { color: #fca5a5; border-color: #7f1d1d; }
        [data-theme="dark"] .delivery-action-disable:hover {
            background: rgba(239, 68, 68, .15);
            color: #fecaca;
        }

        [data-theme="dark"] .delivery-empty-icon { background: #0f172a; color: #64748b; }

        [data-theme="dark"] .delivery-alert-success {
            background: rgba(16, 185, 129, .12);
            color: #6ee7b7;
            border-color: rgba(16, 185, 129, .3);
        }

        [data-theme="dark"] .delivery-alert-danger {
            background: rgba(239, 68, 68, .12);
            color: #fca5a5;
            border-color: rgba(239, 68, 68, .3);
        }

        [data-theme="dark"] .delivery-pagination .page-link {
            background: #0f172a;
            border-color: #334155;
            color: #f1f5f9;
        }

        [data-theme="dark"] .delivery-pagination .page-link:hover {
            background: #1e293b;
            color: #fff;
            border-color: #8b5cf6;
        }

        [data-theme="dark"] .delivery-pagination .page-item.active .page-link {
            background: var(--primary);
            border-color: var(--primary);
            color: #fff;
        }

        [data-theme="dark"] .delivery-pagination .page-item.disabled .page-link {
            background: #0b1120;
            border-color: #334155;
            color: #64748b;
        }

        /* RESPONSIVE */
        @media (max-width: 992px) {
            .delivery-table { min-width: 950px; }
        }

        @media (max-width: 768px) {
            .delivery-methods-header {
                align-items: flex-start !important;
                flex-direction: column;
            }

            .delivery-methods-title { font-size: 20px; }
            .delivery-stat-body { padding: 16px 18px; }
            .delivery-stat-number { font-size: 22px; }

            .delivery-table-footer {
                flex-direction: column;
                align-items: center;
                justify-content: center;
                padding: 16px 18px;
                gap: 14px;
            }

            .delivery-pagination-info { text-align: center; }
            .delivery-pagination {
                width: 100%;
                justify-content: center;
                overflow-x: auto;
                padding-bottom: 2px;
            }

            .delivery-pagination .pagination { flex-wrap: nowrap; }
        }

        @media (max-width: 480px) {
            .delivery-add-btn { width: 100%; }
            .delivery-pagination .page-link { min-width: 32px; height: 32px; font-size: 11px; }

            .delivery-pagination .page-item:first-child .page-link,
            .delivery-pagination .page-item:last-child .page-link {
                padding: 0 8px;
                font-size: 11px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .delivery-methods-page,
            .delivery-alert-success,
            .delivery-alert-danger,
            .delivery-empty-icon { animation: none; }

            .delivery-stat-card,
            .delivery-stat-icon,
            .delivery-table-card,
            .delivery-table tbody td,
            .delivery-action-btn,
            .delivery-pagination .page-link,
            .delivery-add-btn { transition: none; }
        }
    </style>
@endpush
