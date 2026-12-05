
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Admin | Tripora</title>

    <!-- GOOGLE FONT -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <!-- FONT AWESOME -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        :root {
            --navy: #214b69;
            --navy-dark: #17384f;
            --blue: #d9efff;
            --green: #19c640;
            --text: #162b42;
            --background: #f8fbff;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background: var(--background);
            color: var(--text);
            font-family: "DM Sans", sans-serif;
            min-height: 100vh;
            overflow-x: hidden;
            animation: pageAppear .5s ease both;
        }

        /* =================================
           MAIN APP
        ================================= */

        .app {
            width: 100%;
            min-height: 100vh;
            background: white;
            padding-bottom: 110px;
        }

        /* =================================
           TOPBAR
        ================================= */

        .topbar {
            width: 100%;
            min-height: 100px;
            background: var(--navy);
            color: white;

            display: grid;
            grid-template-columns: 1fr auto 1fr;
            align-items: center;

            padding: 10px 55px;

            animation: fadeDown .6s ease both;
        }

        .logo {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 12px;

            width: fit-content;
            color: white;
            text-decoration: none;

            transition: transform .3s ease;
        }

        .logo:hover {
            transform: translateY(-2px);
        }

        .logo img {
            width: 78px;
            height: 78px;
            object-fit: contain;
            display: block;
            transition: transform .3s ease;
        }

        .logo:hover img {
            transform: scale(1.06);
        }

        .logo span {
            font-size: 18px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .topbar h1 {
            text-align: center;
            color: white;
            font-family: "Playfair Display", serif;
            font-size: 38px;
            font-weight: 600;
            white-space: nowrap;

            animation: titleAppear .7s ease .15s both;
        }

        /* =================================
           ADMIN PROFILE
        ================================= */

        .header-profile {
            width: 62px;
            height: 62px;

            display: inline-flex;
            align-items: center;
            justify-content: center;

            justify-self: end;

            border-radius: 50%;
            overflow: hidden;
            border: 2px solid white;

            transition: transform .3s ease, box-shadow .3s ease;
        }

        .header-profile img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .header-profile:hover {
            transform: scale(1.08);
            box-shadow: 0 0 0 5px rgba(255,255,255,.12);
        }

        /* =================================
           HERO
        ================================= */

        .hero {
            width: 100%;
            height: 300px;

            padding: 60px;

            color: white;

            background:
                linear-gradient(
                    90deg,
                    rgba(25,51,70,.65),
                    rgba(25,51,70,.05)
                ),
                url("https://images.unsplash.com/photo-1570077188670-e3a8d69ac5ff?auto=format&fit=crop&w=1600&q=85")
                center/cover;

            animation: fadeUp .8s ease .15s both;
        }

        .hero h2 {
            margin-bottom: 12px;
            font-family: "Playfair Display", serif;
            font-size: 36px;
            line-height: 1.25;
            font-weight: 600;

            animation: fadeUp .8s ease .3s both;
        }

        .hero p {
            font-size: 17px;
            font-weight: 500;
            line-height: 1.6;

            animation: fadeUp .8s ease .45s both;
        }

        /* =================================
           STATISTICS
        ================================= */

        .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 28px;

            padding: 0 60px;
            margin-top: -60px;

            position: relative;
            z-index: 2;

            animation: fadeUp .8s ease .45s both;
        }

        .stat-card {
            min-height: 150px;
            background: white;
            border-radius: 20px;

            box-shadow: 0 5px 15px rgba(86,105,122,.25);

            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;

            opacity: 0;
            animation: fadeScale .65s ease forwards;

            transition: transform .3s ease, box-shadow .3s ease;
        }

        .stat-card:nth-child(1) { animation-delay: .55s; }
        .stat-card:nth-child(2) { animation-delay: .7s; }
        .stat-card:nth-child(3) { animation-delay: .85s; }
        .stat-card:nth-child(4) { animation-delay: 1s; }

        .stat-card:hover {
            transform: translateY(-7px);
            box-shadow: 0 12px 25px rgba(86,105,122,.3);
        }

        .stat-icon {
            width: 45px;
            height: 45px;

            display: grid;
            place-items: center;

            border-radius: 50%;
            background: var(--blue);
            font-size: 25px;

            transition: transform .35s ease;
        }

        .stat-card:hover .stat-icon {
            transform: rotate(8deg) scale(1.1);
        }

        .stat-card strong {
            margin-top: 8px;
            font-size: 24px;
        }

        .stat-card small {
            font-size: 14px;
        }

        .stat-card em {
            margin-top: 8px;
            color: var(--green);
            font-size: 13px;
            font-style: normal;
            font-weight: 600;
        }

        /* =================================
           VISITOR OVERVIEW
        ================================= */

        .overview {
            margin: 45px 60px 0;
            padding: 30px 15px 22px;

            border-radius: 20px;
            background: white;

            box-shadow: 0 4px 12px rgba(86,105,122,.25);

            animation: fadeUp .8s ease 1s both;
        }

        .overview-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 18px;
        }

        .overview h2 {
            color: #153f82;
            font-family: "Playfair Display", serif;
            font-size: 28px;
            font-weight: 600;
        }

        .overview button {
            padding: 12px 18px;
            border: 0;
            border-radius: 10px;

            background: #eaf1ff;
            color: #276398;

            font-size: 13px;
            font-weight: 700;
            cursor: pointer;

            transition: transform .25s ease, background .25s ease;
        }

        .overview button:hover {
            transform: translateY(-2px);
            background: #dce9ff;
        }

        /* =================================
           CHART
        ================================= */

        .chart {
            display: grid;
            grid-template-columns: 55px 1fr;

            margin-top: 25px;
            background: #f8fcff;

            animation: fadeScale .8s ease 1.2s both;
        }

        .chart-labels {
            display: flex;
            height: 210px;
            padding: 15px 0 14px 7px;

            flex-direction: column;
            justify-content: space-between;

            color: #52739c;
            font-size: 14px;
            font-weight: 700;
        }

        .chart-area {
            width: 100%;
            overflow: hidden;
        }

        .chart-area svg {
            width: 100%;
            height: 210px;
            display: block;

            background: repeating-linear-gradient(
                to bottom,
                transparent 0,
                transparent 49px,
                #dce9f8 50px,
                #dce9f8 51px
            );
        }

        .chart-area path {
            stroke-dasharray: 2000;
            stroke-dashoffset: 2000;
            animation: drawChart 1.8s ease 1.35s forwards;
        }

        .chart-area path[fill] {
            opacity: 0;
            stroke-dasharray: none;
            stroke-dashoffset: 0;
            animation: chartAreaAppear 1s ease 1.5s forwards;
        }

        .chart-dates {
            display: flex;
            justify-content: space-between;
            margin: 6px 0 0 55px;

            color: #52739c;
            font-size: 14px;
            font-weight: 700;
        }

        /* =================================
           BOTTOM NAVIGATION
           6 MENU - TANPA BOOKING
        ================================= */

        .bottom-nav {
            position: fixed;
            left: 0;
            right: 0;
            bottom: 0;

            width: 100%;
            height: 78px;

            background: var(--navy);

            display: flex;
            align-items: center;
            justify-content: space-evenly;

            padding: 0 5%;
            margin: 0;

            z-index: 9999;

            box-shadow: 0 -3px 12px rgba(0,0,0,.08);

            animation: navUp .6s ease .2s both;
        }

        .bottom-nav a {
            position: relative;

            flex: 1;
            max-width: 120px;
            height: 60px;

            display: flex;
            align-items: center;
            justify-content: center;

            color: white;
            font-size: 27px;
            line-height: 1;

            text-decoration: none;

            transition: transform .25s ease, opacity .25s ease;
        }

        .bottom-nav a i {
            display: block;
            line-height: 1;
        }

        .bottom-nav a:hover {
            transform: translateY(-4px);
            opacity: .8;
        }

        .bottom-nav a.active {
            color: white;
        }

        .bottom-nav a.active::after {
            content: "";

            position: absolute;
            bottom: 0;
            left: 50%;

            width: 38px;
            height: 3px;

            background: white;
            border-radius: 5px;

            transform: translateX(-50%);
        }

        /* =================================
           ANIMATIONS
        ================================= */

        @keyframes pageAppear {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes fadeDown {
            from {
                opacity: 0;
                transform: translateY(-25px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes titleAppear {
            from {
                opacity: 0;
                transform: translateY(-12px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeScale {
            from {
                opacity: 0;
                transform: scale(.96);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes navUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes drawChart {
            to { stroke-dashoffset: 0; }
        }

        @keyframes chartAreaAppear {
            to { opacity: 1; }
        }

        /* =================================
           RESPONSIVE - TABLET
        ================================= */

        @media (max-width: 1100px) {
            .topbar {
                padding: 10px 30px;
            }

            .stats {
                grid-template-columns: repeat(2, 1fr);
                padding: 0 30px;
            }

            .overview {
                margin-left: 30px;
                margin-right: 30px;
            }

            .hero {
                padding: 50px 30px;
            }
        }

        /* =================================
           RESPONSIVE - SMALL SCREEN
        ================================= */

        @media (max-width: 800px) {
            .topbar {
                padding: 10px 20px;
            }

            .logo img {
                width: 68px;
                height: 68px;
            }

            .topbar h1 {
                font-size: 30px;
            }

            .bottom-nav {
                padding: 0 2%;
            }

            .bottom-nav a {
                font-size: 24px;
            }
        }

        @media (max-width: 600px) {
            .app {
                padding-bottom: 85px;
            }

            .topbar {
                min-height: 85px;
                grid-template-columns: 1fr auto;
                padding: 8px 18px;
            }

            .topbar h1 {
                display: none;
            }

            .logo img {
                width: 62px;
                height: 62px;
            }

            .logo span {
                font-size: 16px;
            }

            .header-profile {
                width: 48px;
                height: 48px;
            }

            .hero {
                height: 270px;
                padding: 40px 20px;
            }

            .hero h2 {
                font-size: 30px;
            }

            .hero p {
                font-size: 15px;
            }

            .stats {
                grid-template-columns: 1fr;
                padding: 0 20px;
            }

            .overview {
                margin: 35px 20px 0;
                padding: 25px 12px;
            }

            .overview h2 {
                font-size: 21px;
            }

            .bottom-nav {
                height: 68px;
                padding: 0 5px;
            }

            .bottom-nav a {
                height: 52px;
                font-size: 21px;
            }

            .bottom-nav a.active::after {
                width: 27px;
            }
        }
    </style>
</head>

<body>

<main class="app">

    <!-- =================================
         TOPBAR
    ================================== -->

    <header class="topbar">

        <a class="logo" href="{{ route('admin.dashboard') }}">

            <img
                src="{{ asset('assets/images/logo-tripora.png') }}"
                alt="Tripora Logo"
            >

            <span>TRIPORA</span>

        </a>

        <h1>Dashboard Admin</h1>

        <!-- PROFILE MENU -->
        <a
            href="{{ route('admin.account') }}"
            class="header-profile"
            title="My Account"
        >
            <img
                src="{{ asset('assets/images/profile-admin.png') }}"
                alt="Admin Profile"
            >
        </a>

    </header>


    <!-- =================================
         HERO
    ================================== -->

    <section class="hero">

        <h2>
            Welcome back,<br>
            Admin!
        </h2>

        <p>
            Here's what's happening with<br>
            Tripora Today
        </p>

    </section>


    <!-- =================================
         STATISTICS
    ================================== -->

    <section class="stats">

        <article class="stat-card">

            <span class="stat-icon">
                <i class="fa-solid fa-users"></i>
            </span>

            <strong>2.4K</strong>
            <small>Total Users</small>
            <em>↑ +12%</em>

        </article>


        <article class="stat-card">

            <span class="stat-icon">
                <i class="fa-solid fa-location-dot"></i>
            </span>

            <strong>2.4K</strong>
            <small>Destinations</small>
            <em>↑ +12%</em>

        </article>


        <article class="stat-card">

            <span class="stat-icon">
                <i class="fa-solid fa-book-open"></i>
            </span>

            <strong>320</strong>
            <small>Experiences</small>
            <em>↑ +15%</em>

        </article>


        <article class="stat-card">

            <span class="stat-icon">
                <i class="fa-solid fa-tags"></i>
            </span>

            <strong>27</strong>
            <small>Promotions</small>
            <em>↑ +5%</em>

        </article>

    </section>


    <!-- =================================
         VISITOR OVERVIEW
    ================================== -->

    <section class="overview">

        <div class="overview-header">

            <h2>Visitor Overview</h2>

            <button type="button">
                Last 30 Day　⌄
            </button>

        </div>


        <div class="chart">

            <div class="chart-labels">
                <span>15K</span>
                <span>10K</span>
                <span>5K</span>
                <span>0K</span>
            </div>


            <div class="chart-area">

                <svg
                    viewBox="0 0 1000 170"
                    preserveAspectRatio="none"
                    aria-label="Visitor chart"
                >

                    <defs>

                        <linearGradient
                            id="visitorArea"
                            x1="0"
                            y1="0"
                            x2="0"
                            y2="1"
                        >

                            <stop
                                offset="0%"
                                stop-color="#58a1ff"
                                stop-opacity=".32"
                            />

                            <stop
                                offset="100%"
                                stop-color="#58a1ff"
                                stop-opacity="0"
                            />

                        </linearGradient>

                    </defs>


                    <!-- AREA -->

                    <path
                        d="
                            M0 62
                            L70 48
                            L140 67
                            L210 35
                            L280 64
                            L350 38
                            L420 53
                            L490 43
                            L560 18
                            L630 23
                            L700 10
                            L770 20
                            L840 13
                            L910 5
                            L1000 10
                            L1000 170
                            L0 170
                            Z
                        "
                        fill="url(#visitorArea)"
                    />


                    <!-- MAIN LINE -->

                    <path
                        d="
                            M0 62
                            L70 48
                            L140 67
                            L210 35
                            L280 64
                            L350 38
                            L420 53
                            L490 43
                            L560 18
                            L630 23
                            L700 10
                            L770 20
                            L840 13
                            L910 5
                            L1000 10
                        "
                        fill="none"
                        stroke="#287de5"
                        stroke-width="3"
                    />


                    <!-- SECOND LINE -->

                    <path
                        d="
                            M0 88
                            L70 72
                            L140 89
                            L210 58
                            L280 87
                            L350 61
                            L420 76
                            L490 66
                            L560 41
                            L630 46
                            L700 33
                            L770 43
                            L840 36
                            L910 28
                            L1000 33
                        "
                        fill="none"
                        stroke="#0e63d8"
                        stroke-width="3"
                    />

                </svg>

            </div>

        </div>


        <div class="chart-dates">

            <span>Nov 1</span>
            <span>Nov 14</span>
            <span>Nov 30</span>

        </div>

    </section>

</main>


<!-- =================================
     BOTTOM NAVIGATION
     6 MENU - SETTINGS TETAP ADA
================================== -->

<nav class="bottom-nav">

    <!-- 1. DASHBOARD -->
    <a
        href="{{ route('admin.dashboard') }}"
        class="active"
        title="Dashboard"
    >
        <i class="fa-solid fa-house"></i>
    </a>


    <!-- 2. DESTINATIONS -->
    <a
        href="{{ route('admin.destinations') }}"
        title="Destinations"
    >
        <i class="fa-solid fa-map"></i>
    </a>


    <!-- 3. GALLERY -->
    <a
        href="{{ route('admin.gallery') }}"
        title="Gallery"
    >
        <i class="fa-solid fa-book-open"></i>
    </a>


    <!-- 4. USERS -->
    <a
        href="{{ route('admin.users') }}"
        title="Users"
    >
        <i class="fa-solid fa-user-group"></i>
    </a>


    <!-- 5. PROMOTIONS -->
    <a
        href="{{ route('admin.promotions') }}"
        title="Promotions"
    >
        <i class="fa-solid fa-tag"></i>
    </a>


    <!-- 6. SETTINGS -->
    <a
        href="{{ route('admin.settings') }}"
        title="Settings"
    >
        <i class="fa-solid fa-gear"></i>
    </a>

</nav>

</body>
</html>
