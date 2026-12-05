
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tripora - Wishlist</title>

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

        button, input {
            font: inherit;
        }

        button {
            cursor: pointer;
        }

        /* HERO */

        .hero {
            min-height: 340px;
            background:
                linear-gradient(to bottom, rgba(7,38,52,.05), rgba(7,38,52,.15)),
                url("{{ asset('assets/images/home/bali.jpg') }}");
            background-size: cover;
            background-position: center;
            position: relative;
            padding: 25px 5% 65px;
            color: white;
        }

        .hero::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(9,40,54,.55), transparent 70%);
            pointer-events: none;
        }

        .hero-navbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: relative;
            z-index: 2;
        }

        .logo img {
            width: 100px;
            height: auto;
            object-fit: contain;
        }

        .hero-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .hero-icon {
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: white;
            color: #173e50;
            border: none;
            border-radius: 50%;
            font-size: 16px;
            box-shadow: 0 3px 12px #00000012;
            transition: .25s;
        }

        .hero-icon:hover {
            transform: translateY(-2px);
        }

        .hero-icon.active {
            color: #e8758a;
        }

        .hero-search {
            display: flex;
            align-items: center;
            gap: 8px;
            background: white;
            color: #173e50;
            border-radius: 30px;
            padding: 0 15px 0 0;
            width: 190px;
            height: 42px;
        }

        .hero-search .hero-icon {
            box-shadow: none;
            flex-shrink: 0;
        }

        .hero-search input {
            width: 100%;
            min-width: 0;
            border: none;
            outline: none;
            background: transparent;
            font-size: 12px;
            color: #173e50;
        }

        .hero-search input::placeholder {
            color: #9aa9ae;
        }

        .hero-greeting {
            position: relative;
            z-index: 2;
            margin-top: 65px;
            max-width: 550px;
        }

        .hero-greeting h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(30px, 5vw, 48px);
            line-height: 1.1;
            margin-bottom: 12px;
        }

        .hero-greeting p {
            font-size: 15px;
            line-height: 1.6;
            color: #f3f7f8;
        }

        /* MAIN LAYOUT */

        .account-container {
            position: relative;
            z-index: 3;
            width: 100%;
            max-width: 1250px;
            margin: -25px auto 0;
            padding: 0 25px 100px;
            display: grid;
            grid-template-columns: 270px minmax(0, 1fr);
            gap: 25px;
            align-items: start;
        }

        /* SIDEBAR */

        .account-sidebar {
            background: #e5f4f8;
            border-radius: 30px;
            padding: 28px 20px;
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
            border-radius: 50%;
            object-fit: cover;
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
            overflow-wrap: anywhere;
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
            width: 100%;
            padding: 11px 14px;
            border: none;
            border-radius: 14px;
            background: transparent;
            font-size: 13px;
            font-weight: 500;
            color: #173e50;
            transition: .2s;
            text-align: left;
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
            color: #c94d5d;
        }

        .account-menu form {
            width: 100%;
        }

        /* WISHLIST CONTENT */

        .wishlist-content {
            min-width: 0;
            padding-top: 15px;
        }

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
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

        .wishlist-count {
            background: #e4f5f8;
            color: #287c8e;
            padding: 10px 15px;
            border-radius: 25px;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        .wishlist-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .wishlist-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 4px 15px #163c5010;
            transition: transform .2s, box-shadow .2s;
        }

        .wishlist-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px #163c5018;
        }

        .wishlist-image {
            position: relative;
            height: 190px;
            overflow: hidden;
        }

        .wishlist-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .4s;
        }

        .wishlist-card:hover .wishlist-image img {
            transform: scale(1.04);
        }

        .wishlist-heart {
            position: absolute;
            top: 12px;
            right: 12px;
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: none;
            border-radius: 50%;
            background: #ffffffd9;
            color: #e8758a;
            font-size: 17px;
            transition: .2s;
        }

        .wishlist-heart:hover {
            transform: scale(1.1);
            background: #e8758a;
            color: white;
        }

        .wishlist-info {
            padding: 15px;
        }

        .wishlist-info h3 {
            font-family: 'Playfair Display', serif;
            font-size: 19px;
            line-height: 1.3;
            color: #b38a47;
            margin-bottom: 10px;
        }

        .wishlist-detail {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 12px;
            color: #657a82;
            margin-bottom: 8px;
        }

        .wishlist-detail i {
            width: 15px;
            color: #173e50;
        }

        .trip-type {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-top: 5px;
            padding: 6px 10px;
            background: #dff5f7;
            color: #368b9b;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 600;
        }

        .empty-message {
            display: none;
            text-align: center;
            background: white;
            border-radius: 20px;
            padding: 40px 20px;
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
            padding: 30px 6%;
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

        .footer-links a:hover {
            color: white;
        }

        .social-icons {
            display: flex;
            gap: 15px;
        }

        /* MOBILE NAV */

        .bottom-nav {
            display: none;
        }

        /* TABLET */

        @media (max-width: 900px) {
            .account-container {
                grid-template-columns: 230px minmax(0, 1fr);
                gap: 18px;
                padding: 0 18px 80px;
            }

            .account-sidebar {
                padding: 25px 15px;
            }

            .wishlist-grid {
                grid-template-columns: 1fr;
            }

            .wishlist-image {
                height: 220px;
            }

            .hero {
                min-height: 310px;
            }
        }

        /* MOBILE */

        @media (max-width: 600px) {
            body {
                background: #f7f9fa;
            }

            .hero {
                min-height: 245px;
                padding: 18px 20px 45px;
                background-position: center;
                border-radius: 0 0 25px 25px;
            }

            .logo img {
                width: 75px;
            }

            .hero-actions {
                gap: 8px;
            }

            .hero-icon {
                width: 35px;
                height: 35px;
                font-size: 14px;
            }

            .hero-search {
                width: 35px;
                height: 35px;
                padding: 0;
                justify-content: center;
                overflow: hidden;
                transition: width .25s;
            }

            .hero-search .hero-icon {
                width: 35px;
                height: 35px;
            }

            .hero-search input {
                display: none;
                width: 100%;
            }

            .hero-search.open {
                width: 145px;
                padding: 0 12px 0 0;
                justify-content: flex-start;
            }

            .hero-search.open input {
                display: block;
            }

            .hero-greeting {
                margin-top: 45px;
            }

            .hero-greeting h1 {
                font-size: 30px;
                margin-bottom: 8px;
            }

            .hero-greeting p {
                font-size: 12px;
                max-width: 260px;
            }

            .account-container {
                display: flex;
                flex-direction: column;
                gap: 18px;
                margin-top: -22px;
                padding: 0 12px 95px;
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

            .edit-photo {
                width: 25px;
                height: 25px;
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
                border-radius: 12px;
            }

            .account-menu-item i {
                width: 16px;
                font-size: 14px;
            }

            .account-menu-item.logout {
                margin-top: 0;
            }

            .wishlist-content {
                width: 100%;
                padding-top: 0;
            }

            .page-heading {
                align-items: flex-start;
                margin-bottom: 15px;
            }

            .page-heading h2 {
                font-size: 25px;
                margin-bottom: 5px;
            }

            .page-heading p {
                font-size: 11px;
                max-width: 250px;
            }

            .wishlist-count {
                padding: 7px 10px;
                font-size: 10px;
            }

            .wishlist-grid {
                grid-template-columns: 1fr;
                gap: 13px;
            }

            .wishlist-card {
                display: grid;
                grid-template-columns: 43% minmax(0, 1fr);
                min-height: 145px;
                border-radius: 16px;
            }

            .wishlist-image {
                height: 100%;
                min-height: 145px;
            }

            .wishlist-heart {
                width: 30px;
                height: 30px;
                top: 8px;
                right: 8px;
                font-size: 14px;
            }

            .wishlist-info {
                padding: 13px 11px;
                display: flex;
                flex-direction: column;
                align-items: flex-start;
                justify-content: center;
            }

            .wishlist-info h3 {
                font-size: 16px;
                margin-bottom: 8px;
            }

            .wishlist-detail {
                font-size: 10px;
                gap: 5px;
                margin-bottom: 6px;
            }

            .wishlist-detail i {
                width: 12px;
                font-size: 10px;
            }

            .trip-type {
                font-size: 9px;
                padding: 5px 8px;
                margin-top: 3px;
            }

            .footer {
                display: none;
            }

            .bottom-nav {
                display: flex;
                position: fixed;
                bottom: 0;
                left: 0;
                width: 100%;
                min-height: 68px;
                padding: 7px 10px calc(7px + env(safe-area-inset-bottom));
                background: white;
                box-shadow: 0 -4px 20px #173e5012;
                border-radius: 18px 18px 0 0;
                justify-content: space-around;
                align-items: center;
                z-index: 1000;
            }

            .bottom-nav a {
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                gap: 5px;
                width: 20%;
                color: #8b9da4;
                font-size: 10px;
                font-weight: 500;
                transition: .2s;
            }

            .bottom-nav a i {
                font-size: 19px;
            }

            .bottom-nav a.active {
                color: #4ab3c8;
            }

            .bottom-nav a.active i {
                transform: translateY(-2px);
            }
        }

        @media (max-width: 360px) {
            .account-menu-item {
                font-size: 10px;
                gap: 6px;
                padding: 9px 6px;
            }

            .wishlist-card {
                grid-template-columns: 40% minmax(0, 1fr);
            }

            .wishlist-info h3 {
                font-size: 14px;
            }

            .wishlist-detail {
                font-size: 9px;
            }

            .trip-type {
                font-size: 8px;
            }
        }
    </style>
</head>

<body>

    <!-- HERO -->
    <header class="hero">
        <div class="hero-navbar">

            <a href="{{ route('home.page') }}" class="logo">
                <img src="{{ asset('assets/images/logo-tripora.png') }}" alt="Tripora">
            </a>

            <div class="hero-actions">

                <div class="hero-search" id="searchBox">
                    <button type="button" class="hero-icon" id="searchButton"
                        aria-label="Search">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </button>

                    <input type="text" id="searchInput"
                        placeholder="Search destination">
                </div>

                <a href="{{ route('wishlist') }}" class="hero-icon active"
                    aria-label="Wishlist">
                    <i class="fa-solid fa-heart"></i>
                </a>

                <a href="{{ route('account') }}" class="hero-icon"
                    aria-label="Account">
                    <i class="fa-solid fa-user"></i>
                </a>

            </div>
        </div>

        <div class="hero-greeting">
            <h1>Your Wishlist,<br>Raissa!</h1>
            <p>Keep your dream destinations close to your heart.</p>
        </div>
    </header>


    <!-- MAIN ACCOUNT -->
    <main class="account-container">

        <!-- SIDEBAR -->
        <aside class="account-sidebar">

            <div class="profile-box">
                <div class="profile-image-wrapper">
                    <img src="{{ asset('assets/images/profile.png') }}"
                        alt="Raissa Rahmawati Ilmi">

                    <button type="button" class="edit-photo"
                        aria-label="Edit profile photo"
                        onclick="window.location.href='{{ route('account') }}'">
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

                <a href="{{ route('wishlist') }}" class="account-menu-item active">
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

                <a href="{{ route('help') }}" class="account-menu-item">
                    <i class="fa-solid fa-circle-question"></i>
                    <span>Help Center</span>
                </a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="account-menu-item logout">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Log Out</span>
                    </button>
                </form>

            </div>
        </aside>


        <!-- WISHLIST CONTENT -->
        <section class="wishlist-content">

            <div class="page-heading">
                <div>
                    <h2>My Wishlist</h2>
                    <p>Your saved destinations, waiting to be explored.</p>
                </div>

                <span class="wishlist-count" id="wishlistCount">
                    8 Destinations
                </span>
            </div>


            <div class="wishlist-grid" id="wishlistGrid">

                <article class="wishlist-card" data-name="bali indonesia">
                    <div class="wishlist-image">
                        <img src="{{ asset('assets/images/home/bali.jpg') }}" alt="Bali">
                        <button type="button" class="wishlist-heart" aria-label="Remove Bali from wishlist">
                            <i class="fa-solid fa-heart"></i>
                        </button>
                    </div>
                    <div class="wishlist-info">
                        <h3>Bali</h3>
                        <p class="wishlist-detail"><i class="fa-solid fa-location-dot"></i> Indonesia</p>
                        <p class="wishlist-detail"><i class="fa-regular fa-bookmark"></i> Dream Trip</p>
                        <span class="trip-type"><i class="fa-solid fa-plane"></i> Wishlist</span>
                    </div>
                </article>

                <article class="wishlist-card" data-name="rio de janeiro brazil">
                    <div class="wishlist-image">
                        <img src="{{ asset('assets/images/home/rio.jpg') }}" alt="Rio de Janeiro">
                        <button type="button" class="wishlist-heart" aria-label="Remove Rio de Janeiro from wishlist">
                            <i class="fa-solid fa-heart"></i>
                        </button>
                    </div>
                    <div class="wishlist-info">
                        <h3>Rio de Janeiro</h3>
                        <p class="wishlist-detail"><i class="fa-solid fa-location-dot"></i> Brazil</p>
                        <p class="wishlist-detail"><i class="fa-regular fa-bookmark"></i> Dream Trip</p>
                        <span class="trip-type"><i class="fa-solid fa-plane"></i> Wishlist</span>
                    </div>
                </article>

                <article class="wishlist-card" data-name="dalmatia croatia">
                    <div class="wishlist-image">
                        <img src="{{ asset('assets/images/dalmatia.jpe') }}" alt="Dalmatia">
                        <button type="button" class="wishlist-heart" aria-label="Remove Dalmatia from wishlist">
                            <i class="fa-solid fa-heart"></i>
                        </button>
                    </div>
                    <div class="wishlist-info">
                        <h3>Dalmatia</h3>
                        <p class="wishlist-detail"><i class="fa-solid fa-location-dot"></i> Croatia</p>
                        <p class="wishlist-detail"><i class="fa-regular fa-bookmark"></i> Dream Trip</p>
                        <span class="trip-type"><i class="fa-solid fa-plane"></i> Wishlist</span>
                    </div>
                </article>

                <article class="wishlist-card" data-name="great sphinx giza egypt">
                    <div class="wishlist-image">
                        <img src="{{ asset('assets/images/home/egypt.jpe') }}" alt="Great Sphinx of Giza">
                        <button type="button" class="wishlist-heart" aria-label="Remove Great Sphinx of Giza from wishlist">
                            <i class="fa-solid fa-heart"></i>
                        </button>
                    </div>
                    <div class="wishlist-info">
                        <h3>Great Sphinx of Giza</h3>
                        <p class="wishlist-detail"><i class="fa-solid fa-location-dot"></i> Egypt</p>
                        <p class="wishlist-detail"><i class="fa-regular fa-bookmark"></i> Dream Trip</p>
                        <span class="trip-type"><i class="fa-solid fa-plane"></i> Wishlist</span>
                    </div>
                </article>

                <article class="wishlist-card" data-name="cologne cathedral germany">
                    <div class="wishlist-image">
                        <img src="{{ asset('assets/images/cologne.jpe') }}" alt="Cologne Cathedral">
                        <button type="button" class="wishlist-heart" aria-label="Remove Cologne Cathedral from wishlist">
                            <i class="fa-solid fa-heart"></i>
                        </button>
                    </div>
                    <div class="wishlist-info">
                        <h3>Cologne Cathedral</h3>
                        <p class="wishlist-detail"><i class="fa-solid fa-location-dot"></i> Germany</p>
                        <p class="wishlist-detail"><i class="fa-regular fa-bookmark"></i> Dream Trip</p>
                        <span class="trip-type"><i class="fa-solid fa-plane"></i> Wishlist</span>
                    </div>
                </article>

                <article class="wishlist-card" data-name="bayon temple cambodia">
                    <div class="wishlist-image">
                        <img src="{{ asset('assets/images/bayon.jpe') }}" alt="Bayon Temple">
                        <button type="button" class="wishlist-heart" aria-label="Remove Bayon Temple from wishlist">
                            <i class="fa-solid fa-heart"></i>
                        </button>
                    </div>
                    <div class="wishlist-info">
                        <h3>Bayon Temple</h3>
                        <p class="wishlist-detail"><i class="fa-solid fa-location-dot"></i> Cambodia</p>
                        <p class="wishlist-detail"><i class="fa-regular fa-bookmark"></i> Dream Trip</p>
                        <span class="trip-type"><i class="fa-solid fa-plane"></i> Wishlist</span>
                    </div>
                </article>

                <article class="wishlist-card" data-name="st basils cathedral moscow russia">
                    <div class="wishlist-image">
                        <img src="{{ asset('assets/images/st-basils.jpe') }}" alt="St. Basil's Cathedral">
                        <button type="button" class="wishlist-heart" aria-label="Remove St. Basil's Cathedral from wishlist">
                            <i class="fa-solid fa-heart"></i>
                        </button>
                    </div>
                    <div class="wishlist-info">
                        <h3>St. Basil's Cathedral</h3>
                        <p class="wishlist-detail"><i class="fa-solid fa-location-dot"></i> Moscow</p>
                        <p class="wishlist-detail"><i class="fa-regular fa-bookmark"></i> Dream Trip</p>
                        <span class="trip-type"><i class="fa-solid fa-plane"></i> Wishlist</span>
                    </div>
                </article>

                <article class="wishlist-card" data-name="hermitage museum russia">
                    <div class="wishlist-image">
                        <img src="{{ asset('assets/images/hermitage.jpg') }}" alt="The Hermitage Museum">
                        <button type="button" class="wishlist-heart" aria-label="Remove The Hermitage Museum from wishlist">
                            <i class="fa-solid fa-heart"></i>
                        </button>
                    </div>
                    <div class="wishlist-info">
                        <h3>The Hermitage Museum</h3>
                        <p class="wishlist-detail"><i class="fa-solid fa-location-dot"></i> Russia</p>
                        <p class="wishlist-detail"><i class="fa-regular fa-bookmark"></i> Dream Trip</p>
                        <span class="trip-type"><i class="fa-solid fa-plane"></i> Wishlist</span>
                    </div>
                </article>

            </div>


            <div class="empty-message" id="emptyMessage">
                <i class="fa-regular fa-heart"></i>
                <h3>No destinations found</h3>
                <p>Try searching for another destination.</p>
            </div>

        </section>
    </main>


    <!-- FOOTER -->
    <footer class="footer">

        <div class="footer-logo">
            <img src="{{ asset('assets/images/logo-tripora.png') }}" alt="Tripora">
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
            <a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
            <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook"></i></a>
            <a href="#" aria-label="TikTok"><i class="fa-brands fa-tiktok"></i></a>
            <a href="#" aria-label="X"><i class="fa-brands fa-x-twitter"></i></a>
        </div>

    </footer>


    <!-- MOBILE BOTTOM NAVIGATION -->
    <nav class="bottom-nav">

        <a href="{{ route('home.page') }}">
            <i class="fa-solid fa-house"></i>
            <span>Home</span>
        </a>

        <a href="{{ route('destination') }}">
            <i class="fa-solid fa-compass"></i>
            <span>Explore</span>
        </a>

        <a href="{{ route('mytrip') }}">
            <i class="fa-solid fa-suitcase-rolling"></i>
            <span>My Trip</span>
        </a>

        <a href="{{ route('wishlist') }}" class="active">
            <i class="fa-solid fa-heart"></i>
            <span>Wishlist</span>
        </a>

        <a href="{{ route('account') }}">
            <i class="fa-solid fa-user"></i>
            <span>Profile</span>
        </a>

    </nav>


    <!-- JAVASCRIPT -->
    <script>
        document.addEventListener("DOMContentLoaded", function () {

            const searchBox = document.getElementById("searchBox");
            const searchButton = document.getElementById("searchButton");
            const searchInput = document.getElementById("searchInput");

            const wishlistCards = document.querySelectorAll(".wishlist-card");
            const wishlistCount = document.getElementById("wishlistCount");
            const emptyMessage = document.getElementById("emptyMessage");

            // UPDATE COUNT AND EMPTY MESSAGE
            function updateWishlist() {
                const visibleCards = Array.from(wishlistCards).filter(function (card) {
                    return card.style.display !== "none" && card.isConnected;
                });

                const totalCards = document.querySelectorAll(".wishlist-card").length;

                wishlistCount.textContent = visibleCards.length + " Destinations";

                if (visibleCards.length === 0) {
                    emptyMessage.style.display = "block";
                } else {
                    emptyMessage.style.display = "none";
                }

                if (totalCards === 0) {
                    emptyMessage.querySelector("h3").textContent = "Your wishlist is empty";
                    emptyMessage.querySelector("p").textContent =
                        "Explore destinations and save your favorites here.";
                } else {
                    emptyMessage.querySelector("h3").textContent = "No destinations found";
                    emptyMessage.querySelector("p").textContent =
                        "Try searching for another destination.";
                }
            }

            // SEARCH FILTER
            function filterWishlist(keyword) {
                const searchValue = keyword.toLowerCase().trim();

                wishlistCards.forEach(function (card) {
                    if (!card.isConnected) return;

                    const name = (card.dataset.name || "").toLowerCase();
                    card.style.display = name.includes(searchValue) ? "" : "none";
                });

                updateWishlist();
            }

            // SEARCH BUTTON
            searchButton.addEventListener("click", function () {

                if (window.innerWidth <= 600) {
                    searchBox.classList.toggle("open");

                    if (searchBox.classList.contains("open")) {
                        searchInput.focus();
                    } else {
                        searchInput.value = "";
                        filterWishlist("");
                    }
                } else {
                    searchInput.focus();
                }

            });

            // SEARCH INPUT
            searchInput.addEventListener("input", function () {
                filterWishlist(searchInput.value);
            });

            // REMOVE WISHLIST ITEM
            document.querySelectorAll(".wishlist-heart").forEach(function (button) {

                button.addEventListener("click", function () {

                    const card = button.closest(".wishlist-card");

                    if (!card) return;

                    card.remove();
                    updateWishlist();

                });

            });

            // INITIAL COUNT
            updateWishlist();

        });
    </script>

</body>
</html>
