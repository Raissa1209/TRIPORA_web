
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tripora - My Trip</title>

    <!-- FONT AWESOME -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/account.css') }}">
    <link rel="stylesheet" href="{{ asset('css/trip.css') }}">
    <link rel="stylesheet" href="{{ asset('css/mytrip.css') }}">

</head>

<body>

    <!-- NAVBAR -->
    <header class="navbar">

        <div class="logo">
            <a href="{{ route('home.page') }}">
                <img src="{{ asset('assets/images/logo-tripora.png') }}" alt="Tripora">
            </a>
        </div>

        <nav class="nav-menu">
            <a href="{{ route('home.page') }}">Home</a>
            <a href="{{ route('destination') }}">Destinations</a>
            <a href="{{ route('experience') }}">Experiences</a>
            <a href="{{ route('promo') }}">Promo</a>
            <a href="{{ route('gallery') }}">Gallery</a>
            <a href="{{ route('contact') }}">Contact</a>
        </nav>

        <div class="nav-right">

            <div class="nav-search">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" placeholder="Search">
            </div>

            <!-- WISHLIST -->
            <a href="{{ route('wishlist') }}" class="nav-heart">
                <i class="fa-regular fa-heart"></i>
            </a>

            <!-- ACCOUNT -->
            <a href="{{ route('account') }}" class="profile-nav">
                <img src="{{ asset('assets/images/profile.png') }}" alt="Profile">
                <span>Account</span>
            </a>

        </div>

    </header>


    <!-- MAIN ACCOUNT -->
    <main class="account-container">

        <!-- SIDEBAR -->
        <aside class="account-sidebar">

            <div class="profile-box">

                <div class="profile-image-wrapper">

                    <img
                        src="{{ asset('assets/images/profile.png') }}"
                        alt="Raissa Ilmi">

                    <button class="edit-photo" type="button">
                        <i class="fa-solid fa-pen"></i>
                    </button>

                </div>

                <h2>Raissa Rahmawati Ilmi</h2>

                <p>raissa.ilmi@gmail.com</p>

            </div>


            <!-- ACCOUNT MENU -->
            <div class="account-menu">

                <!-- MY PROFILE -->
                <a href="{{ route('account') }}" class="account-menu-item">
                    <i class="fa-solid fa-user"></i>
                    <span>My Profile</span>
                </a>

                <!-- MY TRIP -->
                <a href="{{ route('mytrip') }}" class="account-menu-item active">
                    <i class="fa-solid fa-suitcase-rolling"></i>
                    <span>My Trip</span>
                </a>

                <!-- WISHLIST -->
                <a href="{{ route('wishlist') }}" class="account-menu-item">
                    <i class="fa-regular fa-heart"></i>
                    <span>Wishlist</span>
                </a>

                <!-- TRAVEL HISTORY -->
                <a href="{{ route('history') }}" class="account-menu-item">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                    <span>Travel History</span>
                </a>

                <!-- SETTINGS -->
<a href="{{ route('user.settings') }}" class="account-menu-item">
    <i class="fa-solid fa-gear"></i>
    <span>Settings</span>
