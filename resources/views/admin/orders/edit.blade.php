@extends('layouts.admin')

@section('title', 'Update Order Status')

@section('content')
<div class="container-fluid py-4 order-edit-page">

    {{-- HEADER --}}
    <div class="order-edit-header d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="order-edit-title mb-1">
                <i class="bi bi-pencil-square"></i>
                Update Order Status
            </h3>

            <p class="order-edit-muted mb-0">
                Update status for Order #{{ $order->id }}
            </p>
        </div>

        <a
            href="{{ route('admin.orders.show', $order->id) }}"
            class="btn btn-outline-secondary order-back-btn"
        >
            <i class="bi bi-arrow-left me-1"></i>
            Back
        </a>
    </div>

    {{-- SUCCESS MESSAGE --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- ERROR MESSAGE --}}
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            {{ session('error') }}

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- VALIDATION ERRORS --}}
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>
                <i class="bi bi-exclamation-triangle-fill me-1"></i>
                Please fix the following:
            </strong>

            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4">

        {{-- LEFT: ORDER INFORMATION --}}
        <div class="col-lg-7">

            {{-- ORDER INFORMATION CARD --}}
            <div class="order-edit-card">

                <div class="order-edit-card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-receipt me-2"></i>
                        Order Information
                    </h5>
                </div>

                <div class="order-edit-card-body">
                    <div class="row g-4">

                        {{-- ORDER ID --}}
                        <div class="col-md-6">
                            <label class="order-edit-label">Order ID</label>

                            <div class="order-edit-value">
                                #ORD-{{ strtoupper(substr(md5($order->id), 0, 8)) }}
                            </div>
                        </div>

                        {{-- CUSTOMER --}}
                        <div class="col-md-6">
                            <label class="order-edit-label">Customer</label>

                            <div class="order-edit-value">
                                <i class="bi bi-person-circle me-1 text-primary"></i>
                                {{ $order->customer->name ?? 'N/A' }}
                            </div>
                        </div>

                        {{-- PHONE --}}
                        <div class="col-md-6">
                            <label class="order-edit-label">Phone</label>

                            <div class="order-edit-value">
                                <i class="bi bi-telephone me-1 text-primary"></i>
                                {{ $order->phone ?? '-' }}
                            </div>
                        </div>

                        {{-- ORDER DATE --}}
                        <div class="col-md-6">
                            <label class="order-edit-label">Order Date</label>

                            <div class="order-edit-value">
                                <i class="bi bi-calendar3 me-1 text-primary"></i>

                                {{ $order->order_date
                                    ? \Illuminate\Support\Carbon::parse($order->order_date)->format('d M Y, H:i')
                                    : '-' }}
                            </div>
                        </div>

                        {{-- TOTAL AMOUNT --}}
                        <div class="col-md-6">
                            <label class="order-edit-label">Total Amount</label>

                            <div class="order-edit-total">
                                ${{ number_format((float) $order->total_amount, 2) }}
                            </div>
                        </div>

                        {{-- PAYMENT STATUS --}}
                        <div class="col-md-6">
                            <label class="order-edit-label">Payment Status</label>

                            @php
                                $paymentStatus = $order->payment_status ?? 'unknown';

                                $paymentClasses = [
                                    'paid' => 'status-paid',
                                    'unpaid' => 'status-unpaid',
                                    'pending' => 'status-unpaid',
                                    'failed' => 'status-failed',
                                    'refunded' => 'status-refunded',
                                ];

                                $paymentIcons = [
                                    'paid' => 'bi-check-circle-fill',
                                    'unpaid' => 'bi-clock-fill',
                                    'pending' => 'bi-hourglass-split',
                                    'failed' => 'bi-x-circle-fill',
                                    'refunded' => 'bi-arrow-counterclockwise',
                                ];
                            @endphp

                            <div>
                                <span class="status-badge {{ $paymentClasses[$paymentStatus] ?? 'status-unknown' }}">
                                    <i class="bi {{ $paymentIcons[$paymentStatus] ?? 'bi-question-circle' }}"></i>
                                    {{ ucfirst($paymentStatus) }}
                                </span>
                            </div>
                        </div>

                        {{-- CURRENT ORDER STATUS --}}
                        <div class="col-md-6">
                            <label class="order-edit-label">Current Order Status</label>

                            @php
                                $currentStatus = $order->status ?? 'unknown';

                                $statusClasses = [
                                    'pending' => 'status-pending',
                                    'confirmed' => 'status-confirmed',
                                    'processing' => 'status-processing',
                                    'shipping' => 'status-shipping',
                                    'delivered' => 'status-delivered',
                                    'cancelled' => 'status-cancelled',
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

                            <div>
                                <span class="status-badge {{ $statusClasses[$currentStatus] ?? 'status-unknown' }}">
                                    <i class="bi {{ $statusIcons[$currentStatus] ?? 'bi-question-circle' }}"></i>
                                    {{ ucfirst($currentStatus) }}
                                </span>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            {{-- ORDER ITEMS CARD --}}
            <div class="order-edit-card mt-4">

                <div class="order-edit-card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-box-seam me-2"></i>
                        Order Items
                    </h5>
                </div>

                <div class="order-edit-card-body">

                    @forelse($order->items as $item)
                        <div class="order-product">

                            {{-- PRODUCT IMAGE --}}
                            <div class="order-product-image">
                                @if($item->product && $item->product->image)
                                    <img
                                        src="{{ asset('storage/' . $item->product->image) }}"
                                        alt="{{ $item->product->name }}"
                                        loading="lazy"
                                    >
                                @else
                                    <i class="bi bi-image"></i>
                                @endif
                            </div>

                            {{-- PRODUCT INFORMATION --}}
                            <div class="flex-grow-1 min-width-0">
                                <div class="order-product-name">
                                    {{ $item->product->name ?? 'Product Deleted' }}
                                </div>

                                <div class="order-product-info">
                                    Qty:
                                    <strong>{{ $item->quantity }}</strong>

                                    ×

                                    ${{ number_format((float) $item->price, 2) }}
                                </div>
                            </div>

                            {{-- SUBTOTAL --}}
                            <div class="order-product-total">
                                ${{ number_format((float) $item->subtotal, 2) }}
                            </div>

                        </div>
                    @empty
                        <div class="order-empty-items">
                            <i class="bi bi-box-seam"></i>
                            <p class="mb-0">No products found.</p>
                        </div>
                    @endforelse

                </div>
            </div>

        </div>

        {{-- RIGHT: UPDATE STATUS --}}
        <div class="col-lg-5">

            <div class="order-edit-card status-update-card">

                <div class="order-edit-card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-arrow-repeat me-2"></i>
                        Update Status
                    </h5>
                </div>

                <div class="order-edit-card-body">

                    {{-- STATUS UPDATE FORM --}}
                    <form
                        action="{{ route('admin.orders.updateStatus', $order->id) }}"
                        method="POST"
                    >
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label for="status" class="form-label order-form-label">
                                Order Status
                            </label>

                            <select
                                name="status"
                                id="status"
                                class="form-select order-status-select @error('status') is-invalid @enderror"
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

                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            <small class="order-help-text d-block mt-2">
                                <i class="bi bi-info-circle me-1"></i>
                                Payment status and order status are separate.
                            </small>
                        </div>

                        {{-- STATUS FLOW --}}
                        <div class="status-flow mb-4">

                            <div class="status-flow-title">
                                <i class="bi bi-diagram-3 me-1"></i>
                                Order Flow
                            </div>

                            <div class="status-flow-item">
                                <span class="status-flow-icon pending">1</span>
                                <div>
                                    <strong>Pending</strong>
                                    <small>Order received</small>
                                </div>
                            </div>

                            <div class="status-flow-line"></div>

                            <div class="status-flow-item">
                                <span class="status-flow-icon confirmed">2</span>
                                <div>
                                    <strong>Confirmed</strong>
                                    <small>Payment verified and order accepted</small>
                                </div>
                            </div>

                            <div class="status-flow-line"></div>

                            <div class="status-flow-item">
                                <span class="status-flow-icon processing">3</span>
                                <div>
                                    <strong>Processing</strong>
                                    <small>Preparing the order</small>
                                </div>
                            </div>

                            <div class="status-flow-line"></div>

                            <div class="status-flow-item">
                                <span class="status-flow-icon shipping">4</span>
                                <div>
                                    <strong>Shipping</strong>
                                    <small>Order is on its way</small>
                                </div>
                            </div>

                            <div class="status-flow-line"></div>

                            <div class="status-flow-item">
                                <span class="status-flow-icon delivered">5</span>
                                <div>
                                    <strong>Delivered</strong>
                                    <small>Order delivered to customer</small>
                                </div>
                            </div>

                            <div class="status-cancel-note">
                                <i class="bi bi-x-circle me-1"></i>
                                Cancelled orders are terminal in the current workflow.
                            </div>
                        </div>

                        {{-- WARNING --}}
                        @if($order->payment_status !== 'paid')
                            <div class="alert alert-warning order-warning">
                                <i class="bi bi-exclamation-triangle-fill me-1"></i>

                                <strong>Payment not completed.</strong>

                                The controller should prevent confirming this order until payment is verified.
                            </div>
                        @else
                            <div class="alert alert-info order-info">
                                <i class="bi bi-info-circle-fill me-1"></i>

                                Payment is marked as paid. Update the order status according to the order workflow.
                            </div>
                        @endif

                        {{-- BUTTONS --}}
                        <div class="d-flex gap-2 order-form-actions">

                            <a
                                href="{{ route('admin.orders.show', $order->id) }}"
                                class="btn btn-outline-secondary flex-fill"
                            >
                                <i class="bi bi-arrow-left me-1"></i>
                                Cancel
                            </a>

                            <button
                                type="submit"
                                class="btn btn-primary order-update-btn flex-fill"
                            >
                                <i class="bi bi-check-lg me-1"></i>
                                Update Status
                            </button>

                        </div>

                    </form>

                </div>
            </div>

        </div>

    </div>
</div>
@endsection

@push('styles')
<style>
/* PAGE */
.order-edit-page {
    color: var(--text-main);
    animation: orderEditFade .35s ease both;
}

@keyframes orderEditFade {
    from { opacity: 0; transform: translateY(7px); }
    to { opacity: 1; transform: translateY(0); }
}

.order-edit-header { gap: 15px; }

.order-edit-title {
    color: var(--text-main);
    font-size: 22px;
    font-weight: 700;
}

.order-edit-title i {
    color: var(--primary);
    margin-right: 6px;
}

.order-edit-muted {
    color: var(--text-muted);
    font-size: 13px;
}

.order-back-btn {
    white-space: nowrap;
    border-radius: 9px;
}

/* CARDS */
.order-edit-card {
    background: var(--bg-card);
    border: 1px solid var(--border-color);
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 4px 16px rgba(15, 23, 42, .04);
    transition: box-shadow .25s ease;
}

.order-edit-card:hover {
    box-shadow: 0 8px 24px rgba(15, 23, 42, .07);
}

.order-edit-card-header {
    padding: 16px 20px;
    border-bottom: 1px solid var(--border-color);
}

.order-edit-card-header h5 {
    color: var(--text-main);
    font-size: 15px;
    font-weight: 700;
}

.order-edit-card-header i { color: var(--primary); }

.order-edit-card-body { padding: 20px; }

/* INFORMATION */
.order-edit-label {
    display: block;
    color: var(--text-muted);
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .4px;
    margin-bottom: 7px;
}

.order-edit-value {
    color: var(--text-main);
    font-size: 13px;
    font-weight: 600;
    overflow-wrap: anywhere;
}

.order-edit-total {
    color: #059669;
    font-size: 17px;
    font-weight: 800;
}

/* STATUS BADGES */
.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 10px;
    border-radius: 7px;
    font-size: 11px;
    font-weight: 700;
}

