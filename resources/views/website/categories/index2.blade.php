
@extends('layouts.app')

@section('title', 'Categories - ComputerPro')

@section('content')

<style>
    /* =========================================================
       PAGE
    ========================================================= */

    .category-page {
        background: #f8fafc;
        padding: 45px 0 70px;
        min-height: 100vh;
    }


    /* =========================================================
       HEADING
    ========================================================= */

    .category-heading {
        text-align: center;
        margin-bottom: 40px;

        opacity: 0;
        transform: translateY(45px);

        transition:
            opacity .8s ease,
            transform .8s ease;
    }

    .category-heading.show {
        opacity: 1;
        transform: translateY(0);
    }

    .category-heading .small-title {
        display: inline-block;
        color: #2563eb;
        background: #eff6ff;

        font-size: 11px;
        font-weight: 800;

        text-transform: uppercase;
        letter-spacing: 1.2px;

        padding: 6px 14px;
        border-radius: 20px;

        margin-bottom: 14px;
    }

    .category-heading h1 {
        color: #0f172a;

        font-size: 34px;
        font-weight: 800;
        line-height: 1.2;

        letter-spacing: -.5px;

        margin: 0 0 10px;
    }

    .category-heading p {
        color: #64748b;

        font-size: 14px;

        margin: 0;
    }


    /* =========================================================
       CATEGORY GRID
    ========================================================= */

    .category-row {
        display: flex;
        flex-wrap: wrap;

        justify-content: center;

        gap: 22px;
    }


    /* =========================================================
       CATEGORY ITEM
    ========================================================= */

    .category-item {
        width: 240px;
        flex: 0 0 240px;

        opacity: 0;
        transform: translateY(60px);

        transition:
            opacity .7s ease,
            transform .7s ease;
    }

    .category-item.show {
        opacity: 1;
        transform: translateY(0);
    }


    /* =========================================================
       STAGGER ANIMATION
    ========================================================= */

    .category-item:nth-child(1) {
        transition-delay: .05s;
    }

    .category-item:nth-child(2) {
        transition-delay: .10s;
    }

    .category-item:nth-child(3) {
        transition-delay: .15s;
    }

    .category-item:nth-child(4) {
        transition-delay: .20s;
    }

    .category-item:nth-child(5) {
        transition-delay: .25s;
    }

    .category-item:nth-child(6) {
        transition-delay: .30s;
    }

    .category-item:nth-child(7) {
        transition-delay: .35s;
    }

    .category-item:nth-child(8) {
        transition-delay: .40s;
    }

    .category-item:nth-child(9) {
        transition-delay: .45s;
    }

    .category-item:nth-child(10) {
        transition-delay: .50s;
    }


    /* =========================================================
       CATEGORY CARD
    ========================================================= */

    .category-card {
        display: flex;

        flex-direction: column;

        width: 100%;
        height: 180px;

        background: #ffffff;

        border: 1px solid #e2e8f0;

        border-radius: 14px;

        padding: 20px 15px;

        text-align: center;
        text-decoration: none;

        align-items: center;
        justify-content: center;

        position: relative;
        overflow: hidden;

        transition:
            transform .3s cubic-bezier(.4, 0, .2, 1),
            border-color .3s ease,
            box-shadow .3s ease;
    }


    /* =========================================================
       CARD BACKGROUND EFFECT
    ========================================================= */

    .category-card::before {
        content: '';

        position: absolute;

        inset: 0;

        background:
            linear-gradient(
                135deg,
                rgba(37, 99, 235, .05),
                rgba(124, 58, 237, .05)
            );

        opacity: 0;

        transition: opacity .3s ease;

        pointer-events: none;
    }

    .category-card:hover {
        transform: translateY(-7px);

        border-color: #2563eb;

        box-shadow:
            0 14px 32px rgba(37, 99, 235, .15);
    }

    .category-card:hover::before {
        opacity: 1;
    }


    /* =========================================================
       IMAGE
    ========================================================= */

    .category-image {
        width: 80px;
        height: 60px;

        object-fit: contain;

        margin-bottom: 14px;

        transition:
            transform .35s cubic-bezier(.4, 0, .2, 1);

        position: relative;
        z-index: 1;
    }

    .category-card:hover .category-image {
        transform:
            scale(1.1)
            translateY(-3px);
    }


    /* =========================================================
       NO IMAGE
    ========================================================= */

    .category-no-image {
        width: 80px;
        height: 60px;

        display: flex;

        align-items: center;
        justify-content: center;

        margin-bottom: 14px;

        background:
            linear-gradient(
                135deg,
                #eff6ff,
                #dbeafe
            );

        border-radius: 12px;

        color: #2563eb;

        position: relative;
        z-index: 1;

        transition:
            transform .35s cubic-bezier(.4, 0, .2, 1);
    }

    .category-card:hover .category-no-image {
        transform:
            scale(1.1)
            translateY(-3px);
    }


    /* =========================================================
       CATEGORY NAME
    ========================================================= */

    .category-name {
        color: #0f172a;

        font-size: 15px;
        font-weight: 700;

        margin: 0 0 4px;

        position: relative;
        z-index: 1;

        transition: color .25s ease;
    }

    .category-card:hover .category-name {
        color: #2563eb;
    }


    /* =========================================================
       DESCRIPTION
    ========================================================= */

    .category-description {
        color: #64748b;

        font-size: 12px;

        max-width: 200px;

        white-space: nowrap;

        overflow: hidden;

        text-overflow: ellipsis;

        position: relative;
        z-index: 1;
    }


    /* =========================================================
       ARROW
    ========================================================= */

    .category-arrow {
        color: #2563eb;

        font-size: 10px;

        margin-left: 4px;

        display: inline-block;

        transition: transform .25s ease;
    }

    .category-card:hover .category-arrow {
        transform: translateX(5px);
    }


    /* =========================================================
       EMPTY
    ========================================================= */

    .category-empty {
        width: 100%;

        padding: 60px 20px;

        text-align: center;

        opacity: 0;

        transform: translateY(40px);

        transition:
            opacity .8s ease,
            transform .8s ease;
    }

    .category-empty.show {
        opacity: 1;

        transform: translateY(0);
    }

    .category-empty i {
        color: #94a3b8;

        margin-bottom: 15px;
    }

    .category-empty h5 {
        color: #0f172a;

        font-weight: 700;

        margin: 10px 0 7px;
    }

    .category-empty p {
        color: #64748b;

        margin: 0;
    }


    /* =========================================================
       TABLET
    ========================================================= */

    @media (max-width: 992px) {

        .category-item {
            width: 210px;

            flex: 0 0 210px;
        }

        .category-card {
            height: 170px;
        }

        .category-heading h1 {
            font-size: 28px;
        }
    }


    /* =========================================================
       MOBILE
    ========================================================= */

    @media (max-width: 576px) {

        .category-page {
            padding: 30px 15px 50px;
        }

        .category-heading h1 {
            font-size: 24px;
        }

        .category-heading p {
            font-size: 13px;
        }

        .category-row {
            gap: 14px;
        }

        .category-item {
            width: calc(50% - 7px);

            flex: 0 0 calc(50% - 7px);
        }

        .category-card {
            height: 160px;

            padding: 16px 10px;
        }

        .category-image,
        .category-no-image {
            width: 65px;

            height: 50px;
        }

        .category-name {
            font-size: 14px;
        }

        .category-description {
            font-size: 11px;

            max-width: 130px;
        }
    }


    /* =========================================================
       REDUCE MOTION
    ========================================================= */

    @media (prefers-reduced-motion: reduce) {

        .category-heading,
        .category-item,
        .category-empty {
            opacity: 1 !important;

            transform: none !important;

            transition: none !important;
        }

        .category-card,
        .category-card::before,
        .category-image,
        .category-no-image,
        .category-arrow {
            transition: none !important;
        }
    }
