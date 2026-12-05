
@extends('layouts.admin')

@section('title', 'Order Details')

@section('content')

<div class="container-fluid py-4 order-details-page">

    {{-- PAGE HEADER --}}
    <div class="order-details-header d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="order-details-title mb-1">
                <i class="fa-solid fa-file-invoice"></i>
                Order Details
            </h3>
            <p class="order-details-muted mb-0">
                View and manage customer order
            </p>
        </div>

        <a href="{{ route('admin.orders.index') }}" class="order-back-btn">
            <i class="fa-solid fa-arrow-left"></i>
            Back to Orders
        </a>
    </div>

    {{-- SUCCESS MESSAGE --}}
    @if(session('success'))
        <div class="alert order-alert-success alert-dismissible fade show">
            <i class="fa-solid fa-circle-check"></i>
            {{ session('success') }}

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- ERROR MESSAGE --}}
    @if($errors->any())
        <div class="alert order-alert-danger">
            <strong>Please fix the following errors:</strong>

            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-4">

        {{-- LEFT SIDE --}}
        <div class="col-lg-8">

            {{-- ORDER INFORMATION --}}
            <div class="order-card mb-4">

                <div class="order-card-header">
                    <h5 class="order-card-title mb-0">
                        <i class="fa-solid fa-receipt"></i>
                        Order Information
                    </h5>
                </div>

                <div class="order-card-body">
                    <div class="row g-4">

                        {{-- ORDER ID --}}
                        <div class="col-md-6">
                            <div class="info-box">
                                <span class="info-label">Order ID</span>
                                <strong>#{{ $order->id }}</strong>
                            </div>
                        </div>

                        {{-- ORDER DATE --}}
                        <div class="col-md-6">
                            <div class="info-box">
                                <span class="info-label">Order Date</span>
                                <strong>
                                    {{ $order->order_date
                                        ? $order->order_date->format('d M Y H:i')
                                        : '-' }}
                                </strong>
                            </div>
                        </div>

                        {{-- CUSTOMER --}}
                        <div class="col-md-6">
                            <div class="info-box">
                                <span class="info-label">Customer</span>
                                <strong>{{ $order->customer->name ?? 'N/A' }}</strong>
                            </div>
                        </div>

                        {{-- PHONE --}}
                        <div class="col-md-6">
                            <div class="info-box">
                                <span class="info-label">Phone</span>
                                <strong>{{ $order->phone ?: '-' }}</strong>
                            </div>
                        </div>

                        {{-- CITY --}}
                        <div class="col-md-6">
                            <div class="info-box">
                                <span class="info-label">City / Province</span>
                                <strong>
                                    @switch($order->city)
                                        @case('phnom_penh')
                                            Phnom Penh
                                            @break
                                        @case('kandal')
                                            Kandal
                                            @break
                                        @case('other')
                                            Other Province
                                            @break
                                        @default
                                            {{ $order->city ?: '-' }}
                                    @endswitch
                                </strong>
                            </div>
                        </div>

                        {{-- PAYMENT METHOD --}}
                        <div class="col-md-6">
                            <div class="info-box">
                                <span class="info-label">Payment Method</span>
                                <strong>
                                    @if($order->payment_method === 'aba_qr')
                                        <span class="order-badge payment-method-badge">
                                            <i class="fa-solid fa-qrcode"></i>
                                            ABA QR
                                        </span>
                                    @else
                                        {{ $order->payment_method ?: '-' }}
                                    @endif
                                </strong>
                            </div>
                        </div>

                        {{-- PAYMENT STATUS --}}
                        <div class="col-md-6">
                            <div class="info-box">
                                <span class="info-label">Payment Status</span>
                                <strong>
                                    @php
                                        $paymentClasses = [
                                            'paid' => 'payment-paid',
                                            'unpaid' => 'payment-unpaid',
                                            'failed' => 'payment-failed',
                                            'refunded' => 'payment-refunded',
                                        ];

                                        $paymentLabels = [
                                            'paid' => 'Paid',
                                            'unpaid' => 'Unpaid',
                                            'failed' => 'Failed',
                                            'refunded' => 'Refunded',
                                        ];
                                    @endphp

                                    <span class="order-badge {{ $paymentClasses[$order->payment_status] ?? 'payment-unknown' }}">
                                        {{ $paymentLabels[$order->payment_status] ?? ucfirst($order->payment_status ?? 'Unknown') }}
                                    </span>
                                </strong>
                            </div>
                        </div>

                        {{-- ORDER STATUS --}}
                        <div class="col-md-6">
                            <div class="info-box">
                                <span class="info-label">Current Status</span>
                                <strong>
                                    @php
                                        $statusClasses = [
                                            'pending' => 'status-pending',
                                            'confirmed' => 'status-confirmed',
                                            'processing' => 'status-processing',
                                            'shipping' => 'status-shipping',
                                            'delivered' => 'status-delivered',
                                            'cancelled' => 'status-cancelled',
                                        ];

                                        $statusLabels = [
                                            'pending' => 'Pending',
                                            'confirmed' => 'Confirmed',
                                            'processing' => 'Processing',
                                            'shipping' => 'Shipping',
                                            'delivered' => 'Delivered',
                                            'cancelled' => 'Cancelled',
                                        ];
                                    @endphp

                                    <span class="order-badge {{ $statusClasses[$order->status] ?? 'status-unknown' }}">
                                        {{ $statusLabels[$order->status] ?? ucfirst($order->status ?? 'Unknown') }}
                                    </span>
                                </strong>
                            </div>
                        </div>

                        {{-- DELIVERY ADDRESS --}}
                        <div class="col-12">
                            <div class="info-box">
                                <span class="info-label">Delivery Address</span>
                                <strong>{{ $order->address ?: '-' }}</strong>
                            </div>
                        </div>

                        {{-- CUSTOMER NOTE --}}
                        @if($order->note)
                            <div class="col-12">
                                <div class="info-box">
                                    <span class="info-label">Customer Note</span>
                                    <strong>{{ $order->note }}</strong>
                                </div>
                            </div>
                        @endif

                    </div>
                </div>
            </div>

            {{-- ORDER ITEMS --}}
            <div class="order-card mb-4">

                <div class="order-card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="order-card-title mb-0">
                            <i class="fa-solid fa-cart-shopping"></i>
                            Order Items
                        </h5>

                        <span class="order-items-count">
                            {{ $order->items->count() }}
                            {{ $order->items->count() === 1 ? 'Item' : 'Items' }}
                        </span>
                    </div>
                </div>

                <div class="order-card-body p-0">

                    @if($order->items->count() > 0)
                        <div class="table-responsive">
                            <table class="order-items-table align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th class="px-4">Product</th>
                                        <th>Price</th>
                                        <th class="text-center">Quantity</th>
                                        <th class="text-end px-4">Subtotal</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach($order->items as $item)
                                        <tr>
                                            {{-- PRODUCT --}}
                                            <td class="px-4">
                                                <div class="d-flex align-items-center gap-3">

                                                    @if($item->product && $item->product->image)
                                                        <img
                                                            src="{{ asset('products/' . $item->product->image) }}"
                                                            alt="{{ $item->product->name }}"
                                                            class="order-product-image"
                                                            loading="lazy"
                                                        >
                                                    @else
                                                        <div class="order-product-placeholder">
                                                            <i class="fa-solid fa-computer"></i>
                                                        </div>
                                                    @endif

                                                    <div>
                                                        @if($item->product)
                                                            <div class="order-product-name">
                                                                {{ $item->product->name }}
                                                            </div>

                                                            <small class="order-product-id">
                                                                Product ID: #{{ $item->product->id }}
                                                            </small>
                                                        @else
                                                            <div class="order-product-missing">
                                                                Product no longer exists
                                                            </div>
                                                        @endif
                                                    </div>

                                                </div>
                                            </td>

                                            {{-- PRICE --}}
                                            <td>
                                                <strong class="order-price">
                                                    ${{ number_format((float) $item->price, 2) }}
                                                </strong>
                                            </td>

                                            {{-- QUANTITY --}}
                                            <td class="text-center">
                                                <span class="quantity-badge">
                                                    {{ $item->quantity }}
                                                </span>
                                            </td>

                                            {{-- SUBTOTAL --}}
                                            <td class="text-end px-4">
                                                <strong class="order-price">
                                                    ${{ number_format((float) $item->subtotal, 2) }}
                                                </strong>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="order-empty">
                            <div class="empty-order-icon">
                                <i class="fa-solid fa-cart-shopping"></i>
                            </div>
                            <h6>No Order Items</h6>
                            <p>This order does not have any items.</p>
                        </div>
                    @endif

                </div>
            </div>

            {{-- ORDER AMOUNT --}}
            <div class="order-card">

                <div class="order-card-header">
                    <h5 class="order-card-title mb-0">
                        <i class="fa-solid fa-dollar-sign amount-icon"></i>
                        Order Amount
                    </h5>
                </div>

                <div class="order-card-body">

                    <div class="amount-row">
                        <span>Subtotal</span>
                        <strong>
                            ${{ number_format((float) $order->subtotal, 2) }}
                        </strong>
                    </div>

                    <div class="amount-row">
                        <span>Discount</span>
                        <strong class="discount-value">
                            - ${{ number_format((float) $order->discount, 2) }}
                        </strong>
                    </div>

                    <div class="amount-row">
                        <span>Delivery</span>
                        <strong>
                            @if((float) $order->delivery_amount == 0)
                                <span class="free-delivery">FREE</span>
                            @else
                                ${{ number_format((float) $order->delivery_amount, 2) }}
                            @endif
                        </strong>
                    </div>

                    <hr class="amount-divider">

                    <div class="amount-total">
                        <span>Total</span>
                        <strong>
                            ${{ number_format((float) $order->total_amount, 2) }}
                        </strong>
                    </div>

                </div>
            </div>

        </div>

        {{-- RIGHT SIDE --}}
        <div class="col-lg-4">

            {{-- UPDATE STATUS --}}
            <div class="order-card mb-4">

                <div class="order-card-header">
                    <h5 class="order-card-title mb-0">
                        <i class="fa-solid fa-pen-to-square"></i>
                        Update Order Status
                    </h5>
                </div>

                <div class="order-card-body">

                    <form
                        action="{{ route('admin.orders.updateStatus', $order->id) }}"
                        method="POST"
                        id="update-status-form"
                    >
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="status" class="order-form-label">
                                Order Status
                            </label>

                            <select
                                name="status"
                                id="status"
                                class="order-form-select"
                                required
                            >
                                <option value="pending"
                                    {{ old('status', $order->status) === 'pending' ? 'selected' : '' }}>
                                    Pending
                                </option>

                                <option value="confirmed"
                                    {{ old('status', $order->status) === 'confirmed' ? 'selected' : '' }}>
                                    Confirmed
                                </option>

                                <option value="processing"
                                    {{ old('status', $order->status) === 'processing' ? 'selected' : '' }}>
                                    Processing
                                </option>

                                <option value="shipping"
                                    {{ old('status', $order->status) === 'shipping' ? 'selected' : '' }}>
                                    Shipping
                                </option>

                                <option value="delivered"
                                    {{ old('status', $order->status) === 'delivered' ? 'selected' : '' }}>
                                    Delivered
                                </option>

                                <option value="cancelled"
                                    {{ old('status', $order->status) === 'cancelled' ? 'selected' : '' }}>
                                    Cancelled
                                </option>
                            </select>
                        </div>

                        <div id="status-description" class="status-description" aria-live="polite">
                            Select a status to update the order.
                        </div>

                        <div class="status-payment-notice mt-3">
                            <i class="fa-solid fa-circle-info"></i>
                            Only paid orders can be confirmed. Payment status and order status are separate.
                        </div>

                        <button type="submit" class="order-update-btn w-100 mt-3">
                            <i class="fa-solid fa-floppy-disk"></i>
                            Update Status
                        </button>

                    </form>

                </div>
            </div>

            {{-- ORDER TIMELINE --}}
            <div class="order-card">

                <div class="order-card-header">
                    <h5 class="order-card-title mb-0">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                        Order Timeline
                    </h5>
                </div>

                <div class="order-card-body">

                    {{-- PENDING --}}
                    <div class="timeline-item">
                        <div class="timeline-icon pending">
                            <i class="fa-solid fa-clock"></i>
                        </div>

                        <div>
                            <strong>Pending</strong>
                            <small>
                                Order created
                                @if($order->order_date)
                                    — {{ $order->order_date->format('d M Y H:i') }}
                                @endif
                            </small>
                        </div>
                    </div>

                    {{-- CONFIRMED --}}
                    <div class="timeline-item">
                        <div class="timeline-icon confirmed">
                            <i class="fa-solid fa-check"></i>
                        </div>

                        <div>
                            <strong>Confirmed</strong>
                            <small>
                                @if($order->confirmed_at)
                                    {{ $order->confirmed_at->format('d M Y H:i') }}
                                @else
                                    Not confirmed yet
                                @endif
                            </small>
                        </div>
                    </div>

                    {{-- PROCESSING --}}
                    <div class="timeline-item">
                        <div class="timeline-icon processing">
                            <i class="fa-solid fa-box-open"></i>
                        </div>

                        <div>
                            <strong>Processing</strong>
                            <small>
                                @if($order->processing_at ?? false)
                                    {{ $order->processing_at->format('d M Y H:i') }}
                                @elseif(in_array($order->status, ['processing', 'shipping', 'delivered']))
                                    Processing started
                                @else
                                    Not processing yet
                                @endif
                            </small>
                        </div>
                    </div>

                    {{-- SHIPPING --}}
                    <div class="timeline-item">
                        <div class="timeline-icon shipping">
                            <i class="fa-solid fa-truck-fast"></i>
                        </div>

                        <div>
                            <strong>Shipping</strong>
                            <small>
                                @if($order->shipped_at ?? false)
                                    {{ $order->shipped_at->format('d M Y H:i') }}
                                @elseif(in_array($order->status, ['shipping', 'delivered']))
                                    Shipping started
                                @else
                                    Not shipped yet
                                @endif
                            </small>
                        </div>
                    </div>

                    {{-- DELIVERED --}}
                    <div class="timeline-item">
                        <div class="timeline-icon delivered">
                            <i class="fa-solid fa-circle-check"></i>
                        </div>

                        <div>
                            <strong>Delivered</strong>
                            <small>
                                @if($order->delivered_at)
                                    {{ $order->delivered_at->format('d M Y H:i') }}
                                @else
                                    Not delivered yet
                                @endif
                            </small>
                        </div>
                    </div>

                    {{-- CANCELLED --}}
                    <div class="timeline-item">
                        <div class="timeline-icon cancelled">
                            <i class="fa-solid fa-xmark"></i>
                        </div>

                        <div>
                            <strong>Cancelled</strong>
                            <small>
                                @if($order->cancelled_at)
                                    {{ $order->cancelled_at->format('d M Y H:i') }}
                                @else
                                    Not cancelled
                                @endif
                            </small>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

