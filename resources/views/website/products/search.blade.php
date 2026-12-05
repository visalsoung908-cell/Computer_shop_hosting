
@extends('layouts.app')

@section('title', 'Search Results - ComputerPro')

@section('content')

<style>

.search-page {
    background: #f8fafc;
    min-height: 100vh;
    padding: 40px 0 70px;
}

.search-header {
    margin-bottom: 25px;
}

.search-header .small-title {
    color: #2563eb;
    font-size: 12px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.search-header h1 {
    margin: 5px 0 8px;
    color: #0f172a;
    font-size: 28px;
    font-weight: 800;
}

.search-keyword {
    color: #2563eb;
}

.search-result-count {
    color: #64748b;
    font-size: 13px;
}


/* =========================================================
   PRODUCT GRID
========================================================= */

.search-product-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 18px;
}

.search-product-link {
    display: block;
    text-decoration: none;
    color: inherit;
}

.search-product-card {
    position: relative;

    height: 100%;

    background: #ffffff;

    border: 1px solid #e2e8f0;

    border-radius: 14px;

    overflow: hidden;

    transition: .3s;
}

.search-product-card:hover {
    transform: translateY(-5px);

    border-color: #2563eb;

    box-shadow:
        0 12px 28px rgba(15, 23, 42, .12);
}


/* =========================================================
   IMAGE
========================================================= */

.search-product-image {
    width: 100%;
    height: 210px;

    display: flex;

    align-items: center;
    justify-content: center;

    background: #ffffff;

    overflow: hidden;
}

.search-product-image img {
    width: 100%;
    height: 100%;

    object-fit: contain;

    padding: 18px;

    transition: .35s;
}

.search-product-card:hover
.search-product-image img {
    transform: scale(1.06);
}

.search-no-image {
    width: 100%;
    height: 210px;

    display: flex;

    align-items: center;
    justify-content: center;

    background: #f8fafc;

    color: #cbd5e1;
}


/* =========================================================
   BODY
========================================================= */

.search-product-body {
    padding: 15px;
}

.search-product-name {
    color: #0f172a;

    font-size: 14px;

    font-weight: 700;

    line-height: 1.4;

    margin: 0 0 7px;

    display: -webkit-box;

    -webkit-line-clamp: 2;

    -webkit-box-orient: vertical;

    overflow: hidden;
}

.search-product-card:hover
.search-product-name {
    color: #2563eb;
}

.search-product-price {
    color: #f97316;

    font-size: 16px;

    font-weight: 800;

    margin-bottom: 5px;
}

.search-product-stock {
    color: #64748b;

    font-size: 12px;
}

.search-product-brand {
    color: #94a3b8;

    font-size: 11px;

    margin-top: 5px;
}


/* =========================================================
   EMPTY SEARCH
========================================================= */

.search-empty {
    background: #ffffff;

    border: 1px dashed #cbd5e1;

    border-radius: 14px;

    min-height: 330px;

    display: flex;

    flex-direction: column;

    align-items: center;

    justify-content: center;

    text-align: center;

    padding: 40px 20px;
}

.search-empty-icon {
    width: 72px;
    height: 72px;

    display: flex;

    align-items: center;
    justify-content: center;

    border-radius: 50%;

    background: #eff6ff;

    color: #2563eb;

    font-size: 28px;

    margin-bottom: 18px;
}

.search-empty h4 {
    color: #0f172a;

    font-size: 19px;

    font-weight: 800;

    margin-bottom: 8px;
}

.search-empty p {
    color: #64748b;

    font-size: 13px;

    margin: 0;
}

.search-back-btn {
    display: inline-flex;

    align-items: center;
    justify-content: center;

    gap: 7px;

    margin-top: 20px;

    padding: 9px 18px;

    background: #2563eb;

    color: #ffffff;

    border-radius: 8px;

    text-decoration: none;

    font-size: 13px;

    font-weight: 700;

    transition: .25s;
}

.search-back-btn:hover {
    background: #1d4ed8;

    color: #ffffff;

    transform: translateY(-2px);
}


/* =========================================================
   PAGINATION
========================================================= */

.search-pagination {
    display: flex;

    justify-content: center;

    margin-top: 30px;
}


