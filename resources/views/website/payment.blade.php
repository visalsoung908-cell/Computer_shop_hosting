
@extends('layouts.app')

@section('title', 'Payment')
@section('content')

<style>

    .payment-page {
        background: #f8f9fa;
        min-height: 100vh;
        padding: 50px 0;
    }

    .payment-card {
        background: #ffffff;
        border-radius: 20px;
        padding: 35px;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
    }

    .payment-title {
        font-size: 30px;
        font-weight: 700;
    }

    .order-number {
        color: #6c757d;
    }

    .qr-wrapper {
        text-align: center;
        margin-top: 30px;
    }

    .qr-image {
        width: 280px;
        max-width: 100%;
        border: 1px solid #eee;
        border-radius: 15px;
        padding: 10px;
        background: #fff;
    }

    .countdown {
        font-size: 28px;
        font-weight: 700;
        color: #dc3545;
    }

    .success-box {
        display: none;
        margin-top: 30px;
    }

    .success-icon {
        font-size: 70px;
    }

    .order-info {
        background: #f8f9fa;
        border-radius: 15px;
        padding: 20px;
    }

    .info-row {
        display: flex;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 10px;
    }

    .info-row:last-child {
        margin-bottom: 0;
    }

    .loading-box {
        padding: 30px;
        color: #6c757d;
    }

</style>


<div class="payment-page">

    <div class="container">

        <div class="row justify-content-center">

            <div class="col-lg-7 col-md-9">

                <div class="payment-card">

                    {{-- =====================================================
                        HEADER
                    ====================================================== --}}

                    <div class="text-center mb-4">

                        <div class="payment-title">
                            💳 Payment
                        </div>

                        <div class="order-number mt-2">
                            Order #{{ $order->id }}
                        </div>

                    </div>


                    {{-- =====================================================
                        ORDER INFORMATION
                    ====================================================== --}}

                    <div class="order-info mb-4">

                        <div class="info-row">

                            <span>
                                Order Number
                            </span>

                            <strong>
                                #{{ $order->id }}
                            </strong>

                        </div>


                        <div class="info-row">

                            <span>
                                Payment Method
                            </span>

                            <strong>
                                ABA QR
                            </strong>

                        </div>


                        <div class="info-row">

                            <span>
                                Amount
                            </span>

                            <strong class="text-success">
                                ${{ number_format($order->total_amount, 2) }}
                            </strong>

                        </div>


                        <div class="info-row">

                            <span>
                                Payment Status
                            </span>

                            <span
                                id="payment-status-badge"
                                class="badge bg-warning text-dark"
                            >
                                Pending
                            </span>

                        </div>

                    </div>


                    {{-- =====================================================
                        QR SECTION
                    ====================================================== --}}

                    <div id="qr-section">

                        {{-- COUNTDOWN --}}

                        <div class="text-center mb-3">

                            <div class="text-muted">
                                QR expires in
                            </div>

                            <div
                                id="countdown"
                                class="countdown"
                            >
                                03:00
                            </div>

                        </div>


                        {{-- LOADING --}}

                        <div
                            id="qr-loading"
                            class="loading-box text-center"
                        >

                            <div
                                class="spinner-border text-primary"
                                role="status"
                            ></div>

                            <div class="mt-3">
                                Generating payment QR...
                            </div>

                        </div>


                        {{-- QR CODE --}}

                        <div
                            id="qr-container"
                            class="qr-wrapper"
                            style="display: none;"
                        >

                            <div class="mb-3 fw-bold">
                                Scan this QR with ABA Mobile
                            </div>


                            <img
                                id="qr-image"
                                class="qr-image"
                                src=""
                                alt="ABA Payment QR"
                                style="display: none;"
                            >


                            {{-- OPEN ABA --}}

                            <div class="mt-4">

                                <a
                                    id="open-aba"
                                    href="#"
                                    class="btn btn-primary px-4"
                                    style="display: none;"
                                >

                                    <i class="bi bi-phone me-2"></i>

                                    Open ABA

                                </a>

                            </div>

                        </div>

                    </div>


                    {{-- =====================================================
                        PAYMENT SUCCESS
                    ====================================================== --}}

                    <div
                        id="payment-success"
                        class="success-box text-center"
                    >

                        <div class="alert alert-success py-4">

                            <i
                                class="bi bi-check-circle-fill text-success success-icon"
                            ></i>


                            <h3 class="fw-bold mt-3">
                                Payment Successful!
                            </h3>


                            <p class="text-muted mb-4">
                                Your payment has been received successfully.
                            </p>


                            <a
                                href="{{ url('/my-orders/' . $order->id . '/tracking') }}"
                                class="btn btn-success btn-lg px-4"
                            >

                                <i class="bi bi-box-seam me-2"></i>

                                View Tracking Order

                            </a>

                        </div>

                    </div>


                    {{-- =====================================================
                        EXPIRED
                    ====================================================== --}}

                    <div
                        id="payment-expired"
                        class="text-center mt-4"
                        style="display: none;"
                    >

                        <div class="alert alert-danger">

                            <i class="bi bi-clock-history fs-3"></i>

                            <h5 class="fw-bold mt-2">
                                Payment QR Expired
                            </h5>

                            <p class="mb-0">
                                Please refresh the page to generate a new QR.
                            </p>

                        </div>

                    </div>


                    {{-- =====================================================
                        ERROR
                    ====================================================== --}}

                    <div
                        id="payment-error"
                        class="alert alert-danger mt-4"
                        style="display: none;"
                    ></div>


                    {{-- =====================================================
                        INSTRUCTIONS
                    ====================================================== --}}

                    <div
                        id="payment-instructions"
                        class="mt-4"
                    >

                        <div class="card border-0 bg-light">

                            <div class="card-body">

                                <h6 class="fw-bold">
                                    How to Pay
                                </h6>

                                <ol class="mb-0">

                                    <li class="mb-2">
                                        Open ABA Mobile.
                                    </li>

                                    <li class="mb-2">
                                        Scan the QR code above.
                                    </li>

                                    <li class="mb-2">
                                        Check the payment amount.
                                    </li>

                                    <li>
                                        Confirm the payment.
                                    </li>

                                </ol>

                            </div>

                        </div>

                    </div>


                    {{-- =====================================================
                        BUTTONS
                    ====================================================== --}}

                    <div
                        id="bottom-buttons"
                        class="text-center mt-4"
                    >

                        <a
                            href="{{ route('website.orders') }}"
                            class="btn btn-outline-dark me-2"
                        >

                            <i class="bi bi-arrow-left me-1"></i>

                            My Orders

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>