</style>


{{-- =========================================================
     CATEGORY PAGE
========================================================= --}}

<div class="category-page">

    <div class="container">

        {{-- =================================================
             HEADING
        ================================================= --}}

        <div class="category-heading">

            <div class="small-title">
                Explore Our Products
            </div>

            <h1>
                Shop by Category
            </h1>

            <p>
                Find the right computer products for your needs
            </p>

        </div>


        {{-- =================================================
             CATEGORY LIST
        ================================================= --}}

        <div class="category-row">

            @forelse($categories as $category)

                <div class="category-item">

                    <a
                        href="{{ route('categories.show', $category->id) }}"
                        class="category-card"
                    >

                        {{-- =================================================
                             CATEGORY IMAGE
                        ================================================= --}}

                        @if($category->image)

                            <img
                                src="{{ asset('storage/' . $category->image) }}"
                                alt="{{ $category->name }}"
                                class="category-image"
                                loading="lazy"
                            >

                        @else

                            <div class="category-no-image">

                                <i class="fa-solid fa-layer-group fa-2x"></i>

                            </div>

                        @endif


                        {{-- =================================================
                             CATEGORY NAME
                        ================================================= --}}

                        <div class="category-name">

                            {{ $category->name }}

                            <i
                                class="fa-solid fa-arrow-right category-arrow"
                            ></i>

                        </div>


                        {{-- =================================================
                             DESCRIPTION
                        ================================================= --}}

                        @if($category->description)

                            <div class="category-description">

                                {{ $category->description }}

                            </div>

                        @endif

                    </a>

                </div>

            @empty

                {{-- =================================================
                     EMPTY CATEGORY
                ================================================= --}}

                <div class="category-empty">

                    <i class="fa-solid fa-layer-group fa-3x"></i>

                    <h5>
                        No Categories Available
                    </h5>

                    <p>
                        There are currently no active categories.
                    </p>

                </div>

            @endforelse

        </div>

    </div>

</div>


{{-- =========================================================
     SCROLL ANIMATION
========================================================= --}}

<script>
document.addEventListener('DOMContentLoaded', function () {

    const heading = document.querySelector('.category-heading');

    const items = document.querySelectorAll('.category-item');

    const empty = document.querySelector('.category-empty');


    const observer = new IntersectionObserver(
        function (entries, obs) {

            entries.forEach(function (entry) {

                if (entry.isIntersecting) {

                    entry.target.classList.add('show');

                    obs.unobserve(entry.target);
                }

            });

        },
        {
            threshold: 0.15
        }
    );


    if (heading) {
        observer.observe(heading);
    }


    items.forEach(function (item) {

        observer.observe(item);

    });


    if (empty) {
        observer.observe(empty);
    }

});
</script>

@endsection
