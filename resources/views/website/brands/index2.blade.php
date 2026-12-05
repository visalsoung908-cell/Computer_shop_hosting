
@extends('layouts.app')

@section('title', 'Brands - ComputerPro')

@section('content')

<style>
    /* =========================================================
       BRAND SECTION
    ========================================================= */

    .brand-section {
        padding: 45px 0;
        background:
            linear-gradient(
                180deg,
                #ffffff 0%,
                #f8fafc 100%
            );
        overflow: hidden;
        position: relative;
    }


    /* =========================================================
       MAIN ROW
    ========================================================= */

    .brand-main-row {
        display: flex;
        align-items: center;
        gap: 32px;
        width: 100%;
    }


    /* =========================================================
       LEFT TITLE
    ========================================================= */

    .brand-title {
        width: 220px;
        min-width: 220px;
        flex: 0 0 220px;

        opacity: 0;
        transform: translateX(-50px);

        transition:
            opacity .7s ease,
            transform .7s ease;
    }

    .brand-title.show {
        opacity: 1;
        transform: translateX(0);
    }

    .brand-title .small-title {
        display: inline-block;

        color: #2563eb;
        background: #eff6ff;

        font-size: 10px;
        font-weight: 800;

        text-transform: uppercase;
        letter-spacing: 1.2px;

        padding: 5px 12px;
        border-radius: 20px;

        margin-bottom: 12px;
    }

    .brand-title h2 {
        color: #0f172a;

        font-size: 26px;
        font-weight: 800;

        line-height: 1.2;
        letter-spacing: -.5px;

        margin: 0 0 10px;
    }

    .brand-title p {
        color: #64748b;

        font-size: 13px;
        line-height: 1.6;

        margin: 0;
    }


    /* =========================================================
       BRAND CONTAINER
    ========================================================= */

    .brand-container {
        flex: 1;
        min-width: 0;

        overflow: hidden;

        position: relative;
    }

    .brand-container::after {
        content: '';

        position: absolute;

        top: 0;
        right: 0;

        width: 40px;
        height: 100%;

        background:
            linear-gradient(
                90deg,
                rgba(248, 250, 252, 0),
                #f8fafc
            );

        pointer-events: none;

        z-index: 1;
    }


    /* =========================================================
       BRAND ROW
    ========================================================= */

    .brand-row {
        display: flex;

        align-items: center;

        flex-wrap: nowrap;

        gap: 16px;

        width: 100%;

        overflow-x: auto;
        overflow-y: hidden;

        padding: 10px 4px 14px;

        scroll-behavior: smooth;

        scrollbar-width: none;

        -ms-overflow-style: none;
    }

    .brand-row::-webkit-scrollbar {
        display: none;
    }


    /* =========================================================
       BRAND ITEM
    ========================================================= */

    .brand-item {
        width: 118px;
        min-width: 118px;
        flex: 0 0 118px;

        opacity: 0;

        transform:
            translateY(35px)
            scale(.95);

        transition:
            opacity .55s ease,
            transform .55s ease;
    }

    .brand-item.show {
        opacity: 1;

        transform:
            translateY(0)
            scale(1);
    }


    /* =========================================================
       STAGGER ANIMATION
    ========================================================= */

    .brand-item:nth-child(1) {
        transition-delay: .05s;
    }

    .brand-item:nth-child(2) {
        transition-delay: .10s;
    }

    .brand-item:nth-child(3) {
        transition-delay: .15s;
    }

    .brand-item:nth-child(4) {
        transition-delay: .20s;
    }

    .brand-item:nth-child(5) {
        transition-delay: .25s;
    }

    .brand-item:nth-child(6) {
        transition-delay: .30s;
    }

    .brand-item:nth-child(7) {
        transition-delay: .35s;
    }

    .brand-item:nth-child(8) {
        transition-delay: .40s;
    }

    .brand-item:nth-child(9) {
        transition-delay: .45s;
    }

    .brand-item:nth-child(10) {
        transition-delay: .50s;
    }


    /* =========================================================
       BRAND CARD
    ========================================================= */

    .brand-card {
        width: 118px;
        height: 118px;

        box-sizing: border-box;

        background: #ffffff;

        border: 1px solid #e2e8f0;

        border-radius: 14px;

        padding: 12px 10px;

        display: flex;

        flex-direction: column;

        align-items: center;
        justify-content: center;

        text-align: center;

        text-decoration: none;

        position: relative;

        overflow: hidden;

        transition:
            transform .3s cubic-bezier(.4, 0, .2, 1),
            box-shadow .3s ease,
            border-color .3s ease,
            background .3s ease;
    }


    /* =========================================================
       CARD BACKGROUND
    ========================================================= */

    .brand-card::before {
        content: '';

        position: absolute;

        inset: 0;

        background:
            linear-gradient(
                135deg,
                rgba(37, 99, 235, .04),
                rgba(124, 58, 237, .04)
            );

        opacity: 0;

        transition: opacity .3s ease;

        pointer-events: none;
    }


    /* =========================================================
       HOVER
    ========================================================= */

    .brand-card:hover {
        transform: translateY(-6px);

        border-color: #2563eb;

        background: #ffffff;

        box-shadow:
            0 12px 28px rgba(37, 99, 235, .15);
    }

    .brand-card:hover::before {
        opacity: 1;
    }


    /* =========================================================
       BRAND LOGO
    ========================================================= */

    .brand-logo {
        width: 48px;
        height: 48px;

        object-fit: contain;

        margin-bottom: 8px;

        border-radius: 8px;

        transition:
            transform .3s cubic-bezier(.4, 0, .2, 1);

        position: relative;
        z-index: 1;
    }

    .brand-card:hover .brand-logo {
        transform:
            scale(1.12)
            rotate(-3deg);
    }


    /* =========================================================
       DEFAULT LOGO
    ========================================================= */

    .brand-logo-placeholder {
        width: 48px;
        height: 48px;

        display: flex;

        align-items: center;
        justify-content: center;

        background:
            linear-gradient(
                135deg,
                #eff6ff,
                #dbeafe
            );

        border-radius: 10px;

        margin-bottom: 8px;

        color: #2563eb;

        font-size: 20px;

        transition:
            transform .3s cubic-bezier(.4, 0, .2, 1);

        position: relative;
        z-index: 1;
    }

    .brand-card:hover .brand-logo-placeholder {
        transform:
            scale(1.12)
            rotate(-3deg);
    }


    /* =========================================================
       BRAND NAME
    ========================================================= */

    .brand-name {
        width: 100%;
        max-width: 100%;

        color: #0f172a;

        font-size: 12px;
        font-weight: 700;

        line-height: 1.3;

        white-space: nowrap;

        overflow: hidden;

        text-overflow: ellipsis;

        transition: color .25s ease;

        position: relative;
        z-index: 1;
    }

    .brand-card:hover .brand-name {
        color: #2563eb;
    }


    /* =========================================================
       ARROW
    ========================================================= */

    .brand-arrow {
        color: #2563eb;

        font-size: 8px;

        margin-left: 3px;

        display: inline-block;

        transition: transform .25s ease;
    }

    .brand-card:hover .brand-arrow {
        transform: translateX(4px);
    }


    /* =========================================================
       COUNTRY
    ========================================================= */

    .brand-country {
        width: 100%;
        max-width: 95px;

        color: #64748b;

        font-size: 9px;
        font-weight: 500;

        margin-top: 5px;

        white-space: nowrap;

        overflow: hidden;

        text-overflow: ellipsis;

        transition: color .25s ease;

        position: relative;
        z-index: 1;
    }

    .brand-card:hover .brand-country {
        color: #475569;
    }


    /* =========================================================
       EMPTY
    ========================================================= */

    .brand-empty {
        width: 100%;

        padding: 40px 30px;

        text-align: center;

        color: #64748b;

        opacity: 0;

        transform: translateY(30px);

        transition:
            opacity .7s ease,
            transform .7s ease;
    }

    .brand-empty.show {
        opacity: 1;

        transform: translateY(0);
    }

    .brand-empty i {
        color: #94a3b8;

        margin-bottom: 12px;
    }

    .brand-empty h5 {
        color: #0f172a;

        font-weight: 700;

        font-size: 16px;

        margin: 10px 0 6px;
    }

    .brand-empty p {
        font-size: 13px;

        margin: 0;
    }


    /* =========================================================
       TABLET
    ========================================================= */

    @media (max-width: 992px) {

        .brand-main-row {
            gap: 24px;
        }

        .brand-title {
            width: 190px;
            min-width: 190px;
            flex: 0 0 190px;
        }

        .brand-title h2 {
            font-size: 22px;
        }

        .brand-item {
            width: 108px;
            min-width: 108px;
            flex: 0 0 108px;
        }

        .brand-card {
            width: 108px;
            height: 108px;

            padding: 10px 8px;
        }

        .brand-logo,
        .brand-logo-placeholder {
            width: 42px;
            height: 42px;
        }

        .brand-name {
            font-size: 11px;
        }
    }


    /* =========================================================
       MOBILE
    ========================================================= */

    @media (max-width: 576px) {

        .brand-section {
            padding: 32px 0;
        }

        .brand-main-row {
            flex-direction: column;

            align-items: stretch;

            gap: 20px;
        }

        .brand-title {
            width: 100%;
            min-width: 100%;

            flex: none;

            transform: translateY(30px);
        }

        .brand-title.show {
            transform: translateY(0);
        }

        .brand-title h2 {
            font-size: 22px;
        }

        .brand-title p {
            font-size: 13px;
        }

        .brand-container {
            width: 100%;

            flex: none;
        }

        .brand-container::after {
            width: 30px;
        }

        .brand-row {
            gap: 12px;

            padding-left: 2px;
            padding-right: 2px;
        }

        .brand-item {
            width: 100px;
            min-width: 100px;
            flex: 0 0 100px;
        }

        .brand-card {
            width: 100px;
            height: 100px;

            padding: 10px 8px;

            border-radius: 12px;
        }

        .brand-logo,
        .brand-logo-placeholder {
            width: 38px;
            height: 38px;

            font-size: 16px;
        }

        .brand-name {
            font-size: 11px;
        }

        .brand-country {
            font-size: 8px;
        }

        .brand-empty {
            padding: 30px 20px;
        }
    }


    /* =========================================================
       REDUCE MOTION
    ========================================================= */

    @media (prefers-reduced-motion: reduce) {

        .brand-title,
        .brand-item,
        .brand-empty {
            opacity: 1 !important;

            transform: none !important;

            transition: none !important;
        }

        .brand-card,
        .brand-card::before,
        .brand-logo,
        .brand-logo-placeholder,
        .brand-arrow,
        .brand-name,
        .brand-country {
            transition: none !important;
        }
    }