<script>

document.addEventListener('DOMContentLoaded', function () {

    const orderId =
        @json($order->id);


    const qrSection =
        document.getElementById('qr-section');

    const qrLoading =
        document.getElementById('qr-loading');

    const qrContainer =
        document.getElementById('qr-container');

    const qrImage =
        document.getElementById('qr-image');

    const openAba =
        document.getElementById('open-aba');

    const countdown =
        document.getElementById('countdown');

    const paymentSuccess =
        document.getElementById('payment-success');

    const paymentExpired =
        document.getElementById('payment-expired');

    const paymentError =
        document.getElementById('payment-error');

    const paymentStatusBadge =
        document.getElementById(
            'payment-status-badge'
        );

    const paymentInstructions =
        document.getElementById(
            'payment-instructions'
        );

    const bottomButtons =
        document.getElementById(
            'bottom-buttons'
        );


    let statusInterval = null;

    let countdownInterval = null;

    let paymentFinished = false;

    let remainingSeconds = 180;


    // =====================================================
    // CSRF
    // =====================================================

    const csrfToken =
        document
            .querySelector(
                'meta[name="csrf-token"]'
            )
            ?.getAttribute('content');


    // =====================================================
    // SHOW ERROR
    // =====================================================

    function showError(message)
    {
        paymentError.innerHTML =
            message;

        paymentError.style.display =
            'block';
    }


    // =====================================================
    // GENERATE QR
    // =====================================================

    async function generateQr()
    {
        qrLoading.style.display =
            'block';

        qrContainer.style.display =
            'none';

        paymentError.style.display =
            'none';


        try {

            const response =
                await fetch(
                    `/orders/${orderId}/payment/qr`,
                    {
                        method: 'POST',

                        headers: {

                            'Content-Type':
                                'application/json',

                            'Accept':
                                'application/json',

                            'X-CSRF-TOKEN':
                                csrfToken,

                            'X-Requested-With':
                                'XMLHttpRequest'

                        },

                        body:
                            JSON.stringify({})
                    }
                );


            const data =
                await response.json();


            if (
                !response.ok ||
                !data.success
            ) {

                throw new Error(
                    data.message ||
                    data.error ||
                    'Unable to generate payment QR.'
                );

            }


            // =================================================
            // QR IMAGE
            // =================================================

            const qrImageValue =
                data.qr_image ||
                data.qrImage ||
                null;


            if (qrImageValue) {

                qrImage.src =
                    qrImageValue;

                qrImage.style.display =
                    'inline-block';

            }


            // =================================================
            // ABA DEEPLINK
            // =================================================

            const deeplink =
                data.abapay_deeplink ||
                data.abaPay_deeplink ||
                data.abapayDeeplink ||
                null;


            if (deeplink) {

                openAba.href =
                    deeplink;

                openAba.style.display =
                    'inline-block';

            }


            // =================================================
            // SHOW QR
            // =================================================

            qrLoading.style.display =
                'none';

            qrContainer.style.display =
                'block';


            startCountdown();

            startPaymentPolling();

        }
        catch (error) {

            console.error(error);


            qrLoading.style.display =
                'none';


            showError(
                error.message ||
                'Something went wrong while generating QR.'
            );

        }

    }


    // =====================================================
    // COUNTDOWN
    // =====================================================

    function startCountdown()
    {
        clearInterval(
            countdownInterval
        );


        remainingSeconds =
            180;


        updateCountdown();


        countdownInterval =
            setInterval(
                function () {

                    if (paymentFinished) {

                        clearInterval(
                            countdownInterval
                        );

                        return;
                    }


                    remainingSeconds--;

                    updateCountdown();


                    if (
                        remainingSeconds <= 0
                    ) {

                        clearInterval(
                            countdownInterval
                        );

                        expirePayment();

                    }

                },
                1000
            );
    }


    function updateCountdown()
    {
        const minutes =
            Math.floor(
                remainingSeconds / 60
            )
            .toString()
            .padStart(2, '0');


        const seconds =
            (
                remainingSeconds % 60
            )
            .toString()
            .padStart(2, '0');


        countdown.textContent =
            `${minutes}:${seconds}`;
    }


    // =====================================================
    // PAYMENT POLLING
    // =====================================================

    function startPaymentPolling()
    {
        clearInterval(
            statusInterval
        );


        // Check immediately

        checkPaymentStatus();


        // Check every 3 seconds

        statusInterval =
            setInterval(
                function () {

                    if (paymentFinished) {

                        clearInterval(
                            statusInterval
                        );

                        return;
                    }


                    checkPaymentStatus();

                },
                3000
            );
    }


    // =====================================================
    // CHECK PAYMENT STATUS
    // =====================================================

    async function checkPaymentStatus()
    {
        try {

            const response =
                await fetch(
                    `/orders/${orderId}/payment/status`,
                    {
                        method: 'GET',

                        headers: {

                            'Accept':
                                'application/json',

                            'X-Requested-With':
                                'XMLHttpRequest'

                        },

                        cache:
                            'no-store'
                    }
                );


            const data =
                await response.json();


            console.log(
                'Payment Status:',
                data
            );


            if (!response.ok) {

                return;

            }


            // =================================================
            // PAYMENT SUCCESS
            // =================================================

            if (
                data.payment_status === 'paid' ||
                data.status === 'paid'
            ) {

                paymentSuccessful();

                return;

            }


            // =================================================
            // PAYMENT FAILED
            // =================================================

            if (
                data.payment_status === 'failed' ||
                data.status === 'failed'
            ) {

                paymentFinished = true;


                clearInterval(
                    statusInterval
                );

                clearInterval(
                    countdownInterval
                );


                paymentStatusBadge.textContent =
                    'Failed';


                paymentStatusBadge.className =
                    'badge bg-danger';


                showError(
                    'Payment failed. Please try again.'
                );

            }

        }
        catch (error) {

            console.error(
                'Payment status error:',
                error
            );

        }

    }


    // =====================================================
    // PAYMENT SUCCESSFUL
    // =====================================================

    function paymentSuccessful()
    {
        if (paymentFinished) {

            return;

        }


        paymentFinished =
            true;


        // Stop polling

        clearInterval(
            statusInterval
        );

        clearInterval(
            countdownInterval
        );


        // Update badge

        paymentStatusBadge.textContent =
            'Paid';

        paymentStatusBadge.className =
            'badge bg-success';


        // Hide QR

        qrSection.style.display =
            'none';


        // Hide instructions

        paymentInstructions.style.display =
            'none';


        // Hide bottom buttons

        bottomButtons.style.display =
            'none';


        // Hide error

        paymentError.style.display =
            'none';


        // Show success

        paymentSuccess.style.display =
            'block';


        // Scroll to success

        paymentSuccess.scrollIntoView({
            behavior: 'smooth',
            block: 'center'
        });
    }


    // =====================================================
    // EXPIRE
    // =====================================================

    function expirePayment()
    {
        if (paymentFinished) {

            return;

        }


        paymentFinished =
            true;


        clearInterval(
            statusInterval
        );

        clearInterval(
            countdownInterval
        );


        qrSection.style.display =
            'none';


        paymentInstructions.style.display =
            'none';


        paymentExpired.style.display =
            'block';


        paymentStatusBadge.textContent =
            'Expired';


        paymentStatusBadge.className =
            'badge bg-danger';
    }


    // =====================================================
    // START
    // =====================================================

    generateQr();

});

</script>

@endsection

