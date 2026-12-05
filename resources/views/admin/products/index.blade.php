@extends('layouts.admin')

@section('title', 'Products')

@section('content')

    <div class="container-fluid py-4 products-page">

        {{-- =====================================================
        HEADER
    ====================================================== --}}

        <div class="products-header d-flex justify-content-between align-items-center mb-4">

            <div>

                <h3 class="products-title mb-1">
                    <i class="bi bi-box-seam"></i>
                    Products
                </h3>

                <p class="products-muted mb-0">
                    Manage all computer products
                </p>

            </div>


            <a href="{{ route('admin.products.create') }}" class="product-add-btn">
                <i class="bi bi-plus-lg"></i>
                Add Product
            </a>

        </div>


        {{-- =====================================================
        STATISTICS CARDS
    ====================================================== --}}

        <div class="row g-3 mb-4">

            {{-- ALL PRODUCTS --}}

            <div class="col-md-4">

                <div class="product-stat-card">

                    <div class="product-stat-body">

                        <div>

                            <p class="product-stat-label mb-1">
                                All Products
                            </p>

                            <h3 class="product-stat-number mb-0">
                                {{ $productCount }}
                            </h3>

                        </div>

                        <div class="product-stat-icon product-icon-primary">

                            <i class="bi bi-box-seam"></i>

                        </div>

                    </div>

                </div>

            </div>


            {{-- PRODUCT ACTIVE --}}

            <div class="col-md-4">

                <div class="product-stat-card">

                    <div class="product-stat-body">

                        <div>

                            <p class="product-stat-label mb-1">
                                Product Active
                            </p>

                            <h3 class="product-stat-number product-stat-success mb-0">
                                {{ $productActive }}
                            </h3>

                        </div>

                        <div class="product-stat-icon product-icon-success">

                            <i class="bi bi-check-circle-fill"></i>

                        </div>

                    </div>

                </div>

            </div>


            {{-- PRODUCT DEACTIVE --}}

            <div class="col-md-4">

                <div class="product-stat-card">

                    <div class="product-stat-body">

                        <div>

                            <p class="product-stat-label mb-1">
                                Product Deactive
                            </p>

                            <h3 class="product-stat-number product-stat-danger mb-0">
                                {{ $productDeactive }}
                            </h3>

                        </div>

                        <div class="product-stat-icon product-icon-danger">

                            <i class="bi bi-x-circle-fill"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- =====================================================
        SUCCESS MESSAGE
    ====================================================== --}}

        @if (session('success'))
            <div class="alert products-alert alert-dismissible fade show">

                <i class="bi bi-check-circle-fill"></i>

                <span>
                    {{ session('success') }}
                </span>

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>

            </div>
        @endif


        {{-- =====================================================
        MAIN CARD
    ====================================================== --}}

        <div class="products-card">

            <div class="products-card-body">


                {{-- =================================================
                SEARCH
            ================================================== --}}

                <div class="products-search-row mb-4">

                    <div class="products-search-box">

                        <span class="products-search-icon">
                            <i class="bi bi-search"></i>
                        </span>

                        <input type="text" id="searchProduct" class="products-search-input"
                            placeholder="Search product, SKU, brand, category..." autocomplete="off">

                    </div>

                </div>


                {{-- =================================================
                TABLE
            ================================================== --}}

                <div class="products-table-wrapper">

                    <table class="products-table" id="productTable">

                        <thead>

                            <tr>

                                <th class="col-number">#</th>

                                <th class="col-image">
                                    Image
                                </th>

                                <th>
                                    SKU
                                </th>

                                <th>
                                    Product
                                </th>

                                <th>
                                    Brand
                                </th>

                                <th>
                                    Category
                                </th>

                                <th>
                                    Model
                                </th>

                                {{-- COST PRICE --}}

                                <th>
                                    Cost Price
                                </th>

                                {{-- SELLING PRICE --}}

                                <th>
                                    Selling Price
                                </th>

                                {{-- PROFIT --}}

                                <th>
                                    Profit
                                </th>

                                <th>
                                    Stock
                                </th>

                                <th>
                                    Status
                                </th>

                                <th class="text-center col-action">
                                    Action
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                            @forelse($products as $product)
                                <tr>

                                    {{-- =================================================
                                NUMBER
                            ================================================== --}}

                                    <td>

                                        <span class="product-number">
                                            {{ $loop->iteration }}
                                        </span>

                                    </td>


                                    {{-- =================================================
                                IMAGE
                            ================================================== --}}

                                    <td>

                                        @if ($product->image)
                                            <img src="{{ asset('products/' . $product->image) }}" alt="{{ $product->name }}"
                                                class="product-image" loading="lazy">
                                        @else
                                            <div class="product-image-empty">

                                                <i class="bi bi-image"></i>

                                            </div>
                                        @endif

                                    </td>


                                    {{-- =================================================
                                SKU
                            ================================================== --}}

                                    <td>

                                        <span class="product-sku">
                                            {{ $product->Sku ?? '-' }}
                                        </span>

                                    </td>


                                    {{-- =================================================
                                PRODUCT NAME
                            ================================================== --}}

                                    <td>

                                        <div class="product-name-wrapper">

                                            <strong class="product-name">

                                                {{ $product->name }}

                                            </strong>

                                        </div>

                                    </td>


                                    {{-- =================================================
                                BRAND
                            ================================================== --}}

                                    <td>

                                        <span class="product-text">

                                            {{ $product->brand->name ?? '-' }}

                                        </span>

                                    </td>


                                    {{-- =================================================
                                CATEGORY
                            ================================================== --}}

                                    <td>

                                        <span class="product-text">

                                            {{ $product->category->name ?? '-' }}

                                        </span>

                                    </td>


                                    {{-- =================================================
                                MODEL
                            ================================================== --}}

                                    <td>

                                        <span class="product-text">

                                            {{ $product->model->name ?? '-' }}

                                        </span>

                                    </td>


                                    {{-- =================================================
                                COST PRICE
                            ================================================== --}}

                                    <td>

                                        <strong class="product-cost-price">

                                            ${{ number_format($product->cost_price ?? 0, 2) }}

                                        </strong>

                                    </td>


                                    {{-- =================================================
                                SELLING PRICE
                            ================================================== --}}

                                    <td>

                                        <strong class="product-price">

                                            ${{ number_format($product->price ?? 0, 2) }}

                                        </strong>

                                    </td>


                                    {{-- =================================================
                                PROFIT
                            ================================================== --}}

                                    <td>

                                        @php

                                            $costPrice = (float) ($product->cost_price ?? 0);

                                            $sellingPrice = (float) ($product->price ?? 0);

                                            $profit = $sellingPrice - $costPrice;

                                        @endphp


                                        @if ($profit > 0)
                                            <strong class="product-profit product-profit-positive">

                                                +${{ number_format($profit, 2) }}

                                            </strong>
                                        @elseif($profit < 0)
                                            <strong class="product-profit product-profit-negative">

                                                -${{ number_format(abs($profit), 2) }}

                                            </strong>
                                        @else
                                            <strong class="product-profit product-profit-zero">

                                                $0.00

                                            </strong>
                                        @endif

                                    </td>


                                    {{-- =================================================
                                STOCK
                            ================================================== --}}

                                    <td>

                                        @if ($product->stock > 0)
                                            <span class="product-stock product-stock-in">

                                                <i class="bi bi-check2"></i>

                                                {{ $product->stock }}

                                            </span>
                                        @else
                                            <span class="product-stock product-stock-out">

                                                <i class="bi bi-x"></i>

                                                Out

                                            </span>
                                        @endif

                                    </td>


                                    {{-- =================================================
                                STATUS
                            ================================================== --}}

                                    <td>

                                        @if ($product->status === 'active')
                                            <span class="product-status product-status-active">

                                                <span class="status-dot"></span>

                                                Active

                                            </span>
                                        @else
                                            <span class="product-status product-status-deactive">

                                                <span class="status-dot"></span>

                                                Deactive

                                            </span>
                                        @endif

                                    </td>


                                    {{-- =================================================
                                ACTIONS
                            ================================================== --}}

                                    <td class="text-center">

                                        <div class="product-actions">

                                            {{-- VIEW --}}




                                            {{-- EDIT --}}

                                            <a href="{{ route('admin.products.edit', $product->id) }}"
                                                class="product-action-btn product-action-edit" title="Edit Product">

                                                <i class="bi bi-pencil"></i>

                                            </a>


                                            {{-- DELETE --}}

                                            <form action="{{ route('admin.products.destroy', $product->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this product?')">

                                                @csrf

                                                @method('DELETE')

                                                <button type="submit" class="product-action-btn product-action-delete"
                                                    title="Delete Product">

                                                    <i class="bi bi-trash"></i>

                                                </button>

                                            </form>

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="14" class="text-center">

                                        <div class="products-empty">

                                            <div class="products-empty-icon">

                                                <i class="bi bi-box-seam"></i>

                                            </div>

                                            <h6 class="products-empty-title">
                                                No Products Found
                                            </h6>

                                            <p class="products-empty-text">
                                                There are no products available.
                                            </p>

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
        .products-page {

            color: var(--text-main);

            animation: productsPageFade .4s ease both;

        }


        @keyframes productsPageFade {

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

        .products-header {

            gap: 20px;

        }


        .products-title {

            color: var(--text-main);

            font-size: 22px;

            font-weight: 700;

            letter-spacing: -.2px;

        }


        .products-title i {

            color: var(--primary);

            margin-right: 6px;

        }


        .products-muted {

            color: var(--text-muted);

            font-size: 13px;

        }


        /* =========================================================
       ADD BUTTON
    ========================================================= */

        .product-add-btn {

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


        .product-add-btn:hover {

            background: #4338ca;

            color: #fff;

            transform: translateY(-2px);

        }


        /* =========================================================
       STAT CARD
    ========================================================= */

        .product-stat-card {

            background: var(--bg-card);

            border: 1px solid var(--border-color);

            border-radius: 14px;

            overflow: hidden;

            box-shadow: 0 4px 16px rgba(15, 23, 42, .04);

            transition: all .3s ease;

        }


        .product-stat-card:hover {

            transform: translateY(-3px);

            box-shadow: 0 8px 24px rgba(15, 23, 42, .08);

        }


        .product-stat-body {

            display: flex;

            align-items: center;

            justify-content: space-between;

            padding: 20px 22px;

        }


        .product-stat-label {

            color: var(--text-muted);

            font-size: 13px;

            font-weight: 500;

        }


        .product-stat-number {

            color: var(--text-main);

            font-size: 26px;

            font-weight: 700;

        }


        .product-stat-success {

            color: #059669;

        }


        .product-stat-danger {

            color: #dc2626;

        }


        /* =========================================================
       STAT ICON
    ========================================================= */

        .product-stat-icon {

            width: 54px;

            height: 54px;

            display: flex;

            align-items: center;

            justify-content: center;

            border-radius: 50%;

            font-size: 22px;

        }


        .product-icon-primary {

            background: rgba(79, 70, 229, .12);

            color: #4f46e5;

        }


        .product-icon-success {

            background: rgba(34, 197, 94, .12);

            color: #16a34a;

        }


        .product-icon-danger {

            background: rgba(239, 68, 68, .12);

            color: #dc2626;

        }


        /* =========================================================
       ALERT
    ========================================================= */

        .products-alert {

            display: flex;

            align-items: center;

            gap: 9px;

            background: #ecfdf5;

            color: #065f46;

            border: 1px solid #a7f3d0;

            border-radius: 10px;

            font-size: 13px;

        }


        /* =========================================================
       MAIN CARD
    ========================================================= */

        .products-card {

            background: var(--bg-card);

            border: 1px solid var(--border-color);

            border-radius: 14px;

            overflow: hidden;

            box-shadow: 0 4px 16px rgba(15, 23, 42, .04);

        }


        .products-card-body {

            padding: 20px;

        }


        /* =========================================================
       SEARCH
    ========================================================= */

        .products-search-box {

            width: 100%;

            max-width: 400px;

            height: 42px;

            display: flex;

            align-items: center;

            background: var(--bg-card);

            border: 1px solid var(--border-color);

            border-radius: 10px;

            overflow: hidden;

        }


        .products-search-box:focus-within {

            border-color: var(--primary);

            box-shadow: 0 0 0 3px var(--primary-soft);

        }


        .products-search-icon {

            width: 42px;

            height: 42px;

            display: flex;

            align-items: center;

            justify-content: center;

            color: var(--text-muted);

        }


        .products-search-input {

            width: 100%;

            height: 42px;

            padding: 0 12px 0 0;

            border: 0;

            outline: none;

            background: transparent;

            color: var(--text-main);

            font-size: 13px;

        }


        .products-search-input::placeholder {

            color: var(--text-muted);

        }


        /* =========================================================
       TABLE
    ========================================================= */

        .products-table-wrapper {

            width: 100%;

            overflow-x: auto;

            border-radius: 10px;

            scrollbar-width: thin;

        }


        .products-table {

            width: 100%;

            min-width: 1450px;

            border-collapse: separate;

            border-spacing: 0;

            color: var(--text-main);

        }


        .products-table thead {

            background: #f8fafc;

        }


        .products-table th {

            padding: 12px;

            color: #64748b;

            font-size: 11px;

            font-weight: 700;

            text-transform: uppercase;

            letter-spacing: .4px;

            white-space: nowrap;

            border-bottom: 1px solid #e5e7eb;

        }


        .products-table td {

            padding: 10px 12px;

            border-bottom: 1px solid #eef2f7;

            vertical-align: middle;

            font-size: 13px;

        }


        .products-table tbody tr {

            transition: background-color .2s ease;

        }


        .products-table tbody tr:hover {

            background: #f8fafc;

        }


        .products-table tbody tr:last-child td {

            border-bottom: 0;

        }


        /* =========================================================
       COLUMN WIDTH
    ========================================================= */

        .col-number {

            width: 50px;

        }


        .col-image {

            width: 70px;

        }


        .col-action {

            width: 120px;

        }


        /* =========================================================
       NUMBER
    ========================================================= */

        .product-number {

            color: var(--text-muted);

            font-size: 12px;

            font-weight: 600;

        }


        /* =========================================================
       IMAGE
    ========================================================= */

        .product-image {

            width: 42px;

            height: 42px;

            display: block;

            object-fit: cover;

            border-radius: 8px;

            border: 1px solid #e5e7eb;

            background: #f8fafc;

        }


        .product-image-empty {

            width: 42px;

            height: 42px;

            display: flex;

            align-items: center;

            justify-content: center;

            border-radius: 8px;

            background: #f1f5f9;

            color: #94a3b8;

            font-size: 15px;

        }


        /* =========================================================
       SKU
    ========================================================= */

        .product-sku {

            display: inline-flex;

            align-items: center;

            padding: 4px 8px;

            border-radius: 6px;

            background: #f1f5f9;

            color: #475569;

            font-size: 11px;

            font-weight: 600;

            white-space: nowrap;

        }


        /* =========================================================
       PRODUCT
    ========================================================= */

        .product-name-wrapper {

            max-width: 200px;

        }


        .product-name {

            display: block;

            overflow: hidden;

            color: #1e293b;

            font-size: 13px;

            font-weight: 600;

            white-space: nowrap;

            text-overflow: ellipsis;

        }


        .product-text {

            color: #475569;

            font-size: 12px;

            white-space: nowrap;

        }


        /* =========================================================
       COST PRICE
    ========================================================= */

        .product-cost-price {

            color: #f59e0b;

            font-size: 13px;

            white-space: nowrap;

        }


        /* =========================================================
       SELLING PRICE
    ========================================================= */

        .product-price {

            color: #059669;

            font-size: 13px;

            white-space: nowrap;

        }


        /* =========================================================
       PROFIT
    ========================================================= */

        .product-profit {

            font-size: 13px;

            white-space: nowrap;

        }


        .product-profit-positive {

            color: #16a34a;

        }


        .product-profit-negative {

            color: #dc2626;

        }


        .product-profit-zero {

            color: #64748b;

        }


        /* =========================================================
       STOCK
    ========================================================= */

        .product-stock {

            display: inline-flex;

            align-items: center;

            justify-content: center;

            gap: 4px;

            padding: 4px 8px;

            border-radius: 6px;

            font-size: 11px;

            font-weight: 700;

            white-space: nowrap;

        }


        .product-stock-in {

            background: #d1fae5;

            color: #047857;

        }


        .product-stock-out {

            background: #fee2e2;

            color: #b91c1c;

        }


        /* =========================================================
       STATUS
    ========================================================= */

        .product-status {

            display: inline-flex;

            align-items: center;

            gap: 5px;

            padding: 4px 8px;

            border-radius: 6px;

            font-size: 11px;

            font-weight: 700;

            white-space: nowrap;

        }


        .status-dot {

            width: 5px;

            height: 5px;

            border-radius: 50%;

            background: currentColor;

        }


        .product-status-active {

            background: #d1fae5;

            color: #047857;

        }


        .product-status-deactive {

            background: #e2e8f0;

            color: #475569;

        }


        /* =========================================================
       ACTION
    ========================================================= */

        .product-actions {

            display: inline-flex;

            align-items: center;

            justify-content: center;

            gap: 5px;

        }


        .product-actions form {

            margin: 0;

            padding: 0;

        }


        .product-action-btn {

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

            transition: all .2s ease;

        }


        .product-action-btn:hover {

            transform: translateY(-2px);

        }


        .product-action-view {

            color: #0891b2;

            border-color: #a5f3fc;

        }


        .product-action-view:hover {

            background: #cffafe;

            color: #0e7490;

        }


        .product-action-edit {

            color: #4f46e5;

            border-color: #c7d2fe;

        }


        .product-action-edit:hover {

            background: #e0e7ff;

            color: #4338ca;

        }


        .product-action-delete {

            color: #dc2626;

            border-color: #fecaca;

            cursor: pointer;

        }


        .product-action-delete:hover {

            background: #fee2e2;

            color: #b91c1c;

        }


        /* =========================================================
       EMPTY
    ========================================================= */

        .products-empty {

            padding: 55px 20px;

        }


        .products-empty-icon {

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

        }


        .products-empty-title {

            margin: 0 0 5px;

            color: var(--text-main);

            font-size: 14px;

            font-weight: 600;

        }


        .products-empty-text {

            margin: 0;

            color: var(--text-muted);

            font-size: 12px;

        }


        /* =========================================================
       SEARCH HIDDEN
    ========================================================= */

        .products-table tbody tr.search-hidden {

            display: none;

        }


        /* =========================================================
       DARK MODE
    ========================================================= */

        [data-theme="dark"] .product-stat-card,
        [data-theme="dark"] .products-card {

            background: #1e293b;

            border-color: #334155;

        }


        [data-theme="dark"] .products-search-box {

            background: #0f172a;

            border-color: #334155;

        }


        [data-theme="dark"] .products-search-input {

            color: #f1f5f9;

        }


        [data-theme="dark"] .products-table {

            color: #f1f5f9;

        }


        [data-theme="dark"] .products-table thead {

            background: #0b1120;

        }


        [data-theme="dark"] .products-table th {

            color: #94a3b8;

            border-color: #334155;

        }


        [data-theme="dark"] .products-table td {

            border-color: #334155;

        }


        [data-theme="dark"] .products-table tbody tr:hover {

            background: rgba(99, 102, 241, .10);

        }


        [data-theme="dark"] .product-name {

            color: #f1f5f9;

        }


        [data-theme="dark"] .product-text {

            color: #cbd5e1;

        }


        [data-theme="dark"] .product-cost-price {

            color: #fbbf24;

        }


        [data-theme="dark"] .product-price {

            color: #6ee7b7;

        }


        [data-theme="dark"] .product-profit-positive {

            color: #4ade80;

        }


        [data-theme="dark"] .product-profit-negative {

            color: #f87171;

        }


        [data-theme="dark"] .product-profit-zero {

            color: #94a3b8;

        }


        [data-theme="dark"] .product-sku {

            background: #334155;

            color: #cbd5e1;

        }


        /* =========================================================
       RESPONSIVE
    ========================================================= */

        @media (max-width: 768px) {

            .products-header {

                align-items: flex-start !important;

                flex-direction: column;

                gap: 15px;

            }


            .products-title {

                font-size: 20px;

            }


            .product-add-btn {

                width: 100%;

            }


            .products-search-box {

                max-width: 100%;

            }


            .products-card-body {

                padding: 14px;

            }


            .product-stat-body {

                padding: 16px 18px;

            }


            .product-stat-number {

                font-size: 22px;

            }

        }
    </style>
@endpush


{{-- =========================================================
    JAVASCRIPT
========================================================= --}}

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const searchInput =
                document.getElementById('searchProduct');

            const table =
                document.getElementById('productTable');


            if (!searchInput || !table) {

                return;

            }


            const rows =
                Array.from(
                    table.querySelectorAll('tbody tr')
                );


            searchInput.addEventListener('input', function() {

                const value =
                    this.value
                    .toLowerCase()
                    .trim();


                rows.forEach(function(row) {

                    const rowText =
                        row.innerText
                        .toLowerCase();


                    if (rowText.includes(value)) {

                        row.classList.remove('search-hidden');

                    } else {

                        row.classList.add('search-hidden');

                    }

                });

            });

        });
    </script>
@endpush