</style>


{{-- =========================================================
     SHOP BY BRAND
========================================================= --}}

<section class="brand-section">

    <div class="container">

        <div class="brand-main-row">


            {{-- =================================================
                 LEFT : SHOP BY BRAND
            ================================================== --}}

            <div class="brand-title">

                <div class="small-title">
                    Our Partners
                </div>

                <h2>
                    Shop by Brand
                </h2>

                <p>
                    Explore computers from the world's
                    most trusted brands.
                </p>

            </div>


            {{-- =================================================
                 RIGHT : BRAND CONTAINER
            ================================================== --}}

            <div class="brand-container">

                <div class="brand-row">

                    @forelse($brands as $brand)

                        <div class="brand-item">

                            <a
                                href="{{ route('brands.show', $brand->id) }}"
                                class="brand-card"
                            >

                                {{-- =================================================
                                     BRAND LOGO
                                ================================================= --}}

                                @if($brand->logo)

                                    <img
                                        src="{{ asset('storage/' . $brand->logo) }}"
                                        alt="{{ $brand->name }}"
                                        class="brand-logo"
                                        loading="lazy"
                                    >

                                @else

                                    <div class="brand-logo-placeholder">

                                        <i class="fa-solid fa-tag"></i>

                                    </div>

                                @endif


                                {{-- =================================================
                                     BRAND NAME
                                ================================================= --}}

                                <div class="brand-name">

                                    {{ $brand->name }}

                                    <i
                                        class="fa-solid fa-arrow-right brand-arrow"
                                    ></i>

                                </div>


                                {{-- =================================================
                                     COUNTRY
                                ================================================= --}}

                                @if($brand->country)

                                    <div class="brand-country">

                                        {{ $brand->country }}

                                    </div>

                                @endif

                            </a>

                        </div>

                    @empty

                        {{-- =================================================
                             EMPTY
                        ================================================= --}}

                        <div class="brand-empty">

                            <i class="fa-solid fa-tags fa-2x"></i>

                            <h5>
                                No Brands Available
                            </h5>

                            <p>
                                There are currently no active brands.
                            </p>

                        </div>

                    @endforelse

                </div>

            </div>

        </div>

    </div>

</section>


{{-- =========================================================
     BRAND SCROLL ANIMATION
========================================================= --}}

<script>
document.addEventListener('DOMContentLoaded', function () {

    const brandTitle = document.querySelector('.brand-title');

    const brandItems = document.querySelectorAll('.brand-item');

    const brandEmpty = document.querySelector('.brand-empty');


    const brandObserver = new IntersectionObserver(
        function (entries, observer) {

            entries.forEach(function (entry) {

                if (entry.isIntersecting) {

                    entry.target.classList.add('show');

                    observer.unobserve(entry.target);
                }

            });

        },
        {
            threshold: 0.15
        }
    );


    if (brandTitle) {

        brandObserver.observe(brandTitle);

    }


    brandItems.forEach(function (item) {

        brandObserver.observe(item);

    });


    if (brandEmpty) {

        brandObserver.observe(brandEmpty);

    }

});
</script>

@endsection