.status-paid,
.status-delivered {
    background: #d1fae5;
    color: #047857;
}

.status-unpaid,
.status-pending {
    background: #fef3c7;
    color: #b45309;
}

.status-failed,
.status-cancelled {
    background: #fee2e2;
    color: #b91c1c;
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

.status-refunded {
    background: #f3e8ff;
    color: #7e22ce;
}

.status-unknown {
    background: #e2e8f0;
    color: #475569;
}

/* PRODUCTS */
.order-product {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 13px 0;
    border-bottom: 1px solid var(--border-color);
}

.order-product:first-child { padding-top: 0; }
.order-product:last-child {
    border-bottom: 0;
    padding-bottom: 0;
}

.order-product-image {
    width: 55px;
    height: 55px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    overflow: hidden;
    border-radius: 9px;
    background: #f1f5f9;
    color: #94a3b8;
    font-size: 20px;
}

.order-product-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.min-width-0 { min-width: 0; }

.order-product-name {
    color: var(--text-main);
    font-size: 13px;
    font-weight: 700;
    overflow-wrap: anywhere;
}

.order-product-info {
    margin-top: 4px;
    color: var(--text-muted);
    font-size: 11px;
}

.order-product-total {
    color: #059669;
    font-size: 13px;
    font-weight: 800;
    white-space: nowrap;
}

.order-empty-items {
    text-align: center;
    padding: 30px 10px;
    color: var(--text-muted);
    font-size: 13px;
}

.order-empty-items i {
    display: block;
    margin-bottom: 8px;
    font-size: 27px;
}

/* FORM */
.status-update-card {
    position: sticky;
    top: 20px;
}

.order-form-label {
    color: var(--text-main);
    font-size: 13px;
}

.order-status-select {
    min-height: 45px;
    border: 1px solid var(--border-color);
    border-radius: 9px;
    background-color: var(--bg-card);
    color: var(--text-main);
    font-size: 13px;
}

.order-status-select:focus {
    border-color: #8b5cf6;
    box-shadow: 0 0 0 3px rgba(139, 92, 246, .14);
}

.order-help-text {
    color: var(--text-muted);
    font-size: 11px;
}

/* STATUS FLOW */
.status-flow {
    padding: 17px;
    border: 1px solid rgba(139, 92, 246, .16);
    border-radius: 12px;
    background: var(--primary-soft);
}

.status-flow-title {
    margin-bottom: 17px;
    color: var(--text-main);
    font-size: 13px;
    font-weight: 800;
}

.status-flow-title i { color: var(--primary); }

.status-flow-item {
    display: flex;
    align-items: center;
    gap: 11px;
    color: var(--text-main);
    font-size: 12px;
}

.status-flow-item strong {
    display: block;
    font-weight: 700;
}

.status-flow-item small {
    display: block;
    margin-top: 2px;
    color: var(--text-muted);
    font-size: 10px;
}

.status-flow-icon {
    width: 31px;
    height: 31px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    border-radius: 50%;
    color: #fff;
    font-size: 11px;
    font-weight: 800;
}

.status-flow-icon.pending { background: #d97706; }
.status-flow-icon.confirmed { background: #2563eb; }
.status-flow-icon.processing { background: #7c3aed; }
.status-flow-icon.shipping { background: #0891b2; }
.status-flow-icon.delivered { background: #059669; }

.status-flow-line {
    width: 2px;
    height: 15px;
    margin: 3px 0 3px 14px;
    background: var(--border-color);
}

.status-cancel-note {
    margin-top: 17px;
    padding-top: 12px;
    border-top: 1px solid var(--border-color);
    color: var(--text-muted);
    font-size: 11px;
}

/* ALERTS */
.order-warning,
.order-info {
    border-radius: 9px;
    font-size: 12px;
    line-height: 1.6;
}

/* BUTTONS */
.order-form-actions .btn {
    min-height: 42px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 9px;
    font-size: 12px;
    font-weight: 700;
}

.order-update-btn {
    background: linear-gradient(135deg, #7c3aed, #6d28d9);
    border-color: #7c3aed;
    transition: transform .2s ease, box-shadow .2s ease;
}

.order-update-btn:hover {
    background: linear-gradient(135deg, #6d28d9, #5b21b6);
    border-color: #6d28d9;
    transform: translateY(-1px);
    box-shadow: 0 5px 13px rgba(124, 58, 237, .2);
}

/* DARK MODE */
[data-theme="dark"] .order-edit-card {
    background: #1e293b;
    border-color: #334155;
}

[data-theme="dark"] .order-edit-card-header,
[data-theme="dark"] .order-product,
[data-theme="dark"] .status-cancel-note {
    border-color: #334155;
}

[data-theme="dark"] .order-product-image {
    background: #0f172a;
}

[data-theme="dark"] .status-paid,
[data-theme="dark"] .status-delivered {
    background: rgba(16, 185, 129, .15);
    color: #6ee7b7;
}

[data-theme="dark"] .status-unpaid,
[data-theme="dark"] .status-pending {
    background: rgba(245, 158, 11, .15);
    color: #fbbf24;
}

[data-theme="dark"] .status-failed,
[data-theme="dark"] .status-cancelled {
    background: rgba(239, 68, 68, .15);
    color: #fca5a5;
}

[data-theme="dark"] .status-confirmed {
    background: rgba(59, 130, 246, .15);
    color: #93c5fd;
}

[data-theme="dark"] .status-processing,
[data-theme="dark"] .status-refunded {
    background: rgba(167, 139, 250, .15);
    color: #c4b5fd;
}

[data-theme="dark"] .status-shipping {
    background: rgba(6, 182, 212, .15);
    color: #67e8f9;
}

[data-theme="dark"] .status-unknown {
    background: #334155;
    color: #cbd5e1;
}

[data-theme="dark"] .status-flow {
    background: rgba(139, 92, 246, .10);
    border-color: rgba(139, 92, 246, .2);
}

[data-theme="dark"] .order-status-select {
    background-color: #0f172a;
    color: #f1f5f9;
    border-color: #475569;
}

/* RESPONSIVE */
@media (max-width: 991.98px) {
    .status-update-card { position: static; }
}

@media (max-width: 768px) {
    .order-edit-header {
        align-items: flex-start !important;
    }

    .order-edit-title { font-size: 19px; }
    .order-edit-card-body { padding: 16px; }
    .order-product { gap: 9px; }
    .order-product-image {
        width: 47px;
        height: 47px;
    }

    .order-form-actions {
        flex-direction: column;
    }

    .order-form-actions .btn { width: 100%; }
}

@media (prefers-reduced-motion: reduce) {
    .order-edit-page,
    .order-edit-card,
    .order-update-btn {
        animation: none;
        transition: none;
    }
}
</style>
@endpush