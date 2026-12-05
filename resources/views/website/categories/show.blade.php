@extends('layouts.app')

@section('title', $category->name . ' Products - ComputerPro')

@section('content')

<style>
    /* =========================
       PAGE
    ========================= */

    .category-products-page {
        background: #f8fafc;
        padding: 35px 0 70px;
        min-height: 100vh;
    }


    /* =========================
       SCROLL ANIMATION
    ========================= */

    .scroll-reveal {
        opacity: 0;
        transform: translateY(45px);
        transition:
            opacity 0.7s ease,
            transform 0.7s ease;
    }

    .scroll-left {
        opacity: 0;
        transform: translateX(-50px);
        transition:
            opacity 0.7s ease,
            transform 0.7s ease;
    }

    .scroll-right {
        opacity: 0;
        transform: translateX(50px);
        transition:
            opacity 0.7s ease,
            transform 0.7s ease;
    }

    .scroll-zoom {
        opacity: 0;
        transform: scale(0.90);
        transition:
            opacity 0.7s ease,
            transform 0.7s ease;
    }

    .scroll-reveal.show,
    .scroll-left.show,
    .scroll-right.show,
    .scroll-zoom.show {
        opacity: 1;
        transform: translate(0) scale(1);
    }


    /* =========================
       CATEGORY TOP
    ========================= */

    .category-top {
        margin-bottom: 30px;
    }


    .back-home {
        display: inline-flex;
        align-items: center;
        gap: 8px;

        color: #475569;
        background: #ffffff;

        border: 1px solid #e2e8f0;
        border-radius: 9px;

        padding: 9px 15px;

        text-decoration: none;

        font-size: 14px;
        font-weight: 600;

        transition: all 0.3s ease;
    }

    .back-home:hover {
        color: #2563eb;
        border-color: #2563eb;
        transform: translateX(-3px);
    }


    /* =========================
       HEADING
    ========================= */

    .products-heading {
        margin-bottom: 30px;
    }


    .products-heading h1 {
        font-size: 30px;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 7px;
    }


    .products-heading p {
        color: #64748b;
        font-size: 14px;
        margin: 0;
    }


    .products-count {
        display: inline-block;

        background: #eff6ff;
        color: #2563eb;

        padding: 7px 13px;

        border-radius: 20px;

        font-size: 13px;
        font-weight: 700;

        margin-top: 12px;
    }


    /* =========================
       PRODUCT LINK
    ========================= */

    .product-link {
        display: block;
        height: 100%;

        text-decoration: none;
        color: inherit;
    }


    /* =========================
       PRODUCT CARD
    ========================= */

    .product-card {
        background: #ffffff;

        border: 1px solid #e2e8f0;
        border-radius: 14px;

        overflow: hidden;

        height: 100%;

        transition:
            transform 0.3s ease,
            border-color 0.3s ease,
            box-shadow 0.3s ease;
    }


    .product-link:hover .product-card {
        transform: translateY(-6px);

        border-color: #2563eb;

        box-shadow:
            0 12px 28px rgba(15, 23, 42, 0.10);
    }


    /* =========================
       PRODUCT IMAGE
    ========================= */

    .product-image-box {
        height: 190px;

        background: #ffffff;

        display: flex;
        align-items: center;
        justify-content: center;

        overflow: hidden;
    }


    .product-image {
        width: 100%;
        height: 100%;

        object-fit: contain;

        padding: 18px;

        transition: transform 0.4s ease;
    }


    .product-link:hover .product-image {
        transform: scale(1.06);
    }


    .product-no-image {
        height: 190px;

        background: #f8fafc;

        display: flex;
        align-items: center;
        justify-content: center;
    }


    .product-no-image i {
        color: #cbd5e1;
    }


    /* =========================
       PRODUCT BODY
    ========================= */

    .product-body {
        padding: 16px 18px 18px;
    }


    .product-name {
        color: #0f172a;

        font-size: 16px;
        font-weight: 700;

        line-height: 1.4;

        margin: 0 0 8px;

        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;

        overflow: hidden;
    }


    .product-price {
        color: #2563eb;

        font-size: 19px;
        font-weight: 800;

        margin: 0;
    }


    /* =========================
       NO PRODUCTS
    ========================= */

    .no-products {
        background: #ffffff;

        border: 1px dashed #cbd5e1;
        border-radius: 14px;

        padding: 70px 20px;

        text-align: center;
    }


    .no-products i {
        color: #94a3b8;
        margin-bottom: 15px;
    }


    .no-products h5 {
        color: #334155;
        font-weight: 700;

        margin-bottom: 7px;
    }


    .no-products p {
        color: #64748b;
        margin: 0;
    }


    /* =========================
       PRODUCT STAGGER
    ========================= */

    .product-item:nth-child(1) {
        transition-delay: 0.05s;
    }

    .product-item:nth-child(2) {
        transition-delay: 0.10s;
    }

    .product-item:nth-child(3) {
        transition-delay: 0.15s;
    }

    .product-item:nth-child(4) {
        transition-delay: 0.20s;
    }

    .product-item:nth-child(5) {
        transition-delay: 0.25s;
    }

    .product-item:nth-child(6) {
        transition-delay: 0.30s;
    }

    .product-item:nth-child(7) {
        transition-delay: 0.35s;
    }

    .product-item:nth-child(8) {
        transition-delay: 0.40s;
    }

    .product-item:nth-child(9) {
        transition-delay: 0.45s;
    }

    .product-item:nth-child(10) {
        transition-delay: 0.50s;
    }

    .product-item:nth-child(11) {
        transition-delay: 0.55s;
    }

    .product-item:nth-child(12) {
        transition-delay: 0.60s;
    }


    /* =========================
       MOBILE
    ========================= */

    @media (max-width: 767px) {

        .category-products-page {
            padding: 25px 0 50px;
        }


        .products-heading h1 {
            font-size: 25px;
        }


        .product-image-box,
        .product-no-image {
            height: 170px;
        }


        .product-body {
            padding: 14px;
        }


        .product-name {
            font-size: 15px;
        }


        .product-price {
            font-size: 17px;
        }
    }


    /* =========================
       REDUCED MOTION
    ========================= */

    @media (prefers-reduced-motion: reduce) {

        .scroll-reveal,
        .scroll-left,
        .scroll-right,
        .scroll-zoom {
            opacity: 1;
            transform: none;
            transition: none;
        }

        .product-item {
            transition-delay: 0s !important;
        }
    }