@endsection

{{-- CSS --}}
@push('styles')
<style>
.order-details-page {
    color: var(--text-main);
    animation: orderPageFade .45s ease;
}

@keyframes orderPageFade {
    from { opacity: 0; transform: translateY(8px); }
    to { opacity: 1; transform: translateY(0); }
}

.order-details-title {
    color: var(--text-main);
    font-size: 24px;
    font-weight: 700;
}

.order-details-title i {
    color: var(--primary);
    margin-right: 6px;
}

.order-details-muted {
    color: var(--text-muted);
    font-size: 14px;
}

.order-back-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 9px 16px;
    border-radius: 8px;
    text-decoration: none;
    background: #64748b;
    color: #fff;
    font-size: 14px;
    font-weight: 600;
    transition: all .25s ease;
}

.order-back-btn:hover {
    background: #475569;
    color: #fff;
    transform: translateY(-2px);
}

.order-alert-success,
.order-alert-danger {
    border-radius: 10px;
    border: 1px solid transparent;
    animation: alertSlide .35s ease;
}

.order-alert-success {
    background: #ecfdf5;
    color: #065f46;
    border-color: #a7f3d0;
}

.order-alert-danger {
    background: #fef2f2;
    color: #991b1b;
    border-color: #fecaca;
}

@keyframes alertSlide {
    from { opacity: 0; transform: translateY(-6px); }
    to { opacity: 1; transform: translateY(0); }
}

