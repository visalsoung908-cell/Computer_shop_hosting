@extends('layouts.app')

@section('title', $brand->name . ' Products - ComputerPro')

@section('content')

<div class="brand-products-page">

    <div class="container">

        {{-- ========================================
             TOP BAR
        ======================================== --}}

        <div class="brand-top">

            <a
                href="{{ route('website.home') }}"
                class="back-home"
            >

                <i class="fa-solid fa-arrow-left"></i>
                Back to Home

            </a>


            <a
                href="{{ route('brands.index') }}"
                class="back-home"
            >

                <i class="fa-solid fa-tags"></i>
                All Brands

            </a>

        </div>


        {{-- ========================================
             BRAND HEADER
        ======================================== --}}

        <div class="brand-header-card">

            <div class="brand-header-info">

                @if($brand->logo)

                    <img
                        src="{{ asset('storage/' . $brand->logo) }}"
                        alt="{{ $brand->name }}"
                        class="brand-header-logo"
                    >

                @else

                    <div class="brand-header-logo-placeholder">

                        <i class="fa-solid fa-tag"></i>

                    </div>

                @endif


                <div class="brand-header-text">

                    <span class="brand-header-badge">
                        Brand
                    </span>

                    <h1 class="brand-header-title">
                        {{ $brand->name }}
                    </h1>

                    @if($brand->country)

                        <p class="brand-header-country">

                            <i class="fa-solid fa-location-dot"></i>

                            {{ $brand->country }}

                        </p>

                    @endif

                </div>

            </div>


            <div class="brand-header-count">

                <span class="brand-count-number">
                    {{ $products->count() }}
                </span>

                <span class="brand-count-label">
                    {{ $products->count() == 1 ? 'Product' : 'Products' }}
                </span>

            </div>

        </div>


        {{-- ========================================
             PRODUCTS GRID
        ======================================== --}}

        <div class="row g-4">

            @forelse($products as $product)

                <div class="col-12 col-sm-6 col-lg-3">

                    <a
                        href="{{ route('website.product-detail', $product->id) }}"
                        class="product-link"
                    >

                        <div class="product-card">


                            @if($product->image)

                                <div class="product-image-box">

                                    <img
                                        src="{{ asset('products/' . $product->image) }}"
                                        alt="{{ $product->name }}"
                                        class="product-image"
                                        loading="lazy"
                                    >

                                </div>

                            @else

                                <div class="product-no-image">

                                    <i class="fa-solid fa-laptop"></i>

                                </div>

                            @endif


                            <div class="product-body">

                                <h5 class="product-name">

                                    {{ $product->name }}

                                </h5>


                                @if($product->price !== null)

                                    <div class="product-price">

                                        ${{ number_format($product->price, 2) }}

                                    </div>

                                @else

                                    <div class="product-price product-price-muted">

                                        Price unavailable

                                    </div>

                                @endif

                            </div>

                        </div>

                    </a>

                </div>

            @empty

                <div class="col-12">

                    <div class="no-products">

                        <div class="no-products-icon">

                            <i class="fa-solid fa-box-open"></i>

                        </div>

                        <h5>
                            No Products Available
                        </h5>

                        <p>

                            There are currently no products for

                            <strong>
                                {{ $brand->name }}
                            </strong>.

                        </p>

                        <a
                            href="{{ route('website.home') }}"
                            class="no-products-btn"
                        >

                            <i class="fa-solid fa-arrow-left"></i>

                            Back to Home

                        </a>

                    </div>

                </div>

            @endforelse

        </div>

    </div>

</div>

@endsection


{{-- ⭐ ប្តូរពី @section('styles') ទៅ @section('css') --}}

@section('css')

<style>

/* =========================================================
   PAGE
========================================================= */

.brand-products-page {

    background:
        linear-gradient(
            180deg,
            #f8fafc 0%,
            #eef2f7 100%
        );

    padding: 40px 0 80px;

    min-height: 100vh;

    color: #0f172a;

}


/* =========================================================
   TOP BAR
========================================================= */

.brand-top {

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 15px;

    margin-bottom: 28px;

    flex-wrap: wrap;

}


.back-home {

    display: inline-flex;

    align-items: center;

    gap: 8px;

    color: #475569;

    background: #ffffff;

    border: 1px solid #e2e8f0;

    border-radius: 10px;

    padding: 10px 16px;

    text-decoration: none;

    font-size: 14px;

    font-weight: 600;

    box-shadow:
        0 2px 6px rgba(15, 23, 42, .04);

    transition: all .25s ease;

}


