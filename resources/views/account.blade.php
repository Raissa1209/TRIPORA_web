<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tripora - Account</title>

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <link rel="stylesheet" href="../css/account.css">
</head>

<body>

<!-- ==================================================
     HEADER / HERO
================================================== -->

<header class="account-header">

    <!-- NAVBAR -->
    <nav class="navbar">

        <!-- LOGO -->
        <a href="{{ route('home.page') }}" class="logo">
            <img src="../assets/images/logo-tripora.png" alt="Tripora">
        </a>

        <!-- MENU -->
        <div class="nav-menu">

            <span class="nav-indicator"></span>

<a href="{{ route('home.page') }}" data-nav="Home">
    Home
</a>

            <a href="destination.html" data-nav="Destinations">
                Destinations
            </a>

            <a href="experiences.html" data-nav="Experiences">
                Experiences
            </a>

            <a href="promo.html" data-nav="Promo">
                Promo
            </a>

            <a href="gallery.html" data-nav="Gallery">
                Gallery
            </a>

            <a href="contact.html" data-nav="Contact">
                Contact
            </a>

        </div>

        <!-- RIGHT NAV -->
        <div class="nav-right">

            <div class="nav-search">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" placeholder="Search">
            </div>

            <button class="favorite-top">
                <i class="fa-regular fa-heart"></i>
            </button>

            <a href="account.html" class="profile-top">
    <img src="../assets/images/profile.png"
        alt="Profile">
</a>

        </div>

    </nav>


    <!-- HERO TEXT -->

    <div class="hero-text">

        <h1>
            Welcome Back,<br>
            <span>Raissa!</span>
        </h1>

        <p>
            Keep exploring the world with Tripora
        </p>

    </div>

</header>


<!-- ==================================================
     ACCOUNT MAIN
================================================== -->

<main class="account-container">


    <!-- ==================================================
         LEFT SIDEBAR
    ================================================== -->

    <aside class="profile-sidebar">

        <!-- PROFILE -->
        <div class="profile-box">

            <div class="profile-image-wrapper">

                <img src="../assets/images/profile.png"
                    alt="Raissa">

                <button class="edit-photo">
                    <i class="fa-solid fa-pen"></i>
                </button>

            </div>


            <h2>Raissa Rahmania Ilmi</h2>

            <p>
                raissa.ilmi@gmail.com
            </p>

        </div>


        <!-- ACCOUNT MENU -->

        <div class="account-menu">

            <button class="account-menu-item active"
                data-page="profile">

                <i class="fa-solid fa-user"></i>

                <span>My Profile</span>

            </button>


            <a href="{{ route('mytrip') }}" class="account-menu-item">
    <i class="fa-solid fa-suitcase-rolling"></i>
    <span>My Trip</span>
</a>

            <a href="{{ route('wishlist') }}" class="account-menu-item active">
    <i class="fa-regular fa-heart"></i>
    <span>Wishlist</span>