.order-card {
    background: var(--bg-card);
    border: 1px solid var(--border-color);
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(15, 23, 42, .04);
    transition: background .3s ease, border-color .3s ease, box-shadow .3s ease;
}

.order-card:hover {
    box-shadow: 0 8px 24px rgba(15, 23, 42, .07);
}

.order-card-header {
    padding: 16px 20px;
    background: var(--bg-card);
    border-bottom: 1px solid var(--border-color);
}

.order-card-body {
    padding: 20px;
}

.order-card-title {
    color: var(--text-main);
    font-size: 17px;
    font-weight: 700;
}

.order-card-title i {
    color: var(--primary);
    margin-right: 7px;
}

.amount-icon {
    color: #10b981 !important;
}

.info-box {
    background: #f8fafc;
    border: 1px solid #e5e7eb;
    border-radius: 10px;
    padding: 15px;
    transition: all .25s ease;
    overflow-wrap: anywhere;
}

.info-box:hover {
    transform: translateY(-2px);
    border-color: #cbd5e1;
}

.info-label {
    display: block;
    font-size: 12px;
    color: #64748b;
    margin-bottom: 5px;
    font-weight: 500;
}

.info-box strong {
    color: #1e293b;
    font-size: 14px;
}

.order-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 6px 10px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 600;
}