.back-home:hover {

    color: #2563eb;

    border-color: #2563eb;

    background: #eff6ff;

    transform: translateY(-2px);

    box-shadow:
        0 8px 20px rgba(37, 99, 235, .15);

}


/* =========================================================
   BRAND HEADER
========================================================= */

.brand-header-card {

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 24px;

    background: #ffffff;

    border: 1px solid #e2e8f0;

    border-radius: 18px;

    padding: 28px 32px;

    margin-bottom: 32px;

    box-shadow:
        0 4px 18px rgba(15, 23, 42, .05);

    transition: all .3s ease;

    position: relative;

    overflow: hidden;

}


.brand-header-card::before {

    content: '';

    position: absolute;

    top: 0;

    left: 0;

    width: 5px;

    height: 100%;

    background:
        linear-gradient(
            180deg,
            #2563eb,
            #7c3aed
        );

}


.brand-header-info {

    display: flex;

    align-items: center;

    gap: 20px;

    flex: 1;

    min-width: 0;

}


.brand-header-logo {

    width: 76px;

    height: 76px;

    object-fit: contain;

    border-radius: 14px;

    background: #f8fafc;

    border: 1px solid #e2e8f0;

    padding: 10px;

    flex-shrink: 0;

}


.brand-header-logo-placeholder {

    width: 76px;

    height: 76px;

    display: flex;

    align-items: center;

    justify-content: center;

    background:
        linear-gradient(
            135deg,
            #eff6ff,
            #dbeafe
        );

    color: #2563eb;

    font-size: 30px;

    border-radius: 14px;

    flex-shrink: 0;

}


.brand-header-badge {

    display: inline-block;

    background: #eff6ff;

    color: #2563eb;

    font-size: 10px;

    font-weight: 700;

    text-transform: uppercase;

    letter-spacing: 1px;

    padding: 4px 10px;

    border-radius: 20px;

    margin-bottom: 8px;

}


.brand-header-title {

    font-size: 28px;

    font-weight: 800;

    color: #0f172a;

    margin: 0 0 6px;

    letter-spacing: -.5px;

    line-height: 1.15;

}


.brand-header-country {

    color: #64748b;

    font-size: 13px;

    margin: 0;

    display: flex;

    align-items: center;

    gap: 6px;

    font-weight: 500;

}


/* =========================================================
   PRODUCT COUNT
========================================================= */

.brand-header-count {

    display: flex;

    flex-direction: column;

    align-items: center;

    justify-content: center;

    background:
        linear-gradient(
            135deg,
            #2563eb,
            #4f46e5
        );

    color: #ffffff;

    border-radius: 14px;

    padding: 14px 24px;

    min-width: 110px;

    flex-shrink: 0;

    box-shadow:
        0 6px 18px rgba(37, 99, 235, .25);

}


.brand-count-number {

    font-size: 26px;

    font-weight: 800;

    line-height: 1;

}


.brand-count-label {

    font-size: 10px;

    font-weight: 700;

    text-transform: uppercase;

    letter-spacing: 1px;

    margin-top: 5px;

    opacity: .9;

}


/* =========================================================
   PRODUCT LINK
========================================================= */

.product-link {

    display: block;

    height: 100%;

    text-decoration: none;

    color: inherit;

}


/* =========================================================
   PRODUCT CARD
========================================================= */

.product-card {

    background: #ffffff;

    border: 1px solid #e2e8f0;

    border-radius: 16px;

    overflow: hidden;

    height: 100%;

    display: flex;

    flex-direction: column;

    transition:
        transform .35s cubic-bezier(.4, 0, .2, 1),
        box-shadow .35s ease,
        border-color .35s ease;

}


.product-link:hover .product-card {

    transform: translateY(-8px);

    border-color: #2563eb;

    box-shadow:
        0 18px 38px rgba(15, 23, 42, .12);

}


/* =========================================================
   PRODUCT IMAGE BOX ⭐
========================================================= */

.product-image-box {

    width: 100%;

    height: 200px;

    min-height: 200px;

    max-height: 200px;

    background: #ffffff;

    display: flex;

    align-items: center;

    justify-content: center;

    overflow: hidden;

    padding: 15px;

    box-sizing: border-box;

}


/* =========================================================
   PRODUCT IMAGE ⭐
========================================================= */

.product-image {

    display: block;

    width: 100%;

    height: 100%;

    max-width: 100%;

    max-height: 100%;

    object-fit: contain;

    object-position: center;

    transition: transform .4s ease;

}


