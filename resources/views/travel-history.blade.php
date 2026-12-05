
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tripora - Travel History</title>

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap"
        rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #f7f9fa;
            color: #173e50;
            overflow-x: hidden;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        button,
        input {
            font-family: inherit;
        }

        button {
            cursor: pointer;
        }

        /* NAVBAR */
        .navbar {
            width: 100%;
            height: 75px;
            padding: 0 5%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
            background: white;
            position: relative;
            z-index: 10;
        }

        .logo img {
            width: 105px;
            height: auto;
            object-fit: contain;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            gap: 28px;
        }

        .nav-menu a {
            font-size: 13px;
            color: #526b76;
            transition: 0.2s;
        }

        .nav-menu a:hover {
            color: #4ab3c8;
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
            border: 1px solid #e5eaed;
            border-radius: 25px;
            color: #173e50;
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
            border: 1px solid #e5eaed;
            border-radius: 50%;
            color: #173e50;
        }

        .profile-nav {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 5px 12px 5px 5px;
            background: #173e50;
            color: white;
            border-radius: 25px;
            font-size: 12px;
        }

        .profile-nav img {
            width: 28px;
            height: 28px;
            object-fit: cover;
            border-radius: 50%;
        }

        /* HERO */
        .hero {
            min-height: 300px;
            padding: 30px 6% 60px;
            background:
                linear-gradient(
                    to bottom,
                    rgba(10, 40, 55, 0.03),
                    rgba(10, 40, 55, 0.15)
                ),
                url("{{ asset('assets/images/bali.jpg') }}");
            background-size: cover;
            background-position: center;
            position: relative;
            color: white;
        }

        .hero::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(
                to top,
                rgba(10, 40, 55, 0.55),
                transparent 70%
            );
            pointer-events: none;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 650px;
            margin-top: 30px;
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
            padding: 0 30px 80px;
            display: grid;
            grid-template-columns: 290px minmax(0, 1fr);
            gap: 25px;
            align-items: start;
            position: relative;
            z-index: 3;
        }

        /* PROFILE SIDEBAR */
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
            border: 4px solid white;
        }

        .edit-photo {
            position: absolute;
            bottom: 2px;
            right: 2px;
            width: 30px;
            height: 30px;
            background: white;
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
            transition: 0.2s;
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
            color: white;
        }

        .account-menu-item.logout {
            margin-top: 8px;
        }

        .logout-form {
            width: 100%;
        }

        button.account-menu-item {
            width: 100%;
            border: none;
            background: transparent;
            text-align: left;
            font: inherit;
            cursor: pointer;
        }

        button.account-menu-item:hover {
            background: #d3eaf0;
        }

        /* HISTORY CONTENT */
        .history-content {
            min-width: 0;
            padding-top: 15px;
        }

        .page-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 25px;
        }

        .page-heading h2 {
            font-family: 'Playfair Display', serif;
            font-size: 30px;
            color: #173e50;
            margin-bottom: 7px;
        }

        .page-heading p {
            font-size: 13px;
            color: #70858e;
            line-height: 1.6;
        }

        .history-count {
            padding: 10px 16px;
            background: #e4f5f8;
            color: #287c8e;
            border-radius: 25px;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        /* HISTORY CARDS */
        .history-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .history-card {
            display: grid;
            grid-template-columns: 43% minmax(0, 1fr);
            min-height: 175px;
            background: white;
            border-radius: 17px;
            overflow: hidden;
            box-shadow: 0 4px 12px #163c5010;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .history-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 18px #163c5018;
        }

        .history-image {
            position: relative;
            min-width: 0;
            min-height: 175px;
            overflow: hidden;
        }

        .history-image img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s;
        }

        .history-card:hover .history-image img {
            transform: scale(1.04);
        }

        .history-info {
            position: relative;
            padding: 15px 20px;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            justify-content: center;
            background: white;
        }

        .history-info::after {
            content: "";
            position: absolute;
            right: 0;
            bottom: 0;
            width: 125px;
            height: 100%;
            background-image:
                url("{{ asset('assets/images/history-decoration.png') }}");
            background-repeat: no-repeat;
            background-size: contain;
            background-position: right bottom;
            opacity: 0.45;
            pointer-events: none;
        }

        .history-info > * {
            position: relative;
            z-index: 1;
        }

        .history-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 12px;
            margin-bottom: 9px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 600;
        }

        .history-status i {
            font-size: 10px;
        }

        .status-travelled {
            background: #c9f5d7;
            color: #287c4d;
        }

        .status-booked {
            background: #f7d2f0;
            color: #a54d91;
        }

        .status-visited {
            background: #d5f5e5;
            color: #398d64;
        }

        .status-canceled {
            background: #f8d9d9;
            color: #bd5b5b;
        }

        .status-saved {
            background: #dff3f5;
            color: #328a99;
        }

        .history-info h3 {
            font-family: 'Playfair Display', serif;
            font-size: 20px;
            font-weight: 600;
            color: #9c7844;
            margin-bottom: 7px;
        }

        .history-location {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 13px;
            font-weight: 600;
            color: #202a30;
            margin-bottom: 7px;
        }

        .history-location i {
            font-size: 15px;
        }

        .history-description {
            font-size: 12px;
            color: #64767e;
            line-height: 1.5;
        }

        .history-date {
            margin-top: 8px;
            font-size: 11px;
            color: #819198;
        }

        /* EMPTY SEARCH */
        .empty-message {
            display: none;
            text-align: center;
            padding: 45px 20px;
            background: white;
            border-radius: 20px;
            color: #70858e;
        }

        .empty-message i {
            font-size: 35px;
            color: #8bcbd6;
            margin-bottom: 12px;
        }

        .empty-message h3 {
            color: #173e50;
            margin-bottom: 8px;
        }

        /* FOOTER */
        .footer {
            background: #1c4054;
            color: white;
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

        .social-icons {
            display: flex;
            gap: 15px;
        }

        /* RESPONSIVE TABLET */
        @media (max-width: 1050px) {
            .navbar {
                padding: 0 3%;
                gap: 15px;
            }

            .nav-menu {
                gap: 15px;
            }

            .nav-menu a {
                font-size: 12px;
            }

            .account-container {
                grid-template-columns: 250px minmax(0, 1fr);
                gap: 18px;
                padding: 0 20px 70px;
            }

            .history-card {
                grid-template-columns: 40% minmax(0, 1fr);
            }

            .history-info {
                padding: 14px 16px;
            }
        }

        /* RESPONSIVE MOBILE */
        @media (max-width: 700px) {
            .navbar {
                height: 65px;
                padding: 0 15px;
            }

            .logo img {
                width: 80px;
            }

            .nav-menu {
                display: none;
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
                min-height: 240px;
                padding: 25px 20px 45px;
                border-radius: 0 0 22px 22px;
            }

            .hero-content {
                margin-top: 35px;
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
                padding: 0 12px 30px;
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

            .history-content {
                width: 100%;
                padding-top: 0;
            }

            .page-heading {
                margin-bottom: 16px;
            }

            .page-heading h2 {
                font-size: 25px;
            }

            .page-heading p {
                font-size: 11px;
            }

            .history-count {
                padding: 7px 10px;
                font-size: 10px;
            }

            .history-list {
                gap: 12px;
            }

            .history-card {
                grid-template-columns: 42% minmax(0, 1fr);
                min-height: 145px;
                border-radius: 15px;
            }

            .history-image {
                min-height: 145px;
            }

            .history-info {
                padding: 12px;
            }

            .history-info h3 {
                font-size: 16px;
                margin-bottom: 6px;
            }

            .history-status {
                font-size: 9px;
                padding: 5px 8px;
                margin-bottom: 7px;
            }

            .history-location {
                font-size: 11px;
                gap: 5px;
                margin-bottom: 5px;
            }

            .history-location i {
                font-size: 12px;
            }

            .history-description {
                font-size: 10px;
            }

            .history-date {
                font-size: 9px;
                margin-top: 5px;
            }

            .footer {
                display: none;
            }
        }

        @media (max-width: 380px) {
            .history-card {
                grid-template-columns: 40% minmax(0, 1fr);
            }

            .history-info {
                padding: 10px;
            }

            .history-info h3 {
                font-size: 14px;
            }

            .history-status {
                font-size: 8px;
                padding: 4px 7px;
            }

            .history-location {
                font-size: 10px;
            }

            .history-description {
                font-size: 9px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <header class="navbar">

        <a href="{{ route('home.page') }}" class="logo">
            <img src="{{ asset('assets/images/logo-tripora.png') }}"
                alt="Tripora">
        </a>

        <nav class="nav-menu">
            <a href="{{ route('home.page') }}">Home</a>
            <a href="{{ route('destination') }}">Destinations</a>
            <a href="{{ route('experience') }}">Experiences</a>
            <a href="{{ route('gallery') }}">Gallery</a>
            <a href="{{ route('contact') }}">Contact</a>
        </nav>

        <div class="nav-right">

            <div class="nav-search">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" id="searchInput" placeholder="Search">
            </div>

            <a href="{{ route('wishlist') }}" class="nav-heart">
                <i class="fa-regular fa-heart"></i>
            </a>

            <a href="{{ route('account') }}" class="profile-nav">
                <img src="{{ asset('assets/images/profile.png') }}"
                    alt="Profile">
                <span>Account</span>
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

    <!-- MAIN ACCOUNT -->
    <main class="account-container">

        <!-- PROFILE SIDEBAR -->
        <aside class="account-sidebar">

            <div class="profile-box">

                <div class="profile-image-wrapper">
                    <img src="{{ asset('assets/images/profile.png') }}"
                        alt="Raissa Rahmawati Ilmi">

                    <button class="edit-photo"
                        type="button"
                        aria-label="Edit profile photo">
                        <i class="fa-solid fa-pen"></i>
                    </button>
                </div>

                <h2>Raissa Rahmawati Ilmi</h2>
                <p>raissa.ilmi@gmail.com</p>

            </div>

            <div class="account-menu">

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

                <a href="{{ route('history') }}"
                    class="account-menu-item active">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                    <span>Travel History</span>
                </a>

<a href="{{ route('user.settings') }}" class="account-menu-item">

              <a href="{{ route('help') }}" class="account-menu-item">
    <i class="fa-solid fa-headset"></i>
    <span>Help Center</span>
</a>

                <form action="{{ route('logout') }}"
                    method="POST"
                    class="logout-form">
                    @csrf

                    <button type="submit"
                        class="account-menu-item logout">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        <span>Log Out</span>
                    </button>
                </form>

            </div>
        </aside>

        <!-- TRAVEL HISTORY CONTENT -->
        <section class="history-content">

            <div class="page-heading">

                <div>
                    <h2>Travel History</h2>

                    <p>
                        Relive your past adventures and memorable journeys.
                    </p>
                </div>

                <span class="history-count" id="historyCount">
                    9 Destinations
                </span>

            </div>

            <!-- HISTORY LIST -->
            <div class="history-list" id="historyList">

                <!-- BALI -->
                <article class="history-card" data-name="bali indonesia">
                    <div class="history-image">
                        <img src="{{ asset('assets/images/home/bali.jpg') }}"
                            alt="Bali">
                    </div>

                    <div class="history-info">
                        <span class="history-status status-saved">
                            <i class="fa-solid fa-bookmark"></i>
                            Saved
                        </span>

                        <h3>Bali</h3>

                        <p class="history-location">
                            <i class="fa-solid fa-location-dot"></i>
                            Indonesia
                        </p>

                        <p class="history-description">
                            A beautiful island waiting to be explored.
                        </p>

                        <p class="history-date">Added to your wishlist</p>
                    </div>
                </article>

                <!-- MOUNT FUJI -->
                <article class="history-card" data-name="mount fuji japan">
                    <div class="history-image">
                        <img src="{{ asset('assets/images/home/kyoto.jpe') }}"
                            alt="Mount Fuji">
                    </div>

                    <div class="history-info">
                        <span class="history-status status-visited">
                            <i class="fa-solid fa-check"></i>
                            Visited
                        </span>

                        <h3>Mount Fuji</h3>

                        <p class="history-location">
                            <i class="fa-solid fa-location-dot"></i>
                            Japan
                        </p>

                        <p class="history-description">
                            A memorable journey surrounded by nature.
                        </p>

                        <p class="history-date">Visited in 2026</p>
                    </div>
                </article>

                <!-- LAKE COMO -->
                <article class="history-card" data-name="lake como italy">
                    <div class="history-image">
                        <img src="{{ asset('assets/images/home/lake-como.jpe') }}"
                            alt="Lake Como">
                    </div>

                    <div class="history-info">
                        <span class="history-status status-booked">
                            <i class="fa-solid fa-ticket"></i>
                            Booked
                        </span>

                        <h3>Lake Como</h3>

                        <p class="history-location">
                            <i class="fa-solid fa-location-dot"></i>
                            Italy
                        </p>

                        <p class="history-description">
                            A relaxing escape by the beautiful lake.
                        </p>

                        <p class="history-date">Trip booked - July 2027</p>
                    </div>
                </article>

                <!-- SANTORINI -->
                <article class="history-card" data-name="santorini greece">
                    <div class="history-image">
                        <img src="{{ asset('assets/images/home/santorini.jpg') }}"
                            alt="Santorini">
                    </div>

                    <div class="history-info">
                        <span class="history-status status-canceled">
                            <i class="fa-solid fa-xmark"></i>
                            Canceled
                        </span>

                        <h3>Santorini</h3>

                        <p class="history-location">
                            <i class="fa-solid fa-location-dot"></i>
                            Greece
                        </p>

                        <p class="history-description">
                            A beautiful destination by the Aegean Sea.
                        </p>

                        <p class="history-date">Booking was canceled</p>
                    </div>
                </article>

                <!-- NAMSAN TOWER -->
                <article class="history-card"
                    data-name="namsan tower south korea">
                    <div class="history-image">
                        <img src="{{ asset('assets/images/namsan.jpg') }}"
                            alt="Namsan Tower">
                    </div>

                    <div class="history-info">
                        <span class="history-status status-travelled">
                            <i class="fa-solid fa-check"></i>
                            Travelled
                        </span>

                        <h3>Namsan Tower</h3>

                        <p class="history-location">
                            <i class="fa-solid fa-location-dot"></i>
                            South Korea
                        </p>

                        <p class="history-description">
                            A memorable trip
                        </p>
                    </div>
                </article>

                <!-- TOKYO -->
                <article class="history-card" data-name="tokyo japan">
                    <div class="history-image">
                        <img src="{{ asset('assets/images/tokyo.jpg') }}"
                            alt="Tokyo">
                    </div>

                    <div class="history-info">
                        <span class="history-status status-booked">
                            <i class="fa-solid fa-plane"></i>
                            Booked
                        </span>

                        <h3>Tokyo</h3>

                        <p class="history-location">
                            <i class="fa-solid fa-location-dot"></i>
                            Japan
                        </p>

                        <p class="history-description">
                            Flight booked - July 2027
                        </p>
                    </div>
                </article>

                <!-- BAYON TEMPLE -->
                <article class="history-card"
                    data-name="bayon temple cambodia">
                    <div class="history-image">
                        <img src="{{ asset('assets/images/bayon.jpg') }}"
                            alt="Bayon Temple">
                    </div>

                    <div class="history-info">
                        <span class="history-status status-saved">
                            <i class="fa-regular fa-heart"></i>
                            Add to Wishlist
                        </span>

                        <h3>Bayon Temple</h3>

                        <p class="history-location">
                            <i class="fa-solid fa-location-dot"></i>
                            Cambodia
                        </p>

                        <p class="history-description">Saved for later</p>
                    </div>
                </article>

                <!-- SHANGHAI -->
                <article class="history-card" data-name="shanghai china">
                    <div class="history-image">
                        <img src="{{ asset('assets/images/shanghai.jpg') }}"
                            alt="Shanghai">
                    </div>

                    <div class="history-info">
                        <span class="history-status status-travelled">
                            <i class="fa-solid fa-check"></i>
                            Travelled
                        </span>

                        <h3>Shanghai</h3>

                        <p class="history-location">
                            <i class="fa-solid fa-location-dot"></i>
                            China
                        </p>

                        <p class="history-description">A memorable trip</p>
                    </div>
                </article>

                <!-- ST BASIL'S CATHEDRAL -->
                <article class="history-card"
                    data-name="st basils cathedral moscow russia">
                    <div class="history-image">
                        <img src="{{ asset('assets/images/st-basils.jpg') }}"
                            alt="St. Basil's Cathedral">
                    </div>

                    <div class="history-info">
                        <span class="history-status status-saved">
                            <i class="fa-regular fa-heart"></i>
                            Add to Wishlist
                        </span>

                        <h3>St. Basil's Cathedral</h3>

                        <p class="history-location">
                            <i class="fa-solid fa-location-dot"></i>
                            Moscow
                        </p>

                        <p class="history-description">Saved for later</p>
                    </div>
                </article>

            </div>

            <!-- EMPTY SEARCH MESSAGE -->
            <div class="empty-message" id="emptyMessage">
                <i class="fa-solid fa-magnifying-glass"></i>

                <h3>No destinations found</h3>

                <p>Try searching for another destination.</p>
            </div>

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
            <a href="#"><i class="fa-brands fa-instagram"></i></a>
            <a href="#"><i class="fa-brands fa-facebook"></i></a>
            <a href="#"><i class="fa-brands fa-tiktok"></i></a>
            <a href="#"><i class="fa-brands fa-x-twitter"></i></a>
        </div>

    </footer>

    <!-- JAVASCRIPT -->
    <script>
        document.addEventListener("DOMContentLoaded", function () {

            const searchInput = document.getElementById("searchInput");
            const historyCards = document.querySelectorAll(".history-card");
            const historyCount = document.getElementById("historyCount");
            const emptyMessage = document.getElementById("emptyMessage");
            const editPhotoButton = document.querySelector(".edit-photo");

            // Set jumlah destinasi awal secara otomatis
            historyCount.textContent = historyCards.length + " Destinations";

            // SEARCH HISTORY
            function filterHistory(keyword) {

                let visibleCount = 0;
                const searchValue = keyword.toLowerCase().trim();

                historyCards.forEach(function (card) {

                    const name = (card.dataset.name || "").toLowerCase();

                    if (name.includes(searchValue)) {
                        card.style.display = "grid";
                        visibleCount++;
                    } else {
                        card.style.display = "none";
                    }

                });

                historyCount.textContent = visibleCount + " Destinations";

                emptyMessage.style.display =
                    visibleCount === 0 ? "block" : "none";
            }

            searchInput.addEventListener("input", function () {
                filterHistory(searchInput.value);
            });

            // EDIT PROFILE PHOTO BUTTON
            if (editPhotoButton) {
                editPhotoButton.addEventListener("click", function () {
                    alert("Fitur edit foto profil belum tersedia.");
                });
            }

        });
    </script>

</body>
</html>
