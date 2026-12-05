
{{-- =========================================================
     SHOP BY BRAND — INFINITE AUTO SLIDER
========================================================= --}}

<style>
/* =========================================================
   BRAND SECTION
========================================================= */

.brand-section {
    position: relative;
    overflow: hidden;
    padding: 48px 0;
    background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
}

.brand-section .container {
    width: 100%;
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
    transform: translateX(-35px);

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
    margin-bottom: 12px;
    padding: 6px 12px;

    border: 1px solid #ddd6fe;
    border-radius: 20px;

    background: #f5f3ff;
    color: #7c3aed;

    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.2px;
    text-transform: uppercase;
}

.brand-title h2 {
    margin: 0 0 12px;

    color: #0f172a;

    font-size: 27px;
    font-weight: 800;
    line-height: 1.25;
    letter-spacing: -.6px;
}

.brand-title p {
    margin: 0;

    color: #64748b;

    font-size: 13px;
    line-height: 1.8;
}


/* =========================================================
   BRAND CONTAINER
========================================================= */

.brand-container {
    position: relative;
    flex: 1;
    min-width: 0;
    overflow: hidden;

    -webkit-mask-image: linear-gradient(
        to right,
        transparent 0,
        #000 3%,
        #000 94%,
        transparent 100%
    );

    mask-image: linear-gradient(
        to right,
        transparent 0,
        #000 3%,
        #000 94%,
        transparent 100%
    );
}


/* =========================================================
   INFINITE TRACK
========================================================= */

.brand-track {
    display: flex;
    align-items: center;

    width: max-content;

    animation: brand-marquee    10s linear infinite;

    will-change: transform;
}

/*
   Two identical groups are placed next to each other.
   The animation moves exactly half the track width.
*/

.brand-group {
    display: flex;
    align-items: center;
    flex: 0 0 auto;

    width: max-content;
    gap: 16px;

    padding: 12px 8px 16px;
}


/* =========================================================
   BRAND ITEM
========================================================= */

.brand-item {
    width: 118px;
    min-width: 118px;
    flex: 0 0 118px;

    opacity: 1;
    transform: none;
}


/* =========================================================
   BRAND CARD
========================================================= */

.brand-card {
    position: relative;
    box-sizing: border-box;
    overflow: hidden;

    width: 118px;
    height: 126px;

    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;

    padding: 12px 9px;

    border: 1px solid #e2e8f0;
    border-radius: 16px;

    background: #ffffff;

    text-align: center;
    text-decoration: none;

    box-shadow: 0 3px 12px rgba(15, 23, 42, .025);

    transition:
        transform .3s ease,
        box-shadow .3s ease,
        border-color .3s ease,
        background .3s ease;
}


/* Card gradient overlay */

.brand-card::before {
    content: "";

    position: absolute;
    inset: 0;

    background: linear-gradient(
        135deg,
        rgba(124, 58, 237, .08),
        rgba(59, 130, 246, .04)
    );

    opacity: 0;

    transition: opacity .3s ease;

    pointer-events: none;
}


/* Small decorative top line */

.brand-card::after {
    content: "";

    position: absolute;
    top: 0;
    left: 50%;

    width: 0;
    height: 3px;

    border-radius: 0 0 5px 5px;

    background: linear-gradient(
        90deg,
        #8b5cf6,
        #3b82f6
    );

    transform: translateX(-50%);

    transition: width .3s ease;
}


/* =========================================================
   CARD HOVER
========================================================= */

.brand-card:hover {
    transform: translateY(-6px);

    border-color: #c4b5fd;

    background: #ffffff;

    box-shadow:
        0 12px 28px rgba(124, 58, 237, .13);
}

.brand-card:hover::before {
    opacity: 1;
}

.brand-card:hover::after {
    width: 55%;
}


/* =========================================================
   BRAND LOGO
========================================================= */

.brand-logo {
    position: relative;
    z-index: 1;

    width: 48px;
    height: 48px;

    display: block;

    object-fit: contain;

    margin-bottom: 9px;

    border-radius: 8px;

    transition: transform .3s ease;
}

.brand-card:hover .brand-logo {
    transform: scale(1.1);
}


/* =========================================================
   IMAGE FALLBACK
========================================================= */

