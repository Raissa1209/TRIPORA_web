<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users | Tripora Admin</title>

    <!-- GOOGLE FONT -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <!-- FONT AWESOME -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --navy: #214b69;
            --navy-dark: #193c56;
            --background: #f4f8fb;
            --text: #294b65;
            --muted: #7b8790;
            --border: #dedede;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--background);
            color: var(--text);
            min-height: 100vh;
            padding-bottom: 100px;
            overflow-x: hidden;
        }

        /* HEADER */
        .topbar {
            height: 95px;
            width: 100%;
            background: var(--navy);
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            align-items: center;
            padding: 0 6%;
            color: white;
            animation: fadeDown .7s ease both;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            width: fit-content;
            text-decoration: none;
        }

        .brand-logo {
            width: 62px;
            height: 62px;
            object-fit: contain;
            display: block;
        }

        .topbar h1 {
            font-family: 'Playfair Display', serif;
            font-size: 27px;
            font-weight: 600;
            text-align: center;
            color: white;
        }

        .profile-wrapper {
            display: flex;
            justify-content: flex-end;
            align-items: center;
        }

        .header-profile {
            display: block;
            width: 42px;
            height: 42px;
            border-radius: 50%;
            overflow: hidden;
            border: 2px solid rgba(255,255,255,.8);
            flex-shrink: 0;
            transition: transform .3s ease;
        }

        .header-profile:hover {
            transform: scale(1.08);
        }

        .header-profile img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        /* MAIN CONTENT */
        .main-container {
            width: min(1200px, 88%);
            margin: 38px auto 0;
            animation: fadeUp .8s ease both;
        }

        .page-heading {
            display: flex;
            align-items: center;
            gap: 22px;
            margin-bottom: 30px;
        }

        .back-button {
            color: var(--navy);
            font-size: 25px;
            text-decoration: none;
            transition: transform .25s ease;
        }

        .back-button:hover {
            transform: translateX(-5px);
        }

        .page-heading h2 {
            font-family: 'Playfair Display', serif;
            font-size: 27px;
            color: var(--navy);
        }

        .page-description {
            color: var(--muted);
            margin: -20px 0 28px 48px;
            font-size: 14px;
        }

        /* SEARCH */
        .search-box {
            height: 52px;
            background: white;
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 0 20px;
            border-radius: 12px;
            box-shadow: 0 4px 9px rgba(30, 60, 80, .12);
            margin-bottom: 28px;
            transition: box-shadow .25s ease;
        }

        .search-box:focus-within {
            box-shadow: 0 4px 14px rgba(33, 75, 105, .22);
        }

        .search-box i {
            color: var(--navy);
            font-size: 16px;
        }

        .search-box input {
            width: 100%;
            height: 100%;
            border: none;
            outline: none;
            font-family: inherit;
            font-size: 14px;
            color: var(--text);
            background: transparent;
        }

        .search-box input::placeholder {
            color: #aeb5ba;
        }

        /* USER PANEL */
        .user-panel {
            background: white;
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 5px 18px rgba(30, 60, 80, .06);
            animation: fadeUp .9s ease both;
        }

        .panel-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 24px;
        }

        .panel-top h3 {
            font-size: 19px;
            color: var(--navy);
        }

        .total-users {
            font-size: 13px;
            color: var(--muted);
        }

        /* TABLE */
        .table-header,
        .user-row {
            display: grid;
            grid-template-columns: 75px 1.5fr 2fr 1.2fr .9fr 45px;
            align-items: center;
            gap: 18px;
        }

        .table-header {
            padding: 15px 20px;
            background: #f4f8fb;
            border-radius: 10px;
            margin-bottom: 12px;
            color: var(--navy);
            font-size: 14px;
            font-weight: 700;
        }

        .user-row {
            min-height: 86px;
            padding: 13px 20px;
            border: 1px solid var(--border);
            border-radius: 12px;
            margin-bottom: 13px;
            transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
            animation: fadeUp .6s ease both;
        }

        .user-row:hover {
            transform: translateY(-3px);
            border-color: #a9c1d2;
            box-shadow: 0 7px 18px rgba(33, 75, 105, .10);
        }

        .user-avatar {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            overflow: hidden;
            flex-shrink: 0;
            background: #dceaf2;
        }

        .user-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .user-info {
            min-width: 0;
        }

        .user-name {
            font-size: 14px;
            font-weight: 700;
            color: var(--navy);
        }

        .user-email {
            font-size: 13px;
            color: #657d8e;
            margin-top: 5px;
            overflow-wrap: anywhere;
        }

        .user-phone {
            font-size: 13px;
            color: #657d8e;
        }

        .status {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 7px 15px;
            border-radius: 30px;
            background: #c9ffd0;
            color: #16a329;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .status.inactive {
            background: #ffe0e0;
            color: #d34b4b;
        }

        .action-button {
            border: none;
            background: transparent;
            color: #555;
            font-size: 18px;
            cursor: pointer;
            padding: 8px;
            transition: color .2s ease;
        }

        .action-button:hover {
            color: var(--navy);
        }

        .empty-message {
            text-align: center;
            padding: 35px 10px;
            color: var(--muted);
            display: none;
        }

        /* BOTTOM NAVIGATION - EXACTLY 6 MENUS */
        .bottom-nav {
            position: fixed;
            left: 0;
            right: 0;
            bottom: 0;
            width: 100%;
            height: 75px;
            background: var(--navy);
            z-index: 1000;
            box-shadow: 0 -3px 12px rgba(0,0,0,.08);
        }

        .bottom-nav-inner {
            width: 100%;
            max-width: 850px;
            height: 100%;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(6, minmax(0, 1fr));
            align-items: center;
            justify-items: center;
        }

        .bottom-nav a {
            position: relative;
            width: 55px;
            height: 55px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-decoration: none;
            font-size: 25px;
            transition: transform .2s ease, color .2s ease;
        }

        .bottom-nav a:hover {
            transform: translateY(-3px);
            color: #b8d9ec;
        }

        .bottom-nav a.active::after {
            content: "";
            position: absolute;
            bottom: -2px;
            left: 50%;
            width: 35px;
            height: 3px;
            transform: translateX(-50%);
            background: white;
            border-radius: 5px;
        }

        /* ANIMATIONS */
        @keyframes fadeDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(22px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* TABLET */
        @media (max-width: 1000px) {
            .main-container {
                width: 92%;
            }

            .table-header,
            .user-row {
                grid-template-columns: 60px 1.4fr 1.7fr 1fr .9fr 35px;
                gap: 12px;
            }

            .user-panel {
                padding: 20px;
            }
        }

        /* MOBILE */
        @media (max-width: 750px) {
            body {
                padding-bottom: 90px;
            }

            .topbar {
                height: 78px;
                padding: 0 22px;
            }

            .brand-logo {
                width: 48px;
                height: 48px;
            }

            .topbar h1 {
                font-size: 21px;
            }

            .header-profile {
                width: 38px;
                height: 38px;
            }

            .main-container {
                width: 90%;
                margin-top: 30px;
            }

            .page-heading {
                gap: 15px;
                margin-bottom: 25px;
            }

            .page-heading h2 {
                font-size: 23px;
            }

            .page-description {
                margin: -17px 0 25px 40px;
                font-size: 12px;
            }

            .user-panel {
                padding: 15px;
                background: transparent;
                box-shadow: none;
            }

            .panel-top {
                padding: 0 5px;
            }

            .table-header {
                display: none;
            }

            .user-row {
                grid-template-columns: 48px minmax(0, 1fr) auto 20px;
                gap: 10px;
                min-height: 74px;
                padding: 10px;
                background: white;
                margin-bottom: 14px;
            }

            .user-avatar {
                width: 45px;
                height: 45px;
            }

            .user-info {
                min-width: 0;
            }

            .user-phone,
            .user-role {
                display: none;
            }

            .user-name {
                font-size: 13px;
            }

            .user-email {
                font-size: 11px;
            }

            .status {
                padding: 6px 9px;
                font-size: 10px;
            }

            .bottom-nav {
                height: 68px;
            }

            .bottom-nav-inner {
                padding: 0 5px;
            }

            .bottom-nav a {
                width: 42px;
                height: 48px;
                font-size: 20px;
            }

            .bottom-nav a.active::after {
                width: 26px;
            }
        }

        @media (max-width: 390px) {
            .topbar {
                padding: 0 15px;
            }

            .topbar h1 {
                font-size: 19px;
            }

            .user-row {
                grid-template-columns: 42px minmax(0, 1fr) auto 18px;
                gap: 7px;
                padding: 8px;
            }

            .user-avatar {
                width: 40px;
                height: 40px;
            }

            .user-email {
                font-size: 10px;
            }

            .status {
                padding: 5px 7px;
                font-size: 9px;
            }

            .bottom-nav a {
                font-size: 18px;
                width: 36px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation-duration: .01ms !important;
                transition-duration: .01ms !important;
            }
        }
    </style>
</head>

<body>

    <!-- HEADER -->
    <header class="topbar">

        <a href="{{ route('admin.dashboard') }}" class="brand">
            <img
                src="{{ asset('assets/images/logo-tripora.png') }}"
                alt="TRIPORA Logo"
                class="brand-logo"
            >
        </a>

        <h1>User Tripora</h1>

        <div class="profile-wrapper">
            <a href="{{ route('admin.account') }}" class="header-profile">
                <img
                    src="{{ asset('assets/images/profile-admin.png') }}"
                    alt="Profile"
                >
            </a>
        </div>

    </header>


    <!-- MAIN -->
    <main class="main-container">

        <div class="page-heading">
            <a href="{{ route('admin.dashboard') }}" class="back-button">
                <i class="fa-solid fa-arrow-left"></i>
            </a>

            <h2>Users</h2>
        </div>

        <p class="page-description">
            Manage and monitor registered Tripora users.
        </p>


        <!-- SEARCH -->
        <div class="search-box">
            <i class="fa-solid fa-magnifying-glass"></i>

            <input
                type="text"
                id="searchUser"
                placeholder="Search user name or email..."
                autocomplete="off"
            >
        </div>


        <!-- USER LIST -->
        <section class="user-panel">

            <div class="panel-top">
                <h3>Registered Users</h3>
                <span class="total-users" id="totalUsers">5 Users</span>
            </div>

            <div class="table-header">
                <span>Avatar</span>
                <span>Name</span>
                <span>Email</span>
                <span>Phone</span>
                <span>Status</span>
                <span>Action</span>
            </div>

            <div id="userList">

                <!-- USER 1 -->
                <article class="user-row">
                    <div class="user-avatar">
                        <img src="{{ asset('assets/images/profile-maria.jpg') }}" alt="Giselle Kpop">
                    </div>

                    <div class="user-info">
                        <div class="user-name">Giselle Kpop</div>
                        <div class="user-email">popgisel@gmail.com</div>
                    </div>

                    <div class="user-phone">0812-3456-7890</div>
                    <div class="user-role"></div>

                    <div>
                        <span class="status">Active</span>
                    </div>

                    <button class="action-button" type="button" title="More options">
                        <i class="fa-solid fa-ellipsis-vertical"></i>
                    </button>
                </article>


                <!-- USER 2 -->
                <article class="user-row">
                    <div class="user-avatar">
                        <img src="{{ asset('assets/images/profile-nicolas.jpeg') }}" alt="Icut Pilot">
                    </div>

                    <div class="user-info">
                        <div class="user-name">Icut Pilot</div>
                        <div class="user-email">ketuaicut@gmail.com</div>
                    </div>

                    <div class="user-phone">0813-4567-8901</div>
                    <div class="user-role"></div>

                    <div>
                        <span class="status">Active</span>
                    </div>

                    <button class="action-button" type="button" title="More options">
                        <i class="fa-solid fa-ellipsis-vertical"></i>
                    </button>
                </article>


                <!-- USER 3 -->
                <article class="user-row">
                    <div class="user-avatar">
                        <img src="{{ asset('assets/images/profile-rikky.jpg') }}" alt="Aziz Weeknd">
                    </div>

                    <div class="user-info">
                        <div class="user-name">Aziz Weeknd</div>
                        <div class="user-email">aweeknd1@gmail.com</div>
                    </div>

                    <div class="user-phone">0812-7890-1234</div>
                    <div class="user-role"></div>

                    <div>
                        <span class="status">Active</span>
                    </div>

                    <button class="action-button" type="button" title="More options">
                        <i class="fa-solid fa-ellipsis-vertical"></i>
                    </button>
                </article>


                <!-- USER 4 -->
                <article class="user-row">
                    <div class="user-avatar">
                        <img src="{{ asset('assets/images/rizky.jpg') }}" alt="Rizky Pratama">
                    </div>

                    <div class="user-info">
                        <div class="user-name">Rizky Pratama</div>
                        <div class="user-email">rizky@gmail.com</div>
                    </div>

                    <div class="user-phone">0856-1234-5678</div>
                    <div class="user-role"></div>

                    <div>
                        <span class="status">Active</span>
                    </div>

                    <button class="action-button" type="button" title="More options">
                        <i class="fa-solid fa-ellipsis-vertical"></i>
                    </button>
                </article>


                <!-- USER 5 -->
                <article class="user-row">
                    <div class="user-avatar">
                        <img src="{{ asset('assets/images/jessica.jpeg') }}" alt="Avicenna Embun S.B">
                    </div>

                    <div class="user-info">
                        <div class="user-name">Avicenna Embun S.B</div>
                        <div class="user-email">cenaembuna@gmail.com</div>
                    </div>

                    <div class="user-phone">0821-9876-5432</div>
                    <div class="user-role"></div>

                    <div>
                        <span class="status">Active</span>
                    </div>

                    <button class="action-button" type="button" title="More options">
                        <i class="fa-solid fa-ellipsis-vertical"></i>
                    </button>
                </article>

            </div>

            <div class="empty-message" id="emptyMessage">
                No users found.
            </div>

        </section>

    </main>


    <!-- BOTTOM NAVIGATION: EXACTLY 6 MENUS -->
    <nav class="bottom-nav">

        <div class="bottom-nav-inner">

            <a href="{{ route('admin.dashboard') }}" title="Dashboard" aria-label="Dashboard">
                <i class="fa-solid fa-house"></i>
            </a>

            <a href="{{ route('admin.destinations') }}" title="Destinations" aria-label="Destinations">
                <i class="fa-solid fa-map"></i>
            </a>

            <a href="{{ route('admin.gallery') }}" title="Gallery" aria-label="Gallery">
                <i class="fa-solid fa-book-open"></i>
            </a>

            <a href="{{ route('admin.users') }}" class="active" title="Users" aria-label="Users">
                <i class="fa-solid fa-user-group"></i>
            </a>

            <a href="{{ route('admin.promotions') }}" title="Promotions" aria-label="Promotions">
                <i class="fa-solid fa-tags"></i>
            </a>

            <a href="{{ route('admin.settings') }}" title="Settings" aria-label="Settings">
                <i class="fa-solid fa-gear"></i>
            </a>

        </div>

    </nav>


    <!-- SEARCH FUNCTION -->
    <script>
        const searchInput = document.getElementById('searchUser');
        const userRows = document.querySelectorAll('.user-row');
        const emptyMessage = document.getElementById('emptyMessage');
        const totalUsers = document.getElementById('totalUsers');

        searchInput.addEventListener('input', function () {

            const keyword = this.value.toLowerCase().trim();
            let visibleCount = 0;

            userRows.forEach(function (row) {

                const userName = row.querySelector('.user-name').textContent.toLowerCase();
                const userEmail = row.querySelector('.user-email').textContent.toLowerCase();

                const matched =
                    userName.includes(keyword) ||
                    userEmail.includes(keyword);

                row.style.display = matched ? 'grid' : 'none';

                if (matched) {
                    visibleCount++;
                }

            });

            totalUsers.textContent = visibleCount + ' Users';

            emptyMessage.style.display =
                visibleCount === 0 ? 'block' : 'none';

        });
    </script>

</body>
</html>
