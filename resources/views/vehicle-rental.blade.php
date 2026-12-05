
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tripora - Vehicle Rental</title>
    <link rel="stylesheet" href="{{ asset('css/booking-flow.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body class="flow-page">

<header class="flow-header">
    <a href="{{ route('booking') }}" class="back-button"><i class="fa-solid fa-chevron-left"></i></a>
    <h2>Vehicle Rental</h2>
    <a href="{{ route('account') }}" class="header-profile"><i class="fa-regular fa-user"></i></a>
</header>

<section class="vehicle-hero">
    <div class="vehicle-hero-content">
        <p>EXPLORE BALI YOUR WAY</p>
        <h1>Rent a Motorcycle in Bali</h1>
        <h3>Explore Bali Your Way!</h3>
    </div>
</section>

<main class="flow-container vehicle-container">

    <section class="pickup-card reveal">
        <div>
            <small>Pick-up Location</small>
            <strong><i class="fa-solid fa-location-dot"></i> Bali</strong>
        </div>
        <div class="pickup-divider"></div>
        <div>
            <small>Rental Date</small>
            <strong><i class="fa-regular fa-calendar-days"></i> <span id="rentalDateText">Select your dates</span></strong>
        </div>
    </section>

    <section class="vehicle-section reveal">
        <div class="flow-section-heading">
            <h2>Choose Your Vehicle</h2>
            <span>Choose one motorcycle</span>
        </div>

        <div class="vehicle-grid">

            <button type="button" class="vehicle-option selected"
                data-name="Honda Beat" data-price="75000"
                data-image="{{ asset('assets/images/honda-beat.png') }}">
                <span class="selected-check"><i class="fa-solid fa-check"></i></span>
                <img src="{{ asset('assets/images/shonda-beat.png') }}" alt="Honda Beat">
                <strong>Honda Beat</strong>
                <small><b>Rp 75.000</b> /day</small>
            </button>

            <button type="button" class="vehicle-option"
                data-name="Honda Vario" data-price="85000"
                data-image="{{ asset('assets/images/honda-vario.png') }}">
                <span class="selected-check"><i class="fa-solid fa-check"></i></span>
                <img src="{{ asset('assets/images/honda-vario.png') }}" alt="Honda Vario">
                <strong>Honda Vario</strong>
                <small><b>Rp 85.000</b> /day</small>
            </button>

            <button type="button" class="vehicle-option"
                data-name="Yamaha NMAX" data-price="120000"
                data-image="{{ asset('assets/images/honda-nmax.png') }}">
                <span class="selected-check"><i class="fa-solid fa-check"></i></span>
                <img src="{{ asset('assets/images/honda-nmax.png') }}" alt="Yamaha NMAX">
                <strong>Yamaha NMAX</strong>
                <small><b>Rp 120.000</b> /day</small>
            </button>

        </div>
    </section>

    <section class="rental-details-card reveal">
        <h3><i class="fa-regular fa-calendar-days"></i> Booking Details</h3>

        <div class="rental-date-row">
            <label for="rentalStart">Start Date</label>
            <input type="date" id="rentalStart" value="2026-11-26">
        </div>

        <div class="rental-date-row">
            <label for="rentalEnd">End Date</label>
            <input type="date" id="rentalEnd" value="2026-11-28">
        </div>

        <div class="rental-date-row">
            <span>Duration</span>
            <strong id="rentalDuration">3 Days</strong>
        </div>

        <p class="flow-error" id="rentalError"></p>
    </section>

    <section class="rental-total reveal">
        <div>
            <span>Total Price</span>
            <h2 id="rentalTotal">Rp 225.000</h2>
        </div>
        <button type="button" id="rentalContinue" class="primary-pill">
            Continue <i class="fa-solid fa-chevron-right"></i>
        </button>
    </section>

</main>

<footer class="flow-footer">
    <img src="{{ asset('assets/images/logo-tripora.png') }}" alt="Tripora">
    <span>Explore. Experience. Together.</span>
    <div>Home　 Destinations　 Experiences　 Promo　 Gallery　 Contact</div>
</footer>

<script src="{{ asset('js/vehicle-rental.js') }}"></script>
</body>
</html>
