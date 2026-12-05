
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tripora - Complete Payment</title>
    <link rel="stylesheet" href="{{ asset('css/booking-flow.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body class="flow-page qr-page">

<header class="flow-header">
    <a href="{{ route('payment') }}" class="back-button"><i class="fa-solid fa-chevron-left"></i></a>
    <h2>Payment</h2>
    <button class="header-profile" type="button"><i class="fa-solid fa-headset"></i></button>
</header>

<main class="qr-container">

    <section class="qr-hero-title reveal">
        <h1>Complete Payment</h1>
        <p>and enjoy your trip to Bali!</p>
    </section>

    <section class="qr-order-card reveal">
        <img id="qrVehicleImage" src="{{ asset('assets/images/vehicle/honda-beat.png') }}" alt="Honda Beat">
        <div>
            <h2 id="qrVehicleName">Honda Beat</h2>
            <p id="qrRentalDate">26 - 28 Nov 2026</p>
        </div>
    </section>

    <section class="countdown-card reveal">
        <h3><i class="fa-solid fa-hourglass-half"></i> Payment Time Remaining</h3>
        <div id="paymentCountdown">00 : 57 : 32</div>
        <div class="countdown-labels"><span>Hours</span><span>Minutes</span><span>Seconds</span></div>
    </section>

    <section class="qris-card reveal">
        <div class="qris-placeholder">
            <div class="qris-brand">QRIS <small>Quick Response Code Indonesian Standard</small></div>
            <h3>Tripora, Service</h3>
            <p>Scan this QR Code to pay</p>
            <div class="fake-qr" aria-label="Demo QR code">
                <div class="qr-pattern"></div>
            </div>
            <small>DEMO QR CODE — NOT FOR PAYMENT</small>
        </div>
    </section>

    <button id="cancelPayment" class="cancel-payment">Cancel Payment</button>

</main>

<footer class="flow-footer">
    <img src="{{ asset('assets/images/logo-tripora.png') }}" alt="Tripora">
    <span>Explore. Experience. Together.</span>
</footer>

<script src="{{ asset('js/payment.js') }}"></script>
</body>
</html>