.payment-method-badge {
    background: #e0e7ff;
    color: #3730a3;
}

.payment-paid,
.status-delivered {
    background: #d1fae5;
    color: #047857;
}

.payment-unpaid,
.status-pending {
    background: #fef3c7;
    color: #92400e;
}

.payment-failed,
.status-cancelled {
    background: #fee2e2;
    color: #b91c1c;
}

.payment-refunded,
.payment-unknown,
.status-unknown {
    background: #e2e8f0;
    color: #475569;
}

.status-confirmed {
    background: #dbeafe;
    color: #1d4ed8;
}

.status-processing {
    background: #ede9fe;
    color: #6d28d9;
}

.status-shipping {
    background: #cffafe;
    color: #0e7490;
}

.order-items-count {
    display: inline-flex;
    align-items: center;
    padding: 6px 10px;
    border-radius: 6px;
    background: var(--primary-soft);
    color: var(--primary);
    font-size: 12px;
    font-weight: 700;
}

.order-items-table {
    width: 100%;
    border-collapse: collapse;
    color: var(--text-main);
}

.order-items-table thead {
    background: #f8fafc;
}

.order-items-table th {
    padding-top: 14px;
    padding-bottom: 14px;
    color: #64748b;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .3px;
    border-bottom: 1px solid #e5e7eb;
    white-space: nowrap;
}

