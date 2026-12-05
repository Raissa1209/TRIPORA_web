
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tripora - Help Center</title>

    <!-- ICONS -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- FONTS -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #fff;
            color: #173e50;
            overflow-x: hidden;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button, input {
            font: inherit;
        }

        button {
            cursor: pointer;
        }

        /* NAVBAR */
        .navbar {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 75px;
            padding: 0 5%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            z-index: 10;
        }

        .logo img {
            width: 100px;
            height: auto;
            object-fit: contain;
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .nav-search {
            display: flex;
            align-items: center;
            gap: 8px;
            width: 150px;
            padding: 9px 13px;
            background: #fff;
            color: #173e50;
            border-radius: 25px;
        }

        .nav-search input {
            width: 100%;
            border: none;
            outline: none;
            background: transparent;
            font-size: 12px;
        }

        .nav-heart {
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #fff;
            color: #173e50;
            border-radius: 50%;
            transition: .2s;
        }

        .nav-heart:hover {
            background: #dff2f6;
            transform: translateY(-2px);
        }

        .profile-nav {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 9px 14px;
            background: #173e50;
            color: #fff;
            border-radius: 25px;
            font-size: 12px;
        }

        /* HERO */
        .hero {
            height: 290px;
            padding: 30px 6% 60px;
            background:
                linear-gradient(
                    to bottom,
                    rgba(10, 40, 55, .03),
                    rgba(10, 40, 55, .2)
                ),
                url("{{ asset('assets/images/bali.jpg') }}");
            background-size: cover;
            background-position: center;
            position: relative;
            color: #fff;
        }

        .hero::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(
                to top,
                rgba(10, 40, 55, .55),
                transparent 70%
            );
            pointer-events: none;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 650px;
            margin-top: 65px;
        }

        .hero-content h1 {
            font-family: 'Playfair Display', serif;
            font-size: 42px;
            line-height: 1.1;
            margin-bottom: 12px;
        }

        .hero-content p {
            font-size: 15px;
            color: #f1f6f7;
        }

        /* ACCOUNT LAYOUT */
        .account-container {
            width: 100%;
            max-width: 1400px;
            margin: -25px auto 0;
            padding: 0 30px 55px;
            display: grid;
            grid-template-columns: 290px minmax(0, 1fr);
            gap: 25px;
            align-items: start;
            position: relative;
            z-index: 3;
        }

        /* SIDEBAR */
        .account-sidebar {
            background: #e5f4f8;
            border-radius: 30px;
            padding: 30px 20px;
        }

        .profile-box {
            text-align: center;
            margin-bottom: 28px;
        }

        .profile-image-wrapper {
            position: relative;
            width: 120px;
            height: 120px;
            margin: 0 auto 15px;
        }

        .profile-image-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
            border: 4px solid #fff;
        }

        .edit-photo {
            position: absolute;
            bottom: 2px;
            right: 2px;
            width: 30px;
            height: 30px;
            background: #fff;
            color: #173e50;
            border: none;
            border-radius: 50%;
            box-shadow: 0 2px 8px #00000015;
        }

        .profile-box h2 {
            font-size: 17px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .profile-box p {
            font-size: 13px;
            color: #627e89;
        }

        .account-menu {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .account-menu-item {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 11px 14px;
            border-radius: 14px;
            font-size: 13px;
            font-weight: 500;
            color: #173e50;
            transition: .2s;
        }

        .account-menu-item i {
            width: 20px;
            text-align: center;
            font-size: 16px;
        }

        .account-menu-item:hover {
            background: #d3eaf0;
        }

        .account-menu-item.active {
            background: #63c2d4;
            color: #fff;
        }

        .account-menu-item.logout {
            margin-top: 8px;
        }

        /* MAIN CONTENT */
        .account-content {
            min-width: 0;
            padding-top: 15px;
        }

        .top-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
            margin-bottom: 25px;
        }

        .info-card {
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 4px 10px #00000012;
            overflow: hidden;
        }

        .card-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 15px 18px;
            border-bottom: 1px solid #edf0f1;
        }

        .card-heading h3 {
            font-size: 14px;
            font-weight: 600;
        }

        .edit-button {
            display: flex;
            align-items: center;
            gap: 5px;
            padding: 7px 12px;
            background: #e1f4f8;
            color: #173e50;
            border: none;
            border-radius: 20px;
            font-size: 10px;
            transition: .2s;
        }

        .edit-button:hover {
            background: #ccebf1;
        }

        .profile-details {
            padding: 16px 18px;
        }

        .profile-details h2 {
            font-size: 15px;
            margin-bottom: 4px;
        }

        .profile-details .email {
            font-size: 11px;
            color: #9aaab0;
        }

        .profile-meta {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin-top: 20px;
            font-size: 10px;
            color: #526b76;
        }

        .profile-meta span {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        /* STATS */
        .stats-card {
            padding: 18px;
        }

        .stats-card h3 {
            font-family: 'Playfair Display', serif;
            font-size: 18px;
            margin-bottom: 20px;
            color: #173e50;
        }

        .stats-row {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            text-align: center;
        }

        .stat-item {
            border-right: 1px solid #d9e0e3;
        }

        .stat-item:last-child {
            border-right: none;
        }

        .stat-item i {
            font-size: 16px;
            margin-bottom: 6px;
        }

        .stat-item strong {
            display: block;
            font-size: 13px;
        }

        .stat-item span {
            display: block;
            font-size: 10px;
            color: #7a8c94;
        }

        .stats-quote {
            margin-top: 18px;
            padding: 12px;
            background: #e4f3f8;
            border-radius: 14px;
            text-align: center;
            font-family: 'Playfair Display', serif;
            font-size: 12px;
            line-height: 1.5;
        }

        /* SEARCH */
        .help-search {
            display: flex;
            align-items: center;
            gap: 15px;
            width: 100%;
            padding: 16px 20px;
            margin-bottom: 28px;
            background: #f6fbfd;
            border: 1px solid #edf3f5;
            border-radius: 25px;
            box-shadow: 0 4px 7px #00000012;
        }

        .help-search i {
            font-size: 18px;
            color: #607b86;
        }

        .help-search input {
            width: 100%;
            border: none;
            outline: none;
            background: transparent;
            color: #173e50;
            font-size: 14px;
        }

        .help-search input::placeholder {
            color: #91a0a7;
        }

        /* SECTIONS */
        .help-section {
            margin-bottom: 28px;
        }

        .section-heading {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 16px;
        }

        .section-heading > i {
            font-size: 22px;
            color: #173e50;
            margin-top: 3px;
        }

        .section-heading h2 {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            color: #172d36;
            margin-bottom: 3px;
        }

        .section-heading p {
            font-size: 12px;
            color: #9aaab0;
        }

        /* QUICK HELP */
        .quick-help-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .quick-help-card {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 17px 18px;
            background: #e7f5f8;
            border-radius: 14px;
            color: #173e50;
            transition: .2s;
        }

        .quick-help-card:hover {
            background: #d4edf3;
            transform: translateY(-2px);
        }

        .quick-help-card > i:first-child {
            font-size: 23px;
            width: 30px;
            text-align: center;
        }

        .quick-help-card span {
            flex: 1;
            font-size: 13px;
            font-weight: 500;
        }

        .quick-help-card .arrow {
            font-size: 18px;
        }

        /* FAQ */
        .faq-list {
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 4px 10px #00000012;
            padding: 5px 18px;
        }

        .faq-item {
            border-bottom: 1px solid #e6eaec;
        }

        .faq-item:last-child {
            border-bottom: none;
        }

        .faq-question {
            display: flex;
            align-items: center;
            gap: 14px;
            width: 100%;
            padding: 17px 0;
            background: transparent;
            border: none;
            text-align: left;
            color: #172d36;
        }

        .faq-question > i:first-child {
            width: 25px;
            font-size: 20px;
            text-align: center;
        }

        .faq-question span {
            flex: 1;
            font-size: 13px;
        }

        .faq-question .arrow {
            font-size: 17px;
            transition: transform .2s;
        }

        .faq-item.open .arrow {
            transform: rotate(90deg);
        }

        .faq-answer {
            display: none;
            padding: 0 35px 18px 39px;
            font-size: 12px;
            line-height: 1.7;
            color: #71858e;
        }

        .faq-item.open .faq-answer {
            display: block;
        }

        /* CONTACT */
        .contact-card {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 18px;
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 4px 10px #00000012;
            transition: .2s;
        }

        .contact-card:hover {
            background: #f7fcfd;
            transform: translateY(-2px);
        }

        .contact-card > i:first-child {
            font-size: 23px;
            width: 28px;
            text-align: center;
        }

        .contact-info {
            flex: 1;
        }

        .contact-info h3 {
            font-size: 14px;
            margin-bottom: 4px;
        }

        .contact-info p {
            font-size: 12px;
            color: #9aaab0;
        }

        .contact-card .arrow {
            font-size: 18px;
        }

        /* EMPTY SEARCH */
        .no-results {
            display: none;
            padding: 25px;
            text-align: center;
            color: #7d929b;
            font-size: 13px;
        }

        /* FOOTER */
        .footer {
            background: #1c4054;
            color: #fff;
            padding: 35px 6%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
        }

        .footer-logo img {
            width: 90px;
            margin-bottom: 10px;
        }

        .footer-logo p {
            font-size: 11px;
            color: #c5d6dc;
        }

        .footer-links {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            font-size: 11px;
            color: #d5e1e5;
        }

        .footer-links a:hover,
        .social-icons a:hover {
            color: #63c2d4;
        }

        .social-icons {
            display: flex;
            gap: 15px;
        }

        /* TABLET */
        @media (max-width: 1050px) {
            .account-container {
                grid-template-columns: 250px minmax(0, 1fr);
                gap: 18px;
                padding: 0 20px 50px;
            }

            .top-content {
                grid-template-columns: 1fr;
            }

            .profile-meta {
                justify-content: flex-start;
                flex-wrap: wrap;
            }

            .quick-help-card {
                padding: 14px;
            }
        }

        /* MOBILE */
        @media (max-width: 700px) {
            .navbar {
                height: 65px;
                padding: 0 15px;
            }

            .logo img {
                width: 80px;
            }

            .nav-search {
                width: 38px;
                height: 38px;
                justify-content: center;
                padding: 0;
            }

            .nav-search input {
                display: none;
            }

            .profile-nav span {
                display: none;
            }

            .profile-nav {
                padding: 5px;
            }

            .hero {
                height: 245px;
                padding: 25px 20px 45px;
                border-radius: 0 0 22px 22px;
            }

            .hero-content {
                margin-top: 70px;
            }

            .hero-content h1 {
                font-size: 30px;
            }

            .hero-content p {
                font-size: 12px;
            }

            .account-container {
                display: flex;
                flex-direction: column;
                gap: 18px;
                margin-top: -20px;
                padding: 0 12px 35px;
            }

            .account-sidebar {
                width: 100%;
                border-radius: 24px;
                padding: 20px 16px;
            }

            .profile-box {
                margin-bottom: 18px;
            }

            .profile-image-wrapper {
                width: 85px;
                height: 85px;
                margin-bottom: 10px;
            }

            .profile-box h2 {
                font-size: 15px;
            }

            .profile-box p {
                font-size: 11px;
            }

            .account-menu {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 5px;
            }

            .account-menu-item {
                padding: 10px 8px;
                gap: 8px;
                font-size: 11px;
            }

            .account-menu-item i {
                width: 16px;
                font-size: 14px;
            }

            .account-content {
                width: 100%;
                padding-top: 0;
            }

            .top-content {
                grid-template-columns: 1fr;
                gap: 15px;
                margin-bottom: 20px;
            }

            .profile-meta {
                font-size: 9px;
                gap: 12px;
            }

            .help-search {
                padding: 14px 17px;
                margin-bottom: 25px;
            }

            .help-search input {
                font-size: 12px;
            }

            .section-heading h2 {
                font-size: 20px;
            }

            .section-heading p {
                font-size: 11px;
            }

            .quick-help-grid {
                gap: 8px;
            }

            .quick-help-card {
                padding: 12px 10px;
                gap: 8px;
            }

            .quick-help-card > i:first-child {
                width: 23px;
                font-size: 18px;
            }

            .quick-help-card span {
                font-size: 11px;
            }

            .quick-help-card .arrow {
                font-size: 14px;
            }

            .faq-list {
                padding: 5px 12px;
            }

            .faq-question {
                gap: 10px;
                padding: 15px 0;
            }

            .faq-question > i:first-child {
                width: 22px;
                font-size: 18px;
            }

            .faq-question span {
                font-size: 12px;
            }

            .faq-answer {
                padding-left: 32px;
                font-size: 11px;
            }

            .contact-card {
                padding: 16px;
            }

            .footer {
                display: none;
            }
        }

        @media (max-width: 380px) {
            .quick-help-card {
                gap: 6px;
                padding: 11px 8px;
            }

            .quick-help-card span {
                font-size: 10px;
            }

            .profile-meta {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <header class="navbar">

        <a href="{{ route('home.page') }}" class="logo">
            <img src="{{ asset('assets/images/logo-tripora.png') }}" alt="Tripora">
        </a>

        <div class="nav-right">

            <div class="nav-search">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" placeholder="Search">
            </div>

            <a href="{{ route('wishlist') }}" class="nav-heart" aria-label="Wishlist">
                <i class="fa-regular fa-heart"></i>
            </a>

            <a href="{{ route('home.page') }}" class="profile-nav">
                <span>Beranda</span>
                <i class="fa-solid fa-chevron-down"></i>
            </a>

        </div>
    </header>

    <!-- HERO -->
    <section class="hero">
        <div class="hero-content">
            <h1>
                Welcome Back,<br>
                Raissa!
            </h1>
            <p>Keep exploring the world with Tripora</p>
        </div>
    </section>

    <!-- ACCOUNT LAYOUT -->
    <main class="account-container">

        <!-- SIDEBAR -->
        <aside class="account-sidebar">

            <div class="profile-box">

                <div class="profile-image-wrapper">
                    <img src="{{ asset('assets/images/profile.png') }}"
                        alt="Raissa Rahmawati Ilmi">

                    <button class="edit-photo" type="button"
                        aria-label="Edit profile photo">
                        <i class="fa-solid fa-pen"></i>
                    </button>
                </div>

                <h2>Raissa Rahmawati Ilmi</h2>
                <p>raissa.ilmi@gmail.com</p>

            </div>

            <nav class="account-menu">

                <a href="{{ route('account') }}" class="account-menu-item">
                    <i class="fa-solid fa-user"></i>
                    <span>My Profile</span>
                </a>

                <a href="{{ route('mytrip') }}" class="account-menu-item">
                    <i class="fa-solid fa-suitcase-rolling"></i>
                    <span>My Trip</span>
                </a>

                <a href="{{ route('wishlist') }}" class="account-menu-item">
                    <i class="fa-regular fa-heart"></i>
                    <span>Wishlist</span>
                </a>

                <a href="{{ route('history') }}" class="account-menu-item">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                    <span>Travel History</span>
                </a>

<a href="{{ route('user.settings') }}" class="account-menu-item">
    <i class="fa-solid fa-gear"></i>
    <span>Settings</span>
</a>

                <a href="{{ route('help') }}" class="account-menu-item active"
                    aria-current="page">
                    <i class="fa-solid fa-headset"></i>
                    <span>Help Center</span>
                </a>

                <!-- Sementara diarahkan ke Home.
                     Ganti dengan route logout jika fitur autentikasi sudah dibuat. -->
                <form action="{{ route('logout') }}" method="POST">
    @csrf
    <button type="submit" class="logout-btn">
        <i class="fas fa-sign-out-alt"></i>
        <span>Log Out</span>
    </button>
</form>

            </nav>
        </aside>

        <!-- HELP CENTER CONTENT -->
        <section class="account-content">

            <!-- PROFILE INFORMATION + STATS -->
            <div class="top-content">

                <div class="info-card">

                    <div class="card-heading">
                        <h3>Profile Information</h3>

                        <button class="edit-button" id="editProfile" type="button">
                            <i class="fa-solid fa-pen"></i>
                            Edit Profile
                        </button>
                    </div>

                    <div class="profile-details">

                        <h2>Raissa Rahmawati Ilmi</h2>

                        <p class="email">raissa.ilmi@gmail.com</p>

                        <div class="profile-meta">
                            <span>
                                <i class="fa-solid fa-location-dot"></i>
                                Indonesia
                            </span>

                            <span>
                                <i class="fa-solid fa-calendar"></i>
                                Joined since Nov 2026
                            </span>

                            <span>
                                <i class="fa-solid fa-star"></i>
                                Travel Enthusiast
                            </span>
                        </div>

                    </div>
                </div>

                <!-- MY TRAVEL STATS -->
                <div class="info-card stats-card">

                    <h3>
                        <i class="fa-solid fa-chart-simple"></i>
                        My Travel Stats
                    </h3>

                    <div class="stats-row">

                        <div class="stat-item">
                            <i class="fa-solid fa-plane"></i>
                            <strong>12</strong>
                            <span>Trips</span>
                        </div>

                        <div class="stat-item">
                            <i class="fa-solid fa-location-dot"></i>
                            <strong>24</strong>
                            <span>Destinations</span>
                        </div>

                        <div class="stat-item">
                            <i class="fa-solid fa-heart"></i>
                            <strong>98</strong>
                            <span>Favorites</span>
                        </div>

                    </div>

                    <div class="stats-quote">
                        Collect moments,<br>
                        not things
                    </div>

                </div>
            </div>

            <!-- HELP SEARCH -->
            <div class="help-search">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" id="helpSearch"
                    placeholder="Search for help">
            </div>

            <!-- QUICK HELP -->
            <section class="help-section" id="quickHelpSection">

                <div class="section-heading">
                    <i class="fa-solid fa-bolt"></i>
                    <div>
                        <h2>Quick Help</h2>
                        <p>Find what you need quickly</p>
                    </div>
                </div>

                <div class="quick-help-grid">

                    <a href="#faq-booking" class="quick-help-card"
                        data-search="booking issues reservation trip">
                        <i class="fa-solid fa-plane"></i>
                        <span>Booking Issues</span>
                        <i class="fa-solid fa-arrow-right arrow"></i>
                    </a>

                    <a href="#faq-features" class="quick-help-card"
                        data-search="app features destination wishlist">
                        <i class="fa-regular fa-compass"></i>
                        <span>App Features</span>
                        <i class="fa-solid fa-arrow-right arrow"></i>
                    </a>

                    <a href="#faq-payment" class="quick-help-card"
                        data-search="payment refund money cancellation">
                        <i class="fa-regular fa-credit-card"></i>
                        <span>Payment &amp; Refund</span>
                        <i class="fa-solid fa-arrow-right arrow"></i>
                    </a>

                    <a href="#faq-account" class="quick-help-card"
                        data-search="account settings profile privacy">
                        <i class="fa-regular fa-user"></i>
                        <span>Account Settings</span>
                        <i class="fa-solid fa-arrow-right arrow"></i>
                    </a>

                </div>
            </section>

            <!-- FAQ -->
            <section class="help-section" id="faqSection">

                <div class="section-heading">
                    <i class="fa-regular fa-circle-question"></i>
                    <div>
                        <h2>Frequently Asked Questions</h2>
                        <p>Find answers to common questions</p>
                    </div>
                </div>

                <div class="faq-list" id="faqList">

                    <div class="faq-item" id="faq-booking"
                        data-search="how do i book a trip reservation booking">
                        <button class="faq-question" type="button"
                            aria-expanded="false">
                            <i class="fa-solid fa-calendar-days"></i>
                            <span>How do I book a trip?</span>
                            <i class="fa-solid fa-arrow-right arrow"></i>
                        </button>

                        <div class="faq-answer">
                            Choose your destination, select your preferred
                            travel dates, and follow the booking steps.
                            Review your trip details before confirming
                            your reservation.
                        </div>
                    </div>

                    <div class="faq-item" id="faq-features"
                        data-search="how can i add a destination to my wishlist favorite">
                        <button class="faq-question" type="button"
                            aria-expanded="false">
                            <i class="fa-regular fa-heart"></i>
                            <span>How can I add a destination to my wishlist?</span>
                            <i class="fa-solid fa-arrow-right arrow"></i>
                        </button>

                        <div class="faq-answer">
                            Open the destination you like and select the
                            heart icon. Your destination will be saved
                            in your Wishlist so you can find it later.
                        </div>
                    </div>

                    <div class="faq-item" id="faq-payment"
                        data-search="can i cancel my booking refund payment">
                        <button class="faq-question" type="button"
                            aria-expanded="false">
                            <i class="fa-solid fa-rotate"></i>
                            <span>Can I cancel my booking?</span>
                            <i class="fa-solid fa-arrow-right arrow"></i>
                        </button>

                        <div class="faq-answer">
                            You can check your booking details in My Trip.
                            If cancellation is available, follow the
                            cancellation instructions shown there.
                            Refund eligibility depends on the booking terms.
                        </div>
                    </div>

                    <div class="faq-item" id="faq-account"
                        data-search="is my data safe on tripora privacy account">
                        <button class="faq-question" type="button"
                            aria-expanded="false">
                            <i class="fa-regular fa-shield-halved"></i>
                            <span>Is my data safe on Tripora?</span>
                            <i class="fa-solid fa-arrow-right arrow"></i>
                        </button>

                        <div class="faq-answer">
                            Tripora aims to keep your account information
                            secure. Use a strong password and avoid
                            sharing your account details with others.
                        </div>
                    </div>

                    <div class="faq-item" id="faq-rewards"
                        data-search="do you have travel rewards points">
                        <button class="faq-question" type="button"
                            aria-expanded="false">
                            <i class="fa-solid fa-gift"></i>
                            <span>Do you have any travel rewards?</span>
                            <i class="fa-solid fa-arrow-right arrow"></i>
                        </button>

                        <div class="faq-answer">
                            Check the Rewards section in your account
                            for available travel rewards and offers.
                        </div>
                    </div>

                </div>

                <div class="no-results" id="noResults">
                    No help topics found. Try another keyword.
                </div>

            </section>

            <!-- CONTACT US -->
            <section class="help-section">

                <div class="section-heading">
                    <i class="fa-solid fa-headset"></i>
                    <div>
                        <h2>Still Need Help?</h2>
                        <p>Our team is ready to assist you</p>
                    </div>
                </div>

                <a href="mailto:support@tripora.com" class="contact-card">
                    <i class="fa-regular fa-envelope"></i>

                    <div class="contact-info">
                        <h3>Contact us</h3>
                        <p>Send us an email</p>
                    </div>

                    <i class="fa-solid fa-arrow-right arrow"></i>
                </a>

            </section>

        </section>
    </main>

    <!-- FOOTER -->
    <footer class="footer">

        <div class="footer-logo">
            <img src="{{ asset('assets/images/logo-tripora.png') }}"
                alt="Tripora">
            <p>Explore. Experience. Together.</p>
        </div>

        <div class="footer-links">
            <a href="{{ route('home.page') }}">Home</a>
            <a href="{{ route('destination') }}">Destinations</a>
            <a href="{{ route('experience') }}">Experiences</a>
            <a href="{{ route('gallery') }}">Gallery</a>
            <a href="{{ route('contact') }}">Contact</a>
        </div>

        <div class="social-icons">
            <a href="#" aria-label="Instagram">
                <i class="fa-brands fa-instagram"></i>
            </a>
            <a href="#" aria-label="YouTube">
                <i class="fa-brands fa-youtube"></i>
            </a>
            <a href="#" aria-label="TikTok">
                <i class="fa-brands fa-tiktok"></i>
            </a>
            <a href="#" aria-label="X">
                <i class="fa-brands fa-x-twitter"></i>
            </a>
        </div>

    </footer>

    <!-- JAVASCRIPT -->
    <script>
        document.addEventListener("DOMContentLoaded", function () {

            const faqItems = document.querySelectorAll(".faq-item");
            const quickHelpCards = document.querySelectorAll(".quick-help-card");

            const helpSearch = document.getElementById("helpSearch");
            const faqList = document.getElementById("faqList");
            const faqSection = document.getElementById("faqSection");
            const quickHelpSection = document.getElementById("quickHelpSection");
            const noResults = document.getElementById("noResults");

            /* FAQ ACCORDION */
            faqItems.forEach(function (item) {
                const question = item.querySelector(".faq-question");

                question.addEventListener("click", function () {
                    const isOpen = item.classList.toggle("open");

                    question.setAttribute("aria-expanded", isOpen);
                });
            });

            /* HELP SEARCH */
            function searchHelp() {
                const keyword = helpSearch.value.toLowerCase().trim();

                let visibleFAQ = 0;
                let visibleQuickHelp = 0;

                // Filter FAQ
                faqItems.forEach(function (item) {
                    const question = item.querySelector(".faq-question");
                    const answer = item.querySelector(".faq-answer");

                    const searchableText = (
                        question.innerText + " " +
                        answer.innerText + " " +
                        (item.dataset.search || "")
                    ).toLowerCase();

                    const isMatch = searchableText.includes(keyword);

                    item.style.display = isMatch ? "block" : "none";

                    if (isMatch) {
                        visibleFAQ++;
                    } else {
                        item.classList.remove("open");
                        question.setAttribute("aria-expanded", "false");
                    }
                });

                // Filter Quick Help
                quickHelpCards.forEach(function (card) {
                    const searchableText = (
                        card.innerText + " " +
                        (card.dataset.search || "")
                    ).toLowerCase();

                    const isMatch = searchableText.includes(keyword);

                    card.style.display = isMatch ? "flex" : "none";

                    if (isMatch) {
                        visibleQuickHelp++;
                    }
                });

                // Sembunyikan bagian yang tidak memiliki hasil
                faqSection.style.display = visibleFAQ > 0 ? "block" : "none";
                quickHelpSection.style.display =
                    visibleQuickHelp > 0 ? "block" : "none";

                // Pesan hanya muncul jika kedua bagian tidak memiliki hasil
                noResults.style.display =
                    (visibleFAQ === 0 && visibleQuickHelp === 0)
                    ? "block"
                    : "none";
            }

            helpSearch.addEventListener("input", searchHelp);

            /* QUICK HELP LINKS */
            quickHelpCards.forEach(function (card) {
                card.addEventListener("click", function (event) {
                    const targetID = card.getAttribute("href");
                    const target = document.querySelector(targetID);

                    if (target) {
                        target.classList.add("open");

                        const question = target.querySelector(".faq-question");

                        if (question) {
                            question.setAttribute("aria-expanded", "true");
                        }
                    }
                });
            });

            /* EDIT PROFILE */
            const editProfile = document.getElementById("editProfile");

            if (editProfile) {
                editProfile.addEventListener("click", function () {
                    window.location.href = "{{ route('account') }}";
                });
            }

            /* EDIT PHOTO */
            const editPhoto = document.querySelector(".edit-photo");

            if (editPhoto) {
                editPhoto.addEventListener("click", function () {
                    window.location.href = "{{ route('account') }}";
                });
            }

        });
    </script>

</body>
</html>