.brand-logo-placeholder {
    position: relative;
    z-index: 1;

    width: 48px;
    height: 48px;

    display: flex;
    align-items: center;
    justify-content: center;

    margin-bottom: 9px;

    border: 1px solid #ddd6fe;
    border-radius: 13px;

    background: linear-gradient(
        135deg,
        #f5f3ff,
        #ede9fe
    );

    color: #7c3aed;

    font-size: 20px;

    transition: transform .3s ease;
}

.brand-card:hover .brand-logo-placeholder {
    transform: scale(1.1) rotate(-4deg);
}


/* =========================================================
   BRAND NAME
========================================================= */

.brand-name {
    position: relative;
    z-index: 1;

    width: 100%;
    max-width: 100%;

    overflow: hidden;

    color: #1e293b;

    font-size: 12px;
    font-weight: 800;
    line-height: 1.4;

    white-space: nowrap;
    text-overflow: ellipsis;

    transition: color .25s ease;
}

.brand-card:hover .brand-name {
    color: #7c3aed;
}


/* =========================================================
   BRAND ARROW
========================================================= */

.brand-arrow {
    display: inline-block;

    margin-left: 2px;

    color: #8b5cf6;

    font-size: 9px;

    transition: transform .25s ease;
}

.brand-card:hover .brand-arrow {
    transform: translateX(3px);
}


/* =========================================================
   COUNTRY
========================================================= */

.brand-country {
    position: relative;
    z-index: 1;

    width: 100%;
    max-width: 95px;

    overflow: hidden;

    margin-top: 4px;

    color: #94a3b8;

    font-size: 9px;
    line-height: 1.4;

    white-space: nowrap;
    text-overflow: ellipsis;
}

.brand-card:hover .brand-country {
    color: #64748b;
}


/* =========================================================
   EMPTY STATE
========================================================= */

.brand-empty {
    width: 100%;
    padding: 35px 20px;

    color: #64748b;

    text-align: center;
}

.brand-empty i {
    margin-bottom: 12px;

    color: #a78bfa;
}

.brand-empty h5 {
    margin: 8px 0;

    color: #0f172a;

    font-size: 16px;
    font-weight: 800;
}

.brand-empty p {
    margin: 0;

    font-size: 13px;
}


/* =========================================================
   ANIMATION
========================================================= */

/*
   Move from left to right continuously.

   The track begins at -50% and moves to 0.
   Both brand groups must be identical for a seamless loop.
*/

@keyframes brand-marquee {
    from {
        transform: translateX(-50%);
    }

    to {
        transform: translateX(0);
    }
}


/* Pause on hover */

.brand-container:hover .brand-track {
    animation-play-state: paused;
}


/* =========================================================
   TABLET
========================================================= */

@media (max-width: 992px) {

    .brand-main-row {
        gap: 24px;
    }

    .brand-title {
        width: 185px;
        min-width: 185px;
        flex-basis: 185px;
    }

    .brand-title h2 {
        font-size: 23px;
    }

    .brand-group {
        gap: 13px;
    }

    .brand-item {
        width: 108px;
        min-width: 108px;
        flex-basis: 108px;
    }

    .brand-card {
        width: 108px;
        height: 116px;
        padding: 10px 8px;
    }

    .brand-logo,
    .brand-logo-placeholder {
        width: 42px;
        height: 42px;
    }

    .brand-track {
        animation-duration: 26s;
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
        min-width: 0;
        flex: none;

        opacity: 1;
        transform: none;
    }

    .brand-title .small-title {
        margin-bottom: 10px;
    }

    .brand-title h2 {
        margin-bottom: 8px;
        font-size: 23px;
    }

    .brand-title p {
        max-width: 350px;
        font-size: 12px;
    }

    .brand-container {
        width: 100%;
        flex: none;
    }

    .brand-group {
        gap: 12px;
        padding: 10px 6px 14px;
    }

    .brand-item {
        width: 100px;
        min-width: 100px;
        flex-basis: 100px;
    }

    .brand-card {
        width: 100px;
        height: 108px;
        padding: 9px 7px;
        border-radius: 13px;
    }

    .brand-logo,
    .brand-logo-placeholder {
        width: 38px;
        height: 38px;
        margin-bottom: 7px;
    }

    .brand-logo-placeholder {
        font-size: 17px;
    }

    .brand-name {
        font-size: 11px;
    }

    .brand-country {
        font-size: 8px;
    }

    .brand-track {
        animation-duration: 22s;
    }
}


/* =========================================================
   REDUCED MOTION
========================================================= */