.order-items-table td {
    padding-top: 14px;
    padding-bottom: 14px;
    border-bottom: 1px solid #eef2f7;
}

.order-items-table tbody tr {
    transition: background .2s ease;
}

.order-items-table tbody tr:hover {
    background: #f8fafc;
}

.order-product-image,
.order-product-placeholder {
    width: 65px;
    height: 65px;
    flex-shrink: 0;
    border-radius: 8px;
}

.order-product-image {
    object-fit: cover;
    border: 1px solid #e5e7eb;
    background: #f8fafc;
}

.order-product-placeholder {
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f1f5f9;
    color: #94a3b8;
    font-size: 22px;
}

.order-product-name {
    color: #1e293b;
    font-size: 14px;
    font-weight: 600;
}

.order-product-id {
    display: block;
    margin-top: 3px;
    color: #94a3b8;
}

.order-product-missing {
    color: #dc2626;
    font-size: 14px;
    font-weight: 600;
}

.order-price {
    color: #1e293b;
    white-space: nowrap;
}

.quantity-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 38px;
    height: 30px;
    padding: 0 10px;
    border-radius: 6px;
    background: #f1f5f9;
    color: #334155;
    font-weight: 600;
}

.order-empty {
    text-align: center;
    padding: 50px 20px;
}