</a>

                <!-- HELP CENTER -->
                <a href="{{ route('help') }}" class="account-menu-item">
                    <i class="fa-solid fa-headset"></i>
                    <span>Help Center</span>
                </a>

                <!-- LOG OUT -->
                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit" class="logout-btn">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Log Out</span>
                    </button>
                </form>

            </div>

        </aside>


        <!-- MY TRIP CONTENT -->
        <section class="trip-content">

            <div class="page-heading">
                <h1>My Trip</h1>
                <p>
                    Keep track of your upcoming and completed journeys.
                </p>
            </div>


            <!-- TRIP LIST -->
            <div class="trip-list">


                <!-- YOGYAKARTA -->
                <div class="trip-card">

                    <div class="trip-image">
                        <img
                            src="{{ asset('assets/images/yogyakarta.jpe') }}"
                            alt="Yogyakarta">
                    </div>

                    <div class="trip-info">

                        <h2>Yogyakarta</h2>

                        <p>
                            <i class="fa-solid fa-location-dot"></i>
                            Indonesia
                        </p>

                        <p>
                            <i class="fa-regular fa-calendar"></i>
                            June 2026 - July 2026
                        </p>

                        <span class="status completed">
                            <i class="fa-solid fa-check"></i>
                            Completed
                        </span>

                    </div>

                </div>


                <!-- SHANGHAI -->
                <div class="trip-card">

                    <div class="trip-image">
                        <img
                            src="{{ asset('assets/images/shanghai.jpe') }}"
                            alt="Shanghai">
                    </div>

                    <div class="trip-info">

                        <h2>Shanghai</h2>

                        <p>
                            <i class="fa-solid fa-location-dot"></i>
                            China
                        </p>

                        <p>
                            <i class="fa-regular fa-calendar"></i>
                            October 2025 - December 2025
                        </p>

                        <span class="status past">
                            <i class="fa-solid fa-clock"></i>
                            Past Trip
                        </span>

                    </div>

                </div>


                <!-- DALMATIA -->
                <div class="trip-card">

                    <div class="trip-image">
                        <img
                            src="{{ asset('assets/images/dalmatia.jpe') }}"
                            alt="Dalmatia">
                    </div>

                    <div class="trip-info">

                        <h2>Dalmatia</h2>

                        <p>
                            <i class="fa-solid fa-location-dot"></i>
                            Croatia
                        </p>

                        <p>
                            <i class="fa-regular fa-calendar"></i>
                            April 2027 - May 2027
                        </p>

                        <span class="status upcoming">
                            <i class="fa-solid fa-plane"></i>
                            Upcoming
                        </span>

                    </div>

                </div>


                <!-- RIO DE JANEIRO -->
                <div class="trip-card">

                    <div class="trip-image">
                        <img
                            src="{{ asset('assets/images/home/rio.jpg') }}"
                            alt="Rio de Janeiro">
                    </div>

                    <div class="trip-info">

                        <h2>Rio de Janeiro</h2>

                        <p>
                            <i class="fa-solid fa-location-dot"></i>
                            Brazil
                        </p>

                        <p>
                            <i class="fa-regular fa-calendar"></i>
                            October 2027 - November 2027
                        </p>

                        <span class="status upcoming">
                            <i class="fa-solid fa-plane"></i>
                            Upcoming
                        </span>

                    </div>

                </div>


                <!-- BANGKOK -->
                <div class="trip-card">

                    <div class="trip-image">
                        <img
                            src="{{ asset('assets/images/bangkok.jpe') }}"
                            alt="Bangkok">
                    </div>

                    <div class="trip-info">

                        <h2>Bangkok</h2>

                        <p>
                            <i class="fa-solid fa-location-dot"></i>
                            Thailand
                        </p>

                        <p>
                            <i class="fa-regular fa-calendar"></i>
                            October 2025 - November 2025
                        </p>

                        <span class="status past">
                            <i class="fa-solid fa-clock"></i>
                            Past Trip
                        </span>

                    </div>

                </div>


                <!-- BUSAN -->
                <div class="trip-card">

                    <div class="trip-image">
                        <img
                            src="{{ asset('assets/images/busan.jpe') }}"
                            alt="Busan">
                    </div>

                    <div class="trip-info">

                        <h2>Busan</h2>

                        <p>
                            <i class="fa-solid fa-location-dot"></i>
                            South Korea
                        </p>

                        <p>
                            <i class="fa-regular fa-calendar"></i>
                            October 2026 - November 2026
                        </p>

                        <span class="status completed">
                            <i class="fa-solid fa-check"></i>
                            Completed
                        </span>

                    </div>

                </div>


                <!-- COLOGNE -->
                <div class="trip-card">

                    <div class="trip-image">
                        <img
                            src="{{ asset('assets/images/cologne-ct.jpe') }}"
                            alt="Cologne Cathedral">
                    </div>

                    <div class="trip-info">

                        <h2>Cologne Cathedral</h2>

                        <p>
                            <i class="fa-solid fa-location-dot"></i>
                            Germany
                        </p>

                        <p>
                            <i class="fa-regular fa-calendar"></i>
                            February 2027 - April 2027
                        </p>

                        <span class="status upcoming">
                            <i class="fa-solid fa-plane"></i>
                            Upcoming
                        </span>

                    </div>

                </div>


            </div>

        </section>

    </main>


    <!-- FOOTER -->
    <footer class="footer">

        <div class="footer-logo">

            <img
                src="{{ asset('assets/images/logo-tripora.png') }}"
                alt="Tripora">

            <p>Explore. Experience. Together.</p>

        </div>

        <div class="footer-links">

            <a href="{{ route('home.page') }}">Home</a>
            <a href="{{ route('destination') }}">Destinations</a>
            <a href="{{ route('experience') }}">Experiences</a>
            <a href="{{ route('promo') }}">Promo</a>
            <a href="{{ route('gallery') }}">Gallery</a>
            <a href="{{ route('contact') }}">Contact</a>

        </div>

        <div class="social-icons">

            <a href="#"><i class="fa-brands fa-instagram"></i></a>
            <a href="#"><i class="fa-brands fa-facebook"></i></a>
            <a href="#"><i class="fa-brands fa-tiktok"></i></a>
            <a href="#"><i class="fa-brands fa-x-twitter"></i></a>

        </div>

    </footer>

</body>
</html>
