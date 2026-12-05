
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Settings | Tripora Admin</title>

    <!-- GOOGLE FONT -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap"
        rel="stylesheet">

    <!-- FONT AWESOME -->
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
            --blue-light: #eaf3f9;
            --background: #ffffff;
            --text: #214b69;
            --secondary: #648096;
            --border: #c9c9c9;
            --field: #ffffff;
            --shadow: rgba(0, 0, 0, 0.08);
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #edf3f7;
            color: var(--text);
            min-height: 100vh;
            transition: background 0.4s ease;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        button,
        input,
        textarea,
        select {
            font-family: inherit;
        }

        button {
            cursor: pointer;
        }

        /* DARK THEME */

        body.dark-theme {
            --background: #172c3b;
            --text: #edf6fc;
            --secondary: #b4c9d8;
            --border: #526c7e;
            --field: #213c50;
            --blue-light: #29485f;
            --shadow: rgba(0, 0, 0, 0.2);

            background: #102333;
        }

        /* HEADER */

        .top-header {
            height: 92px;
            width: 100%;
            background: var(--navy);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 35px;
            position: relative;
            z-index: 10;
        }

        .header-logo {
            width: 55px;
            height: 55px;
            object-fit: contain;
        }

        .header-title {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            font-family: 'Playfair Display', serif;
            font-size: 24px;
            color: white;
            white-space: nowrap;
        }

        .profile-link {
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: transform 0.25s ease;
        }

        .profile-link:hover {
            transform: scale(1.08);
        }

        .profile {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid rgba(255,255,255,0.5);
        }

        /* MAIN CONTAINER */

        .main-container {
            min-height: calc(100vh - 92px);
            background: var(--background);
            border-radius: 40px 40px 0 0;
            margin-top: -1px;
            padding: 30px 7% 120px;
            transition: background 0.4s ease, color 0.4s ease;
            animation: pageEnter 0.7s ease both;
        }

        .content {
            max-width: 1000px;
            margin: 0 auto;
        }

        /* PAGE TITLE */

        .page-heading {
            display: flex;
            align-items: center;
            gap: 24px;
            margin-bottom: 28px;
        }

        .back-button {
            border: none;
            background: transparent;
            color: var(--text);
            font-size: 25px;
            cursor: pointer;
            transition: transform 0.25s ease;
        }

        .back-button:hover {
            transform: translateX(-5px);
        }

        .page-heading h1 {
            font-family: 'Playfair Display', serif;
            font-size: 23px;
            font-weight: 700;
        }

        /* SECTION */

        .section-title {
            font-size: 20px;
            font-weight: 800;
            margin: 0 0 30px 10px;
        }

        .settings-section {
            margin-bottom: 38px;
            max-width: 850px;
        }

        .form-group {
            margin-bottom: 23px;
        }

        .form-group label {
            display: block;
            font-size: 16px;
            font-weight: 800;
            margin: 0 0 8px 10px;
        }

        .form-control {
            width: 100%;
            min-height: 48px;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 12px;
            background: var(--field);
            color: var(--text);
            font-family: inherit;
            font-size: 16px;
            font-weight: 600;
            outline: none;
            transition: border 0.3s ease,
                background 0.4s ease,
                color 0.4s ease,
                box-shadow 0.3s ease;
        }

        .form-control:focus {
            border-color: #4d8eb6;
            box-shadow: 0 0 0 3px rgba(77,142,182,0.13);
        }

        textarea.form-control {
            height: 105px;
            resize: vertical;
        }

        select.form-control {
            cursor: pointer;
        }

        /* SAVE BUTTON */

        .save-button {
            width: 100%;
            height: 49px;
            border: none;
            border-radius: 11px;
            background: var(--navy);
            color: white;
            font-family: inherit;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: transform 0.25s ease,
                background 0.3s ease,
                box-shadow 0.3s ease;
        }

        .save-button:hover {
            background: var(--navy-dark);
            transform: translateY(-2px);
            box-shadow: 0 7px 18px rgba(33,75,105,0.2);
        }

        .save-button:active {
            transform: scale(0.98);
        }

        /* APPEARANCE */

        .appearance-section {
            margin-top: 34px;
            max-width: 850px;
        }

        .appearance-title {
            font-size: 17px;
            font-weight: 800;
            margin: 0 0 16px 10px;
        }

        .theme-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 10px;
        }

        .theme-label {
            font-size: 15px;
            font-weight: 700;
        }

        .theme-options {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .theme-option {
            border: 1px solid var(--border);
            border-radius: 30px;
            background: var(--field);
            color: var(--text);
            padding: 8px 12px;
            font-family: inherit;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 6px;
            box-shadow: 0 3px 7px var(--shadow);
            transition: all 0.3s ease;
        }

        .theme-option i {
            font-size: 10px;
        }

        .theme-option.active {
            background: var(--navy);
            color: white;
            border-color: var(--navy);
            transform: translateY(-2px);
        }

        .theme-option:hover {
            transform: translateY(-2px);
        }

        /* BOTTOM NAVIGATION */

        .bottom-nav {
            position: fixed;
            left: 0;
            bottom: 0;
            width: 100%;
            height: 75px;
            background: var(--navy);
            display: flex;
            align-items: center;
            justify-content: space-evenly;
            padding: 0 30px;
            z-index: 1000;
            box-shadow: 0 -3px 12px rgba(0,0,0,0.08);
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
            font-size: 26px;
            border: none;
            transition: transform 0.2s ease, opacity 0.2s ease;
        }

        .bottom-nav a:hover {
            transform: translateY(-3px);
            opacity: 0.85;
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

        /* TOAST */

        .toast {
            position: fixed;
            top: 110px;
            right: 25px;
            background: var(--navy);
            color: white;
            padding: 14px 22px;
            border-radius: 12px;
            font-size: 14px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
            z-index: 2000;
            opacity: 0;
            transform: translateY(-15px);
            pointer-events: none;
            transition: all 0.35s ease;
        }

        .toast.show {
            opacity: 1;
            transform: translateY(0);
        }

        /* ANIMATION */

        @keyframes pageEnter {
            from {
                opacity: 0;
                transform: translateY(18px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* RESPONSIVE */

        @media (max-width: 600px) {

            .top-header {
                height: 92px;
                padding: 0 24px;
            }

            .header-logo {
                width: 48px;
                height: 48px;
            }

            .header-title {
                font-size: 20px;
            }

            .profile {
                width: 45px;
                height: 45px;
            }

            .main-container {
                min-height: calc(100vh - 92px);
                padding: 28px 6% 110px;
                border-radius: 40px 40px 0 0;
            }

            .page-heading {
                gap: 22px;
                margin-bottom: 24px;
            }

            .page-heading h1 {
                font-size: 22px;
            }

            .section-title {
                font-size: 19px;
                margin-bottom: 30px;
            }

            .form-group {
                margin-bottom: 22px;
            }

            .form-group label {
                font-size: 15px;
            }

            .form-control {
                font-size: 15px;
            }

            .save-button {
                margin-top: 8px;
            }

            .appearance-section {
                margin-top: 34px;
            }

            .bottom-nav {
                height: 63px;
                padding: 0 8px;
            }

            .bottom-nav a {
                font-size: 21px;
                height: 50px;
                width: 45px;
            }

            .bottom-nav a.active::after {
                width: 27px;
            }

            .toast {
                left: 20px;
                right: 20px;
                text-align: center;
            }
        }

        @media (max-width: 360px) {

            .top-header {
                padding: 0 16px;
            }

            .header-title {
                font-size: 17px;
            }

            .bottom-nav a {
                font-size: 18px;
                width: 38px;
            }

            .theme-row {
                padding: 0 4px;
            }

            .theme-option {
                padding: 7px 9px;
            }
        }

        @media (min-width: 900px) {
            .main-container {
                padding-top: 35px;
            }
        }
    </style>
</head>

<body>

    <!-- HEADER -->
    <header class="top-header">

        <a href="{{ route('admin.dashboard') }}">
            <img
                src="{{ asset('assets/images/logo-tripora.png') }}"
                alt="Tripora Logo"
                class="header-logo"
            >
        </a>

        <h2 class="header-title">Dashboard Admin</h2>

        <a href="{{ route('admin.account') }}"
            class="profile-link"
            title="My Account">

            <img
                src="{{ asset('assets/images/profile.png') }}"
                alt="Admin Profile"
                class="profile"
            >

        </a>

    </header>


    <!-- MAIN CONTENT -->
    <main class="main-container">

        <div class="content">

            <!-- PAGE HEADING -->
            <div class="page-heading">

                <button
                    type="button"
                    class="back-button"
                    onclick="window.location.href='{{ route('admin.dashboard') }}'"
                    aria-label="Back to dashboard">

                    <i class="fa-solid fa-arrow-left"></i>

                </button>

                <h1>Settings</h1>

            </div>


            <!-- GENERAL SETTINGS -->
            <section class="settings-section">

                <h2 class="section-title">General Settings</h2>

                <form id="settingsForm">

                    <!-- WEBSITE NAME -->
                    <div class="form-group">

                        <label for="websiteName">
                            Website Name
                        </label>

                        <input
                            type="text"
                            id="websiteName"
                            class="form-control"
                            placeholder="Website Name"
                            value="Tripora"
                            required
                        >

                    </div>


                    <!-- WEBSITE DESCRIPTION -->
                    <div class="form-group">

                        <label for="websiteDescription">
                            Website Description
                        </label>

                        <textarea
                            id="websiteDescription"
                            class="form-control"
                            placeholder="Enter website description"
                        >Explore the world with Tripora.</textarea>

                    </div>


                    <!-- LANGUAGE -->
                    <div class="form-group">

                        <label for="language">
                            Default Language
                        </label>

                        <select id="language" class="form-control">

                            <option value="English">English</option>
                            <option value="Indonesia">Indonesia</option>

                        </select>

                    </div>


                    <!-- SAVE BUTTON -->
                    <button type="submit" class="save-button">

                        <i class="fa-solid fa-floppy-disk"></i>
                        &nbsp; Save Settings

                    </button>

                </form>

            </section>


            <!-- APPEARANCE -->
            <section class="appearance-section">

                <h2 class="appearance-title">Appearance</h2>

                <div class="theme-row">

                    <span class="theme-label">Theme</span>

                    <div class="theme-options">

                        <button
                            type="button"
                            class="theme-option active"
                            id="lightButton"
                            onclick="changeTheme('light')">

                            <i class="fa-solid fa-circle"></i>
                            Light

                        </button>

                        <button
                            type="button"
                            class="theme-option"
                            id="darkButton"
                            onclick="changeTheme('dark')">

                            <i class="fa-regular fa-circle"></i>
                            Dark

                        </button>

                    </div>

                </div>

            </section>

        </div>

    </main>


    <!-- BOTTOM NAVIGATION -->
    <nav class="bottom-nav">

        <!-- DASHBOARD -->
        <a href="{{ route('admin.dashboard') }}"
            title="Dashboard"
            aria-label="Dashboard">

            <i class="fa-solid fa-house"></i>

        </a>


        <!-- DESTINATIONS -->
        <a href="{{ route('admin.destinations') }}"
            title="Destinations"
            aria-label="Destinations">

            <i class="fa-solid fa-map"></i>

        </a>


        <!-- GALLERY -->
        <a href="{{ route('admin.gallery') }}"
            title="Gallery"
            aria-label="Gallery">

            <i class="fa-solid fa-book-open"></i>

        </a>


        <!-- USERS -->
        <a href="{{ route('admin.users') }}"
            title="Users"
            aria-label="Users">

            <i class="fa-solid fa-users"></i>

        </a>


        <!-- PROMOTIONS -->
        <a href="{{ route('admin.promotions') }}"
            title="Promotions"
            aria-label="Promotions">

            <i class="fa-solid fa-tags"></i>

        </a>


        <!-- SETTINGS -->
<a href="{{ route('user.settings') }}" class="account-menu-item">
    <i class="fa-solid fa-gear"></i>
    <span>Settings</span>
</a>

    </nav>


    <!-- TOAST -->
    <div class="toast" id="toast" role="status">
        Settings saved successfully!
    </div>


    <!-- JAVASCRIPT -->
    <script>

        // LOAD SETTINGS
        document.addEventListener('DOMContentLoaded', function () {

            const savedName = localStorage.getItem('triporaWebsiteName');
            const savedDescription = localStorage.getItem('triporaWebsiteDescription');
            const savedLanguage = localStorage.getItem('triporaLanguage');
            const savedTheme = localStorage.getItem('triporaTheme') || 'light';

            if (savedName !== null) {
                document.getElementById('websiteName').value = savedName;
            }

            if (savedDescription !== null) {
                document.getElementById('websiteDescription').value = savedDescription;
            }

            if (savedLanguage !== null) {
                document.getElementById('language').value = savedLanguage;
            }

            changeTheme(savedTheme, false);

        });


        // CHANGE THEME
        function changeTheme(theme, save = true) {

            const lightButton = document.getElementById('lightButton');
            const darkButton = document.getElementById('darkButton');

            if (!lightButton || !darkButton) {
                return;
            }

            if (theme === 'dark') {

                document.body.classList.add('dark-theme');

                darkButton.classList.add('active');
                lightButton.classList.remove('active');

                darkButton.innerHTML =
                    '<i class="fa-solid fa-circle"></i> Dark';

                lightButton.innerHTML =
                    '<i class="fa-regular fa-circle"></i> Light';

            } else {

                document.body.classList.remove('dark-theme');

                lightButton.classList.add('active');
                darkButton.classList.remove('active');

                lightButton.innerHTML =
                    '<i class="fa-solid fa-circle"></i> Light';

                darkButton.innerHTML =
                    '<i class="fa-regular fa-circle"></i> Dark';

            }

            if (save) {
                localStorage.setItem('triporaTheme', theme);
            }

        }


        // SAVE SETTINGS
        document.getElementById('settingsForm')
            .addEventListener('submit', function (event) {

                event.preventDefault();

                const websiteName =
                    document.getElementById('websiteName').value.trim();

                const description =
                    document.getElementById('websiteDescription').value.trim();

                const language =
                    document.getElementById('language').value;

                if (websiteName === '') {

                    showToast('Website name cannot be empty!');

                    return;
                }

                localStorage.setItem('triporaWebsiteName', websiteName);
                localStorage.setItem('triporaWebsiteDescription', description);
                localStorage.setItem('triporaLanguage', language);

                showToast('Settings saved successfully!');

            });


        // SHOW NOTIFICATION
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