.empty-order-icon {
    width: 60px;
    height: 60px;
    margin: 0 auto 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: #f1f5f9;
    color: #94a3b8;
    font-size: 24px;
}

.order-empty h6 {
    color: var(--text-main);
    font-weight: 700;
}

.order-empty p {
    color: var(--text-muted);
    margin-bottom: 0;
}

.amount-row {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    padding: 10px 0;
    color: var(--text-main);
}

.amount-row > span {
    color: #64748b;
}

.amount-row strong {
    color: var(--text-main);
}

.discount-value {
    color: #dc2626 !important;
}

.free-delivery {
    color: #059669;
    font-weight: 700;
}

.amount-divider {
    border-color: var(--border-color);
    opacity: 1;
}

.amount-total {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    padding-top: 10px;
}

.amount-total span {
    color: var(--text-main);
    font-size: 18px;
    font-weight: 700;
}

.amount-total strong {
    color: var(--primary);
    font-size: 24px;
}

.order-form-label {
    display: block;
    color: var(--text-main);
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 8px;
}

.order-form-select {
    width: 100%;
    min-height: 42px;
    padding: 8px 12px;
    border: 1px solid var(--border-color);
    border-radius: 8px;
    background: var(--bg-card);
    color: var(--text-main);
    outline: none;
    transition: all .25s ease;
}

.order-form-select:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 3px var(--primary-soft);
}

.status-description {
    background: #f8fafc;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    padding: 12px;
    font-size: 13px;
    color: #64748b;
    line-height: 1.6;
}

.status-payment-notice {
    display: flex;
    gap: 8px;
    align-items: flex-start;
    padding: 11px;
    border-radius: 8px;
    background: #eff6ff;
    color: #1d4ed8;
    font-size: 12px;
    line-height: 1.6;
}

.status-payment-notice i {
    margin-top: 3px;
}

.order-update-btn {
    min-height: 42px;
    border: 0;
    border-radius: 8px;
    background: var(--primary);
    color: #fff;
    font-weight: 600;
    transition: all .25s ease;
}

.order-update-btn:hover {
    background: #4338ca;
    color: #fff;
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(79, 70, 229, .25);
}

.order-update-btn:disabled {
    opacity: .65;
    cursor: not-allowed;
    transform: none;
}

.timeline-item {
    display: flex;
    align-items: center;
    gap: 12px;
    position: relative;
    padding-bottom: 22px;
}

.timeline-item:last-child {
    padding-bottom: 0;
}

