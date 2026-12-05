<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Promo | Tripora Admin</title>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --navy: #214b69;
            --navy-dark: #17384f;
            --background: #f5f8fb;
            --text: #214b69;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--background);
            color: var(--text);
            min-height: 100vh;
            padding-bottom: 110px;
        }

        /* HEADER */

        .admin-header {
            height: 95px;
            width: 100%;
            background: var(--navy);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 6%;
            position: relative;
        }

        .header-logo {
            width: 65px;
            height: 65px;
            object-fit: contain;
        }

        .admin-header h1 {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            font-family: 'Playfair Display', serif;
            color: white;
            font-size: 27px;
        }

        .header-profile {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            overflow: hidden;
            border: 2px solid white;
        }

        .header-profile img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* MAIN */

        .promo-container {
            width: 100%;
            max-width: 1450px;
            margin: 35px auto;
            padding: 0 6%;
            animation: fadeIn .7s ease;
        }

        /* HEADING */

        .promo-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 28px;
        }

        .heading-left {
            display: flex;
            align-items: center;
            gap: 22px;
        }

        .back-btn {
            color: var(--navy);
            font-size: 25px;
            text-decoration: none;
            transition: .3s;
        }

        .back-btn:hover {
            transform: translateX(-5px);
        }

        .promo-heading h2 {
            font-family: 'Playfair Display', serif;
            font-size: 28px;
        }

        .add-promo-btn {
            border: none;
            background: var(--navy);
            color: white;
            padding: 13px 23px;
            border-radius: 10px;
            font-family: inherit;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: .3s;
        }

        .add-promo-btn:hover {
            background: var(--navy-dark);
            transform: translateY(-3px);
            box-shadow: 0 6px 15px rgba(0,0,0,.15);
        }

        /* SEARCH */

        .search-box {
            width: 100%;
            height: 48px;
            background: white;
            border: 1px solid #dce3e9;
            border-radius: 10px;
            display: flex;
            align-items: center;
            padding: 0 18px;
            gap: 12px;
            margin-bottom: 38px;
            box-shadow: 0 3px 8px rgba(0,0,0,.07);
        }

        .search-box i {
            color: #66839a;
        }

        .search-box input {
            width: 100%;
            height: 100%;
            border: none;
            outline: none;
            font-family: inherit;
            font-size: 14px;
            background: transparent;
        }

        /* PROMO GRID */

        .promo-list {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 28px;
            align-items: start;
        }

        .promo-item {
            min-width: 0;
            animation: cardEnter .6s ease both;
        }

        .promo-item:nth-child(2) {
            animation-delay: .12s;
        }

        .promo-item:nth-child(3) {
            animation-delay: .24s;
        }

        /* PROMO CARD */

        .promo-card {
            position: relative;
            width: 100%;
            height: 255px;
            overflow: hidden;
            border-radius: 15px;
            border: 1px solid #d0d0d0;
            background: #dceaf2;
            box-shadow: 0 5px 15px rgba(0,0,0,.08);
            transition: transform .35s ease, box-shadow .35s ease;
        }

        .promo-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 25px rgba(0,0,0,.15);
        }

        .promo-card::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(
                0deg,
                rgba(0,0,0,.62) 0%,
                rgba(0,0,0,.23) 55%,
                rgba(0,0,0,.03) 100%
            );
            z-index: 1;
        }

        .promo-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .6s ease;
        }

        .promo-card:hover img {
            transform: scale(1.07);
        }

        /* PROMO INFORMATION */

        .promo-info {
            position: absolute;
            z-index: 2;
            left: 20px;
            right: 15px;
            bottom: 20px;
            color: white;
        }

        .discount-badge {
            display: inline-block;
            background: #ff351c;
            color: white;
            padding: 8px 15px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 13px;
            box-shadow: 0 4px 10px rgba(0,0,0,.2);
        }

        .promo-info h3 {
            font-family: 'Playfair Display', serif;
            font-size: 23px;
            font-weight: 700;
            color: white;
            margin-bottom: 5px;
            text-shadow: 0 2px 5px rgba(0,0,0,.5);
        }

        .promo-info p {
            color: white;
            font-size: 13px;
            font-weight: 500;
            text-shadow: 0 2px 5px rgba(0,0,0,.6);
        }

        /* TOGGLE */

        .promo-toggle {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            margin-top: 13px;
        }

        .promo-toggle input {
            display: none;
        }

        .toggle-slider {
            width: 65px;
            height: 34px;
            background: #c5cbd0;
            border-radius: 30px;
            position: relative;
            cursor: pointer;
            transition: background .35s ease;
        }

        .toggle-slider::before {
            content: "";
            position: absolute;
            width: 30px;
            height: 30px;
            left: 2px;
            top: 2px;
            border-radius: 50%;
            background: white;
            box-shadow: 0 2px 5px rgba(0,0,0,.2);
            transition: transform .35s cubic-bezier(.68,-.55,.27,1.55);
        }

        .promo-toggle input:checked + .toggle-slider {
            background: #35819c;
        }

        .promo-toggle input:checked + .toggle-slider::before {
            transform: translateX(31px);
        }

        .promo-toggle input:focus-visible + .toggle-slider {
            outline: 3px solid #8cc8e0;
            outline-offset: 3px;
        }

        .promo-status {
            font-size: 12px;
            font-weight: 600;
            margin-right: 12px;
            color: #35819c;
            transition: .3s;
        }

        .promo-item.inactive .promo-card {
            filter: grayscale(.8);
            opacity: .65;
        }

        .promo-item.inactive .promo-status {
            color: #8a9298;
        }

        /* EMPTY SEARCH */

        .empty-message {
            display: none;
            grid-column: 1 / -1;
            text-align: center;
            padding: 45px;
            color: #8295a3;
        }

        /* BOTTOM NAVIGATION - 7 MENUS */

        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 82px;
            background: var(--navy);
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            align-items: center;
            padding: 0 5%;
            z-index: 1000;
            box-shadow: 0 -4px 15px rgba(0,0,0,.1);
        }

        .bottom-nav a {
            position: relative;
            height: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            text-decoration: none;
            font-size: 25px;
            transition: all .25s ease;
        }

        .bottom-nav a:hover {
            color: #b8d9ec;
            transform: translateY(-4px);
        }

        .bottom-nav a.active::after {
            content: "";
            position: absolute;
            bottom: 10px;
            left: 50%;
            transform: translateX(-50%);
            width: 34px;
            height: 3px;
            background: white;
            border-radius: 5px;
        }

        /* TOAST */

        .toast {
            position: fixed;
            top: 110px;
            right: 30px;
            background: var(--navy);
            color: white;
            padding: 14px 23px;
            border-radius: 10px;
            font-size: 13px;
            opacity: 0;
            transform: translateY(-15px);
            transition: .35s;
            pointer-events: none;
            z-index: 2000;
        }

        .toast.show {
            opacity: 1;
            transform: translateY(0);
        }

        /* ANIMATION */

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(15px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes cardEnter {
            from {
                opacity: 0;
                transform: translateY(25px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* TABLET */

        @media (max-width: 1000px) {
            .promo-list {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 22px;
            }

            .promo-card {
                height: 230px;
            }

            .bottom-nav {
                padding: 0 2%;
            }
        }

        /* MOBILE */

        @media (max-width: 600px) {
            body {
                padding-bottom: 80px;
            }

            .admin-header {
                height: 75px;
                padding: 0 20px;
            }

            .header-logo {
                width: 48px;
                height: 48px;
            }

            .admin-header h1 {
                font-size: 20px;
            }

            .header-profile {
                width: 40px;
                height: 40px;
            }

            .promo-container {
                padding: 0 18px;
                margin: 25px auto;
            }

            .promo-heading {
                gap: 10px;
            }

            .heading-left {
                gap: 12px;
            }

            .promo-heading h2 {
                font-size: 20px;
            }

            .add-promo-btn {
                padding: 11px 12px;
                font-size: 11px;
            }

            .promo-list {
                grid-template-columns: 1fr;
                gap: 25px;
            }

            .promo-card {
                height: 220px;
            }

            .promo-info h3 {
                font-size: 21px;
            }

            .bottom-nav {
                height: 65px;
                padding: 0 5px;
            }

            .bottom-nav a {
                font-size: 19px;
            }

            .bottom-nav a.active::after {
                bottom: 5px;
                width: 25px;
            }

            .toast {
                left: 15px;
                right: 15px;
                text-align: center;
            }
        }

/* FIX BOTTOM NAV PROMO - CENTER */

.bottom-nav {
    position: fixed;
    bottom: 0;
    left: 0;
    width: 100%;
    height: 85px;

    display: flex;
    align-items: center;
    justify-content: center !important;

    gap: clamp(35px, 6vw, 110px);
    padding: 0 20px !important;

    background: #214b69;
    z-index: 1000;
}

.bottom-nav a {
    flex: 0 0 55px;
    width: 55px;
    height: 55px;

    display: flex;
    align-items: center;
    justify-content: center;

    color: white;
    font-size: 29px;
    text-decoration: none;
}

/* ACTIVE UNDERLINE */
.bottom-nav a.active::after {
    bottom: -3px;
}

/* RESPONSIVE */
@media (max-width: 600px) {
    .bottom-nav {
        height: 65px;
        gap: 0;
        justify-content: space-evenly !important;
    }

    .bottom-nav a {
        flex: 0 1 55px;
        font-size: 24px;
    }
}
.header-profile,
.profile-link {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    text-decoration: none;
    transition: .3s ease;
}

.header-profile:hover,
.profile-link:hover {
    transform: scale(1.08);
}
    </style>
</head>

<body>

    <!-- HEADER -->
    <header class="admin-header">

        <img src="{{ asset('assets/images/logo-tripora.png') }}"
             alt="Tripora Logo"
             class="header-logo">

        <h1>Promo</h1>

<a href="{{ route('admin.account') }}" class="header-profile">
    <img src="{{ asset('assets/images/profile-admin.png') }}" alt="Profile">
</a>

    </header>


    <!-- MAIN CONTENT -->
    <main class="promo-container">

        <div class="promo-heading">

            <div class="heading-left">
                <a href="{{ route('admin.dashboard') }}" class="back-btn">
                    <i class="fa-solid fa-arrow-left"></i>
                </a>

                <h2>Promotions</h2>
            </div>

            <button class="add-promo-btn" id="addPromoBtn">
                <i class="fa-solid fa-plus"></i>
                Add Promotion
            </button>

        </div>


        <!-- SEARCH -->
        <div class="search-box">
            <i class="fa-solid fa-magnifying-glass"></i>

            <input type="text"
                   id="searchPromo"
                   placeholder="Search Promotion...">
        </div>


        <!-- PROMO LIST -->
        <section class="promo-list" id="promoList">

            <!-- PROMO 1 -->
            <article class="promo-item">

                <div class="promo-card">
                    <img src="{{ asset('assets/images/summer.jpe') }}"
                         alt="Summer Travel Sale">

                    <div class="promo-info">
                        <span class="discount-badge">30% OFF</span>
                        <h3>Summer Travel Sale</h3>
                        <p>Jun 1 - Jun 30, 2026</p>
                    </div>
                </div>

                <label class="promo-toggle">
                    <span class="promo-status">Active</span>
                    <input type="checkbox" checked>
                    <span class="toggle-slider"></span>
                </label>

            </article>


            <!-- PROMO 2 -->
            <article class="promo-item">

                <div class="promo-card">
                    <img src="{{ asset('assets/images/holiday.jpe') }}"
                         alt="Holiday Sale">

                    <div class="promo-info">
                        <span class="discount-badge">50% OFF</span>
                        <h3>Holiday Sale</h3>
                        <p>May 1 - May 30, 2026</p>
                    </div>
                </div>

                <label class="promo-toggle">
                    <span class="promo-status">Active</span>
                    <input type="checkbox" checked>
                    <span class="toggle-slider"></span>
                </label>

            </article>


            <!-- PROMO 3 -->
            <article class="promo-item">

                <div class="promo-card">
                    <img src="{{ asset('assets/images/new-year.jpe') }}"
                         alt="New Year Travel Promo">

                    <div class="promo-info">
                        <span class="discount-badge">35% OFF</span>
                        <h3>New Year Travel Promo</h3>
                        <p>Dec 25 - Jan 10, 2027</p>
                    </div>
                </div>

                <label class="promo-toggle">
                    <span class="promo-status">Active</span>
                    <input type="checkbox" checked>
                    <span class="toggle-slider"></span>
                </label>

            </article>

            <div class="empty-message" id="emptyMessage">
                No promotions found.
            </div>

        </section>

    </main>


    <!-- BOTTOM NAVIGATION: 7 MENUS -->
    <nav class="bottom-nav">

        <a href="{{ route('admin.dashboard') }}" title="Dashboard">
            <i class="fa-solid fa-house"></i>
        </a>

        <a href="{{ route('admin.destinations') }}" title="Destinations">
            <i class="fa-solid fa-map"></i>
        </a>

        <a href="{{ route('admin.gallery') }}" title="Gallery">
            <i class="fa-solid fa-book-open"></i>
        </a>

    <a
        href="{{ route('admin.users') }}"
        title="Users"
    >
        <i class="fa-solid fa-user-group"></i>
    </a>

        <a href="{{ route('admin.promotions') }}"
           class="active"
           title="Promotions">
            <i class="fa-solid fa-tags"></i>
        </a>

        <a href="{{ route('admin.settings') }}" title="Settings">
            <i class="fa-solid fa-gear"></i>
        </a>

    </nav>


    <!-- TOAST -->
    <div class="toast" id="toast"></div>


    <!-- JAVASCRIPT -->
    <script>

        // SEARCH PROMOTION
        const searchInput = document.getElementById('searchPromo');
        const promoItems = document.querySelectorAll('.promo-item');
        const emptyMessage = document.getElementById('emptyMessage');

        searchInput.addEventListener('input', function () {

            const keyword = this.value.toLowerCase();
            let visibleCount = 0;

            promoItems.forEach(function (item) {

                const promoName = item.innerText.toLowerCase();
                const isVisible = promoName.includes(keyword);

                item.style.display = isVisible ? '' : 'none';

                if (isVisible) visibleCount++;

            });

            emptyMessage.style.display =
                visibleCount === 0 ? 'block' : 'none';

        });


        // PROMO ON/OFF
        document.querySelectorAll('.promo-toggle input')
            .forEach(function (toggle) {

                toggle.addEventListener('change', function () {

                    const promoItem = this.closest('.promo-item');
                    const status = promoItem.querySelector('.promo-status');

                    if (this.checked) {

                        promoItem.classList.remove('inactive');
                        status.textContent = 'Active';

                        showToast('Promotion activated!');

                    } else {

                        promoItem.classList.add('inactive');
                        status.textContent = 'Inactive';

                        showToast('Promotion deactivated!');

                    }

                });

            });


        // ADD PROMOTION
        document.getElementById('addPromoBtn')
            .addEventListener('click', function () {

                showToast('Add Promotion form will be connected here.');

            });


        // TOAST NOTIFICATION
        function showToast(message) {

            const toast = document.getElementById('toast');

            toast.textContent = message;
            toast.classList.add('show');

            setTimeout(function () {
                toast.classList.remove('show');
            }, 2500);

        }

    </script>

</body>
</html>