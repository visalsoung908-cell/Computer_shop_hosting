
<style>
/* =========================================
   COMPUTERPRO FOOTER
========================================= */

.site-footer {
    position: relative;
    overflow: hidden;
    margin-top: 70px;
    padding: 60px 0 0;
    background: #0b1020;
    color: #fff;
    border-top: 3px solid #6d4aff;
}

.site-footer::before {
    content: "";
    position: absolute;
    top: -160px;
    right: -100px;
    width: 320px;
    height: 320px;
    background: rgba(109, 74, 255, 0.10);
    filter: blur(80px);
    border-radius: 50%;
    pointer-events: none;
}

.site-footer .container {
    position: relative;
    z-index: 1;
}

/* =========================================
   BRAND
========================================= */

.footer-brand {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 18px;
}

.footer-logo {
    width: 46px;
    height: 46px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    border-radius: 14px;
    background: linear-gradient(135deg, #8b5cf6, #5b21b6);
    color: #fff;
    font-size: 21px;
    box-shadow: 0 6px 20px rgba(109, 74, 255, 0.25);
}

.footer-brand > span {
    color: #fff;
    font-size: 23px;
    font-weight: 800;
    letter-spacing: -0.5px;
}

.footer-brand > span span {
    color: #a78bfa;
}

.footer-description {
    max-width: 340px;
    margin-bottom: 23px;
    color: #9ca8bc;
    font-size: 13px;
    line-height: 1.9;
}

/* =========================================
   SOCIAL ICONS
========================================= */

.social-icons {
    display: flex;
    align-items: center;
    gap: 10px;
}

.social-icons a {
    width: 39px;
    height: 39px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 1px solid #29334a;
    border-radius: 12px;
    background: #151d30;
    color: #cbd5e1;
    font-size: 15px;
    text-decoration: none;
    transition: all 0.25s ease;
}

.social-icons a:hover {
    transform: translateY(-4px);
    border-color: #8b5cf6;
    background: #6d4aff;
    color: #fff;
    box-shadow: 0 7px 18px rgba(109, 74, 255, 0.25);
}

/* =========================================
   SECTION TITLES
========================================= */

.site-footer h5 {
    position: relative;
    display: inline-block;
    margin: 5px 0 24px;
    color: #fff;
    font-size: 14px;
    font-weight: 800;
}

.site-footer h5::after {
    content: "";
    position: absolute;
    bottom: -9px;
    left: 0;
    width: 28px;
    height: 2px;
    border-radius: 5px;
    background: #8b5cf6;
}

/* =========================================
   FOOTER LINKS
========================================= */

.footer-links {
    display: flex;
    flex-direction: column;
    gap: 14px;
}

.site-footer .footer-links a {
    display: flex;
    align-items: center;
    gap: 10px;
    color: #9ca8bc;
    font-size: 12px;
    text-decoration: none;
    transition: all 0.25s ease;
}

.site-footer .footer-links a i {
    width: 15px;
    color: #8b5cf6;
    font-size: 12px;
    transition: transform 0.25s ease;
}

.site-footer .footer-links a:hover {
    color: #c4b5fd;
    transform: translateX(4px);
}

.site-footer .footer-links a:hover i {
    transform: scale(1.15);
}

/* =========================================
   CONTACT
========================================= */

.contact-list {
    display: flex;
    flex-direction: column;
    gap: 17px;
}

.contact-item {
    display: flex;
    align-items: flex-start;
    gap: 11px;
    color: #9ca8bc;
    font-size: 12px;
    line-height: 1.8;
}

.contact-item > i {
    width: 17px;
    margin-top: 4px;
    color: #a78bfa;
    font-size: 14px;
    text-align: center;
}

.contact-item span {
    overflow-wrap: anywhere;
}

/* =========================================
   PAYMENT SECTION
========================================= */

.footer-payment {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 25px;
    margin-top: 45px;
    padding: 25px 0;
    border-top: 1px solid #263047;
    border-bottom: 1px solid #263047;
}

.payment-heading {
    display: flex;
    align-items: flex-start;
    gap: 13px;
}

.payment-heading-icon {
    width: 42px;
    height: 42px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    border: 1px solid rgba(139, 92, 246, 0.25);
    border-radius: 12px;
    background: rgba(139, 92, 246, 0.12);
    color: #c4b5fd;
    font-size: 18px;
}

.payment-heading h6 {
    margin: 1px 0 6px;
    color: #fff;
    font-size: 14px;
    font-weight: 800;
}

.payment-heading small {
    color: #8491a7;
    font-size: 11px;
    line-height: 1.7;
}

/* =========================================
   WE ACCEPT BADGES
========================================= */

.payment-methods {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 12px;
}

.payment-methods-label {
    color: #aab5c7;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.5px;
    text-transform: uppercase;
}

.payment-icons {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    flex-wrap: wrap;
    gap: 10px;
}

.payment-badge {
    min-width: 100px;
    min-height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    padding: 9px 13px;
    border: 1px solid #344057;
    border-radius: 11px;
    background: #151d30;
    transition: all 0.25s ease;
}

.payment-badge:hover {
    transform: translateY(-3px);
    border-color: #8b5cf6;
    background: #1c2540;
}

.payment-badge i {
    font-size: 20px;
}

.payment-badge .aba-icon {
    color: #ef4444;
}

.payment-badge .khqr-icon {
    color: #a78bfa;
}

.payment-badge .visa-icon {
    color: #60a5fa;
}

.payment-badge .mastercard-icon {
    color: #fb923c;
}

.payment-badge-text {
    display: flex;
    flex-direction: column;
    gap: 3px;
}

.payment-badge-text strong {
    color: #fff;
    font-size: 11px;
    font-weight: 800;
    white-space: nowrap;
}

.payment-badge-text small {
    color: #8491a7;
    font-size: 9px;
    white-space: nowrap;
}

/* =========================================
   BOTTOM
========================================= */

.footer-bottom {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 18px;
    padding: 22px 0;
    color: #8491a7;
    font-size: 11px;
}

.footer-bottom p {
    margin: 0;
    line-height: 1.8;
}

.footer-bottom .copyright-brand {
    color: #c4b5fd;
    font-weight: 700;
}

.footer-bottom-links {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 20px;
}

.footer-bottom a {
    color: #9ca8bc;
    text-decoration: none;
    transition: color 0.2s ease;
}

.footer-bottom a:hover {
    color: #c4b5fd;
}

/* =========================================
   TABLET
========================================= */

@media (max-width: 991.98px) {
    .site-footer {
        padding-top: 45px;
    }

    .footer-payment {
        align-items: flex-start;
        flex-direction: column;
    }

    .payment-methods {
        align-items: flex-start;
        width: 100%;
    }

    .payment-icons {
        justify-content: flex-start;
    }
}

/* =========================================
   MOBILE
========================================= */

@media (max-width: 575.98px) {
    .site-footer {
        margin-top: 45px;
        padding-top: 38px;
    }

    .footer-brand > span {
        font-size: 21px;
    }

    .footer-description {
        font-size: 12px;
    }

    .site-footer h5 {
        margin-bottom: 21px;
    }

    .footer-links {
        gap: 12px;
    }

    .footer-payment {
        gap: 22px;
        margin-top: 32px;
    }

    .payment-icons {
        gap: 8px;
    }

    .payment-badge {
        min-width: 95px;
        padding: 8px 10px;
    }

    .footer-bottom {
        align-items: flex-start;
        flex-direction: column;
        gap: 12px;
        padding: 20px 0;
    }

    .footer-bottom-links {
        gap: 14px;
    }
}
</style>

<footer class="site-footer">
    <div class="container">

        {{-- MAIN FOOTER --}}
        <div class="row g-4">

            {{-- BRAND --}}
            <div class="col-lg-4 col-md-6">
                <div class="footer-brand">
                    <div class="footer-logo">
                        <i class="fa-solid fa-laptop"></i>
                    </div>

                    <span>Computer<span>Pro</span></span>
                </div>

                <p class="footer-description">
                    Your trusted computer and laptop store.
                    Discover quality technology, reliable products,
                    and competitive prices for your everyday needs.
                </p>

                <div class="social-icons">
                    <a href="#" aria-label="Facebook">
                        <i class="fa-brands fa-facebook-f"></i>
                    </a>

                    <a href="#" aria-label="Telegram">
                        <i class="fa-brands fa-telegram"></i>
                    </a>

                    <a href="#" aria-label="Instagram">
                        <i class="fa-brands fa-instagram"></i>
                    </a>

                    <a href="#" aria-label="TikTok">
                        <i class="fa-brands fa-tiktok"></i>
                    </a>
                </div>
            </div>

            {{-- SHOP --}}
            <div class="col-lg-2 col-md-4 col-6">
                <h5>Shop</h5>

                <div class="footer-links">
                    <a href="{{ url('/products') }}">
                        <i class="fa-solid fa-laptop"></i>
                        Laptops
                    </a>

                    <a href="{{ url('/products') }}">
                        <i class="fa-solid fa-desktop"></i>
                        Desktop PC
                    </a>

                    <a href="{{ url('/products') }}">
                        <i class="fa-solid fa-gamepad"></i>
                        Gaming
                    </a>

                    <a href="{{ url('/products') }}">
                        <i class="fa-solid fa-keyboard"></i>
                        Accessories
                    </a>
                </div>
            </div>

            {{-- QUICK LINKS --}}
            <div class="col-lg-2 col-md-4 col-6">
                <h5>Quick Links</h5>

                <div class="footer-links">
                    <a href="{{ url('/') }}">
                        <i class="fa-solid fa-house"></i>
                        Home
                    </a>

                    <a href="{{ url('/products') }}">
                        <i class="fa-solid fa-store"></i>
                        Products
                    </a>

                    <a href="{{ url('/products') }}">
                        <i class="fa-solid fa-layer-group"></i>
                        Categories
                    </a>

                    <a href="{{ url('/products') }}">
                        <i class="fa-solid fa-tags"></i>
                        Brands
                    </a>
                </div>
            </div>

            {{-- CUSTOMER --}}
            <div class="col-lg-2 col-md-4 col-6">
                <h5>Customer</h5>

                <div class="footer-links">
                    <a href="{{ route('website.orders') }}">
                        <i class="fa-solid fa-box"></i>
                        My Orders
                    </a>

                    <a href="#">
                        <i class="fa-solid fa-heart"></i>
                        Wishlist
                    </a>

                    <a href="{{ url('/home') }}">
                        <i class="fa-solid fa-user"></i>
                        My Account
                    </a>

                    <a href="mailto:info@computerpro.com">
                        <i class="fa-solid fa-circle-question"></i>
                        Help Center
                    </a>
                </div>
            </div>

            {{-- CONTACT --}}
            <div class="col-lg-2 col-md-6 col-6">
                <h5>Contact Us</h5>

                <div class="contact-list">
                    <div class="contact-item">
                        <i class="fa-solid fa-location-dot"></i>
                        <span>Phnom Penh, Cambodia</span>
                    </div>

                    <div class="contact-item">
                        <i class="fa-solid fa-phone"></i>
                        <span>+855 12 345 678</span>
                    </div>

                    <div class="contact-item">
                        <i class="fa-solid fa-envelope"></i>
                        <span>info@computerpro.com</span>
                    </div>
                </div>
            </div>

        </div>

        {{-- PAYMENT --}}
        <div class="footer-payment">

            <div class="payment-heading">
                <div class="payment-heading-icon">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>

                <div>
                    <h6>Secure Payment</h6>
                    <small>
                        Secure and convenient payment options<br>
                        for your shopping experience.
                    </small>
                </div>
            </div>

            <div class="payment-methods">
                <span class="payment-methods-label">
                    We Accept
                </span>

                <div class="payment-icons">

                    {{-- ABA --}}
                    <div class="payment-badge">
                        <i class="fa-solid fa-building-columns aba-icon"></i>

                        <div class="payment-badge-text">
                            <strong>ABA PAY</strong>
                            <small>ABA Bank</small>
                        </div>
                    </div>

                    {{-- KHQR --}}
                    <div class="payment-badge">
                        <i class="fa-solid fa-qrcode khqr-icon"></i>

                        <div class="payment-badge-text">
                            <strong>KHQR</strong>
                            <small>Scan to Pay</small>
                        </div>
                    </div>

                    {{-- VISA --}}
                    
                    {{-- MASTERCARD --}}
                   

                </div>
            </div>

        </div>

        {{-- BOTTOM --}}
        <div class="footer-bottom">

            <p>
                &copy; {{ date('Y') }}
                <span class="copyright-brand">ComputerPro</span>.
                All Rights Reserved.
            </p>

            <div class="footer-bottom-links">
                <a href="#">Privacy Policy</a>
                <a href="#">Terms &amp; Conditions</a>
            </div>

        </div>

    </div>
</footer>
