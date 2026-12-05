
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tripora - Booking Bali</title>

    <link rel="stylesheet" href="{{ asset('css/booking.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body>

    <!-- NAVBAR -->
    <header class="navbar">
        <a href="{{ route('home.page') }}" class="logo-area">
            <img src="{{ asset('assets/images/logo-tripora.png') }}" alt="Tripora">
        </a>

        <nav class="nav-menu">
            <a href="{{ route('home.page') }}">Home</a>
            <a href="{{ route('destination') }}">Destinations</a>
            <a href="{{ route('experience') }}">Experiences</a>
            <a href="{{ route('promo') }}">Promo</a>
            <a href="{{ route('gallery') }}">Gallery</a>
            <a href="{{ route('contact') }}">Contact</a>
            <span class="nav-indicator"></span>
        </nav>

        <div class="nav-right">
            <div class="search-box">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" placeholder="Search">
            </div>

            <button class="favorite-btn" type="button" aria-label="Favorite">
                <i class="fa-regular fa-heart"></i>
            </button>

            <a href="{{ route('account') }}" class="profile">
                <img src="{{ asset('assets/images/profile.png') }}" alt="Profile">
            </a>
        </div>
    </header>


    <!-- HERO -->
    <section class="booking-hero">

        <div class="hero-overlay"></div>

        <div class="hero-content">
            <div class="hero-left">
                <p class="hero-label">PLAN YOUR NEXT ADVENTURE</p>
                <h1>Bali</h1>

                <p class="hero-subtitle">
                    Island of the Gods, a Paradise on Earth
                </p>

                <div class="hero-rating">
                    <span class="stars">★</span>
                    <span>4.8 (12.5k reviews)</span>
                    <span class="hero-country">Indonesia</span>
                </div>

                <div class="hero-tags">
                    <span>Beach</span>
                    <span>Culture</span>
                    <span>Nature</span>
                    <span>Adventure</span>
                </div>
            </div>

            <div class="hero-price-card">
                <div class="price-card-top">
                    <span class="trending"><i class="fa-solid fa-fire"></i> Trending</span>
                    <i class="fa-regular fa-heart"></i>
                </div>

                <h2>Rp 150.000</h2>
                <p>/ tiket masuk</p>

                <div class="price-divider"></div>

                <div class="price-info">
                    <span><i class="fa-regular fa-clock"></i> Jam Operasional</span>
                    <span><i class="fa-solid fa-location-dot"></i> Bali, Indonesia</span>
                </div>

                <a href="#booking-form" class="hero-book-button">
                    Rencanakan Perjalanan <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </div>

        <div class="hero-wave"></div>
    </section>


    <!-- BOOKING CONTENT -->
    <main class="booking-main">

        <div class="section-title reveal">
            <span class="title-line"></span>
            <p>BOOK YOUR TRIP</p>
        </div>

        <div class="booking-intro reveal">
            <div>
                <h2>Plan Your Bali Adventure</h2>
                <p>
                    Lengkapi detail perjalananmu dan bersiaplah menikmati
                    pengalaman liburan yang tak terlupakan bersama Tripora.
                </p>
            </div>

            <div class="booking-step">
                <span class="step-active">1</span>
                <span class="step-line"></span>
                <span>2</span>
                <span class="step-line"></span>
                <span>3</span>
                <div class="step-labels">
                    <small>Booking</small>
                    <small>Payment</small>
                    <small>Done</small>
                </div>
            </div>
        </div>


        <div class="booking-layout">

            <!-- FORM -->
            <section class="booking-form-card reveal" id="booking-form">

                <div class="card-heading">
                    <div>
                        <span class="small-label">TRIP INFORMATION</span>
                        <h3>Booking Details</h3>
                    </div>
                    <div class="heading-icon">
                        <i class="fa-regular fa-calendar-days"></i>
                    </div>
                </div>

                <form id="bookingForm">

                    <div class="form-row">
                        <div class="form-group">
                            <label for="startDate">Check-in Date</label>
                            <div class="input-wrap">
                                <i class="fa-regular fa-calendar"></i>
                                <input type="date" id="startDate" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="endDate">Check-out Date</label>
                            <div class="input-wrap">
                                <i class="fa-regular fa-calendar-check"></i>
                                <input type="date" id="endDate" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="travelers">Number of Travelers</label>
                            <div class="input-wrap">
                                <i class="fa-solid fa-users"></i>
                                <select id="travelers">
                                    <option value="1">1 Person</option>
                                    <option value="2">2 People</option>
                                    <option value="3">3 People</option>
                                    <option value="4">4 People</option>
                                    <option value="5">5 People</option>
                                    <option value="6">6 People</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="tripType">Trip Type</label>
                            <div class="input-wrap">
                                <i class="fa-solid fa-suitcase"></i>
                                <select id="tripType">
                                    <option value="Personal Trip">Personal Trip</option>
                                    <option value="Family Trip">Family Trip</option>
                                    <option value="Couple Trip">Couple Trip</option>
                                    <option value="Group Trip">Group Trip</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-group full-group">
                        <label for="notes">Special Requests <span>(Optional)</span></label>
                        <textarea id="notes" rows="3" placeholder="Write your special requests here..."></textarea>
                    </div>

                    <p class="form-error" id="dateError"></p>

                    <div class="form-bottom">
                        <a href="{{ route('vehicle-rental') }}" class="rental-button">
                            <i class="fa-solid fa-motorcycle"></i>
                            Sewa Kendaraan
                        </a>

                        <button type="submit" class="continue-button">
                            Continue to Payment
                            <i class="fa-solid fa-arrow-right"></i>
                        </button>
                    </div>

                </form>
            </section>


            <!-- SUMMARY -->
            <aside class="booking-summary reveal">

                <div class="summary-image">
                    <img src="{{ asset('assets/images/home/bali .jpg') }}" alt="Bali">
                    <span><i class="fa-solid fa-location-dot"></i> Bali, Indonesia</span>
                </div>

                <div class="summary-content">
                    <span class="small-label">YOUR BOOKING</span>
                    <h3>Trip Summary</h3>

                    <div class="summary-row">
                        <span>Destination</span>
                        <strong>Bali, Indonesia</strong>
                    </div>

                    <div class="summary-row">
                        <span>Travelers</span>
                        <strong id="summaryTravelers">1 Person</strong>
                    </div>

                    <div class="summary-row">
                        <span>Duration</span>
                        <strong id="summaryDuration">Not selected</strong>
                    </div>

                    <div class="summary-row">
                        <span>Trip Type</span>
                        <strong id="summaryTripType">Personal Trip</strong>
                    </div>

                    <div class="summary-divider"></div>

                    <div class="summary-row price-row">
                        <span>Ticket Price / Person</span>
                        <strong>Rp 150.000</strong>
                    </div>

                    <div class="summary-total">
                        <span>Estimated Total</span>
                        <strong id="summaryTotal">Rp 150.000</strong>
                    </div>

                    <p class="summary-note">
                        <i class="fa-solid fa-circle-info"></i>
                        Final price may change depending on selected services.
                    </p>
                </div>
            </aside>

        </div>


        <!-- BOTTOM BANNER -->
        <section class="booking-banner reveal">
            <div>
                <span>READY FOR YOUR NEXT JOURNEY?</span>
                <h2>Explore the beauty of Bali with Tripora!</h2>
                <p>Explore. Experience. Together.</p>
            </div>
            <i class="fa-solid fa-plane-departure"></i>
        </section>

    </main>


    <!-- FOOTER -->
    <footer class="footer">
        <div class="footer-brand">
            <img src="{{ asset('assets/images/logo-tripora.png') }}" alt="Tripora">
            <span>Explore. Experience. Together.</span>
        </div>

        <div class="footer-links">
            <a href="{{ route('home.page') }}">Home</a>
            <a href="{{ route('destination') }}">Destinations</a>
            <a href="{{ route('experience') }}">Experiences</a>
            <a href="{{ route('promo') }}">Promo</a>
            <a href="{{ route('gallery') }}">Gallery</a>
            <a href="{{ route('contact') }}">Contact</a>
        </div>

        <div class="footer-social">
            <i class="fa-brands fa-instagram"></i>
            <i class="fa-brands fa-youtube"></i>
            <i class="fa-brands fa-tiktok"></i>
            <i class="fa-brands fa-x-twitter"></i>
        </div>
    </footer>


    <script src="{{ asset('js/booking.js') }}"></script>
</body>
</html>
