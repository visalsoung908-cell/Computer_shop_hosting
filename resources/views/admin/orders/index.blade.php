@extends('layouts.admin')

@section('title', 'Orders')

@section('content')
    <div class="container-fluid py-4 orders-page">

        {{-- HEADER --}}
        <div class="orders-header d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="orders-title mb-1">
                    <i class="bi bi-cart-check"></i>
                    Orders
                </h3>
                <p class="orders-muted mb-0">Manage all customer orders</p>
            </div>
        </div>

        {{-- SUCCESS MESSAGE --}}
        @if (session('success'))
            <div class="alert orders-alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill"></i>
                <span>{{ session('success') }}</span>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- ERROR MESSAGE --}}
        @if (session('error'))
            <div class="alert orders-alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <span>{{ session('error') }}</span>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- VALIDATION ERRORS --}}
        @if ($errors->any())
            <div class="alert orders-alert-danger alert-dismissible fade show" role="alert">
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
                <div class="orders-stat-card">
                    <div class="orders-stat-body">
                        <div>
                            <p class="orders-stat-label mb-1">Total Orders</p>
                            <h3 class="orders-stat-number mb-0">
                                {{ $orders->total() }}
                            </h3>
                        </div>

                        <div class="orders-stat-icon orders-icon-primary">
                            <i class="bi bi-cart-check"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="orders-stat-card">
                    <div class="orders-stat-body">
                        <div>
                            <p class="orders-stat-label mb-1">Showing On This Page</p>
                            <h3 class="orders-stat-number orders-stat-success mb-0">
                                {{ $orders->count() }}
                            </h3>
                        </div>

                        <div class="orders-stat-icon orders-icon-success">
                            <i class="bi bi-list-check"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="orders-stat-card">
                    <div class="orders-stat-body">
                        <div>
                            <p class="orders-stat-label mb-1">Total Pages</p>
                            <h3 class="orders-stat-number orders-stat-warning mb-0">
                                {{ $orders->lastPage() }}
                            </h3>
                        </div>

                        <div class="orders-stat-icon orders-icon-warning">
                            <i class="bi bi-files"></i>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- ORDERS TABLE --}}
        <div class="orders-table-card">

            <div class="orders-table-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="orders-table-title mb-0">
                        <i class="bi bi-receipt"></i>
                        Order List
                    </h5>

                    <span class="orders-table-count">
                        {{ $orders->total() }} Orders
                    </span>
                </div>
            </div>

            <div class="orders-table-body">
                <div class="table-responsive">
                    <table class="orders-table">

                        <thead>
                            <tr>
                                <th class="px-3">#</th>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Phone</th>
                                <th>Total</th>
                                <th>Payment</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th class="text-end px-4">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($orders as $order)
                                <tr>
                                    {{-- NUMBER --}}
                                    <td class="px-3">
                                        <span class="order-number">
                                            {{ $loop->iteration + ($orders->currentPage() - 1) * $orders->perPage() }}
                                        </span>
                                    </td>

                                    {{-- ORDER ID --}}
                                    <td>
                                        <span class="order-id">
                                            #ORD-{{ strtoupper(substr(md5($order->id), 0, 8)) }}
                                        </span>
                                    </td>

                                    {{-- CUSTOMER --}}
                                    <td>
                                        <div class="order-customer">
                                            <div class="order-customer-avatar">

                                                @if (!empty($order->customer?->image))
                                                    <img src="{{ asset('storage/' . $order->customer->image) }}"
                                                        alt="{{ $order->customer->name ?? 'Customer' }}"
                                                        class="customer-avatar-image">
                                                @else
                                                    {{ strtoupper(substr($order->customer->name ?? 'N', 0, 1)) }}
                                                @endif

                                            </div>

                                            <div>
                                                <div class="order-customer-name">
                                                    {{ $order->customer->name ?? 'N/A' }}
                                                </div>

                                                <small class="order-customer-id">
                                                    Customer ID: {{ $order->customer_id ?? '-' }}
                                                </small>
                                            </div>
                                        </div>
                                    </td>

                                    {{-- PHONE --}}
                                    <td>
                                        <span class="order-text">
                                            {{ $order->phone ?? '-' }}
                                        </span>
                                    </td>

                                    {{-- TOTAL --}}
                                    <td>
                                        <strong class="order-total">
                                            ${{ number_format((float) $order->total_amount, 2) }}
                                        </strong>
                                    </td>

                                    {{-- PAYMENT STATUS --}}
                                    <td>
                                        @php
                                            $paymentStatus = $order->payment_status ?? 'unknown';

                                            $paymentClasses = [
                                                'paid' => 'order-payment-paid',
                                                'unpaid' => 'order-payment-unpaid',
                                                'pending' => 'order-payment-unpaid',
                                                'failed' => 'order-payment-failed',
                                                'refunded' => 'order-payment-refunded',
                                            ];

                                            $paymentIcons = [
                                                'paid' => 'bi-check-circle-fill',
                                                'unpaid' => 'bi-clock-fill',
                                                'pending' => 'bi-hourglass-split',
                                                'failed' => 'bi-x-circle-fill',
                                                'refunded' => 'bi-arrow-counterclockwise',
                                            ];
                                        @endphp

                                        <span
                                            class="order-badge {{ $paymentClasses[$paymentStatus] ?? 'order-payment-unknown' }}">
                                            <i class="bi {{ $paymentIcons[$paymentStatus] ?? 'bi-question-circle' }}"></i>
                                            {{ ucfirst($paymentStatus) }}
                                        </span>
                                    </td>

                                    {{-- ORDER STATUS --}}
                                    <td>
                                        @php
                                            $status = $order->status ?? 'unknown';

                                            $statusClasses = [
                                                'pending' => 'order-status-pending',
                                                'confirmed' => 'order-status-confirmed',
                                                'processing' => 'order-status-processing',
                                                'shipping' => 'order-status-shipping',
                                                'delivered' => 'order-status-delivered',
                                                'cancelled' => 'order-status-cancelled',
                                            ];

                                            $statusIcons = [
                                                'pending' => 'bi-clock',
                                                'confirmed' => 'bi-check-circle',
                                                'processing' => 'bi-gear',
                                                'shipping' => 'bi-truck',
                                                'delivered' => 'bi-box-seam',
                                                'cancelled' => 'bi-x-circle',
                                            ];
                                        @endphp

                                        <span class="order-badge {{ $statusClasses[$status] ?? 'order-status-unknown' }}">
                                            <span class="order-status-dot"></span>
                                            <i class="bi {{ $statusIcons[$status] ?? 'bi-question-circle' }}"></i>
                                            {{ ucfirst($status) }}
                                        </span>
                                    </td>

                                    {{-- DATE --}}
                                    <td>
                                        <div class="order-date">
                                            <i class="bi bi-calendar3"></i>

                                            {{ $order->order_date ? \Illuminate\Support\Carbon::parse($order->order_date)->format('d M Y') : '-' }}
                                        </div>

                                        <small class="order-time">
                                            {{ $order->order_date ? \Illuminate\Support\Carbon::parse($order->order_date)->format('H:i') : '' }}
                                        </small>
                                    </td>

                                    {{-- ACTIONS --}}
                                    <td class="text-end px-4">
                                        <div class="order-actions">

                                            <a href="{{ route('admin.orders.show', $order->id) }}"
                                                class="order-action-btn order-action-view" title="View Order"
                                                aria-label="View Order">
                                                <i class="bi bi-eye"></i>
                                            </a>

                                            <a href="{{ route('admin.orders.edit', $order->id) }}"
                                                class="order-action-btn order-action-edit" title="Update Order Status"
                                                aria-label="Update Order Status">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>

                                        </div>
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="9" class="text-center">
                                        <div class="orders-empty">
                                            <div class="orders-empty-icon">
                                                <i class="bi bi-cart-x"></i>
                                            </div>

                                            <h6 class="orders-empty-title">No Orders Found</h6>

                                            <p class="orders-empty-text">
                                                There are no orders available.
                                            </p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>
            </div>

            {{-- PAGINATION --}}
            @if ($orders->hasPages())
                <div class="orders-table-footer">
                    <div class="orders-pagination-info">
                        Showing
                        <strong>{{ $orders->firstItem() }}</strong>
                        –
                        <strong>{{ $orders->lastItem() }}</strong>
                        of
                        <strong>{{ $orders->total() }}</strong>
                        orders
                    </div>

                    <div class="orders-pagination">
                        {{ $orders->onEachSide(1)->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            @endif

        </div>
    </div>
@endsection

@push('styles')
    <style>
        /* PAGE */
        .orders-page {
            color: var(--text-main);
            animation: ordersPageFade .4s ease both;
        }

        @keyframes ordersPageFade {
            from {
                opacity: 0;
                transform: translateY(8px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* HEADER */
        .orders-header {
            gap: 20px;
        }

        .orders-title {
            color: var(--text-main);
            font-size: 22px;
            font-weight: 700;
            letter-spacing: -.2px;
        }

        .orders-title i {
            color: var(--primary);
            margin-right: 6px;
            transition: transform .25s ease;
        }

        .orders-title:hover i {
            transform: scale(1.1) rotate(-5deg);
        }

        .orders-muted {
            color: var(--text-muted);
            font-size: 13px;
        }

        /* ALERTS */
        .orders-alert-success,
        .orders-alert-danger {
            display: flex;
            align-items: center;
            gap: 9px;
            border-radius: 10px;
            font-size: 13px;
            animation: ordersAlert .35s ease both;
        }

        .orders-alert-success {
            background: #ecfdf5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        .orders-alert-danger {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        @keyframes ordersAlert {
            from {
                opacity: 0;
                transform: translateY(-7px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* STATISTICS */
        .orders-stat-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 4px 16px rgba(15, 23, 42, .04);
            transition: all .3s ease;
        }

        .orders-stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 24px rgba(15, 23, 42, .08);
        }

        .orders-stat-body {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 20px 22px;
        }

        .orders-stat-label {
            color: var(--text-muted);
            font-size: 13px;
            font-weight: 500;
        }

        .orders-stat-number {
            color: var(--text-main);
            font-size: 26px;
            font-weight: 700;
        }

        .orders-stat-success {
            color: #059669;
        }

        .orders-stat-warning {
            color: #d97706;
        }

        /* STAT ICONS */
        .orders-stat-icon {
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

        .orders-stat-card:hover .orders-stat-icon {
            transform: scale(1.08) rotate(3deg);
        }

        .orders-icon-primary {
            background: rgba(124, 58, 237, .12);
            color: #7c3aed;
        }

        .orders-icon-success {
            background: rgba(34, 197, 94, .12);
            color: #16a34a;
        }

        .orders-icon-warning {
            background: rgba(245, 158, 11, .12);
            color: #d97706;
        }

        /* TABLE CARD */
        .orders-table-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 4px 16px rgba(15, 23, 42, .04);
            transition: box-shadow .3s ease;
        }

        .orders-table-card:hover {
            box-shadow: 0 8px 25px rgba(15, 23, 42, .07);
        }

        .orders-table-header {
            padding: 16px 22px;
            border-bottom: 1px solid var(--border-color);
        }

        .orders-table-header>div {
            gap: 12px;
        }

        .orders-table-title {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--text-main);
            font-size: 16px;
            font-weight: 700;
        }

        .orders-table-title i {
            color: var(--primary);
        }

        .orders-table-count {
            display: inline-flex;
            align-items: center;
            padding: 4px 10px;
            border-radius: 6px;
            background: var(--primary-soft);
            color: var(--primary);
            font-size: 12px;
            font-weight: 700;
        }

        .orders-table-body {
            padding: 0;
        }

        /* TABLE */
        .orders-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            color: var(--text-main);
        }

        .orders-table thead {
            background: #f8fafc;
        }

        .orders-table thead th {
            padding: 12px;
            color: #64748b;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .4px;
            white-space: nowrap;
            border-bottom: 1px solid var(--border-color);
        }

        .orders-table tbody td {
            padding: 12px;
            border-bottom: 1px solid var(--border-color);
            vertical-align: middle;
            font-size: 13px;
            background: var(--bg-card);
            transition: background-color .2s ease;
        }

        .orders-table tbody tr:hover td {
            background: var(--primary-soft);
        }

        .orders-table tbody tr:last-child td {
            border-bottom: 0;
        }

        /* TEXT */
        .order-number {
            color: var(--text-muted);
            font-size: 12px;
            font-weight: 600;
        }

        .order-id {
            display: inline-flex;
            align-items: center;
            padding: 4px 8px;
            border-radius: 6px;
            background: #f1f5f9;
            color: #475569;
            font-size: 11px;
            font-weight: 700;
            font-family: 'Courier New', monospace;
            letter-spacing: .5px;
            white-space: nowrap;
        }

        .order-text {
            color: var(--text-main);
            font-size: 12px;
        }

        .order-total {
            color: #059669;
            font-size: 13px;
            font-weight: 700;
            white-space: nowrap;
        }

        /* CUSTOMER */
        .order-customer {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .order-customer-avatar {
            width: 38px;
            height: 38px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: linear-gradient(135deg, #7c3aed, #a855f7);
            color: #fff;
            font-weight: 700;
            font-size: 14px;
            flex-shrink: 0;
        }

        .order-customer-name {
            color: var(--text-main);
            font-weight: 600;
            font-size: 13px;
        }

        .order-customer-id {
            color: var(--text-muted);
            font-size: 11px;
        }

        /* BADGES */
        .order-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 9px;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .order-status-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        /* PAYMENT */
        .order-payment-paid {
            background: #d1fae5;
            color: #047857;
        }

        .order-payment-unpaid {
            background: #fef3c7;
            color: #b45309;
        }

        .order-payment-failed {
            background: #fee2e2;
            color: #b91c1c;
        }

        .order-payment-refunded {
            background: #ede9fe;
            color: #6d28d9;
        }

        .order-payment-unknown {
            background: #e2e8f0;
            color: #475569;
        }

        /* ORDER STATUS */
        .order-status-pending {
            background: #fef3c7;
            color: #b45309;
        }

        .order-status-confirmed {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .order-status-processing {
            background: #ede9fe;
            color: #6d28d9;
        }

        .order-status-shipping {
            background: #cffafe;
            color: #0e7490;
        }

        .order-status-delivered {
            background: #d1fae5;
            color: #047857;
        }

        .order-status-cancelled {
            background: #fee2e2;
            color: #b91c1c;
        }

        .order-status-unknown {
            background: #e2e8f0;
            color: #475569;
        }

        /* DATE */
        .order-date {
            display: flex;
            align-items: center;
            gap: 5px;
            color: var(--text-main);
            font-size: 12px;
            font-weight: 600;
        }

        .order-date i {
            color: var(--text-muted);
            font-size: 11px;
        }

        .order-time {
            display: block;
            margin-top: 2px;
            color: var(--text-muted);
            font-size: 11px;
        }

        /* ACTIONS */
        .order-actions {
            display: inline-flex;
            align-items: center;
            justify-content: flex-end;
            gap: 6px;
        }

        .order-action-btn {
            width: 33px;
            height: 33px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            background: transparent;
            text-decoration: none;
            border: 1px solid;
            font-size: 13px;
            cursor: pointer;
            transition: all .2s ease;
        }

        .order-action-btn:hover {
            transform: translateY(-2px);
        }

        .order-action-view {
            color: #0891b2;
            border-color: #a5f3fc;
        }

        .order-action-view:hover {
            background: #cffafe;
            color: #0e7490;
            box-shadow: 0 4px 8px rgba(6, 182, 212, .15);
        }

        .order-action-edit {
            color: #7c3aed;
            border-color: #ddd6fe;
        }

        .order-action-edit:hover {
            background: #ede9fe;
            color: #6d28d9;
            box-shadow: 0 4px 8px rgba(124, 58, 237, .15);
        }

        /* EMPTY STATE */
        .orders-empty {
            padding: 50px 20px;
            text-align: center;
        }

        .orders-empty-icon {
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
            animation: ordersEmptyFloat 2.5s ease-in-out infinite;
        }

        @keyframes ordersEmptyFloat {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-5px);
            }
        }

        .orders-empty-title {
            color: var(--text-main);
            font-size: 15px;
            font-weight: 600;
            margin: 0 0 6px;
        }

        .orders-empty-text {
            color: var(--text-muted);
            font-size: 13px;
            margin: 0;
        }

        /* PAGINATION */
        .orders-table-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 16px 22px;
            border-top: 1px solid var(--border-color);
            background: var(--bg-card);
        }

        .orders-pagination-info {
            color: var(--text-muted);
            font-size: 12px;
            white-space: nowrap;
        }

        .orders-pagination-info strong {
            color: var(--text-main);
            font-weight: 700;
        }

        .orders-pagination {
            display: flex;
            align-items: center;
            justify-content: flex-end;
        }

        .orders-pagination nav {
            margin: 0;
        }

        .orders-pagination .pagination {
            margin: 0;
            gap: 5px;
        }

        .orders-pagination .page-item {
            margin: 0;
        }
           .order-customer-avatar {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #6366f1;
    color: white;
    font-size: 16px;
    font-weight: 700;
    flex-shrink: 0;
}

.customer-avatar-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
        .orders-pagination .page-link {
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

        .orders-pagination .page-link:hover {
            background: var(--primary-soft);
            color: var(--primary);
            border-color: var(--primary);
            transform: translateY(-1px);
        }

        .orders-pagination .page-item.active .page-link {
            background: var(--primary);
            border-color: var(--primary);
            color: #fff;
            box-shadow: 0 4px 10px rgba(124, 58, 237, .20);
        }

        .orders-pagination .page-item.disabled .page-link {
            background: var(--bg-card);
            border-color: var(--border-color);
            color: var(--text-muted);
            opacity: .45;
            cursor: not-allowed;
            transform: none;
        }

        .orders-pagination .page-item:first-child .page-link,
        .orders-pagination .page-item:last-child .page-link {
            padding: 0 12px;
        }

        /* DARK MODE */
        [data-theme="dark"] .orders-stat-card,
        [data-theme="dark"] .orders-table-card {
            background: #1e293b;
            border-color: #334155;
        }

        [data-theme="dark"] .orders-table-header,
        [data-theme="dark"] .orders-table-footer {
            border-color: #334155;
        }

        [data-theme="dark"] .orders-table-footer {
            background: #1e293b;
        }

        [data-theme="dark"] .orders-table thead {
            background: #0b1120;
        }

        [data-theme="dark"] .orders-table thead th {
            color: #94a3b8;
            border-color: #334155;
        }

        [data-theme="dark"] .orders-table tbody td {
            background: #1e293b;
            color: #f1f5f9;
            border-color: #334155;
        }

        [data-theme="dark"] .orders-table tbody tr:hover td {
            background: rgba(124, 58, 237, .15);
        }

        [data-theme="dark"] .order-id {
            background: #334155;
            color: #cbd5e1;
        }

        [data-theme="dark"] .order-customer-name,
        [data-theme="dark"] .order-date {
            color: #f1f5f9;
        }

        [data-theme="dark"] .order-text {
            color: #cbd5e1;
        }

        [data-theme="dark"] .order-total {
            color: #6ee7b7;
        }

        [data-theme="dark"] .order-payment-paid,
        [data-theme="dark"] .order-status-delivered {
            background: rgba(16, 185, 129, .15);
            color: #6ee7b7;
        }

        [data-theme="dark"] .order-payment-unpaid,
        [data-theme="dark"] .order-status-pending {
            background: rgba(245, 158, 11, .15);
            color: #fbbf24;
        }

        [data-theme="dark"] .order-payment-failed,
        [data-theme="dark"] .order-status-cancelled {
            background: rgba(239, 68, 68, .15);
            color: #fca5a5;
        }

        [data-theme="dark"] .order-payment-refunded,
        [data-theme="dark"] .order-status-processing {
            background: rgba(167, 139, 250, .15);
            color: #c4b5fd;
        }

        [data-theme="dark"] .order-status-confirmed {
            background: rgba(59, 130, 246, .15);
            color: #93c5fd;
        }

        [data-theme="dark"] .order-status-shipping {
            background: rgba(6, 182, 212, .15);
            color: #67e8f9;
        }

        [data-theme="dark"] .order-payment-unknown,
        [data-theme="dark"] .order-status-unknown {
            background: #334155;
            color: #cbd5e1;
        }

        [data-theme="dark"] .order-action-view {
            color: #67e8f9;
            border-color: #164e63;
        }

        [data-theme="dark"] .order-action-view:hover {
            background: rgba(6, 182, 212, .15);
            color: #a5f3fc;
        }

        [data-theme="dark"] .order-action-edit {
            color: #c4b5fd;
            border-color: #4c1d95;
        }

        [data-theme="dark"] .order-action-edit:hover {
            background: rgba(124, 58, 237, .15);
            color: #ddd6fe;
        }

        [data-theme="dark"] .orders-empty-icon {
            background: #0f172a;
            color: #64748b;
        }

        [data-theme="dark"] .orders-alert-success {
            background: rgba(16, 185, 129, .12);
            color: #6ee7b7;
            border-color: rgba(16, 185, 129, .3);
        }

        [data-theme="dark"] .orders-alert-danger {
            background: rgba(239, 68, 68, .12);
            color: #fca5a5;
            border-color: rgba(239, 68, 68, .3);
        }

        [data-theme="dark"] .orders-pagination .page-link {
            background: #0f172a;
            border-color: #334155;
            color: #f1f5f9;
        }

        [data-theme="dark"] .orders-pagination .page-link:hover {
            background: #1e293b;
            color: #fff;
            border-color: #8b5cf6;
        }

        [data-theme="dark"] .orders-pagination .page-item.active .page-link {
            background: var(--primary);
            border-color: var(--primary);
            color: #fff;
        }

        [data-theme="dark"] .orders-pagination .page-item.disabled .page-link {
            background: #0b1120;
            border-color: #334155;
            color: #64748b;
        }

        /* RESPONSIVE */
        @media (max-width: 992px) {
            .orders-table {
                min-width: 1100px;
            }
        }

        @media (max-width: 768px) {
            .orders-title {
                font-size: 20px;
            }

            .orders-stat-body {
                padding: 16px 18px;
            }

            .orders-stat-number {
                font-size: 22px;
            }

            .orders-table-footer {
                flex-direction: column;
                align-items: center;
                justify-content: center;
                padding: 16px 18px;
                gap: 14px;
            }

            .orders-pagination-info {
                text-align: center;
            }

            .orders-pagination {
                width: 100%;
                justify-content: center;
                overflow-x: auto;
                padding-bottom: 2px;
            }

            .orders-pagination .pagination {
                flex-wrap: nowrap;
            }
        }

        @media (max-width: 480px) {
            .orders-pagination .page-link {
                min-width: 32px;
                height: 32px;
                font-size: 11px;
            }

            .orders-pagination .page-item:first-child .page-link,
            .orders-pagination .page-item:last-child .page-link {
                padding: 0 8px;
                font-size: 11px;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            .orders-page,
            .orders-alert-success,
            .orders-alert-danger,
            .orders-empty-icon {
                animation: none;
            }

            .orders-stat-card,
            .orders-stat-icon,
            .orders-table-card,
            .orders-table tbody td,
            .order-action-btn,
            .orders-pagination .page-link {
                transition: none;
            }
        }
    </style>
@endpush