/* =========================================================
   RESPONSIVE
========================================================= */

@media (max-width: 1200px) {

    .search-product-grid {
        grid-template-columns: repeat(3, 1fr);
    }

}

@media (max-width: 768px) {

    .search-product-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .search-header h1 {
        font-size: 24px;
    }

}

@media (max-width: 576px) {

    .search-page {
        padding: 25px 15px 50px;
    }

    .search-product-grid {
        grid-template-columns: repeat(2, 1fr);

        gap: 12px;
    }

    .search-product-image,
    .search-no-image {
        height: 150px;
    }

    .search-product-body {
        padding: 10px;
    }

}

</style>


<div class="search-page">

    <div class="container">


        {{-- =====================================================
             HEADER
        ====================================================== --}}

        <div class="search-header">

            <div class="small-title">
                Computer Shop
            </div>

            <h1>

                Search Results for

                <span class="search-keyword">
                    "{{ $keyword }}"
                </span>

            </h1>

            <div class="search-result-count">

                {{ $products->total() }}

                product(s) found

            </div>

        </div>



        {{-- =====================================================
             RESULTS
        ====================================================== --}}

        @if($products->count() > 0)

            <div class="search-product-grid">

                @foreach($products as $product)

                    <a
                        href="{{ route(
                            'website.product-detail',
                            $product->id
                        ) }}"

                        class="search-product-link"
                    >

                        <div class="search-product-card">


                            {{-- IMAGE --}}

                            @if($product->image)

                                <div class="search-product-image">

                                    <img
                                        src="{{ asset(
                                            'products/' .
                                            $product->image
                                        ) }}"

                                        alt="{{ $product->name }}"

                                        loading="lazy"
                                    >

                                </div>

                            @else

                                <div class="search-no-image">

                                    <i
                                        class="
                                            fa-solid
                                            fa-laptop
                                            fa-3x
                                        "
                                    ></i>

                                </div>

                            @endif



                            {{-- BODY --}}

                            <div class="search-product-body">

                                <h5 class="search-product-name">

                                    {{ $product->name }}

                                </h5>


                                {{-- PRICE --}}

                                @if($product->price !== null)

                                    <div class="search-product-price">

                                        $

                                        {{ number_format(
                                            $product->price,
                                            2
                                        ) }}

                                    </div>

                                @else

                                    <div class="search-product-price">

                                        Price unavailable

                                    </div>

                                @endif


                                {{-- STOCK --}}

                                <div class="search-product-stock">

                                    @if($product->stock > 0)

                                        <i
                                            class="
                                                fa-solid
                                                fa-check
                                                text-success
                                            "
                                        ></i>

                                        In Stock

                                    @else

                                        <i
                                            class="
                                                fa-solid
                                                fa-xmark
                                                text-danger
                                            "
                                        ></i>

                                        Out of Stock

                                    @endif

                                </div>


                                {{-- BRAND --}}

                                @if($product->brand)

                                    <div class="search-product-brand">

                                        Brand:

                                        {{ $product->brand->name }}

                                    </div>

                                @endif

                            </div>

                        </div>

                    </a>

                @endforeach

            </div>



            {{-- =================================================
                 PAGINATION
            ================================================== --}}

            @if($products->hasPages())

                <div class="search-pagination">

                    {{ $products
                        ->withQueryString()
                        ->links()
                    }}

                </div>

            @endif


        @else


            {{-- =================================================
                 NO SEARCH RESULT
            ================================================== --}}

            <div class="search-empty">

                <div class="search-empty-icon">

                    <i
                        class="
                            fa-solid
                            fa-magnifying-glass
                        "
                    ></i>

                </div>


                <h4>
                    No Products Found
                </h4>


                <p>

                    We couldn't find any products
                    matching

                    <strong>
                        "{{ $keyword }}"
                    </strong>.

                </p>


                <p class="mt-1">

                    Please try another keyword.

                </p>


                <a
                    href="{{ route('website.products.index') }}"
                    class="search-back-btn"
                >

                    <i
                        class="
                            fa-solid
                            fa-arrow-left
                        "
                    ></i>

                    Browse All Products

                </a>

            </div>

        @endif

    </div>

</div>

@endsection
```