</a>


            <button class="account-menu-item"
                data-page="history">

                <i class="fa-solid fa-clock-rotate-left"></i>

                <span>Travel History</span>

            </button>


            <button class="account-menu-item"
                data-page="settings">

                <i class="fa-solid fa-gear"></i>

                <span>Settings</span>

            </button>


            <button class="account-menu-item"
                data-page="help">

                <i class="fa-solid fa-headset"></i>

                <span>Help Center</span>

            </button>


            <button class="account-menu-item logout-item"
                data-page="logout">

                <i class="fa-solid fa-right-from-bracket"></i>

                <span>Log Out</span>

            </button>

        </div>

    </aside>


    <!-- ==================================================
         RIGHT CONTENT
    ================================================== -->

    <section class="account-content">


        <!-- ==================================================
             PROFILE PAGE
        ================================================== -->

        <div class="account-page active-page" id="profile">

            <div class="profile-info-card">

                <div class="card-title-row">

                    <h3>
                        Profile Information
                    </h3>

                    <button class="edit-profile-btn">
                        <i class="fa-solid fa-pen"></i>
                        Edit Profile
                    </button>

                </div>


                <div class="profile-details">

                    <h2>
                        Raissa Rahmania Ilmi
                    </h2>

                    <p class="email">
                        raissa.ilmi@gmail.com
                    </p>


                    <div class="detail-bottom">

                        <span>
                            <i class="fa-solid fa-location-dot"></i>
                            Indonesia
                        </span>

                        <span>
                            <i class="fa-regular fa-calendar"></i>
                            Joined since<br>
                            Nov 2026
                        </span>

                        <span>
                            <i class="fa-solid fa-star"></i>
                            Travel Enthusiast
                        </span>

                    </div>

                </div>

            </div>


            <!-- TRAVEL STATS -->

            <div class="stats-card">

                <h3>
                    <i class="fa-solid fa-chart-simple"></i>
                    My Travel Stats
                </h3>


                <div class="stats">

                    <div class="stat-item">

                        <strong>12</strong>

                        <span>Trips</span>

                    </div>


                    <div class="stat-item">

                        <strong>24</strong>

                        <span>Destinations</span>

                    </div>


                    <div class="stat-item">

                        <strong>98</strong>

                        <span>Favorites</span>

                    </div>

                </div>


                <div class="quote">
                    “Collect moments,<br>
                    not things”
                </div>

            </div>


            <!-- SMALL DECORATION -->

            <div class="profile-decoration">

                <div class="airplane">
                    <i class="fa-solid fa-plane"></i>
                </div>

                <p>
                    I can't be your love<br>
                    cause I'm afraid I'll ruin your life
                </p>

            </div>


            <!-- WISHLIST PREVIEW -->

            <div class="section-header">

                <h2>
                    <i class="fa-regular fa-heart"></i>
                    My Wishlist
                </h2>

                <button class="see-all"
                    data-page="wishlist">
                    See All →
                </button>

            </div>


            <div class="mini-destination-grid">

                <div class="mini-card">

                    <img src="../assets/images/home/kyoto.jpe">

                    <div>
                        <strong>Mount Fuji</strong>
                        <small>Japan</small>
                    </div>

                    <i class="fa-regular fa-heart"></i>

                </div>


                <div class="mini-card">

                    <img src="../assets/images/home/bali .jpg">

                    <div>
                        <strong>Bali</strong>
                        <small>Indonesia</small>
                    </div>

                    <i class="fa-regular fa-heart"></i>

                </div>


                <div class="mini-card">

                    <img src="../assets/images/home/destination/eiffel.jpg">

                    <div>
                        <strong>Eiffel Tower</strong>
                        <small>Paris</small>
                    </div>

                    <i class="fa-regular fa-heart"></i>

                </div>

            </div>


            <!-- RECENT ACTIVITY -->

            <div class="section-header">

                <h2>
                    <i class="fa-solid fa-clock-rotate-left"></i>
                    Recent Activity
                </h2>

                <button class="see-all"
                    data-page="history">
                    See All →
                </button>

            </div>


            <div class="activity-card">

                <div class="activity">

                    <img src="../assets/images/home/kyoto.jpe">

                    <div>
                        <strong>
                            You saved a destination: Mount Fuji
                        </strong>

                        <small>
                            2 hours ago
                        </small>
                    </div>

                    <i class="fa-solid fa-chevron-right"></i>

                </div>


                <div class="activity">

                    <img src="../assets/images/home/bali .jpg">

                    <div>
                        <strong>
                            You viewed: Bali Travel Guide
                        </strong>

                        <small>
                            3 days ago
                        </small>
                    </div>

                    <i class="fa-solid fa-chevron-right"></i>

                </div>


                <div class="activity">

                    <img src="../assets/images/home/destination/europe gateway.jpg">

                    <div>
                        <strong>
                            You booked a promo: Summer Getaway
                        </strong>

                        <small>
                            1 week ago
                        </small>
                    </div>

                    <i class="fa-solid fa-chevron-right"></i>

                </div>

            </div>


            <!-- PROMO BANNER OVERLAY -->
<div class="account-promo">
    <img src="../assets/images/home/destination/next advanture airplane.jpg" alt="Promo Map" class="promo-bg-img">

    <div class="account-promo-content">
        <h2>Ready for Your Next Adventure?</h2>
        <p>Discover more amazing places with Tripora.</p>
    </div>

    <button class="account-promo-btn">
        Explore Destinations &rarr;
    </button>
