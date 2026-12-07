@extends('layouts.app')



@section('title', 'Checkout - ComputerPro')



@section('content')



    <div class="checkout-page">



        <div class="container py-5">



            {{-- =========================

            PAGE HEADER

        ========================== --}}

            <div class="checkout-header mb-4">

                <h2>

                    <i class="fa-solid fa-credit-card"></i>

                    Checkout

                </h2>



                <p>

                    Complete your information and place your order.

                </p>

            </div>





            {{-- =========================

            ERROR MESSAGE

        ========================== --}}

            @if ($errors->any())



                <div class="alert alert-danger">



                    <strong>

                        Please check the following:

                    </strong>



                    <ul class="mb-0 mt-2">



                        @foreach ($errors->all() as $error)
                            <li>

                                {{ $error }}

                            </li>
                        @endforeach



                    </ul>



                </div>



            @endif





            {{-- =========================

            SUCCESS MESSAGE

        ========================== --}}

            @if (session('success'))
                <div class="alert alert-success">

                    {{ session('success') }}

                </div>
            @endif





            {{-- =========================

            CHECKOUT FORM

        ========================== --}}

            <form action="{{ route('orders.store') }}" method="POST" id="checkout-form">



                @csrf





                <div class="row g-4">





                    {{-- =====================================================

                    LEFT SIDE

                ====================================================== --}}

                    <div class="col-lg-8">





                        {{-- =================================================

                        CUSTOMER INFORMATION

                    ================================================== --}}

                        <div class="checkout-card mb-4">



                            <div class="card-title">



                                <span class="step-number">

                                    1

                                </span>



                                <div>



                                    <h5>

                                        Customer Information

                                    </h5>



                                    <small>

                                        Enter your delivery information

                                    </small>



                                </div>



                            </div>





                            <div class="row g-3">





                                {{-- Name --}}

                                <div class="col-md-6">



                                    <label class="form-label">

                                        Full Name

                                    </label>



                                    <input type="text" class="form-control" name="name"
                                        value="{{ auth()->user()->name ?? '' }}" placeholder="Enter your full name"
                                        readonly>



                                </div>





                                {{-- Phone --}}

                                <div class="col-md-6">



                                    <label class="form-label">

                                        Phone Number

                                    </label>



                                    <input type="text" class="form-control" name="phone"
                                        value="{{ old('phone', auth()->user()->phone ?? '') }}"
                                        placeholder="Enter your phone number" required>



                                </div>





                                {{-- Email --}}

                                <div class="col-md-6">



                                    <label class="form-label">

                                        Email

                                    </label>



                                    <input type="email" class="form-control" name="email"
                                        value="{{ auth()->user()->email ?? '' }}" placeholder="Enter your email" readonly>



                                </div>





                                {{-- City --}}

                                <div class="col-md-6">



                                    <label class="form-label">

                                        City / Province

                                    </label>



                                    <select class="form-select" name="city" id="city" required>



                                        <option value="">

                                            Select City / Province

                                        </option>



                                        <option value="phnom_penh" {{ old('city') === 'phnom_penh' ? 'selected' : '' }}>

                                            Phnom Penh

                                        </option>



                                        <option value="kandal" {{ old('city') === 'kandal' ? 'selected' : '' }}>

                                            Kandal

                                        </option>



                                        <option value="other" {{ old('city') === 'other' ? 'selected' : '' }}>

                                            Other Province

                                        </option>



                                    </select>



                                    <small class="text-muted">

                                        Delivery fee is calculated based on your location.

                                    </small>



                                </div>





                                {{-- Address --}}

                                <div class="col-12">



                                    <label class="form-label">

                                        Address

                                    </label>



                                    <textarea class="form-control" name="address" rows="3" placeholder="House number / Street / Village / Commune"
                                        required>{{ old('address', auth()->user()->address ?? '') }}</textarea>



                                </div>





                                {{-- Note --}}

                                <div class="col-12">



                                    <label class="form-label">

                                        Order Note

                                    </label>



                                    <textarea class="form-control" name="note" rows="2" placeholder="Optional note">{{ old('note') }}</textarea>



                                </div>



                            </div>



                        </div>







                        {{-- =================================================

                        DELIVERY

                    ================================================== --}}

                        <div class="checkout-card mb-4">



                            <div class="card-title">



                                <span class="step-number">

                                    2

                                </span>



                                <div>



                                    <h5>

                                        Delivery

                                    </h5>



                                    <small>

                                        Delivery fee is based on your City / Province

                                    </small>



                                </div>



                            </div>

                            {{-- DELIVERY METHOD DROPDOWN --}}

                            <div class="delivery-method-select-wrap mb-3">

                                <label for="delivery_method_id" class="form-label">
                                    Delivery Method <span class="text-danger">*</span>
                                </label>

                                <select class="form-select @error('delivery_method_id') is-invalid @enderror"
                                    name="delivery_method_id" id="delivery_method_id" required>
                                    <option value="">Select Delivery Method</option>

                                    @forelse(($deliveryMethods ?? collect()) as $method)
                                        <option value="{{ $method->id }}"
                                            data-description="{{ $method->description ?? '' }}"
                                            {{ (string) old('delivery_method_id') === (string) $method->id ? 'selected' : '' }}>
                                            {{ $method->name }}
                                        </option>
                                    @empty
                                        <option value="" disabled>No active delivery methods available</option>
                                    @endforelse
                                </select>

                                @error('delivery_method_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                                <small class="delivery-method-help" id="delivery-method-description">
                                    Choose a delivery method to see its description.
                                </small>

                            </div>


                            <div class="delivery-box">



                                <div class="delivery-rule">



                                    <div class="delivery-rule-icon">

                                        <i class="fa-solid fa-truck"></i>

                                    </div>



                                    <div>



                                        <strong>

                                            Delivery Fee

                                        </strong>



                                        <p id="delivery-description">

                                            Select your City / Province

                                            to calculate delivery fee.

                                        </p>



                                    </div>



                                </div>





                                <div class="delivery-result">



                                    <span>

                                        Delivery

                                    </span>



                                    <strong id="delivery-fee">

                                        $0.00

                                    </strong>



                                </div>



                            </div>





                            <div class="free-delivery-notice">



                                <i class="fa-solid fa-circle-check"></i>



                                <span>



                                    Orders over $5,000 get

                                    <strong>FREE DELIVERY</strong>

                                    to all provinces.



                                </span>



                            </div>



                        </div>







                        {{-- =================================================

                        PAYMENT METHOD

                    ================================================== --}}

                        <div class="checkout-card">



                            <div class="card-title">



                                <span class="step-number">

                                    3

                                </span>



                                <div>



                                    <h5>

                                        Payment Method

                                    </h5>



                                    <small>

                                        Choose how you want to pay

                                    </small>



                                </div>



                            </div>





                            <div class="payment-options">





                                {{-- =========================================

                                ABA KHQR

                            ========================================== --}}

                                <label
                                    class="payment-option

                                {{ old('payment_method', 'aba_qr') === 'aba_qr' ? 'active' : '' }}">



                                    <input type="radio" name="payment_method" value="aba_qr"
                                        {{ old('payment_method', 'aba_qr') === 'aba_qr' ? 'checked' : '' }}>



                                    <div class="payment-icon aba">



                                        <i class="fa-solid fa-qrcode"></i>



                                    </div>





                                    <div class="payment-content">



                                        <strong>

                                            ABA KHQR

                                        </strong>



                                        <span>

                                            Pay securely by scanning the ABA KHQR.

                                        </span>



                                        <small class="payment-badge">

                                            Instant Payment

                                        </small>



                                    </div>



                                </label>







                                {{-- =========================================

                                CASH

                            ========================================== --}}





                            </div>





                            {{-- =============================================

                            ABA INFORMATION

                        ============================================== --}}





                        </div>



                    </div>







                    {{-- =====================================================

                    RIGHT SIDE

                ====================================================== --}}

                    <div class="col-lg-4">



                        <div class="order-summary">





                            {{-- Summary Header --}}

                            <div class="summary-header">



                                <h5>



                                    <i class="fa-solid fa-cart-shopping"></i>



                                    Your Order



                                </h5>



                                <span>



                                    {{ collect(session('cart', []))->sum('quantity') }}



                                    Items



                                </span>



                            </div>







                            {{-- Products --}}

                            <div class="summary-products">



                                @php

                                    $cart = session('cart', []);

                                    $subtotal = 0;

                                @endphp





                                @forelse($cart as $item)
                                    @php

                                        $quantity = (int) ($item['quantity'] ?? 1);

                                        $price = (float) ($item['price'] ?? 0);

                                        $itemTotal = $price * $quantity;

                                        $subtotal += $itemTotal;
                                    @endphp





                                    <div class="summary-product">





                                        <div class="summary-image">



                                            @if (!empty($item['image']))
                                                <img src="{{ asset('storage/products/' . $item['image']) }}"
                                                    alt="{{ $item['name'] ?? 'Product' }}"
                                                    onerror="this.style.display='none';">
                                            @else
                                                <i class="fa-solid fa-laptop"></i>
                                            @endif



                                        </div>





                                        <div class="summary-info">



                                            <strong>

                                                {{ $item['name'] ?? 'Product' }}

                                            </strong>



                                            <span>



                                                {{ $quantity }}



                                                ×



                                                ${{ number_format($price, 2) }}



                                            </span>



                                        </div>





                                        <strong class="summary-price">



                                            ${{ number_format($itemTotal, 2) }}



                                        </strong>



                                    </div>





                                @empty



                                    <div class="empty-cart">



                                        <i class="fa-solid fa-cart-shopping"></i>



                                        <p>

                                            Your cart is empty.

                                        </p>



                                        <a href="{{ route('website.products.index') }}" class="btn btn-primary">

                                            Continue Shopping

                                        </a>



                                    </div>
                                @endforelse



                            </div>







                            {{-- Calculation --}}

                            <div class="summary-calculation">



                                <div>



                                    <span>

                                        Subtotal

                                    </span>



                                    <strong id="subtotal">

                                        ${{ number_format($subtotal, 2) }}

                                    </strong>



                                </div>





                                <div>



                                    <span>

                                        Discount

                                    </span>



                                    <strong id="discount">

                                        $0.00

                                    </strong>



                                </div>





                                <div>



                                    <span>

                                        Delivery

                                    </span>



                                    <strong id="summary-delivery">

                                        $0.00

                                    </strong>



                                </div>



                            </div>







                            {{-- Total --}}

                            <div class="summary-total">



                                <span>

                                    Total

                                </span>



                                <strong id="order-total">

                                    ${{ number_format($subtotal, 2) }}

                                </strong>



                            </div>







                            {{-- Place Order --}}

                            <button type="submit" class="place-order-btn" id="place-order-btn">



                                <i class="fa-solid fa-check"></i>



                                Place Order



                            </button>





                            <div class="secure-payment">



                                <i class="fa-solid fa-shield-halved"></i>



                                <span>

                                    Secure & Safe Checkout

                                </span>



                            </div>



                        </div>







                        {{-- Back Cart --}}

                        <a href="{{ route('website.cart') }}" class="back-cart">



                            <i class="fa-solid fa-arrow-left"></i>



                            Back to Cart



                        </a>



                    </div>



                </div>



            </form>



        </div>



    </div>



@endsection







@section('css')



    <style>
        /* =========================================================

               PAGE

            \========================================================= */



        .checkout-page {

            background: #f6f8fb;

            min-height: calc(100vh - 80px);

        }



        .checkout-header h2 {

            font-weight: 700;

            color: #172033;

        }



        .checkout-header h2 i {

            color: #0d6efd;

            margin-right: 8px;

        }



        .checkout-header p {

            color: #7b8494;

            margin: 5px 0 0;

        }





        /* =========================================================

               CARD

            \========================================================= */



        .checkout-card {

            background: #ffffff;

            border-radius: 16px;

            padding: 25px;

            border: 1px solid #e9edf3;

            box-shadow: 0 5px 20px rgba(0, 0, 0, .04);

        }



        .card-title {

            display: flex;

            align-items: center;

            gap: 12px;

            margin-bottom: 25px;

        }



        .card-title h5 {

            margin: 0;

            font-weight: 700;

        }



        .card-title small {

            color: #8993a4;

        }



        .step-number {

            width: 35px;

            height: 35px;

            border-radius: 50%;

            background: #0d6efd;

            color: #fff;

            display: flex;

            align-items: center;

            justify-content: center;

            font-weight: 700;

        }





        /* =========================================================

               FORM

            \========================================================= */



        .form-label {

            font-weight: 600;

            color: #374151;

        }



        .form-control,

        .form-select {

            min-height: 46px;

            border-radius: 9px;

            border: 1px solid #dfe4ea;

        }



        .form-control:focus,

        .form-select:focus {

            border-color: #0d6efd;

            box-shadow: 0 0 0 3px rgba(13, 110, 253, .10);

        }





        /* =========================================================

               DELIVERY

            \========================================================= */



        .delivery-method-select-wrap {

            padding: 16px;

            border: 1px solid #e2e7ed;

            border-radius: 12px;

            background: #ffffff;

        }

        .delivery-method-select-wrap .form-label {

            margin-bottom: 8px;

        }

        .delivery-method-select-wrap .form-select {

            background-color: #ffffff;

        }

        .delivery-method-help {

            display: block;

            margin-top: 7px;

            color: #8993a4;

            font-size: 12px;

            line-height: 1.5;

        }


        .delivery-box {

            display: flex;

            align-items: center;

            justify-content: space-between;

            gap: 20px;

            padding: 18px;

            border: 1px solid #e2e7ed;

            border-radius: 12px;

            background: #fafcff;

        }



        .delivery-rule {

            display: flex;

            align-items: center;

            gap: 14px;

        }



        .delivery-rule-icon {

            width: 45px;

            height: 45px;

            border-radius: 10px;

            background: #eef5ff;

            color: #0d6efd;

            display: flex;

            align-items: center;

            justify-content: center;

        }



        .delivery-rule strong {

            display: block;

        }



        .delivery-rule p {

            margin: 3px 0 0;

            color: #8993a4;

            font-size: 13px;

        }



        .delivery-result {

            text-align: right;

            white-space: nowrap;

        }



        .delivery-result span {

            display: block;

            color: #8993a4;

            font-size: 13px;

        }



        .delivery-result strong {

            color: #0d6efd;

            font-size: 20px;

        }



        .free-delivery-notice {

            margin-top: 15px;

            padding: 12px 15px;

            border-radius: 10px;

            background: #eaf8ef;

            color: #198754;

            font-size: 13px;

        }



        .free-delivery-notice i {

            margin-right: 5px;

        }





        /* =========================================================

               PAYMENT

            \========================================================= */



        .payment-options {

            display: flex;

            flex-direction: column;

            gap: 12px;

        }



        .payment-option {

            display: flex;

            align-items: center;

            gap: 15px;

            padding: 15px;

            border: 1px solid #e2e7ed;

            border-radius: 12px;

            cursor: pointer;

            transition:

                border-color .2s ease,

                *background* .2s ease,

                box-shadow .2s ease;

        }



        .payment-option:hover,

        .payment-option.active {

            border-color: #0d6efd;

            background: #f8fbff;

            box-shadow: 0 3px 10px rgba(13, 110, 253, .06);

        }



        .payment-option input {

            accent-color: #0d6efd;

        }



        .payment-icon {

            width: 44px;

            height: 44px;

            border-radius: 10px;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 18px;

            flex-shrink: 0;

        }



        .payment-icon.aba {

            background: #eef5ff;

            color: #0d6efd;

        }



        .payment-icon.cash {

            background: #eaf8ef;

            color: #198754;

        }



        .payment-option strong {

            display: block;

        }



        .payment-option span {

            display: block;

            font-size: 13px;

            color: #8993a4;

        }



        .payment-content {

            flex: 1;

        }



        .payment-badge {

            display: inline-block;

            margin-top: 5px;

            padding: 3px 8px;

            border-radius: 20px;

            background: #eaf8ef;

            color: #198754;

            font-size: 11px;

            font-weight: 600;

        }





        /* =========================================================

               ABA INFORMATION

            \========================================================= */



        .aba-info {

            display: flex;

            align-items: flex-start;

            gap: 12px;

            margin-top: 18px;

            padding: 15px;

            border-radius: 12px;

            background: #f5f9ff;

            border: 1px solid #dceaff;

        }



        .aba-info-icon {

            width: 40px;

            height: 40px;

            border-radius: 9px;

            background: #e5efff;

            color: #0d6efd;

            display: flex;

            align-items: center;

            justify-content: center;

            flex-shrink: 0;

        }



        .aba-info strong {

            display: block;

            margin-bottom: 3px;

        }



        .aba-info p {

            margin: 0;

            color: #7b8494;

            font-size: 13px;

            line-height: 1.6;

        }





        /* =========================================================

               ORDER SUMMARY

            \========================================================= */



        .order-summary {

            background: #fff;

            border-radius: 16px;

            padding: 22px;

            border: 1px solid #e9edf3;

            box-shadow: 0 5px 20px rgba(0, 0, 0, .05);

            position: sticky;

            top: 20px;

        }



        .summary-header {

            display: flex;

            justify-content: space-between;

            align-items: center;

            padding-bottom: 18px;

            border-bottom: 1px solid #edf0f4;

        }



        .summary-header h5 {

            margin: 0;

            font-weight: 700;

        }



        .summary-header h5 i {

            color: #0d6efd;

        }



        .summary-header span {

            font-size: 13px;

            color: #8993a4;

        }





        /* =========================================================

               PRODUCTS

            \========================================================= */



        .summary-products {

            max-height: 350px;

            overflow-y: auto;

        }



        .summary-product {

            display: flex;

            align-items: center;

            gap: 10px;

            padding: 15px 0;

            border-bottom: 1px solid #f0f2f5;

        }



        .summary-image {

            width: 55px;

            height: 55px;

            border-radius: 9px;

            background: #f4f6f8;

            display: flex;

            align-items: center;

            justify-content: center;

            overflow: hidden;

            flex-shrink: 0;

        }



        .summary-image img {

            width: 100%;

            height: 100%;

            object-fit: cover;

        }



        .summary-image i {

            color: #aab2bd;

        }



        .summary-info {

            flex: 1;

            min-width: 0;

        }



        .summary-info strong {

            display: block;

            font-size: 14px;

            white-space: nowrap;

            overflow: hidden;

            text-overflow: ellipsis;

        }



        .summary-info span {

            font-size: 12px;

            color: #8b95a5;

        }



        .summary-price {

            font-size: 14px;

        }





        /* =========================================================

               CALCULATION

            \========================================================= */



        .summary-calculation {

            padding: 18px 0;

            border-bottom: 1px solid #edf0f4;

        }



        .summary-calculation>div {

            display: flex;

            justify-content: space-between;

            margin-bottom: 10px;

        }



        .summary-calculation>div:last-child {

            margin-bottom: 0;

        }



        .summary-calculation span {

            color: #7d8796;

        }



        .summary-calculation strong {

            color: #252b35;

        }





        /* =========================================================

               TOTAL

            \========================================================= */



        .summary-total {

            display: flex;

            justify-content: space-between;

            align-items: center;

            padding: 18px 0;

        }



        .summary-total span {

            font-size: 18px;

            font-weight: 700;

        }



        .summary-total strong {

            font-size: 23px;

            color: #0d6efd;

        }





        /* =========================================================

               BUTTON

            \========================================================= */



        .place-order-btn {

            width: 100%;

            border: none;

            background: #0d6efd;

            color: #fff;

            padding: 14px;

            border-radius: 10px;

            font-weight: 700;

            font-size: 16px;

            transition: .2s;

        }



        .place-order-btn:hover {

            background: #0b5ed7;

            transform: translateY(-1px);

        }



        .place-order-btn:disabled {

            opacity: .7;

            cursor: not-allowed;

        }





        /* =========================================================

               SECURITY

            \========================================================= */



        .secure-payment {

            display: flex;

            justify-content: center;

            align-items: center;

            gap: 7px;

            color: #8993a4;

            font-size: 13px;

            margin-top: 15px;

        }



        .secure-payment i {

            color: #198754;

        }





        /* =========================================================

               BACK

            \========================================================= */



        .back-cart {

            display: block;

            text-align: center;

            margin-top: 18px;

            color: #5f6978;

            text-decoration: none;

        }



        .back-cart:hover {

            color: #0d6efd;

        }





        /* =========================================================

               EMPTY CART

            \========================================================= */



        .empty-cart {

            text-align: center;

            padding: 30px 10px;

            color: #8993a4;

        }



        .empty-cart i {

            font-size: 40px;

            margin-bottom: 10px;

        }





        /* =========================================================

               RESPONSIVE

            \========================================================= */



        @media (max-width: 991px) {



            .order-summary {

                position: static;

            }



        }



        @media (max-width: 576px) {



            .checkout-card {

                padding: 18px;

            }



            .delivery-box {

                flex-direction: column;

                align-items: flex-start;

            }



            .delivery-result {

                text-align: left;

            }



        }
    </style>



@endsection







@section('js')



    <script>
        document.addEventListener('DOMContentLoaded', function() {



            updateDeliveryFee();



            updateDeliveryMethodDescription();



            updatePaymentOption();



            updateAbaInfo();



        });





        /* =========================================================

           DELIVERY METHOD DESCRIPTION

        ========================================================= */

        function updateDeliveryMethodDescription() {

            const methodElement = document.getElementById('delivery_method_id');

            const descriptionElement = document.getElementById('delivery-method-description');

            if (!methodElement || !descriptionElement) {
                return;
            }

            const selectedOption = methodElement.options[methodElement.selectedIndex];

            const description = selectedOption ? (selectedOption.dataset.description || '').trim() : '';

            descriptionElement.textContent = description ||
                (methodElement.value ? 'No additional description provided for this method.' :
                    'Choose a delivery method to see its description.');

        }

        const deliveryMethodElement = document.getElementById('delivery_method_id');

        if (deliveryMethodElement) {

            deliveryMethodElement.addEventListener('change', updateDeliveryMethodDescription);

        }


        /* =========================================================

           DELIVERY FEE

        \========================================================= */



        function updateDeliveryFee() {



            const cityElement =

                document.getElementById('city');



            const subtotalElement =

                document.getElementById('subtotal');



            if (!cityElement || !subtotalElement) {

                return;

            }





            const city =

                cityElement.value;





            const subtotalText =

                subtotalElement.innerText

                .replace('$', '')

                .replace(',', '');





            const subtotal =

                parseFloat(subtotalText) || 0;





            let deliveryFee = 0;



            let description =

                'Select your City / Province to calculate delivery fee.';





            /* =========================

               FREE DELIVERY

            ========================== */



            if (subtotal > 5000) {



                deliveryFee = 0;



                description =

                    'Your order is over $5,000. Free delivery to all provinces.';



            }





            /* =========================

               ORDER $5,000 OR LESS

            ========================== */
            else {



                if (city === 'phnom_penh') {



                    deliveryFee = 3;



                    description =

                        'Phnom Penh delivery fee: $3.00';



                } else if (city === 'kandal') {



                    deliveryFee = 5;



                    description =

                        'Kandal delivery fee: $5.00';



                } else if (city === 'other') {



                    deliveryFee = 10;



                    description =

                        'Other province delivery fee: $10.00';



                } else {



                    deliveryFee = 0;



                    description =

                        'Select your City / Province to calculate delivery fee.';



                }



            }





            /* =========================

               UPDATE UI

            ========================== */



            const deliveryFeeElement =

                document.getElementById('delivery-fee');



            const summaryDeliveryElement =

                document.getElementById('summary-delivery');



            const deliveryDescriptionElement =

                document.getElementById('delivery-description');





            if (deliveryFeeElement) {



                deliveryFeeElement.innerText =

                    '$' + deliveryFee.toFixed(2);



            }





            if (summaryDeliveryElement) {



                summaryDeliveryElement.innerText =

                    '$' + deliveryFee.toFixed(2);



            }





            if (deliveryDescriptionElement) {



                deliveryDescriptionElement.innerText =

                    description;



            }





            /* =========================

               TOTAL

            ========================== */



            const discount = 0;



            const total =

                subtotal

                -
                discount

                +
                deliveryFee;





            const orderTotalElement =

                document.getElementById('order-total');





            if (orderTotalElement) {



                orderTotalElement.innerText =

                    '$' + total.toFixed(2);



            }



        }





        /* =========================================================

           CITY CHANGE

        \========================================================= */



        const cityElement =

            document.getElementById('city');



        if (cityElement) {



            cityElement.addEventListener(

                'change',

                function() {



                    updateDeliveryFee();



                }

            );



        }





        /* =========================================================

           PAYMENT OPTION

        \========================================================= */



        function updatePaymentOption() {



            const paymentOptions =

                document.querySelectorAll(

                    '.payment-option'

                );





            paymentOptions.forEach(function(option) {



                const radio =

                    option.querySelector(

                        'input[type="radio"]'

                    );





                if (radio && radio.checked) {



                    option.classList.add('active');



                } else {



                    option.classList.remove('active');



                }



            });



        }





        /* =========================================================

           ABA INFO

        \========================================================= */



        function updateAbaInfo() {



            const abaInfo =

                document.getElementById('aba-info');



            const selected =

                document.querySelector(

                    'input[name="payment_method"]:checked'

                );





            if (!abaInfo || !selected) {

                return;

            }





            if (selected.value === 'aba_qr') {



                abaInfo.style.display = 'flex';



            } else {



                abaInfo.style.display = 'none';



            }



        }





        /* =========================================================

           PAYMENT RADIO CHANGE

        \========================================================= */



        const paymentRadios =

            document.querySelectorAll(

                'input[name="payment_method"]'

            );





        paymentRadios.forEach(function(radio) {



            radio.addEventListener(

                'change',

                function() {



                    updatePaymentOption();



                    updateAbaInfo();



                }

            );



        });





        /* =========================================================

           SUBMIT CHECKOUT

        \========================================================= */



        const checkoutForm =

            document.getElementById('checkout-form');





        if (checkoutForm) {



            checkoutForm.addEventListener(

                'submit',

                function(event) {





                    const phoneElement =

                        document.querySelector(

                            'input[name="phone"]'

                        );





                    const cityElement =

                        document.querySelector(

                            'select[name="city"]'

                        );





                    const addressElement =

                        document.querySelector(

                            'textarea[name="address"]'

                        );





                    const paymentMethod =

                        document.querySelector(

                            'input[name="payment_method"]:checked'

                        );





                    /* =========================

                       PHONE

                    ========================== */



                    const phone =

                        phoneElement

                        ?
                        phoneElement.value.trim()

                        :
                        '';





                    if (!phone) {



                        event.preventDefault();



                        alert(

                            'Please enter your phone number.'

                        );



                        phoneElement?.focus();



                        return;



                    }





                    /* =========================

                       CITY

                    ========================== */



                    const city =

                        cityElement

                        ?
                        cityElement.value

                        :
                        '';





                    if (!city) {



                        event.preventDefault();



                        alert(

                            'Please select your City / Province.'

                        );



                        cityElement?.focus();



                        return;



                    }





                    /* =========================

                       ADDRESS

                    ========================== */



                    const address =

                        addressElement

                        ?
                        addressElement.value.trim()

                        :
                        '';





                    if (!address) {



                        event.preventDefault();



                        alert(

                            'Please enter your delivery address.'

                        );



                        addressElement?.focus();



                        return;



                    }





                    /* =========================

                       PAYMENT

                    ========================== */



                    if (!paymentMethod) {



                        event.preventDefault();



                        alert(

                            'Please select a payment method.'

                        );



                        return;



                    }





                    /* =========================

                       BUTTON

                    ========================== */



                    const button =

                        document.getElementById(

                            'place-order-btn'

                        );





                    if (button) {



                        button.disabled = true;



                        if (

                            paymentMethod.value === 'aba_qr'

                        ) {



                            button.innerHTML =

                                '<i class="fa-solid fa-spinner fa-spin"></i> Creating Order...';



                        } else {



                            button.innerHTML =

                                '<i class="fa-solid fa-spinner fa-spin"></i> Placing Order...';



                        }



                    }



                }

            );



        }
    </script>



@endsection
