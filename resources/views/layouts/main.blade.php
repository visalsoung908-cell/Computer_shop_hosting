
{{-- =========================================================
     HOME MAIN / HERO SECTION
     Dynamic Category Animation
========================================================= --}}

@php
    $heroCategoryNames = collect($heroCategories ?? [])
        ->filter(fn ($name) => is_string($name) && trim($name) !== '')
        ->map(fn ($name) => trim($name))
        ->unique()
        ->values();
@endphp

<style>
    /* =========================================================
       HERO SECTION
    ========================================================= */

    .hero-section {
        position: relative;
        overflow: hidden;
        min-height: 570px;
        display: flex;
        align-items: center;

        background: linear-gradient(
            135deg,
            #160d26 0%,
            #281044 50%,
            #8b5cf6 150%
        );

        color: #ffffff;
    }

    /* =========================================================
       BACKGROUND EFFECT
    ========================================================= */

    .hero-section::before {
        content: "";
        position: absolute;
        width: 500px;
        height: 500px;
        right: -180px;
        top: -180px;
        border-radius: 50%;
        background: rgba(139, 92, 246, .22);
        filter: blur(2px);
        animation: heroCircleOne 8s ease-in-out infinite;
        pointer-events: none;
    }

    .hero-section::after {
        content: "";
        position: absolute;
        width: 350px;
        height: 350px;
        left: -180px;
        bottom: -180px;
        border-radius: 50%;
        background: rgba(168, 85, 247, .12);
        animation: heroCircleTwo 10s ease-in-out infinite;
        pointer-events: none;
    }

    @keyframes heroCircleOne {
        0%, 100% {
            transform: translate(0, 0);
        }

        50% {
            transform: translate(-30px, 30px);
        }
    }

    @keyframes heroCircleTwo {
        0%, 100% {
            transform: translate(0, 0);
        }

        50% {
            transform: translate(30px, -25px);
        }
    }

    /* =========================================================
       HERO CONTENT
    ========================================================= */

    .hero-content {
        position: relative;
        z-index: 2;
        width: 100%;
        padding: 70px 0;
    }

    .hero-row {
        display: flex;
        align-items: center;
        gap: 50px;
    }

    .hero-left {
        flex: 1;
        max-width: 560px;
        min-width: 0;
    }

    /* =========================================================
       BADGE
    ========================================================= */

    .hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 7px 13px;
        margin-bottom: 20px;
        border: 1px solid rgba(255, 255, 255, .15);
        border-radius: 50px;
        background: rgba(255, 255, 255, .08);
        color: #ddd6fe;
        font-size: 12px;
        font-weight: 600;
        backdrop-filter: blur(8px);

        opacity: 0;
        transform: translateY(-25px);

        transition:
            opacity .8s ease,
            transform .8s ease;
    }

    .hero-section.show .hero-badge {
        opacity: 1;
        transform: translateY(0);
    }

    .hero-badge i {
        color: #c4b5fd;
        animation: boltAnimation 1.5s ease-in-out infinite;
    }

    @keyframes boltAnimation {
        0%, 100% {
            transform: scale(1);
        }

        50% {
            transform: scale(1.25);
        }
    }

    /* =========================================================
       HERO TITLE
    ========================================================= */

    .hero-title {
        margin: 0 0 20px;
        font-size: clamp(38px, 4.5vw, 58px);
        line-height: 1.15;
        font-weight: 900;
        letter-spacing: -1.8px;
        color: #ffffff;
    }

    .hero-title-line {
        display: block;
        overflow: hidden;
        padding-bottom: 5px;
    }

    .hero-title .animated-word {
        display: inline-block;
        opacity: 0;
        transform: translateY(65px) scale(.88);
        filter: blur(10px);
        will-change: transform, opacity, filter;
    }

    .hero-section.show .hero-title .animated-word {
        animation: heroWordReveal .85s cubic-bezier(.2, .8, .2, 1) forwards;
    }

    .hero-section.show .hero-title .word-build {
        animation-delay: .15s;
    }

    .hero-section.show .hero-title .word-your {
        animation-delay: .35s;
    }

    /* =========================================================
       DYNAMIC CATEGORY WORD
    ========================================================= */

    .category-title-line {
        min-height: 1.25em;
        overflow: hidden;
        padding-bottom: 7px;
    }

    .category-word {
        display: inline-block;
        max-width: 100%;
        overflow-wrap: anywhere;
        will-change: transform, opacity, filter;
    }

    .hero-title .category-gradient-text {
        background: linear-gradient(
            90deg,
            #c4b5fd 0%,
            #a78bfa 25%,
            #e9d5ff 50%,
            #a78bfa 75%,
            #c4b5fd 100%
        );

        background-size: 250% auto;

        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
        color: #c4b5fd;
    }

    .category-word.category-exit {
        animation: categoryExit .35s ease forwards;
    }

    .category-word.category-enter {
        animation:
            categoryEnter .65s cubic-bezier(.2, .8, .2, 1) forwards,
            heroGradientFlow 4s ease-in-out infinite;
    }

    @keyframes categoryExit {
        from {
            opacity: 1;
            transform: translateY(0) scale(1);
            filter: blur(0);
        }

        to {
            opacity: 0;
            transform: translateY(-35px) scale(.9);
            filter: blur(8px);
        }
    }

    @keyframes categoryEnter {
        0% {
            opacity: 0;
            transform: translateY(45px) scale(.88);
            filter: blur(8px);
        }

        65% {
            opacity: 1;
            transform: translateY(-6px) scale(1.03);
            filter: blur(0);
        }

        100% {
            opacity: 1;
            transform: translateY(0) scale(1);
            filter: blur(0);
        }
    }

    @keyframes heroWordReveal {
        0% {
            opacity: 0;
            transform: translateY(65px) scale(.88);
            filter: blur(10px);
        }

        65% {
            opacity: 1;
            transform: translateY(-6px) scale(1.03);
            filter: blur(0);
        }

        100% {
            opacity: 1;
            transform: translateY(0) scale(1);
            filter: blur(0);
        }
    }

    @keyframes heroGradientFlow {
        0%, 100% {
            background-position: 0% center;
        }

        50% {
            background-position: 100% center;
        }
    }

    /* =========================================================
       TITLE UNDERLINE
    ========================================================= */

    .hero-title-underline {
        width: 0;
        height: 4px;
        margin-top: 2px;
        margin-bottom: 22px;
        border-radius: 20px;

        background: linear-gradient(
            90deg,
            #8b5cf6,
            #d8b4fe,
            #a855f7
        );

        box-shadow: 0 0 15px rgba(168, 85, 247, .45);
    }

    .hero-section.show .hero-title-underline {
        animation: heroUnderlineReveal .8s ease 1s forwards;
    }

    @keyframes heroUnderlineReveal {
        from {
            width: 0;
        }

        to {
            width: 115px;
        }
    }

    /* =========================================================
       DESCRIPTION
    ========================================================= */

    .hero-description {
        max-width: 500px;
        margin-bottom: 30px;
        color: #b9c6d8;
        font-size: 15px;
        line-height: 1.8;
        opacity: 0;
        transform: translateY(40px);

        transition:
            opacity .9s ease .65s,
            transform .9s ease .65s;
    }

    .hero-section.show .hero-description {
        opacity: 1;
        transform: translateY(0);
    }

    /* =========================================================
       BUTTONS
    ========================================================= */

    .hero-buttons {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        opacity: 0;
        transform: translateY(35px);

        transition:
            opacity .8s ease .8s,
            transform .8s ease .8s;
    }

    .hero-section.show .hero-buttons {
        opacity: 1;
        transform: translateY(0);
    }

    .hero-btn-primary,
    .hero-btn-secondary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 12px 20px;
        border-radius: 7px;
        text-decoration: none;
        font-size: 13px;
        transition: all .25s ease;
    }

    .hero-btn-primary {
        border: 1px solid transparent;
        background: linear-gradient(135deg, #8b5cf6, #7c3aed);
        color: #ffffff;
        font-weight: 700;
        box-shadow: 0 8px 25px rgba(139, 92, 246, .28);
    }

    .hero-btn-primary:hover {
        background: linear-gradient(135deg, #7c3aed, #6d28d9);
        color: #ffffff;
        transform: translateY(-3px);
        box-shadow: 0 12px 30px rgba(139, 92, 246, .4);
    }

    .hero-btn-primary i {
        transition: transform .25s ease;
    }

    .hero-btn-primary:hover i {
        transform: translateX(3px);
    }

    .hero-btn-secondary {
        border: 1px solid rgba(255, 255, 255, .2);
        background: rgba(255, 255, 255, .04);
        color: #ffffff;
        font-weight: 600;
    }

    .hero-btn-secondary:hover {
        background: rgba(255, 255, 255, .1);
        color: #ffffff;
        border-color: rgba(255, 255, 255, .35);
        transform: translateY(-3px);
    }

    /* =========================================================
       HERO RIGHT
    ========================================================= */

    .hero-right {
        position: relative;
        flex: 1;
        min-width: 0;
        opacity: 0;
        transform: translateX(80px) scale(.94);

        transition:
            opacity 1s ease .25s,
            transform 1s ease .25s;
    }

    .hero-section.show .hero-right {
        opacity: 1;
        transform: translateX(0) scale(1);
    }

    /* =========================================================
       COMPUTER IMAGE
    ========================================================= */

    .computer-image-wrapper {
        position: relative;
        width: 100%;
        max-width: 610px;
        margin-left: auto;
    }

    .computer-image {
        position: relative;
        display: block;
        width: 100%;
        height: 390px;
        object-fit: cover;
        border: 1px solid rgba(255, 255, 255, .15);
        border-radius: 16px;
        box-shadow: 0 30px 70px rgba(0, 0, 0, .35);
        animation: computerFloat 5s ease-in-out infinite;
    }

    @keyframes computerFloat {
        0%, 100% {
            transform: translateY(0);
        }

        50% {
            transform: translateY(-8px);
        }
    }

    .computer-image-wrapper::after {
        content: "";
        position: absolute;
        inset: 0;
        border-radius: 16px;

        background: linear-gradient(
            135deg,
            rgba(139, 92, 246, .10),
            rgba(0, 0, 0, .25)
        );

        pointer-events: none;
    }

    /* =========================================================
       FLOATING PRODUCT CARD
    ========================================================= */

    .floating-card {
        position: absolute;
        left: -25px;
        bottom: 25px;
        z-index: 5;
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 190px;
        padding: 13px 16px;
        background: rgba(255, 255, 255, .96);
        color: #111827;
        border-radius: 10px;
        box-shadow: 0 15px 40px rgba(0, 0, 0, .25);
        opacity: 0;
        transform: translateX(-50px) translateY(20px);

        transition:
            opacity .8s ease .7s,
            transform .8s ease .7s;
    }

    .hero-section.show .floating-card {
        opacity: 1;
        transform: translateX(0) translateY(0);
        animation: floatingCardMove 4s ease-in-out 1.5s infinite;
    }

    @keyframes floatingCardMove {
        0%, 100% {
            transform: translateY(0);
        }

        50% {
            transform: translateY(-8px);
        }
    }

    .floating-card-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        flex-shrink: 0;
        border-radius: 8px;
        background: #f3e8ff;
        color: #8b5cf6;
        font-size: 17px;
    }

    .floating-card-content {
        display: flex;
        flex-direction: column;
        gap: 2px;
    }

    .floating-card-content strong {
        color: #111827;
        font-size: 12px;
    }

    .floating-card-content span {
        color: #6b7280;
        font-size: 10px;
    }

    /* =========================================================
       QUALITY CARD
    ========================================================= */

    .quality-card {
        position: absolute;
        right: -20px;
        top: 25px;
        z-index: 5;
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 10px 13px;
        background: rgba(255, 255, 255, .96);
        color: #111827;
        border-radius: 8px;
        box-shadow: 0 12px 35px rgba(0, 0, 0, .2);
        font-size: 11px;
        font-weight: 700;
        opacity: 0;
        transform: translateX(50px) translateY(-10px);

        transition:
            opacity .8s ease .9s,
            transform .8s ease .9s;
    }

    .hero-section.show .quality-card {
        opacity: 1;
        transform: translateX(0) translateY(0);
        animation: qualityFloat 3.5s ease-in-out 1.5s infinite;
    }

    @keyframes qualityFloat {
        0%, 100% {
            transform: translateY(0);
        }

        50% {
            transform: translateY(-6px);
        }
    }

    .quality-card i {
        color: #ffc107;
        font-size: 14px;
        animation: starAnimation 2s ease-in-out infinite;
    }

    @keyframes starAnimation {
        0%, 100% {
            transform: scale(1);
        }

        50% {
            transform: scale(1.2);
        }
    }

    /* =========================================================
       TRUST ITEMS
    ========================================================= */

    .hero-trust {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 25px;
        margin-top: 35px;
        padding-top: 22px;
        border-top: 1px solid rgba(255, 255, 255, .1);
    }

    .trust-item {
        display: flex;
        align-items: center;
        gap: 8px;
        opacity: 0;
        transform: translateY(25px);

        transition:
            opacity .7s ease,
            transform .7s ease;
    }

    .hero-section.show .trust-item {
        opacity: 1;
        transform: translateY(0);
    }

    .hero-section.show .trust-item:nth-child(1) {
        transition-delay: .9s;
    }

    .hero-section.show .trust-item:nth-child(2) {
        transition-delay: 1.05s;
    }

    .hero-section.show .trust-item:nth-child(3) {
        transition-delay: 1.2s;
    }

    .trust-item i {
        color: #c4b5fd;
        font-size: 15px;
        transition: transform .25s ease;
    }

    .trust-item:hover i {
        transform: scale(1.2) rotate(5deg);
    }

    .trust-item div {
        display: flex;
        flex-direction: column;
    }

    .trust-item strong {
        color: #ffffff;
        font-size: 11px;
    }

    .trust-item span {
        color: #8190a5;
        font-size: 9px;
    }

    /* =========================================================
       TABLET
    ========================================================= */

    @media (max-width: 992px) {
        .hero-section {
            min-height: auto;
        }

        .hero-row {
            gap: 30px;
        }

        .hero-title {
            font-size: 42px;
        }

        .computer-image {
            height: 330px;
        }

        .floating-card {
            left: -10px;
        }

        .quality-card {
            right: -5px;
        }

        .hero-trust {
            gap: 15px;
        }
    }

    /* =========================================================
       MOBILE
    ========================================================= */

    @media (max-width: 768px) {
        .hero-content {
            padding: 50px 0;
        }

        .hero-row {
            flex-direction: column;
            gap: 40px;
        }

        .hero-left {
            max-width: 100%;
            text-align: center;
        }

        .hero-title {
            font-size: 38px;
            letter-spacing: -1px;
        }

        .hero-title-underline {
            margin-left: auto;
            margin-right: auto;
        }

        .hero-description {
            margin-left: auto;
            margin-right: auto;
        }

        .hero-buttons {
            justify-content: center;
        }

        .hero-trust {
            justify-content: center;
        }

        .hero-right {
            width: 100%;
            transform: translateY(50px) scale(.95);
        }

        .hero-section.show .hero-right {
            transform: translateY(0) scale(1);
        }

        .computer-image-wrapper {
            max-width: 600px;
            margin: auto;
        }

        .computer-image {
            height: 300px;
        }
    }

    /* =========================================================
       SMALL MOBILE
    ========================================================= */

    @media (max-width: 500px) {
        .hero-title {
            font-size: 32px;
            letter-spacing: -.8px;
        }

        .hero-description {
            font-size: 13px;
        }

        .hero-buttons {
            flex-direction: column;
            width: 100%;
        }

        .hero-btn-primary,
        .hero-btn-secondary {
            width: 100%;
            justify-content: center;
        }

        .computer-image {
            height: 230px;
            border-radius: 12px;
        }

        .floating-card {
            left: 10px;
            bottom: 10px;
            min-width: 165px;
            padding: 9px 11px;
        }

        .floating-card-icon {
            width: 34px;
            height: 34px;
            font-size: 14px;
        }

        .quality-card {
            right: 10px;
            top: 10px;
            padding: 8px 10px;
        }

        .hero-trust {
            gap: 12px;
        }
    }

    /* =========================================================
       ACCESSIBILITY
    ========================================================= */

    @media (prefers-reduced-motion: reduce) {
        .hero-section::before,
        .hero-section::after,
        .computer-image,
        .floating-card,
        .quality-card,
        .hero-badge i,
        .quality-card i {
            animation: none !important;
        }

        .hero-badge,
        .hero-title .animated-word,
        .hero-description,
        .hero-buttons,
        .hero-right,
        .floating-card,
        .quality-card,
        .trust-item {
            opacity: 1 !important;
            transform: none !important;
            filter: none !important;
            transition: none !important;
        }

        .hero-title-underline {
            width: 115px;
        }

        .category-word,
        .category-word.category-enter,
        .category-word.category-exit {
            animation: none !important;
            opacity: 1 !important;
            transform: none !important;
            filter: none !important;
        }
    }
</style>


{{-- =========================================================
     HERO / MAIN
========================================================= --}}

<section class="hero-section" id="home">

    <div class="container">

        <div class="hero-content">

            <div class="hero-row">

                {{-- LEFT CONTENT --}}

                <div class="hero-left">

                    <div class="hero-badge">
                        <i class="fa-solid fa-bolt"></i>
                        Latest Technology
                    </div>

                    {{-- DYNAMIC TITLE --}}

                    <h1 class="hero-title">

                        <span class="hero-title-line">
                            <span class="animated-word word-build">
                                Buy
                            </span>

                            <span class="animated-word word-your">
                                Your Perfect
                            </span>
                        </span>

                        <span class="hero-title-line category-title-line">
                            <span
                                id="categoryWord"
                                class="category-word category-gradient-text"
                            >{{ $heroCategoryNames->first() ?? 'Computer' }}</span>
                        </span>

                    </h1>

                    <div class="hero-title-underline"></div>

                    <p class="hero-description">
                        Discover the latest laptops, desktops,
                        gaming PCs, components and accessories
                        at competitive prices.
                    </p>

                    {{-- BUTTONS --}}

                    <div class="hero-buttons">

                        <a href="#products" class="hero-btn-primary">
                            <i class="fa-solid fa-cart-shopping"></i>
                            Shop Now
                        </a>

                        <a href="#categories" class="hero-btn-secondary">
                            <i class="fa-solid fa-layer-group"></i>
                            Explore Categories
                        </a>

                    </div>

                    {{-- TRUST ITEMS --}}

                    <div class="hero-trust">

                        <div class="trust-item">
                            <i class="fa-solid fa-truck-fast"></i>
                            <div>
                                <strong>Fast Delivery</strong>
                                <span>Quick &amp; Reliable</span>
                            </div>
                        </div>

                        <div class="trust-item">
                            <i class="fa-solid fa-shield-halved"></i>
                            <div>
                                <strong>Secure Payment</strong>
                                <span>100% Secure</span>
                            </div>
                        </div>

                        <div class="trust-item">
                            <i class="fa-solid fa-headset"></i>
                            <div>
                                <strong>Support</strong>
                                <span>We're Here</span>
                            </div>
                        </div>

                    </div>

                </div>

                {{-- RIGHT COMPUTER IMAGE --}}

                <div class="hero-right">

                    <div class="computer-image-wrapper">

                        <img
                            src="https://images.unsplash.com/photo-1591488320449-011701bb6704?auto=format&fit=crop&w=1200&q=90"
                            alt="Professional Computer Setup"
                            class="computer-image"
                        >

                        {{-- QUALITY CARD --}}

                        <div class="quality-card">
                            <i class="fa-solid fa-star"></i>
                            <span>Quality Products</span>
                        </div>

                        {{-- FLOATING CARD --}}

                        <div class="floating-card">

                            <div class="floating-card-icon">
                                <i class="fa-solid fa-computer"></i>
                            </div>

                            <div class="floating-card-content">
                                <strong>Premium Computers</strong>
                                <span>Built for Performance</span>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>


{{-- =========================================================
     DYNAMIC CATEGORY DATA
========================================================= --}}

<script>
    window.heroCategoryNames = {{ Illuminate\Support\Js::from($heroCategoryNames) }};
</script>


{{-- =========================================================
     HERO ANIMATION JAVASCRIPT
========================================================= --}}

<script>
document.addEventListener('DOMContentLoaded', function () {

    const hero = document.querySelector('.hero-section');
    const categoryWord = document.getElementById('categoryWord');

    if (!hero) {
        return;
    }

    const categories = Array.isArray(window.heroCategoryNames)
        ? [...new Set(
            window.heroCategoryNames
                .filter(name => typeof name === 'string')
                .map(name => name.trim())
                .filter(name => name.length > 0)
        )]
        : [];

    if (categoryWord && categories.length > 0) {
        categoryWord.textContent = categories[0];
    }

    let currentIndex = 0;
    let intervalId = null;
    let exitTimeoutId = null;
    let isAnimating = false;
    let isHeroVisible = false;

    const prefersReducedMotion = window.matchMedia(
        '(prefers-reduced-motion: reduce)'
    );

    function resetCategoryAnimation() {
        if (!categoryWord) return;

        categoryWord.classList.remove(
            'category-enter',
            'category-exit'
        );
    }

    function changeCategory() {
        if (
            !categoryWord ||
            isAnimating ||
            categories.length <= 1 ||
            prefersReducedMotion.matches
        ) {
            return;
        }

        isAnimating = true;
        resetCategoryAnimation();

        categoryWord.classList.add('category-exit');

        exitTimeoutId = setTimeout(function () {

            currentIndex = (currentIndex + 1) % categories.length;
            categoryWord.textContent = categories[currentIndex];

            resetCategoryAnimation();

            void categoryWord.offsetWidth;

            categoryWord.classList.add('category-enter');

            isAnimating = false;
            exitTimeoutId = null;

        }, 350);
    }

    function startCategoryAnimation() {
        if (
            intervalId ||
            categories.length <= 1 ||
            prefersReducedMotion.matches
        ) {
            return;
        }

        intervalId = setInterval(changeCategory, 2500);
    }

    function stopCategoryAnimation() {
        if (intervalId) {
            clearInterval(intervalId);
            intervalId = null;
        }

        if (exitTimeoutId) {
            clearTimeout(exitTimeoutId);
            exitTimeoutId = null;
        }

        isAnimating = false;
        resetCategoryAnimation();
    }

    function updateHeroVisibility(isVisible) {
        isHeroVisible = isVisible;

        if (isVisible) {
            hero.classList.add('show');
            startCategoryAnimation();
        } else {
            stopCategoryAnimation();
            hero.classList.remove('show');
        }
    }

    if ('IntersectionObserver' in window) {

        const heroObserver = new IntersectionObserver(
            function (entries) {

                entries.forEach(function (entry) {
                    updateHeroVisibility(entry.isIntersecting);
                });

            },
            {
                threshold: 0.15
            }
        );

        heroObserver.observe(hero);

    } else {
        updateHeroVisibility(true);
    }

    document.addEventListener('visibilitychange', function () {

        if (document.hidden) {
            stopCategoryAnimation();
        } else if (isHeroVisible) {
            startCategoryAnimation();
        }

    });

    prefersReducedMotion.addEventListener('change', function (event) {

        if (event.matches) {
            stopCategoryAnimation();

            if (categoryWord) {
                categoryWord.textContent =
                    categories[currentIndex] || 'Computer';
            }
        } else if (isHeroVisible) {
            startCategoryAnimation();
        }

    });

});
</script>
