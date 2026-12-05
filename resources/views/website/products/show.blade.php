@extends('layouts.app')

@section('title', $product->name . ' - ComputerPro')


@section('content')

    {{-- ========================================================= --}}
    {{-- PRODUCT DETAIL --}}
    {{-- ========================================================= --}}

    <section class="product-detail-section">

        <div class="container">

            {{-- ================================================= --}}
            {{-- BREADCRUMB --}}
            {{-- ================================================= --}}

            <div class="product-breadcrumb scroll-reveal">

                <a href="{{ route('website.home') }}">
                    Home
                </a>

                <span>
                    /
                </span>

                <a href="{{ route('website.products.index2') }}">
                    Products
                </a>

                <span>
                    /
                </span>

                <span class="current">
                    {{ $product->name }}
                </span>

            </div>


            {{-- ================================================= --}}
            {{-- PRODUCT DETAIL CARD --}}
            {{-- ================================================= --}}

            <div class="product-detail-card">

                {{-- ============================================= --}}
                {{-- PRODUCT IMAGE --}}
                {{-- ============================================= --}}

                <div class="product-detail-image-wrapper scroll-left">

                    <div class="product-detail-image">

                        @if (!empty($product->image))
                            <img src="{{ asset('products/' . $product->image) }}" alt="{{ $product->name }}">
                        @else
                            <div class="no-product-image">

                                <i class="fa-solid fa-laptop"></i>

                                <span>
                                    No Image
                                </span>

                            </div>
                        @endif

                    </div>


                    {{-- STATUS --}}
                    @if ($product->status === 'active')
                        <div class="product-status active">

                            <i class="fa-solid fa-circle-check"></i>

                            Available

                        </div>
                    @else
                        <div class="product-status inactive">

                            <i class="fa-solid fa-circle-xmark"></i>

                            Unavailable

                        </div>
                    @endif

                </div>



                {{-- ============================================= --}}
                {{-- PRODUCT INFORMATION --}}
                {{-- ============================================= --}}

                <div class="product-detail-info scroll-right">

                    {{-- BRAND --}}
                    @if ($product->brand)
                        <div class="product-brand">

                            <i class="fa-solid fa-tag"></i>

                            {{ $product->brand->name }}

                        </div>
                    @endif


                    {{-- PRODUCT NAME --}}
                    <h1 class="product-detail-title">

                        {{ $product->name }}

                    </h1>


                    {{-- SKU --}}
                    @if (!empty($product->Sku))
                        <div class="product-sku">

                            SKU:
                            <strong>
                                {{ $product->Sku }}
                            </strong>

                        </div>
                    @endif


                    {{-- RATING PLACEHOLDER --}}
                    <div class="product-rating">

                        <span class="stars">

                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-regular fa-star"></i>

                        </span>

                        <span class="rating-text">

                            Product

                        </span>

                    </div>


                    {{-- PRICE --}}
                    <div class="product-detail-price">

                        ${{ number_format((float) $product->price, 2) }}

                    </div>


                    {{-- STOCK --}}
                    <div class="product-stock">

                        @if ($product->stock > 0)
                            <span class="stock-available">

                                <i class="fa-solid fa-box"></i>

                                {{ $product->stock }}
                                items available

                            </span>
                        @else
                            <span class="stock-out">

                                <i class="fa-solid fa-circle-xmark"></i>

                                Out of Stock

                            </span>
                        @endif

                    </div>


                    {{-- DESCRIPTION --}}
                    @if (!empty($product->description))
                        <div class="product-description">

                            <h5>
                                Description
                            </h5>

                            <p>
                                {{ $product->description }}
                            </p>

                        </div>
                    @endif


                    {{-- PRODUCT INFORMATION --}}
                    <div class="product-meta">

                        {{-- BRAND --}}
                        @if ($product->brand)
                            <div class="meta-item">

                                <span>
                                    Brand
                                </span>

                                <strong>

                                    {{ $product->brand->name }}

                                </strong>

                            </div>
                        @endif


                        {{-- CATEGORY --}}
                        @if ($product->category)
                            <div class="meta-item">

                                <span>
                                    Category
                                </span>

                                <strong>

                                    {{ $product->category->name }}

                                </strong>

                            </div>
                        @endif


                        {{-- MODEL --}}
                        @if ($product->model)
                            <div class="meta-item">

                                <span>
                                    Model
                                </span>

                                <strong>

                                    {{ $product->model->name }}

                                </strong>

                            </div>
                        @endif

                    </div>


                    {{-- ================================================= --}}
                    {{-- ACTION AREA --}}
                    {{-- ================================================= --}}

                    @if ($product->stock > 0)
                        <div class="product-actions">

                            {{-- QUANTITY --}}
                            <div class="quantity-wrapper">

                                <span class="quantity-label">

                                    Quantity

                                </span>


                                <div class="quantity-control">

                                    <button type="button" onclick="decreaseQuantity()">

                                        <i class="fa-solid fa-minus"></i>

                                    </button>


                                    <input type="number" id="quantity" value="1" min="1"
                                        max="{{ $product->stock }}" readonly>


                                    <button type="button" onclick="increaseQuantity()">

                                        <i class="fa-solid fa-plus"></i>

                                    </button>

                                </div>

                            </div>


                            {{-- BUTTONS --}}
                            <div class="action-buttons">

                                {{-- ADD TO CART --}}
                                <button type="button" class="add-cart-btn" id="addCartButton" onclick="addToCart()">

                                    <i class="fa-solid fa-cart-shopping"></i>

                                    <span>
                                        Add to Cart
                                    </span>

                                </button>


                                {{-- WISHLIST --}}
                                @php

                                    $wishlist = session('wishlist', []);

                                    $isWishlisted = isset($wishlist[$product->id]);

                                @endphp


                                <button type="button" class="wishlist-btn {{ $isWishlisted ? 'active' : '' }}"
                                    id="wishlistButton" onclick="addWishlist()" title="Wishlist">

                                    <i class="{{ $isWishlisted ? 'fa-solid' : 'fa-regular' }} fa-heart"
                                        id="wishlistIcon"></i>

                                </button>

                            </div>

                        </div>
                    @else
                        <div class="out-of-stock-message">

                            <i class="fa-solid fa-circle-exclamation"></i>

                            This product is currently out of stock.

                        </div>
                    @endif

                </div>

            </div>

        </div>

    </section>



    {{-- ========================================================= --}}
    {{-- SIMILAR PRODUCTS --}}
    {{-- ========================================================= --}}

    @if ($similarProducts->count() > 0)

        <section class="similar-products-section">

            <div class="container">

                {{-- HEADER --}}
                <div class="similar-header scroll-reveal">

                    <div>

                        <span class="section-small-title">

                            YOU MAY ALSO LIKE

                        </span>

                        <h2>

                            Similar Items

                        </h2>

                    </div>


                    <a href="{{ route('website.products.index') }}" class="view-all-products">

                        View All

                        <i class="fa-solid fa-arrow-right"></i>

                    </a>

                </div>


                {{-- PRODUCT GRID --}}
                <div class="similar-products-grid">

                    @foreach ($similarProducts as $index => $similar)
                        <div class="similar-product-card scroll-zoom" style="--delay: {{ $index * 0.08 }}s;">

                            {{-- IMAGE --}}
                            <div class="similar-product-image">

                                <a
                                    href="{{ route('website.product-detail', $similar->id) }}">

                                    @if (!empty($similar->image))
                                        <img src="{{ asset('products/' . $similar->image) }}"
                                            alt="{{ $similar->name }}">
                                    @else
                                        <i class="fa-solid fa-laptop"></i>
                                    @endif

                                </a>


                                {{-- WISHLIST --}}
                                @php

                                    $similarWishlist = session('wishlist', []);

                                    $similarIsWishlisted = isset($similarWishlist[$similar->id]);

                                @endphp


                                <button type="button" class="similar-wishlist-btn"
                                    onclick="addWishlistFromCard(
                                {{ $similar->id }},
                                this
                            )">

                                    <i
                                        class="{{ $similarIsWishlisted ? 'fa-solid' : 'fa-regular' }} fa-heart"></i>

                                </button>

                            </div>


                            {{-- INFO --}}
                            <div class="similar-product-info">

                                @if ($similar->brand)
                                    <span class="similar-brand">

                                        {{ $similar->brand->name }}

                                    </span>
                                @endif


                                <h3>

                                    <a
                                        href="{{ route('website.product-detail', $similar->id) }}">

                                        {{ $similar->name }}

                                    </a>

                                </h3>


                                <div class="similar-bottom">

                                    <span class="similar-price">

                                        ${{ number_format((float) $similar->price, 2) }}

                                    </span>


                                    @if ($similar->stock > 0)
                                        <span class="similar-stock">

                                            In Stock

                                        </span>
                                    @else
                                        <span class="similar-out-stock">

                                            Out of Stock

                                        </span>
                                    @endif

                                </div>

                            </div>

                        </div>
                    @endforeach

                </div>

            </div>

        </section>

    @endif



    {{-- ========================================================= --}}
    {{-- CSS --}}
    {{-- ========================================================= --}}

    <style>
        /* =========================================================
       PRODUCT DETAIL SECTION
    ========================================================= */

        .product-detail-section {

            background:
                #f8fafc;

            padding:
                45px 0 70px;

        }



        /* =========================================================
       BREADCRUMB
    ========================================================= */

        .product-breadcrumb {

            display:
                flex;

            align-items:
                center;

            flex-wrap:
                wrap;

            gap:
                9px;

            margin-bottom:
                25px;

            color:
                #64748b;

            font-size:
                14px;

        }


        .product-breadcrumb a {

            color:
                #2563eb;

            text-decoration:
                none;

            font-weight:
                600;

        }


        .product-breadcrumb a:hover {

            text-decoration:
                underline;

        }


        .product-breadcrumb .current {

            color:
                #64748b;

        }



        /* =========================================================
       DETAIL CARD
    ========================================================= */

        .product-detail-card {

            background:
                #ffffff;

            border-radius:
                18px;

            padding:
                35px;

            display:
                grid;

            grid-template-columns:
                1fr 1fr;

            gap:
                55px;

            box-shadow:
                0 12px 35px rgba(15, 23, 42, .07);

        }



        /* =========================================================
       IMAGE
    ========================================================= */

        .product-detail-image-wrapper {

            position:
                relative;

        }


        .product-detail-image {

            width:
                100%;

            min-height:
                470px;

            border-radius:
                16px;

            background:
                #f8fafc;

            display:
                flex;

            align-items:
                center;

            justify-content:
                center;

            overflow:
                hidden;

        }


        .product-detail-image img {

            width:
                100%;

            height:
                470px;

            object-fit:
                contain;

            padding:
                25px;

            transition:
                transform .45s ease;

        }


        .product-detail-image:hover img {

            transform:
                scale(1.05);

        }


        .no-product-image {

            display:
                flex;

            flex-direction:
                column;

            align-items:
                center;

            justify-content:
                center;

            gap:
                10px;

            color:
                #94a3b8;

        }


        .no-product-image i {

            font-size:
                65px;

        }


        .no-product-image span {

            font-size:
                14px;

        }



        /* =========================================================
       STATUS
    ========================================================= */

        .product-status {

            position:
                absolute;

            top:
                15px;

            left:
                15px;

            padding:
                8px 13px;

            border-radius:
                30px;

            font-size:
                12px;

            font-weight:
                800;

            display:
                flex;

            align-items:
                center;

            gap:
                6px;

        }


        .product-status.active {

            background:
                #dcfce7;

            color:
                #15803d;

        }


        .product-status.inactive {

            background:
                #fee2e2;

            color:
                #dc2626;

        }



        /* =========================================================
       PRODUCT INFO
    ========================================================= */

        .product-detail-info {

            display:
                flex;

            flex-direction:
                column;

            justify-content:
                center;

        }


        .product-brand {

            display:
                inline-flex;

            align-items:
                center;

            gap:
                7px;

            color:
                #2563eb;

            font-size:
                14px;

            font-weight:
                800;

            margin-bottom:
                8px;

        }


        .product-detail-title {

            color:
                #0f172a;

            font-size:
                36px;

            line-height:
                1.2;

            font-weight:
                850;

            margin:
                0 0 8px;

        }


        .product-sku {

            color:
                #64748b;

            font-size:
                12px;

            margin-bottom:
                12px;

        }


        .product-sku strong {

            color:
                #334155;

        }



        /* =========================================================
       RATING
    ========================================================= */

        .product-rating {

            display:
                flex;

            align-items:
                center;

            gap:
                10px;

            margin-bottom:
                15px;

        }


        .product-rating .stars {

            color:
                #f59e0b;

            font-size:
                14px;

        }


        .rating-text {

            color:
                #64748b;

            font-size:
                13px;

        }



        /* =========================================================
       PRICE
    ========================================================= */

        .product-detail-price {

            color:
                #2563eb;

            font-size:
                32px;

            font-weight:
                900;

            margin-bottom:
                10px;

        }



        /* =========================================================
       STOCK
    ========================================================= */

        .product-stock {

            margin-bottom:
                20px;

            font-size:
                13px;

            font-weight:
                700;

        }


        .stock-available {

            color:
                #16a34a;

        }


        .stock-out {

            color:
                #dc2626;

        }



        /* =========================================================
       DESCRIPTION
    ========================================================= */

        .product-description {

            padding:
                17px 0;

            border-top:
                1px solid #e2e8f0;

            border-bottom:
                1px solid #e2e8f0;

        }


        .product-description h5 {

            color:
                #0f172a;

            font-size:
                15px;

            font-weight:
                800;

            margin-bottom:
                8px;

        }


        .product-description p {

            color:
                #64748b;

            font-size:
                14px;

            line-height:
                1.7;

            margin:
                0;

        }



        /* =========================================================
       META
    ========================================================= */

        .product-meta {

            display:
                grid;

            grid-template-columns:
                repeat(3, 1fr);

            gap:
                10px;

            margin:
                18px 0;

        }


        .meta-item {

            background:
                #f8fafc;

            border-radius:
                9px;

            padding:
                11px;

            display:
                flex;

            flex-direction:
                column;

            gap:
                4px;

        }


        .meta-item span {

            color:
                #94a3b8;

            font-size:
                11px;

            font-weight:
                700;

            text-transform:
                uppercase;

        }


        .meta-item strong {

            color:
                #334155;

            font-size:
                13px;

        }



        /* =========================================================
       ACTIONS
    ========================================================= */

        .product-actions {

            margin-top:
                5px;

        }


        .quantity-wrapper {

            display:
                flex;

            align-items:
                center;

            gap:
                15px;

            margin-bottom:
                13px;

        }


        .quantity-label {

            color:
                #334155;

            font-size:
                13px;

            font-weight:
                800;

        }


        .quantity-control {

            display:
                flex;

            align-items:
                center;

            border:
                1px solid #cbd5e1;

            border-radius:
                8px;

            overflow:
                hidden;

        }


        .quantity-control button {

            width:
                35px;

            height:
                35px;

            border:
                none;

            background:
                #f8fafc;

            color:
                #334155;

            cursor:
                pointer;

            transition:
                .2s;

        }


        .quantity-control button:hover {

            background:
                #2563eb;

            color:
                #ffffff;

        }


        .quantity-control input {

            width:
                45px;

            height:
                35px;

            border:
                none;

            outline:
                none;

            text-align:
                center;

            color:
                #0f172a;

            font-size:
                14px;

            font-weight:
                800;

        }



        /* =========================================================
       ACTION BUTTONS
    ========================================================= */

        .action-buttons {

            display:
                flex;

            gap:
                10px;

        }


        .add-cart-btn {

            flex:
                1;

            min-height:
                48px;

            border:
                none;

            border-radius:
                9px;

            background:
                #2563eb;

            color:
                #ffffff;

            font-size:
                14px;

            font-weight:
                800;

            cursor:
                pointer;

            display:
                flex;

            align-items:
                center;

            justify-content:
                center;

            gap:
                9px;

            transition:
                .25s;

        }


        .add-cart-btn:hover {

            background:
                #1d4ed8;

            transform:
                translateY(-2px);

        }


        .add-cart-btn:disabled {

            opacity:
                .6;

            cursor:
                not-allowed;

            transform:
                none;

        }


        .wishlist-btn {

            width:
                48px;

            min-width:
                48px;

            height:
                48px;

            border:
                1px solid #cbd5e1;

            border-radius:
                9px;

            background:
                #ffffff;

            color:
                #64748b;

            cursor:
                pointer;

            transition:
                .25s;

        }


        .wishlist-btn:hover {

            border-color:
                #ef4444;

            color:
                #ef4444;

        }


        .wishlist-btn.active {

            border-color:
                #ef4444;

            color:
                #ef4444;

            background:
                #fff1f2;

        }



        /* =========================================================
       OUT OF STOCK
    ========================================================= */

        .out-of-stock-message {

            padding:
                13px 15px;

            border-radius:
                8px;

            background:
                #fef2f2;

            color:
                #dc2626;

            font-size:
                13px;

            font-weight:
                700;

        }



        /* =========================================================
       SIMILAR PRODUCTS
    ========================================================= */

        .similar-products-section {

            background:
                #ffffff;

            padding:
                70px 0 80px;

        }


        .similar-header {

            display:
                flex;

            align-items:
                flex-end;

            justify-content:
                space-between;

            margin-bottom:
                30px;

        }


        .section-small-title {

            display:
                block;

            color:
                #2563eb;

            font-size:
                11px;

            font-weight:
                900;

            letter-spacing:
                1.5px;

            margin-bottom:
                5px;

        }


        .similar-header h2 {

            color:
                #0f172a;

            font-size:
                30px;

            font-weight:
                900;

            margin:
                0;

        }


        .view-all-products {

            color:
                #2563eb;

            text-decoration:
                none;

            font-size:
                13px;

            font-weight:
                800;

            display:
                flex;

            align-items:
                center;

            gap:
                7px;

        }


        .view-all-products:hover {

            color:
                #1d4ed8;

        }



        /* =========================================================
       SIMILAR GRID
    ========================================================= */

        .similar-products-grid {

            display:
                grid;

            grid-template-columns:
                repeat(4, 1fr);

            gap:
                20px;

        }


        .similar-product-card {

            background:
                #ffffff;

            border:
                1px solid #e2e8f0;

            border-radius:
                13px;

            overflow:
                hidden;

            transition:
                transform .3s ease,
                box-shadow .3s ease,
                border-color .3s ease;

            transition-delay:
                var(--delay);

        }


        .similar-product-card:hover {

            transform:
                translateY(-7px);

            border-color:
                #bfdbfe;

            box-shadow:
                0 15px 30px rgba(15, 23, 42, .09);

        }



        /* =========================================================
       SIMILAR IMAGE
    ========================================================= */

        .similar-product-image {

            position:
                relative;

            height:
                220px;

            background:
                #f8fafc;

            display:
                flex;

            align-items:
                center;

            justify-content:
                center;

            overflow:
                hidden;

        }


        .similar-product-image img {

            width:
                100%;

            height:
                100%;

            object-fit:
                contain;

            padding:
                18px;

            transition:
                transform .35s ease;

        }


        .similar-product-card:hover .similar-product-image img {

            transform:
                scale(1.06);

        }


        .similar-product-image>a {

            width:
                100%;

            height:
                100%;

        }


        .similar-product-image>i {

            color:
                #94a3b8;

            font-size:
                45px;

        }



        /* =========================================================
       SIMILAR WISHLIST
    ========================================================= */

        .similar-wishlist-btn {

            position:
                absolute;

            top:
                10px;

            right:
                10px;

            width:
                34px;

            height:
                34px;

            border:
                none;

            border-radius:
                50%;

            background:
                #ffffff;

            color:
                #64748b;

            box-shadow:
                0 3px 12px rgba(0, 0, 0, .08);

            cursor:
                pointer;

            transition:
                .2s;

        }


        .similar-wishlist-btn:hover {

            color:
                #ef4444;

            transform:
                scale(1.08);

        }



        /* =========================================================
       SIMILAR INFO
    ========================================================= */

        .similar-product-info {

            padding:
                16px;

        }


        .similar-brand {

            color:
                #2563eb;

            font-size:
                11px;

            font-weight:
                800;

            text-transform:
                uppercase;

        }


        .similar-product-info h3 {

            margin:
                5px 0 13px;

            font-size:
                15px;

            line-height:
                1.4;

        }


        .similar-product-info h3 a {

            color:
                #0f172a;

            text-decoration:
                none;

        }


        .similar-product-info h3 a:hover {

            color:
                #2563eb;

        }


        .similar-bottom {

            display:
                flex;

            align-items:
                center;

            justify-content:
                space-between;

            gap:
                5px;

        }


        .similar-price {

            color:
                #2563eb;

            font-size:
                16px;

            font-weight:
                900;

        }


        .similar-stock {

            color:
                #16a34a;

            font-size:
                11px;

            font-weight:
                800;

        }


        .similar-out-stock {

            color:
                #dc2626;

            font-size:
                11px;

            font-weight:
                800;

        }



        /* =========================================================
       SCROLL ANIMATION
    ========================================================= */

        .scroll-reveal,
        .scroll-left,
        .scroll-right,
        .scroll-zoom {

            opacity:
                0;

            transition:
                opacity .8s ease,
                transform .8s ease;

        }


        .scroll-reveal {

            transform:
                translateY(35px);

        }


        .scroll-left {

            transform:
                translateX(-55px);

        }


        .scroll-right {

            transform:
                translateX(55px);

        }


        .scroll-zoom {

            transform:
                scale(.92);

        }


        .scroll-reveal.show,
        .scroll-left.show,
        .scroll-right.show,
        .scroll-zoom.show {

            opacity:
                1;

            transform:
                translate(0, 0) scale(1);

        }



        /* =========================================================
       RESPONSIVE
    ========================================================= */

        @media (max-width: 991px) {

            .product-detail-card {

                grid-template-columns:
                    1fr;

                gap:
                    35px;

            }


            .product-detail-image {

                min-height:
                    400px;

            }


            .product-detail-image img {

                height:
                    400px;

            }


            .similar-products-grid {

                grid-template-columns:
                    repeat(2, 1fr);

            }

        }


        @media (max-width: 767px) {

            .product-detail-section {

                padding:
                    30px 0 50px;

            }


            .product-detail-card {

                padding:
                    20px;

                border-radius:
                    12px;

            }


            .product-detail-title {

                font-size:
                    28px;

            }


            .product-detail-price {

                font-size:
                    27px;

            }


            .product-meta {

                grid-template-columns:
                    1fr;

            }


            .similar-header {

                align-items:
                    flex-start;

                flex-direction:
                    column;

                gap:
                    12px;

            }


            .similar-products-grid {

                grid-template-columns:
                    repeat(2, 1fr);

                gap:
                    12px;

            }


            .similar-product-image {

                height:
                    180px;

            }

        }


        @media (max-width: 480px) {

            .product-detail-card {

                padding:
                    15px;

            }


            .product-detail-image {

                min-height:
                    300px;

            }


            .product-detail-image img {

                height:
                    300px;

            }


            .product-detail-title {

                font-size:
                    24px;

            }


            .quantity-wrapper {

                align-items:
                    flex-start;

                flex-direction:
                    column;

                gap:
                    8px;

            }


            .action-buttons {

                width:
                    100%;

            }


            .add-cart-btn {

                font-size:
                    13px;

            }


            .similar-products-grid {

                grid-template-columns:
                    1fr;

            }


            .similar-product-image {

                height:
                    220px;

            }

        }
    </style>



    {{-- ========================================================= --}}
    {{-- JAVASCRIPT --}}
    {{-- ========================================================= --}}

    <script>
        /*
    |--------------------------------------------------------------------------
    | QUANTITY
    |--------------------------------------------------------------------------
    */

        function decreaseQuantity() {

            const input =
                document.getElementById(
                    'quantity'
                );


            if (!input) {

                return;

            }


            let quantity =
                parseInt(
                    input.value
                );


            if (quantity > 1) {

                quantity--;

                input.value =
                    quantity;

            }

        }



        function increaseQuantity() {

            const input =
                document.getElementById(
                    'quantity'
                );


            if (!input) {

                return;

            }


            let quantity =
                parseInt(
                    input.value
                );


            const max =
                parseInt(
                    input.max
                );


            if (quantity < max) {

                quantity++;

                input.value =
                    quantity;

            }

        }



        /*
        |--------------------------------------------------------------------------
        | UPDATE NAVBAR CART BADGE
        |--------------------------------------------------------------------------
        */

        function updateCartBadge(count) {

            document
                .querySelectorAll(
                    '.cart-badge'
                )
                .forEach(
                    function(badge) {

                        badge.innerText =
                            count;

                    }
                );

        }



        /*
        |--------------------------------------------------------------------------
        | ADD TO CART
        |--------------------------------------------------------------------------
        */

        function addToCart() {

            const input =
                document.getElementById(
                    'quantity'
                );


            const button =
                document.getElementById(
                    'addCartButton'
                );


            if (!input || !button) {

                return;

            }


            const quantity =
                parseInt(
                    input.value
                );


            if (
                !quantity ||
                quantity < 1
            ) {

                alert(
                    'Please select a valid quantity.'
                );

                return;

            }


            /*
            |--------------------------------------------------------------------------
            | Disable Button
            |--------------------------------------------------------------------------
            */

            button.disabled =
                true;


            const originalHTML =
                button.innerHTML;


            button.innerHTML = `

        <i class="fa-solid fa-spinner fa-spin"></i>

        <span>
            Adding...
        </span>

    `;


            /*
            |--------------------------------------------------------------------------
            | Send Request
            |--------------------------------------------------------------------------
            */

            fetch(
                    "{{ route('cart.add', $product->id) }}", {

                        method: "POST",

                        headers: {

                            "Content-Type": "application/json",

                            "X-CSRF-TOKEN": "{{ csrf_token() }}",

                            "Accept": "application/json",

                            "X-Requested-With": "XMLHttpRequest"

                        },

                        body: JSON.stringify({

                            quantity: quantity

                        })

                    }
                )


                .then(response => {

                    if (!response.ok) {

                        throw new Error(
                            'Add to cart request failed.'
                        );

                    }


                    return response.json();

                })


                .then(data => {

                    /*
                    |--------------------------------------------------------------------------
                    | Check Success
                    |--------------------------------------------------------------------------
                    */

                    if (!data.success) {

                        alert(
                            data.message ||
                            'Unable to add product to cart.'
                        );

                        return;

                    }


                    /*
                    |--------------------------------------------------------------------------
                    | UPDATE NAVBAR
                    |--------------------------------------------------------------------------
                    */

                    updateCartBadge(
                        data.cartCount
                    );


                    /*
                    |--------------------------------------------------------------------------
                    | OPEN CART SIDEBAR
                    |--------------------------------------------------------------------------
                    |
                    | openCartSidebar()
                    | already calls refreshCartSidebar()
                    |
                    */

                    openCartSidebar();


                })


                .catch(error => {

                    console.error(
                        'Add Cart Error:',
                        error
                    );


                    alert(
                        'Something went wrong. Please try again.'
                    );

                })


                .finally(() => {

                    button.disabled =
                        false;


                    button.innerHTML =
                        originalHTML;

                });

        }




        /*
        |--------------------------------------------------------------------------
        | ADD WISHLIST
        |--------------------------------------------------------------------------
        */

        function addWishlist() {

            const button =
                document.getElementById(
                    'wishlistButton'
                );


            const icon =
                document.getElementById(
                    'wishlistIcon'
                );


            if (!button || !icon) {

                return;

            }


            fetch(
                    "{{ route('wishlist.toggle', $product->id) }}", {

                        method: "POST",

                        headers: {

                            "X-CSRF-TOKEN": "{{ csrf_token() }}",

                            "Accept": "application/json",

                            "X-Requested-With": "XMLHttpRequest"

                        }

                    }
                )


                .then(response => {

                    if (!response.ok) {

                        throw new Error(
                            'Wishlist request failed.'
                        );

                    }


                    return response.json();

                })


                .then(data => {

                    if (!data.success) {

                        alert(
                            data.message ||
                            'Unable to update wishlist.'
                        );

                        return;

                    }


                    /*
                    |--------------------------------------------------------------------------
                    | Icon
                    |--------------------------------------------------------------------------
                    */

                    if (data.added) {

                        icon.classList.remove(
                            'fa-regular'
                        );

                        icon.classList.add(
                            'fa-solid'
                        );

                        button.classList.add(
                            'active'
                        );

                    } else {

                        icon.classList.remove(
                            'fa-solid'
                        );

                        icon.classList.add(
                            'fa-regular'
                        );

                        button.classList.remove(
                            'active'
                        );

                    }


                    /*
                    |--------------------------------------------------------------------------
                    | Navbar Wishlist Badge
                    |--------------------------------------------------------------------------
                    */

                    document
                        .querySelectorAll(
                            '.wishlist-badge'
                        )
                        .forEach(
                            function(badge) {

                                badge.innerText =
                                    data.wishlistCount;

                            }
                        );

                })


                .catch(error => {

                    console.error(
                        'Wishlist Error:',
                        error
                    );


                    alert(
                        'Something went wrong. Please try again.'
                    );

                });

        }



        /*
        |--------------------------------------------------------------------------
        | SIMILAR PRODUCT WISHLIST
        |--------------------------------------------------------------------------
        */

        function addWishlistFromCard(
            productId,
            button
        ) {

            if (!button) {

                return;

            }


            const icon =
                button.querySelector(
                    'i'
                );


            fetch(
                    "{{ url('/wishlist/toggle') }}/" +
                    productId, {

                        method: "POST",

                        headers: {

                            "X-CSRF-TOKEN": "{{ csrf_token() }}",

                            "Accept": "application/json",

                            "X-Requested-With": "XMLHttpRequest"

                        }

                    }
                )


                .then(response => {

                    if (!response.ok) {

                        throw new Error(
                            'Wishlist request failed.'
                        );

                    }


                    return response.json();

                })


                .then(data => {

                    if (!data.success) {

                        alert(
                            data.message ||
                            'Unable to update wishlist.'
                        );

                        return;

                    }


                    if (data.added) {

                        icon.classList.remove(
                            'fa-regular'
                        );

                        icon.classList.add(
                            'fa-solid'
                        );

                    } else {

                        icon.classList.remove(
                            'fa-solid'
                        );

                        icon.classList.add(
                            'fa-regular'
                        );

                    }


                    /*
                    |--------------------------------------------------------------------------
                    | Navbar Wishlist Badge
                    |--------------------------------------------------------------------------
                    */

                    document
                        .querySelectorAll(
                            '.wishlist-badge'
                        )
                        .forEach(
                            function(badge) {

                                badge.innerText =
                                    data.wishlistCount;

                            }
                        );

                })


                .catch(error => {

                    console.error(
                        'Wishlist Error:',
                        error
                    );

                });

        }



        /*
        |--------------------------------------------------------------------------
        | SCROLL ANIMATION
        |--------------------------------------------------------------------------
        */

        document.addEventListener(
            'DOMContentLoaded',
            function() {

                const elements =
                    document.querySelectorAll(
                        '.scroll-reveal, .scroll-left, .scroll-right, .scroll-zoom'
                    );


                if (!elements.length) {

                    return;

                }


                const observer =
                    new IntersectionObserver(
                        function(
                            entries,
                            observer
                        ) {

                            entries.forEach(
                                function(entry) {

                                    if (
                                        entry.isIntersecting
                                    ) {

                                        entry.target.classList.add(
                                            'show'
                                        );


                                        observer.unobserve(
                                            entry.target
                                        );

                                    }

                                }
                            );

                        }, {

                            threshold: 0.12

                        }
                    );


                elements.forEach(
                    function(element) {

                        observer.observe(
                            element
                        );

                    }
                );

            }
        );



        /*
        |--------------------------------------------------------------------------
        | REDUCED MOTION
        |--------------------------------------------------------------------------
        */

        if (
            window.matchMedia(
                '(prefers-reduced-motion: reduce)'
            ).matches
        ) {

            document
                .querySelectorAll(
                    '.scroll-reveal, .scroll-left, .scroll-right, .scroll-zoom'
                )
                .forEach(
                    function(element) {

                        element.classList.add(
                            'show'
                        );

                    }
                );

        }
    </script>

@endsection