.product-link:hover .product-image {

    transform: scale(1.05);

}


/* =========================================================
   NO IMAGE
========================================================= */

.product-no-image {

    width: 100%;

    height: 200px;

    min-height: 200px;

    max-height: 200px;

    display: flex;

    align-items: center;

    justify-content: center;

    background:
        linear-gradient(
            135deg,
            #f8fafc,
            #eef2f7
        );

    color: #cbd5e1;

    font-size: 42px;

}


/* =========================================================
   PRODUCT BODY
========================================================= */

.product-body {

    padding: 18px 20px 22px;

    flex: 1;

    display: flex;

    flex-direction: column;

    gap: 8px;

}


.product-name {

    color: #0f172a;

    font-size: 15px;

    font-weight: 700;

    line-height: 1.45;

    margin: 0;

    display: -webkit-box;

    -webkit-line-clamp: 2;

    -webkit-box-orient: vertical;

    overflow: hidden;

}


.product-price {

    color: #2563eb;

    font-size: 19px;

    font-weight: 800;

    margin: auto 0 0;

}


.product-price-muted {

    color: #94a3b8;

    font-size: 14px;

    font-weight: 600;

}


/* =========================================================
   EMPTY STATE
========================================================= */

.no-products {

    background: #ffffff;

    border: 2px dashed #cbd5e1;

    border-radius: 18px;

    padding: 80px 24px;

    text-align: center;

}


.no-products-icon {

    width: 90px;

    height: 90px;

    margin: 0 auto 18px;

    display: flex;

    align-items: center;

    justify-content: center;

    background:
        linear-gradient(
            135deg,
            #eff6ff,
            #dbeafe
        );

    color: #2563eb;

    border-radius: 50%;

    font-size: 34px;

}


.no-products h5 {

    color: #0f172a;

    font-weight: 800;

    font-size: 20px;

    margin: 0 0 8px;

}


.no-products p {

    color: #64748b;

    margin: 0 0 22px;

    font-size: 14px;

}


.no-products-btn {

    display: inline-flex;

    align-items: center;

    gap: 8px;

    padding: 11px 22px;

    background:
        linear-gradient(
            135deg,
            #2563eb,
            #4f46e5
        );

    color: #ffffff;

    text-decoration: none;

    border-radius: 10px;

    font-size: 14px;

    font-weight: 600;

    box-shadow:
        0 4px 14px rgba(37, 99, 235, .25);

}


.no-products-btn:hover {

    color: #ffffff;

    transform: translateY(-3px);

}


/* =========================================================
   TABLET
========================================================= */

@media (max-width: 992px) {

    .brand-header-title {
        font-size: 24px;
    }

    .brand-header-logo,
    .brand-header-logo-placeholder {
        width: 68px;
        height: 68px;
    }

    .brand-header-count {
        padding: 12px 20px;
        min-width: 100px;
    }

    .brand-count-number {
        font-size: 22px;
    }

    .product-image-box,
    .product-no-image {
        height: 180px;
        min-height: 180px;
        max-height: 180px;
        padding: 12px;
    }

}


/* =========================================================
   MOBILE
========================================================= */

@media (max-width: 767px) {

    .brand-products-page {
        padding: 25px 0 55px;
    }

    .brand-top {
        flex-direction: column;
        align-items: stretch;
        gap: 10px;
    }

    .back-home {
        justify-content: center;
        width: 100%;
    }

    .brand-header-card {
        flex-direction: column;
        align-items: flex-start;
        padding: 22px;
        gap: 18px;
    }

    .brand-header-card::before {
        width: 100%;
        height: 4px;
    }

    .brand-header-title {
        font-size: 20px;
    }

    .brand-header-count {
        width: 100%;
        flex-direction: row;
        justify-content: center;
        gap: 10px;
        padding: 12px;
    }

    .brand-count-number {
        font-size: 22px;
    }

    .brand-count-label {
        margin-top: 0;
    }

    .product-image-box,
    .product-no-image {
        height: 170px;
        min-height: 170px;
        max-height: 170px;
        padding: 12px;
    }

    .product-body {
        padding: 14px 16px 18px;
    }

    .product-name {
        font-size: 14px;
    }

    .product-price {
        font-size: 17px;
    }

}


/* =========================================================
   SMALL MOBILE
========================================================= */

@media (max-width: 400px) {

    .product-image-box,
    .product-no-image {
        height: 155px;
        min-height: 155px;
        max-height: 155px;
        padding: 10px;
    }

}

</style>

@endsection