.timeline-icon {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.timeline-icon.pending {
    background: #fef3c7;
    color: #92400e;
}

.timeline-icon.confirmed {
    background: #dbeafe;
    color: #1d4ed8;
}

.timeline-icon.processing {
    background: #ede9fe;
    color: #6d28d9;
}

.timeline-icon.shipping {
    background: #cffafe;
    color: #0e7490;
}

.timeline-icon.delivered {
    background: #d1fae5;
    color: #047857;
}

.timeline-icon.cancelled {
    background: #fee2e2;
    color: #b91c1c;
}

.timeline-item strong {
    display: block;
    color: var(--text-main);
    font-size: 14px;
}

.timeline-item small {
    display: block;
    color: var(--text-muted);
    margin-top: 2px;
    overflow-wrap: anywhere;
}

/* DARK MODE */
[data-theme="dark"] .order-card {
    background: #1e293b;
    border-color: #334155;
    box-shadow: 0 4px 15px rgba(0, 0, 0, .15);
}

[data-theme="dark"] .order-card-header {
    background: #1e293b;
    border-color: #334155;
}

[data-theme="dark"] .info-box {
    background: #0f172a;
    border-color: #334155;
}

[data-theme="dark"] .info-box:hover {
    border-color: #475569;
}

[data-theme="dark"] .info-label {
    color: #94a3b8;
}

[data-theme="dark"] .info-box strong {
    color: #f1f5f9;
}

[data-theme="dark"] .order-items-table {
    color: #f1f5f9;
}

[data-theme="dark"] .order-items-table thead {
    background: #0b1120;
}

[data-theme="dark"] .order-items-table th {
    color: #94a3b8;
    border-color: #334155;
}

[data-theme="dark"] .order-items-table td {
    border-color: #334155;
}

[data-theme="dark"] .order-items-table tbody tr:hover {
    background: rgba(99, 102, 241, .10);
}

[data-theme="dark"] .order-product-image {
    background: #0f172a;
    border-color: #334155;
}

[data-theme="dark"] .order-product-placeholder,
[data-theme="dark"] .empty-order-icon {
    background: #0f172a;
    color: #64748b;
}

[data-theme="dark"] .order-product-name,
[data-theme="dark"] .order-price {
    color: #f1f5f9;
}

[data-theme="dark"] .order-product-id {
    color: #94a3b8;
}

[data-theme="dark"] .quantity-badge {
    background: #334155;
    color: #f1f5f9;
}

[data-theme="dark"] .amount-row > span {
    color: #94a3b8;
}

[data-theme="dark"] .amount-row strong {
    color: #f1f5f9;
}

[data-theme="dark"] .amount-divider {
    border-color: #334155;
}

[data-theme="dark"] .amount-total span {
    color: #f1f5f9;
}

[data-theme="dark"] .order-form-select {
    background: #0f172a;
    color: #f1f5f9;
    border-color: #334155;
}

[data-theme="dark"] .order-form-select option {
    background: #0f172a;
    color: #f1f5f9;
}

[data-theme="dark"] .status-description {
    background: #0f172a;
    border-color: #334155;
    color: #94a3b8;
}

[data-theme="dark"] .status-payment-notice {
    background: rgba(59, 130, 246, .12);
    color: #93c5fd;
}

[data-theme="dark"] .order-alert-success {
    background: rgba(16, 185, 129, .12);
    color: #6ee7b7;
    border-color: rgba(16, 185, 129, .3);
}

[data-theme="dark"] .order-alert-danger {
    background: rgba(239, 68, 68, .12);
    color: #fca5a5;
    border-color: rgba(239, 68, 68, .3);
}

[data-theme="dark"] .payment-method-badge {
    background: rgba(99, 102, 241, .18);
    color: #a5b4fc;
}

[data-theme="dark"] .payment-paid,
[data-theme="dark"] .status-delivered {
    background: rgba(16, 185, 129, .15);
    color: #6ee7b7;
}

[data-theme="dark"] .payment-unpaid,
[data-theme="dark"] .status-pending {
    background: rgba(245, 158, 11, .15);
    color: #fcd34d;
}

[data-theme="dark"] .payment-failed,
[data-theme="dark"] .status-cancelled {
    background: rgba(239, 68, 68, .15);
    color: #fca5a5;
}

[data-theme="dark"] .payment-refunded,
[data-theme="dark"] .payment-unknown,
[data-theme="dark"] .status-unknown {
    background: #334155;
    color: #cbd5e1;
}

[data-theme="dark"] .status-confirmed {
    background: rgba(59, 130, 246, .15);
    color: #93c5fd;
}

[data-theme="dark"] .status-processing {
    background: rgba(139, 92, 246, .18);
    color: #c4b5fd;
}

[data-theme="dark"] .status-shipping {
    background: rgba(6, 182, 212, .18);
    color: #67e8f9;
}

@media (max-width: 992px) {
    .order-items-table {
        min-width: 750px;
    }
}

@media (max-width: 768px) {
    .order-details-header {
        align-items: flex-start !important;
        flex-direction: column;
        gap: 15px;
    }

    .order-details-title {
        font-size: 21px;
    }

    .order-back-btn {
        width: 100%;
        justify-content: center;
    }

    .order-card-body {
        padding: 15px;
    }

    .amount-total strong {
        font-size: 20px;
    }

    .order-product-image,
    .order-product-placeholder {
        width: 50px;
        height: 50px;
    }
}

@media (prefers-reduced-motion: reduce) {
    .order-details-page,
    .order-alert-success,
    .order-alert-danger {
        animation: none;
    }

    .order-card,
    .info-box,
    .order-back-btn,
    .order-update-btn {
        transition: none;
    }
}
</style>
@endpush

{{-- JAVASCRIPT --}}
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const statusSelect = document.getElementById('status');
    const statusDescription = document.getElementById('status-description');
    const updateForm = document.getElementById('update-status-form');

    const statusText = {
        pending: 'Pending',
        confirmed: 'Confirmed',
        processing: 'Processing',
        shipping: 'Shipping',
        delivered: 'Delivered',
        cancelled: 'Cancelled'
    };

    const descriptions = {
        pending: 'Order is waiting for confirmation.',
        confirmed: 'Order has been confirmed by admin.',
        processing: 'The order is being prepared.',
        shipping: 'The order is on the way to the customer.',
        delivered: 'The order has been delivered to the customer.',
        cancelled: 'The order has been cancelled.'
    };

    const icons = {
        pending: 'fa-clock',
        confirmed: 'fa-check',
        processing: 'fa-box-open',
        shipping: 'fa-truck-fast',
        delivered: 'fa-circle-check',
        cancelled: 'fa-xmark'
    };

    const iconColors = {
        pending: '#d97706',
        confirmed: '#2563eb',
        processing: '#7c3aed',
        shipping: '#0891b2',
        delivered: '#059669',
        cancelled: '#dc2626'
    };

    function updateStatusDescription() {
        if (!statusSelect || !statusDescription) return;

        const status = statusSelect.value;

        statusDescription.replaceChildren();

        const icon = document.createElement('i');
        icon.className = 'fa-solid ' + (icons[status] || 'fa-circle-info');
        icon.style.color = iconColors[status] || '#64748b';

        const text = document.createTextNode(
            ' ' + (descriptions[status] || 'Select a status to update the order.')
        );

        statusDescription.append(icon, text);
    }

    if (statusSelect) {
        statusSelect.addEventListener('change', updateStatusDescription);
        updateStatusDescription();
    }

    if (updateForm && statusSelect) {
        updateForm.addEventListener('submit', function (event) {
            const selectedStatus = statusSelect.value;
            const label = statusText[selectedStatus] || selectedStatus;

            if (!window.confirm(
                'Are you sure you want to change the order status to "' +
                label +
                '"?'
            )) {
                event.preventDefault();
            }
        });
    }
});
</script>
@endpush