</div>

        <!-- ==================================================
             MY TRIP
        ================================================== -->

        <div class="account-page" id="trip">

            <div class="page-heading">

                <h1>My Trip</h1>

                <p>
                    Manage and explore your upcoming trips.
                </p>

            </div>


            <div class="trip-list">

                <div class="trip-card">

                    <img src="../assets/images/account/mount-fuji.jpg">

                    <div class="trip-info">

                        <h2>Mount Fuji</h2>

                        <p>
                            <i class="fa-solid fa-location-dot"></i>
                            Japan
                        </p>

                        <p>
                            <i class="fa-regular fa-calendar"></i>
                            Apr 2026 – May 2026
                        </p>

                        <span class="status completed">
                            ✓ Completed
                        </span>

                    </div>

                </div>


                <div class="trip-card">

                    <img src="../assets/images/account/bali.jpg">

                    <div class="trip-info">

                        <h2>Bali</h2>

                        <p>
                            <i class="fa-solid fa-location-dot"></i>
                            Indonesia
                        </p>

                        <p>
                            <i class="fa-regular fa-calendar"></i>
                            Nov 2026 – Dec 2026
                        </p>

                        <span class="status upcoming">
                            ✈ Upcoming
                        </span>

                    </div>

                </div>


                <div class="trip-card">

                    <img src="../assets/images/account/egypt.jpg">

                    <div class="trip-info">

                        <h2>Great Sphinx of Giza</h2>

                        <p>
                            <i class="fa-solid fa-location-dot"></i>
                            Egypt
                        </p>

                        <p>
                            <i class="fa-regular fa-calendar"></i>
                            Jan 2027 – Mar 2027
                        </p>

                        <span class="status upcoming">
                            ✈ Upcoming
                        </span>

                    </div>

                </div>


                <div class="trip-card">

                    <img src="../assets/images/account/bali.jpg">

                    <div class="trip-info">

                        <h2>Yogyakarta</h2>

                        <p>
                            <i class="fa-solid fa-location-dot"></i>
                            Indonesia
                        </p>

                        <p>
                            <i class="fa-regular fa-calendar"></i>
                            June 2026 – July 2026
                        </p>

                        <span class="status completed">
                            ✓ Completed
                        </span>

                    </div>

                </div>

            </div>

        </div>


        <!-- ==================================================
             WISHLIST
        ================================================== -->

        <div class="account-page" id="wishlist">

            <div class="page-heading">

                <h1>My Wishlist</h1>

                <p>
                    Places you want to visit someday.
                </p>

            </div>


            <div class="large-destination-grid">

                <div class="large-destination-card">

                    <img src="../assets/images/account/bali.jpg">

                    <div class="destination-info">

                        <span class="saved">
                            ✓ Saved
                        </span>

                        <h2>Bali</h2>

                        <p>
                            <i class="fa-solid fa-location-dot"></i>
                            Indonesia
                        </p>

                        <small>
                            A beautiful tropical destination.
                        </small>

                    </div>

                </div>


                <div class="large-destination-card">

                    <img src="../assets/images/account/mount-fuji.jpg">

                    <div class="destination-info">

                        <span class="visited">
                            ✓ Visited
                        </span>

                        <h2>Mount Fuji</h2>

                        <p>
                            <i class="fa-solid fa-location-dot"></i>
                            Japan
                        </p>

                        <small>
                            A memorable trip.
                        </small>

                    </div>

                </div>


                <div class="large-destination-card">

                    <img src="../assets/images/account/rio.jpg">

                    <div class="destination-info">

                        <span class="saved">
                            ♡ Saved
                        </span>

                        <h2>Rio de Janeiro</h2>

                        <p>
                            <i class="fa-solid fa-location-dot"></i>
                            Brazil
                        </p>

                        <small>
                            Saved for later.
                        </small>

                    </div>

                </div>


                <div class="large-destination-card">

                    <img src="../assets/images/account/dalmatia.jpg">

                    <div class="destination-info">

                        <span class="upcoming">
                            ✈ Upcoming
                        </span>

                        <h2>Dalmatia</h2>

                        <p>
                            <i class="fa-solid fa-location-dot"></i>
                            Croatia
                        </p>

                        <small>
                            Dream destination.
                        </small>

                    </div>

                </div>

            </div>

        </div>


        <!-- ==================================================
             TRAVEL HISTORY
        ================================================== -->

        <div class="account-page" id="history">

            <div class="page-heading">

                <h1>Travel History</h1>

                <p>
                    Your previous and planned journeys.
                </p>

            </div>


            <div class="history-list">

                <div class="history-card">

                    <img src="../assets/images/account/bali.jpg">

                    <div>

                        <span class="history-status visited">
                            ✓ Traveled
                        </span>

                        <h2>Bali</h2>

                        <p>
                            <i class="fa-solid fa-location-dot"></i>
                            Indonesia
                        </p>

                        <small>
                            A memorable trip.
                        </small>

                    </div>

                </div>


                <div class="history-card">

                    <img src="../assets/images/account/mount-fuji.jpg">

                    <div>

                        <span class="history-status visited">
                            ✓ Visited
                        </span>

                        <h2>Mount Fuji</h2>

                        <p>
                            <i class="fa-solid fa-location-dot"></i>
                            Japan
                        </p>

                        <small>
                            One of my favorite journeys.
                        </small>

                    </div>

                </div>


                <div class="history-card">

                    <img src="../assets/images/account/tokyo.jpg">

                    <div>

                        <span class="history-status booked">
                            ✈ Booked
                        </span>

                        <h2>Tokyo</h2>

                        <p>
                            <i class="fa-solid fa-location-dot"></i>
                            Japan
                        </p>

                        <small>
                            Flight booked.
                        </small>

                    </div>

                </div>


                <div class="history-card">

                    <img src="../assets/images/account/egypt.jpg">

                    <div>

                        <span class="history-status wishlist">
                            ♡ Add to Wishlist
                        </span>

                        <h2>Great Sphinx</h2>

                        <p>
                            <i class="fa-solid fa-location-dot"></i>
                            Egypt
                        </p>

                        <small>
                            Saved for later.
                        </small>

                    </div>

                </div>

            </div>

        </div>


        <!-- ==================================================
             SETTINGS
        ================================================== -->

        <div class="account-page" id="settings">

            <div class="page-heading">

                <h1>Settings</h1>

                <p>
                    Manage your account preferences.
                </p>

            </div>


            <div class="settings-card">

                <div class="setting-row">

                    <div class="setting-icon">
                        <i class="fa-regular fa-bell"></i>
                    </div>

                    <div class="setting-text">

                        <h3>Notifications</h3>

                        <p>
                            Get updates on your trips and activities
                        </p>

                    </div>

                    <label class="switch">

                        <input type="checkbox" checked>

                        <span></span>

                    </label>

                </div>


                <div class="setting-row">

                    <div class="setting-icon">
                        <i class="fa-solid fa-globe"></i>
                    </div>

                    <div class="setting-text">

                        <h3>Languages</h3>

                        <p>
                            Change app language
                        </p>

                    </div>

                    <span class="setting-value">
                        English
                    </span>

                </div>


                <div class="setting-row clickable">

                    <div class="setting-icon">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>

                    <div class="setting-text">

                        <h3>Privacy & Security</h3>

                        <p>
                            Manage your data and security
                        </p>

                    </div>

                    <i class="fa-solid fa-arrow-right"></i>

                </div>


                <div class="setting-row clickable">

                    <div class="setting-icon">
                        <i class="fa-solid fa-headset"></i>
                    </div>

                    <div class="setting-text">

                        <h3>Help Center</h3>

                        <p>
                            Find answers or contact us
                        </p>

                    </div>

                    <i class="fa-solid fa-arrow-right"></i>

                </div>


                <div class="setting-row clickable">

                    <div class="setting-icon">
                        <i class="fa-solid fa-circle-info"></i>
                    </div>

                    <div class="setting-text">

                        <h3>About Tripora</h3>

                        <p>
                            Learn more about our apps
                        </p>

                    </div>

                    <i class="fa-solid fa-arrow-right"></i>

                </div>

            </div>


            <div class="logout-setting">

                <div class="setting-icon">
                    <i class="fa-solid fa-right-from-bracket"></i>
                </div>

                <div>

                    <h3>Logout</h3>

                    <p>
                        Sign out from your account
                    </p>

                </div>

                <i class="fa-solid fa-arrow-right"></i>

            </div>

        </div>


        <!-- ==================================================
             HELP CENTER
        ================================================== -->

        <div class="account-page" id="help">

            <div class="page-heading">

                <h1>Help Center</h1>

                <p>
                    Find answers to your questions.
                </p>

            </div>


            <div class="help-search">

                <i class="fa-solid fa-magnifying-glass"></i>

                <input
                    type="text"
                    placeholder="Search for help">

            </div>


            <h2 class="help-title">
                <i class="fa-solid fa-bolt"></i>
                Quick Help
            </h2>

            <p class="help-subtitle">
                Find what you need quickly
            </p>


            <div class="quick-help">

                <div>
                    <i class="fa-solid fa-plane"></i>
                    <span>Booking Issues</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </div>

                <div>
                    <i class="fa-regular fa-compass"></i>
                    <span>App Features</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </div>

                <div>
                    <i class="fa-regular fa-credit-card"></i>
                    <span>Payment & Refund</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </div>

                <div>
                    <i class="fa-regular fa-user"></i>
                    <span>Account Settings</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </div>

            </div>


            <h2 class="help-title faq-title">

                <i class="fa-regular fa-circle-question"></i>

                Frequently Asked Questions

            </h2>

            <p class="help-subtitle">
                Find answers to common questions
            </p>


            <div class="faq">

                <div>
                    <span>
                        How do I book a trip?
                    </span>

                    <i class="fa-solid fa-arrow-right"></i>
                </div>

                <div>
                    <span>
                        How can I add a destination to my wishlist?
                    </span>

                    <i class="fa-solid fa-arrow-right"></i>
                </div>

                <div>
                    <span>
                        Can I cancel my booking?
                    </span>

                    <i class="fa-solid fa-arrow-right"></i>
                </div>

                <div>
                    <span>
                        Is my data safe on Tripora?
                    </span>

                    <i class="fa-solid fa-arrow-right"></i>
                </div>

                <div>
                    <span>
                        Do you have any travel rewards?
                    </span>

                    <i class="fa-solid fa-arrow-right"></i>
                </div>

            </div>


            <h2 class="help-title">

                <i class="fa-solid fa-headset"></i>

                Still Need Help?

            </h2>

            <p class="help-subtitle">
                Our team is ready to assist you
            </p>


            <div class="contact-help">

                <i class="fa-regular fa-envelope"></i>

                <div>

                    <h3>
                        Contact us
                    </h3>

                    <p>
                        Send us an email
                    </p>

                </div>

                <i class="fa-solid fa-arrow-right"></i>

            </div>

        </div>


        <!-- ==================================================
             LOGOUT
        ================================================== -->

        <div class="account-page logout-page" id="logout">

            <div class="logout-content">

                <div class="logout-plane">

                    <i class="fa-solid fa-plane"></i>

                </div>


                <h1>
                    Sign Out from Tripora?
                </h1>

                <p>
                    You'll need to log in again to access
                    <br>
                    your account and travel plans.
                </p>


                <button class="logout-confirm">
                    Yes, Log Out
                    <i class="fa-solid fa-arrow-right"></i>
                </button>


                <button class="logout-cancel">
                    Cancel
                </button>


                <div class="dont-worry">

                    <i class="fa-solid fa-circle-info"></i>

                    <div>

                        <h2>
                            Don't worry!
                        </h2>

                        <p>
                            Your trip data will be saved, and you can
                            access it anytime after logging back in.
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </section>

</main>


<!-- ==================================================
     FOOTER
================================================== -->

<footer class="footer">

    <div class="footer-logo">

        <img src="../assets/images/logo-tripora.png">

        <p>
            Explore. Experience. Together.
        </p>

    </div>


    <div class="footer-links">

        <a href="{{ route('home.page') }}">Home</a>
        <a href="destination.html">Destinations</a>
        <a href="experiences.html">Experiences</a>
        <a href="promo.html">Promo</a>
        <a href="gallery.html">Gallery</a>
        <a href="contact.html">Contact</a>

    </div>


    <div class="social-icons">

        <i class="fa-brands fa-instagram"></i>
        <i class="fa-brands fa-youtube"></i>
        <i class="fa-brands fa-tiktok"></i>
        <i class="fa-brands fa-x-twitter"></i>

    </div>

</footer>


<script src="../js/account.js"></script>

</body>
</html>