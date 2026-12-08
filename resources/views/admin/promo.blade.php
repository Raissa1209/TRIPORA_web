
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
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            text-decoration: none;
            transition: .3s ease;
        }

        .header-profile img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .header-profile:hover {
            transform: scale(1.08);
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
            text-decoration: none;
            display: inline-block;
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
            cursor: pointer;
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

        /* EDIT AND DELETE */

        .promo-actions {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 10px;
            margin-top: 12px;
        }

        .edit-promo,
        .delete-promo {
            border: none;
            padding: 8px 13px;
            border-radius: 7px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .edit-promo {
            background: #dceaf2;
            color: #214b69;
        }

        .delete-promo {
            background: #ffe3e0;
            color: #c0392b;
        }

        .edit-promo:hover,
        .delete-promo:hover {
            opacity: .8;
        }

        /* EMPTY SEARCH */

        .empty-message {
            display: none;
            grid-column: 1 / -1;
            text-align: center;
            padding: 45px;
            color: #8295a3;
        }

        /* BOTTOM NAVIGATION */

        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 85px;
            background: #214b69;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: clamp(35px, 6vw, 110px);
            padding: 0 20px;
            z-index: 1000;
            box-shadow: 0 -4px 15px rgba(0,0,0,.1);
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
            transition: all .25s ease;
            position: relative;
        }

        .bottom-nav a:hover {
            color: #b8d9ec;
            transform: translateY(-4px);
        }

        .bottom-nav a.active::after {
            content: "";
            position: absolute;
            bottom: -3px;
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

        /* DELETE CONFIRMATION MODAL */

        .confirm-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, .45);
            z-index: 3000;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .confirm-overlay.show {
            display: flex;
        }

        .confirm-box {
            width: 90%;
            max-width: 420px;
            background: white;
            padding: 30px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,.2);
            animation: fadeIn .25s ease;
        }

        .confirm-icon {
            width: 55px;
            height: 55px;
            border-radius: 50%;
            background: #ffe3e0;
            color: #d93636;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
            margin: 0 auto 15px;
        }

        .confirm-box h3 {
            margin-bottom: 12px;
            color: #214b69;
            font-family: 'Playfair Display', serif;
            font-size: 23px;
        }

        .confirm-box p {
            color: #71808b;
            font-size: 14px;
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
            transition: .2s;
        }

        #cancelDelete {
            background: #e8eef2;
            color: #214b69;
        }

        #confirmDelete {
            background: #d93636;
            color: white;
        }

        #cancelDelete:hover,
        #confirmDelete:hover {
            opacity: .85;
            transform: translateY(-2px);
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
                gap: 0;
                justify-content: space-evenly;
                padding: 0 5px;
            }

            .bottom-nav a {
                flex: 0 1 55px;
                font-size: 24px;
            }

            .bottom-nav a.active::after {
                bottom: -3px;
                width: 25px;
            }

            .toast {
                left: 15px;
                right: 15px;
                text-align: center;
            }

            .confirm-box {
                padding: 25px 20px;
            }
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

            <a href="{{ route('admin.promotions.create') }}" class="add-promo-btn">
                <i class="fa-solid fa-plus"></i>
                Add Promotion
            </a>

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

            @forelse($promotions as $promotion)

                <article class="promo-item {{ $promotion->is_active ? '' : 'inactive' }}">

                    <div class="promo-card">

                        @if($promotion->image)
                            <img
                                src="{{ str_starts_with($promotion->image, 'assets/')
                                    ? asset($promotion->image)
                                    : asset('storage/' . $promotion->image) }}"
                                alt="{{ $promotion->title }}"
                            >
                        @endif

                        <div class="promo-info">

                            <span class="discount-badge">
                                {{ $promotion->discount }}% OFF
                            </span>

                            <h3>{{ $promotion->title }}</h3>

                            <p>
                                {{ $promotion->start_date->format('d M Y') }}
                                -
                                {{ $promotion->end_date->format('d M Y') }}
                            </p>

                        </div>
                    </div>


                    <!-- EDIT AND DELETE -->
                    <div class="promo-actions">

                        <a
                            href="{{ route('admin.promotions.edit', $promotion->id) }}"
                            class="edit-promo"
                        >
                            <i class="fa-solid fa-pen"></i> Edit
                        </a>

                        <form
                            action="{{ route('admin.promotions.delete', $promotion->id) }}"
                            method="POST"
                            class="delete-promo-form"
                        >
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="delete-promo">
                                <i class="fa-solid fa-trash"></i> Delete
                            </button>
                        </form>

                    </div>


                    <!-- ACTIVE / INACTIVE -->
                    <form
                        action="{{ route('admin.promotions.toggle', $promotion->id) }}"
                        method="POST"
                    >
                        @csrf
                        @method('PATCH')

                        <label class="promo-toggle">

                            <span class="promo-status">
                                {{ $promotion->is_active ? 'Active' : 'Inactive' }}
                            </span>

                            <input
                                type="checkbox"
                                {{ $promotion->is_active ? 'checked' : '' }}
                                onchange="this.form.submit()"
                                aria-label="Change promotion status"
                            >

                            <span class="toggle-slider"></span>

                        </label>
                    </form>

                </article>

            @empty

                <div class="empty-message" style="display:block;">
                    No promotions found. Please add a promotion.
                </div>

            @endforelse

            <div class="empty-message" id="emptyMessage">
                No promotions found.
            </div>

        </section>

    </main>


    <!-- BOTTOM NAVIGATION: 6 MENUS -->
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

        <a href="{{ route('admin.users') }}" title="Users">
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


    <!-- SUCCESS TOAST -->
    @if(session('success'))
        <div class="toast show" id="toast">
            {{ session('success') }}
        </div>
    @else
        <div class="toast" id="toast"></div>
    @endif


    <!-- DELETE CONFIRMATION MODAL -->
    <div class="confirm-overlay" id="deleteModal">

        <div class="confirm-box">

            <div class="confirm-icon">
                <i class="fa-solid fa-trash"></i>
            </div>

            <h3>Delete Promotion?</h3>

            <p>
                Are you sure you want to delete this promotion?
                This action cannot be undone.
            </p>

            <div class="confirm-actions">

                <button type="button" id="cancelDelete">
                    Cancel
                </button>

                <button type="button" id="confirmDelete">
                    <i class="fa-solid fa-trash"></i> Delete
                </button>

            </div>

        </div>

    </div>


    <!-- JAVASCRIPT -->
    <script>

        // =====================================
        // SEARCH PROMOTION
        // =====================================

        const searchInput = document.getElementById('searchPromo');
        const promoItems = document.querySelectorAll('.promo-item');
        const emptyMessage = document.getElementById('emptyMessage');

        searchInput.addEventListener('input', function () {

            const keyword = this.value.toLowerCase().trim();
            let visibleCount = 0;

            promoItems.forEach(function (item) {

                const promoName = item.innerText.toLowerCase();
                const isVisible = promoName.includes(keyword);

                item.style.display = isVisible ? '' : 'none';

                if (isVisible) {
                    visibleCount++;
                }

            });

            emptyMessage.style.display =
                promoItems.length > 0 && visibleCount === 0
                    ? 'block'
                    : 'none';

        });


        // =====================================
        // DELETE CONFIRMATION MODAL
        // =====================================

        let selectedDeleteForm = null;

        const deleteModal = document.getElementById('deleteModal');
        const cancelDelete = document.getElementById('cancelDelete');
        const confirmDelete = document.getElementById('confirmDelete');

        // Open modal when Delete is clicked
        document.querySelectorAll('.delete-promo-form').forEach(function (form) {

            form.addEventListener('submit', function (event) {

                event.preventDefault();

                selectedDeleteForm = this;

                deleteModal.classList.add('show');

            });

        });


        // Cancel deletion
        cancelDelete.addEventListener('click', function () {

            deleteModal.classList.remove('show');

            selectedDeleteForm = null;

        });


        // Confirm deletion
        confirmDelete.addEventListener('click', function () {

            if (selectedDeleteForm) {

                selectedDeleteForm.submit();

            }

        });


        // Close modal when clicking outside the box
        deleteModal.addEventListener('click', function (event) {

            if (event.target === deleteModal) {

                deleteModal.classList.remove('show');

                selectedDeleteForm = null;

            }

        });


        // =====================================
        // SUCCESS TOAST
        // =====================================

        const toast = document.getElementById('toast');

        if (toast && toast.classList.contains('show')) {

            setTimeout(function () {

                toast.classList.remove('show');

            }, 3000);

        }

    </script>

</body>
</html>