@media (prefers-reduced-motion: reduce) {

    .brand-track {
        animation: none !important;
        transform: none !important;
    }

    .brand-group-clone {
        display: none !important;
    }

    .brand-card,
    .brand-card::before,
    .brand-card::after,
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
     SHOP BY BRAND SECTION
========================================================= --}}

<section class="brand-section">

    <div class="container">

        <div class="brand-main-row">

            {{-- LEFT TITLE --}}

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


            {{-- RIGHT BRAND SLIDER --}}

            <div class="brand-container">

                @if($brands->isNotEmpty())

                    <div class="brand-track">

                        {{-- =====================================
                             ORIGINAL BRAND GROUP
                        ====================================== --}}

                        <div class="brand-group">

                            @foreach($brands as $brand)

                                <div class="brand-item">

                                    <a
                                        href="{{ route('brands.show', $brand->id) }}"
                                        class="brand-card"
                                        aria-label="Shop {{ $brand->name }}"
                                    >

                                        {{-- BRAND LOGO --}}

                                        @if($brand->logo)

                                            <img
                                                src="{{ asset('storage/' . ltrim($brand->logo, '/')) }}"
                                                alt="{{ $brand->name }}"
                                                class="brand-logo"
                                                loading="lazy"
                                                onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                            >

                                            <div
                                                class="brand-logo-placeholder"
                                                style="display:none;"
                                            >
                                                <i class="fa-solid fa-tag"></i>
                                            </div>

                                        @else

                                            <div class="brand-logo-placeholder">
                                                <i class="fa-solid fa-tag"></i>
                                            </div>

                                        @endif


                                        {{-- BRAND NAME --}}

                                        <div class="brand-name">
                                            {{ $brand->name }}

                                            <i class="fa-solid fa-arrow-right brand-arrow"></i>
                                        </div>


                                        {{-- COUNTRY --}}

                                        @if($brand->country)

                                            <div class="brand-country">
                                                {{ $brand->country }}
                                            </div>

                                        @endif

                                    </a>

                                </div>

                            @endforeach

                        </div>


                        {{-- =====================================
                             DUPLICATE GROUP FOR INFINITE LOOP
                        ====================================== --}}

                        <div
                            class="brand-group brand-group-clone"
                            aria-hidden="true"
                        >

                            @foreach($brands as $brand)

                                <div class="brand-item">

                                    <a
                                        href="{{ route('brands.show', $brand->id) }}"
                                        class="brand-card"
                                        tabindex="-1"
                                    >

                                        @if($brand->logo)

                                            <img
                                                src="{{ asset('storage/' . ltrim($brand->logo, '/')) }}"
                                                alt=""
                                                class="brand-logo"
                                                loading="lazy"
                                                onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                            >

                                            <div
                                                class="brand-logo-placeholder"
                                                style="display:none;"
                                            >
                                                <i class="fa-solid fa-tag"></i>
                                            </div>

                                        @else

                                            <div class="brand-logo-placeholder">
                                                <i class="fa-solid fa-tag"></i>
                                            </div>

                                        @endif


                                        <div class="brand-name">
                                            {{ $brand->name }}

                                            <i class="fa-solid fa-arrow-right brand-arrow"></i>
                                        </div>


                                        @if($brand->country)

                                            <div class="brand-country">
                                                {{ $brand->country }}
                                            </div>

                                        @endif

                                    </a>

                                </div>

                            @endforeach

                        </div>

                    </div>

                @else

                    {{-- EMPTY STATE --}}

                    <div class="brand-empty">

                        <i class="fa-solid fa-tags fa-2x"></i>

                        <h5>
                            No Brands Available
                        </h5>

                        <p>
                            There are currently no active brands.
                        </p>

                    </div>

                @endif

            </div>

        </div>

    </div>

</section>


{{-- =========================================================
     BRAND TITLE REVEAL ANIMATION
========================================================= --}}

<script>
document.addEventListener('DOMContentLoaded', function () {

    const brandTitle = document.querySelector('.brand-title');

    if (!brandTitle) {
        return;
    }

    if (!('IntersectionObserver' in window)) {
        brandTitle.classList.add('show');
        return;
    }

    const titleObserver = new IntersectionObserver(function (entries) {

        entries.forEach(function (entry) {

            if (entry.isIntersecting) {
                entry.target.classList.add('show');
                titleObserver.unobserve(entry.target);
            }

        });

    }, {
        threshold: 0.15
    });

    titleObserver.observe(brandTitle);

});
</script>
