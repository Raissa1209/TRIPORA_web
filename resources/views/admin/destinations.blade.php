
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Destinations | Tripora Admin</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        :root {
            --navy: #214b69;
            --navy-dark: #17384f;
            --text: #17344f;
            --muted: #9aabba;
            --green: #b9f8c6;
            --green-text: #13853b;
            --border: #dfe7ed;
            --background: #f8fbff;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: "DM Sans", sans-serif;
            background: var(--background);
            color: var(--text);
            min-height: 100vh;
            overflow-x: hidden;
        }

        .app {
            width: 100%;
            min-height: 100vh;
            background: white;
            padding-bottom: 110px;
        }

        /* TOPBAR */

        .topbar {
            width: 100%;
            min-height: 100px;
            background: var(--navy);
            color: white;
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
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

        .logo:hover { transform: translateY(-2px); }

        .logo img {
            width: 70px;
            height: 70px;
            object-fit: contain;
            display: block;
        }

        .logo span {
            font-size: 19px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .topbar h1 {
            text-align: center;
            font-family: "Playfair Display", serif;
            font-size: 36px;
            font-weight: 600;
            color: white;
            white-space: nowrap;
        }

        .profile-wrapper {
            display: flex;
            justify-content: flex-end;
        }

        .header-profile {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            border: 2px solid white;
            border-radius: 50%;
            overflow: hidden;
            text-decoration: none;
            transition: transform .3s ease, box-shadow .3s ease;
        }

        .header-profile:hover {
            transform: scale(1.08);
            box-shadow: 0 0 0 5px rgba(255,255,255,.12);
        }

        .header-profile img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        /* CONTENT */

        .content {
            width: 90%;
            max-width: 1450px;
            margin: 0 auto;
            padding-top: 42px;
            animation: fadeUp .7s ease both;
        }

        .page-heading {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 27px;
        }

        .back-button {
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--navy);
            font-size: 29px;
            text-decoration: none;
            transition: transform .25s ease;
        }

        .back-button:hover { transform: translateX(-5px); }

        .page-heading h2 {
            font-family: "Playfair Display", serif;
            font-size: 35px;
            color: var(--navy);
        }

        /* SEARCH */

        .search-box {
            width: 100%;
            height: 62px;
            display: flex;
            align-items: center;
            padding: 0 22px;
            margin-bottom: 22px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 14px;
            box-shadow: 0 5px 15px rgba(41,74,100,.10);
            animation: fadeUp .6s ease .15s both;
        }

        .search-box i {
            color: var(--navy);
            font-size: 20px;
            margin-right: 15px;
        }

        .search-box input {
            width: 100%;
            height: 100%;
            border: none;
            outline: none;
            font-family: inherit;
            font-size: 16px;
            color: var(--text);
        }

        .search-box input::placeholder { color: #aebdca; }

        /* FILTERS */

        .filters {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 28px;
            animation: fadeUp .6s ease .25s both;
        }

        .filter-btn {
            padding: 11px 23px;
            border: 1px solid transparent;
            border-radius: 10px;
            background: white;
            color: #46515b;
            font-family: inherit;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 3px 10px rgba(40,60,75,.10);
            transition: all .25s ease;
        }

        .filter-btn:hover {
            background: #edf5fc;
            transform: translateY(-2px);
        }

        .filter-btn.active {
            background: #dceeff;
            color: var(--navy);
            border-color: #c7e3fa;
        }

        /* DESTINATION LIST */

        .destination-list {
            width: 100%;
            padding: 15px 25px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 19px;
            box-shadow: 0 5px 15px rgba(52,75,95,.08);
            animation: fadeUp .7s ease .35s both;
        }

        .destination-item {
            min-height: 175px;
            display: grid;
            grid-template-columns: 280px minmax(0, 1fr) 110px;
            align-items: center;
            gap: 30px;
            padding: 19px 0;
            border-bottom: 1px solid var(--border);
            animation: fadeUp .55s ease both;
            transition: background .25s ease;
        }

        .destination-item:last-of-type { border-bottom: none; }

        .destination-item:hover { background: #fbfdff; }

        /* DESTINATION IMAGE */

        .destination-image {
            width: 280px;
            height: 150px;
            overflow: hidden;
            border-radius: 14px;
            box-shadow: 0 5px 12px rgba(38,61,78,.15);
        }

        .destination-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform .5s ease;
        }

        .destination-item:hover .destination-image img {
            transform: scale(1.07);
        }

        /* DESTINATION INFORMATION */

        .destination-info h3 {
            margin-bottom: 8px;
            font-family: "Playfair Display", serif;
            font-size: 30px;
            color: var(--text);
        }

        .country {
            margin-bottom: 5px;
            font-size: 16px;
            font-weight: 700;
            color: var(--muted);
        }

        .views {
            font-size: 15px;
            font-weight: 600;
            color: var(--muted);
        }

        /* STATUS */

        .status {
            min-width: 95px;
            padding: 11px 15px;
            border-radius: 30px;
            text-align: center;
            background: var(--green);
            color: var(--green-text);
            font-size: 14px;
            font-weight: 700;
        }

        /* DESTINATION ACTION BUTTONS */

        .destination-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 18px;
        }

        .destination-actions form { margin: 0; }

        .btn-edit,
        .btn-delete {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 9px 18px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: 0.2s ease;
            font-family: inherit;
        }

        .btn-edit {
            background: #dbeafe;
            color: #2563eb;
        }

        .btn-edit:hover {
            background: #2563eb;
            color: white;
        }

        .btn-delete {
            background: #fee2e2;
            color: #dc2626;
        }

        .btn-delete:hover {
            background: #dc2626;
            color: white;
        }

        /* EMPTY SEARCH */

        .empty-result {
            display: none;
            padding: 45px 15px;
            text-align: center;
            color: var(--muted);
        }

        .empty-result i {
            display: block;
            font-size: 35px;
            margin-bottom: 12px;
        }

        /* ADD DESTINATION */

        .add-destination-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            width: 90%;
            max-width: 500px;
            min-height: 58px;
            margin: 25px auto 10px;
            background: var(--navy);
            color: white;
            border: none;
            border-radius: 12px;
            font-family: inherit;
            font-size: 16px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: all .3s ease;
        }

        .add-destination-btn:hover {
            background: var(--navy-dark);
            transform: translateY(-3px);
            box-shadow: 0 7px 18px rgba(33,75,105,.2);
        }

        /* DELETE CONFIRMATION MODAL */

        .confirm-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,.45);
            z-index: 30000;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .confirm-overlay.show { display: flex; }

        .confirm-box {
            width: 90%;
            max-width: 420px;
            background: white;
            padding: 30px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,.2);
            animation: fadeUp .25s ease both;
        }

        .confirm-box h3 {
            margin-bottom: 12px;
            color: #214b69;
            font-family: "Playfair Display", serif;
            font-size: 23px;
        }

        .confirm-box p {
            color: #71808b;
            font-size: 14px;
            line-height: 1.6;
        }

        .confirm-actions {
            display: flex;
            justify-content: center;
            gap: 12px;
            margin-top: 25px;
        }

        .confirm-actions button {
            border: none;
            padding: 11px 22px;
            border-radius: 8px;
            cursor: pointer;
            font-family: inherit;
            font-weight: 600;
            font-size: 14px;
            transition: .2s ease;
        }

        #cancelDelete {
            background: #e8eef2;
            color: #214b69;
        }

        #cancelDelete:hover { background: #d5e0e8; }

        #confirmDelete {
            background: #d93636;
            color: white;
        }

        #confirmDelete:hover { background: #b91c1c; }

        /* BOTTOM NAVIGATION */

        .bottom-nav {
            position: fixed;
            left: 0;
            right: 0;
            bottom: 0;
            width: 100%;
            height: 76px;
            background: var(--navy);
            display: grid;
            grid-template-columns: repeat(6, minmax(0, 1fr));
            align-items: center;
            padding: 0 max(20px, calc((100% - 850px) / 2));
            margin: 0;
            z-index: 9999;
            box-shadow: 0 -3px 12px rgba(0,0,0,.08);
            animation: navUp .65s ease .2s both;
        }

        .bottom-nav a {
            position: relative;
            width: 100%;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 25px;
            line-height: 1;
            text-decoration: none;
            transition: transform .25s ease, opacity .25s ease;
        }

        .bottom-nav a i { display: block; line-height: 1; }

        .bottom-nav a:hover {
            transform: translateY(-4px);
            opacity: .8;
        }

        .bottom-nav a.active::after {
            content: "";
            position: absolute;
            left: 50%;
            bottom: 0;
            width: 32px;
            height: 3px;
            background: white;
            border-radius: 5px;
            transform: translateX(-50%);
        }

        /* ANIMATIONS */

        @keyframes fadeDown {
            from { opacity: 0; transform: translateY(-22px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(24px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes navUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* TABLET */

        @media (max-width: 1000px) {
            .topbar { padding: 10px 30px; }
            .content { width: 93%; }

            .destination-item {
                grid-template-columns: 230px minmax(0, 1fr) 100px;
                gap: 20px;
            }

            .destination-image {
                width: 230px;
                height: 135px;
            }

            .bottom-nav { padding: 0 50px; }
        }

        /* SMALL SCREEN */

        @media (max-width: 750px) {
            .topbar {
                min-height: 85px;
                grid-template-columns: 1fr auto;
                padding: 8px 20px;
            }

            .topbar h1 { display: none; }

            .logo img {
                width: 58px;
                height: 58px;
            }

            .header-profile {
                width: 38px;
                height: 38px;
            }

            .content {
                width: 94%;
                padding-top: 30px;
            }

            .destination-item {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .destination-image {
                width: 100%;
                height: 210px;
            }

            .status { width: fit-content; }

            .bottom-nav {
                height: 68px;
                grid-template-columns: repeat(6, minmax(0, 1fr));
                padding: 0 8px;
            }

            .bottom-nav a { font-size: 21px; }

            .bottom-nav a.active::after { width: 25px; }
        }

        @media (max-width: 500px) {
            .page-heading h2 { font-size: 28px; }

            .filters {
                flex-wrap: nowrap;
                overflow-x: auto;
                padding-bottom: 8px;
            }

            .filter-btn { white-space: nowrap; }

            .destination-list { padding: 12px; }

            .destination-info h3 { font-size: 26px; }

            .bottom-nav {
                padding: 0 3px;
                grid-template-columns: repeat(6, minmax(0, 1fr));
            }

            .bottom-nav a { font-size: 19px; }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation-duration: .01ms !important;
                animation-delay: 0ms !important;
                transition-duration: .01ms !important;
            }
        }
    </style>
</head>

<body>

<main class="app">

    <!-- TOPBAR -->

    <header class="topbar">

        <a class="logo" href="{{ route('admin.dashboard') }}">
            <img
                src="{{ asset('assets/images/logo-tripora.png') }}"
                alt="Tripora Logo"
            >
            <span>TRIPORA</span>
        </a>

        <h1>Destinations</h1>

        <div class="profile-wrapper">
            <a href="{{ route('admin.account') }}" class="header-profile">
                <img
                    src="{{ asset('assets/images/profile-admin.png') }}"
                    alt="Admin Profile"
                >
            </a>
        </div>

    </header>


    <!-- MAIN CONTENT -->

    <section class="content">

        <div class="page-heading">
            <a href="{{ route('admin.dashboard') }}"
               class="back-button"
               aria-label="Back to dashboard">
                <i class="fa-solid fa-arrow-left"></i>
            </a>

            <h2>Destinations</h2>
        </div>


        <!-- SEARCH -->

        <div class="search-box">
            <i class="fa-solid fa-magnifying-glass"></i>

            <input
                type="text"
                id="destinationSearch"
                placeholder="Search destination..."
                autocomplete="off"
            >
        </div>


        <!-- FILTER -->

        <div class="filters">

            <button class="filter-btn active" data-region="all" type="button">
                All
            </button>

            <button class="filter-btn" data-region="asia" type="button">
                Asia
            </button>

            <button class="filter-btn" data-region="europe" type="button">
                Europe
            </button>

            <button class="filter-btn" data-region="america" type="button">
                America
            </button>

            <button class="filter-btn" data-region="africa" type="button">
                Africa
            </button>

            <button class="filter-btn" data-region="oceania" type="button">
                Oceania
            </button>

        </div>


        <!-- DESTINATION LIST -->

        <div class="destination-list" id="destinationList">

            <!-- MOUNT FUJI -->

            <article class="destination-item"
                data-name="mount fuji japan"
                data-region="asia">

                <div class="destination-image">
                    <img
                        src="{{ asset('assets/images/home/kyoto.jpe') }}"
                        alt="Mount Fuji"
                    >
                </div>

                <div class="destination-info">
                    <h3>Mount Fuji</h3>
                    <div class="country">Japan</div>
                    <div class="views">24.5k views</div>
                </div>

                <div class="status">Active</div>
            </article>


            <!-- PARIS -->

            <article class="destination-item"
                data-name="paris france"
                data-region="europe">

                <div class="destination-image">
                    <img
                        src="{{ asset('assets/images/home/paris.jpg') }}"
                        alt="Paris"
                    >
                </div>

                <div class="destination-info">
                    <h3>Paris</h3>
                    <div class="country">France</div>
                    <div class="views">18.7k views</div>
                </div>

                <div class="status">Active</div>
            </article>


            <!-- BALI -->

            <article class="destination-item"
                data-name="bali indonesia"
                data-region="asia">

                <div class="destination-image">
                    <img
                        src="{{ asset('assets/images/home/bali.jpg') }}"
                        alt="Bali"
                    >
                </div>

                <div class="destination-info">
                    <h3>Bali</h3>
                    <div class="country">Indonesia</div>
                    <div class="views">16.3k views</div>
                </div>

                <div class="status">Active</div>
            </article>


            <!-- SANTORINI -->

            <article class="destination-item"
                data-name="santorini greece"
                data-region="europe">

                <div class="destination-image">
                    <img
                        src="{{ asset('assets/images/home/santorini-land.jpe') }}"
                        alt="Santorini"
                    >
                </div>

                <div class="destination-info">
                    <h3>Santorini</h3>
                    <div class="country">Greece</div>
                    <div class="views">14.2k views</div>
                </div>

                <div class="status">Active</div>
            </article>


            <!-- RIO DE JANEIRO -->

            <article class="destination-item"
                data-name="rio de janeiro brazil"
                data-region="america">

                <div class="destination-image">
                    <img
                        src="{{ asset('assets/images/home/rio.jpg') }}"
                        alt="Rio de Janeiro"
                    >
                </div>

                <div class="destination-info">
                    <h3>Rio de Janeiro</h3>
                    <div class="country">Brazil</div>
                    <div class="views">12.6k views</div>
                </div>

                <div class="status">Active</div>
            </article>


            <!-- DESTINATIONS FROM DATABASE -->

            @foreach($destinations as $destination)

                <article class="destination-item"
                    data-name="{{ strtolower($destination->destination_name . ' ' . $destination->country) }}"
                    data-region="">

                    <div class="destination-image">
                        <img
                            src="{{ asset('storage/' . $destination->cover_image) }}"
                            alt="{{ $destination->destination_name }}"
                        >
                    </div>

                    <div class="destination-info">
                        <h3>{{ $destination->destination_name }}</h3>
                        <div class="country">{{ $destination->country }}</div>
                        <div class="views">0 views</div>
                    </div>

                    <div class="status">
                        {{ ucfirst($destination->status) }}
                    </div>

                    <div class="destination-actions">

                        <a href="{{ route('admin.destinations.edit', $destination->id) }}"
                           class="btn-edit">
                            <i class="fa-solid fa-pen"></i>
                            Edit
                        </a>

                        <form
                            action="{{ route('admin.destinations.delete', $destination->id) }}"
                            method="POST"
                            class="delete-form"
                            data-name="{{ $destination->destination_name }}"
                        >
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn-delete">
                                <i class="fa-solid fa-trash"></i>
                                Delete
                            </button>
                        </form>

                    </div>

                </article>

            @endforeach


            <!-- EMPTY RESULT -->

            <div class="empty-result" id="emptyResult">
                <i class="fa-solid fa-map-location-dot"></i>
                <p>No destinations found.</p>
            </div>


            <!-- ADD DESTINATION -->

            <a href="{{ route('admin.destinations.create') }}"
               class="add-destination-btn">

                <i class="fa-solid fa-plus"></i>
                Add Destination

            </a>

        </div>

    </section>

</main>


<!-- DELETE CONFIRMATION MODAL -->

<div class="confirm-overlay" id="deleteModal">

    <div class="confirm-box">

        <h3>Delete Destination?</h3>

        <p id="deleteMessage">
            Are you sure you want to delete this destination?
        </p>

        <div class="confirm-actions">

            <button type="button" id="cancelDelete">
                Cancel
            </button>

            <button type="button" id="confirmDelete">
                Delete
            </button>

        </div>

    </div>

</div>


<!-- BOTTOM NAVIGATION: EXACTLY 6 MENUS -->

<nav class="bottom-nav">

    <a href="{{ route('admin.dashboard') }}"
       title="Dashboard"
       aria-label="Dashboard">
        <i class="fa-solid fa-house"></i>
    </a>

    <a href="{{ route('admin.destinations') }}"
       class="active"
       title="Destinations"
       aria-label="Destinations">
        <i class="fa-solid fa-map"></i>
    </a>

    <a href="{{ route('admin.gallery') }}"
       title="Gallery"
       aria-label="Gallery">
        <i class="fa-solid fa-book-open"></i>
    </a>

    <a href="{{ route('admin.users') }}"
       title="Users"
       aria-label="Users">
        <i class="fa-solid fa-user-group"></i>
    </a>

    <a href="{{ route('admin.promotions') }}"
       title="Promotions"
       aria-label="Promotions">
        <i class="fa-solid fa-tag"></i>
    </a>

    <a href="{{ route('admin.settings') }}"
       title="Settings"
       aria-label="Settings">
        <i class="fa-solid fa-gear"></i>
    </a>

</nav>


<!-- JAVASCRIPT -->

<script>

    // SEARCH DESTINATION

    const searchInput = document.getElementById("destinationSearch");
    const destinationItems = document.querySelectorAll(".destination-item");
    const filterButtons = document.querySelectorAll(".filter-btn");
    const emptyResult = document.getElementById("emptyResult");

    let selectedRegion = "all";

    function filterDestinations() {

        const keyword = searchInput.value.toLowerCase().trim();

        let visibleCount = 0;

        destinationItems.forEach(function(item) {

            const name = item.dataset.name.toLowerCase();
            const region = item.dataset.region;

            const matchesSearch = name.includes(keyword);

            const matchesRegion =
                selectedRegion === "all" ||
                region === selectedRegion;

            if (matchesSearch && matchesRegion) {
                item.style.display = "grid";
                visibleCount++;
            } else {
                item.style.display = "none";
            }

        });

        emptyResult.style.display =
            visibleCount === 0 ? "block" : "none";

    }

    searchInput.addEventListener("input", filterDestinations);


    // FILTER REGION

    filterButtons.forEach(function(button) {

        button.addEventListener("click", function() {

            filterButtons.forEach(function(btn) {
                btn.classList.remove("active");
            });

            this.classList.add("active");

            selectedRegion = this.dataset.region;

            filterDestinations();

        });

    });


    // DELETE CONFIRMATION MODAL

    let selectedDeleteForm = null;

    const deleteModal = document.getElementById("deleteModal");
    const deleteMessage = document.getElementById("deleteMessage");
    const cancelDelete = document.getElementById("cancelDelete");
    const confirmDelete = document.getElementById("confirmDelete");

    // Ketika tombol Delete diklik
    document.querySelectorAll(".delete-form").forEach(function(form) {

        form.addEventListener("submit", function(event) {

            event.preventDefault();

            selectedDeleteForm = this;

            const destinationName = this.dataset.name;

            deleteMessage.textContent =
                'Are you sure you want to delete "' +
                destinationName +
                '"?';

            deleteModal.classList.add("show");

        });

    });


    // Tombol Cancel
    cancelDelete.addEventListener("click", function() {

        deleteModal.classList.remove("show");

        selectedDeleteForm = null;

    });


    // Tombol Delete pada modal
    confirmDelete.addEventListener("click", function() {

        if (selectedDeleteForm) {

            selectedDeleteForm.submit();

        }

    });


    // Klik bagian luar modal untuk menutup
    deleteModal.addEventListener("click", function(event) {

        if (event.target === deleteModal) {

            deleteModal.classList.remove("show");

            selectedDeleteForm = null;

        }

    });

</script>

</body>
</html>