</style>


<div class="category-products-page">

    <div class="container">


        {{-- =========================
             BACK TO HOME
        ========================== --}}

        <div class="category-top scroll-left">

            <a
                href="{{ route('website.home') }}"
                class="back-home"
            >

                <i class="fa-solid fa-arrow-left"></i>

                Back to Home

            </a>

        </div>


        {{-- =========================
             CATEGORY HEADING
        ========================== --}}

        <div class="products-heading scroll-reveal">

            <h1>
                {{ $category->name }} Products
            </h1>

            <p>
                Explore products from {{ $category->name }}
            </p>

            <span class="products-count">
                {{ $products->count() }} Products
            </span>

        </div>


        {{-- =========================
             PRODUCTS
        ========================== --}}

        <div class="row g-4">

            @forelse($products as $product)

                <div class="col-12 col-sm-6 col-lg-3 product-item scroll-reveal">


                    {{-- Whole Card Clickable --}}

                    <a
                        href="{{ route('website.product-detail', $product->id) }}"
                        class="product-link"
                    >

                        <div class="product-card">


                            {{-- =========================
                                 PRODUCT IMAGE
                            ========================== --}}

                            @if($product->image)

                                <div class="product-image-box">

                                    <img
                                        src="{{ asset('products/' . $product->image) }}"
                                        alt="{{ $product->name }}"
                                        class="product-image"
                                    >

                                </div>

                            @else

                                <div class="product-no-image">

                                    <i class="fa-solid fa-laptop fa-3x"></i>

                                </div>

                            @endif


                            {{-- =========================
                                 PRODUCT INFO
                            ========================== --}}

                            <div class="product-body">

                                <h5 class="product-name">
                                    {{ $product->name }}
                                </h5>


                                @if($product->price !== null)

                                    <div class="product-price">

                                        ${{ number_format($product->price, 2) }}

                                    </div>

                                @else

                                    <div class="product-price">
                                        Price unavailable
                                    </div>

                                @endif

                            </div>

                        </div>

                    </a>

                </div>


            @empty


                {{-- =========================
                     EMPTY
                ========================== --}}

                <div class="col-12">

                    <div class="no-products scroll-zoom">

                        <i class="fa-solid fa-box-open fa-3x"></i>

                        <h5>
                            No Products Available
                        </h5>

                        <p>
                            There are currently no products
                            for {{ $category->name }}.
                        </p>

                    </div>

                </div>


            @endforelse

        </div>

    </div>

</div>


<script>
    document.addEventListener('DOMContentLoaded', function () {

        const animatedElements = document.querySelectorAll(
            '.scroll-reveal, .scroll-left, .scroll-right, .scroll-zoom'
        );

        if (!('IntersectionObserver' in window)) {

            animatedElements.forEach(function (element) {
                element.classList.add('show');
            });

            return;
        }


        const observer = new IntersectionObserver(
            function (entries) {

                entries.forEach(function (entry) {

                    if (entry.isIntersecting) {

                        entry.target.classList.add('show');

                    } else {

                        /*
                         * Remove this part if you want
                         * animation to happen only once.
                         */

                        entry.target.classList.remove('show');

                    }

                });

            },
            {
                threshold: 0.12
            }
        );


        animatedElements.forEach(function (element) {

            observer.observe(element);

        });

    });
</script>

@endsection