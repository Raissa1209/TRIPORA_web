
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Settings | Tripora Admin</title>

    <!-- GOOGLE FONT -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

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
            --background: #ffffff;
            --text: #214b69;
            --border: #c9c9c9;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #edf3f7;
            color: var(--text);
            min-height: 100vh;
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
            padding: 35px 6% 120px;

            display: flex;
            justify-content: center;

            animation: pageEnter 0.7s ease both;
        }

        .content {
            width: 100%;
            max-width: 970px;
            margin: 0 auto;
        }

        /* PAGE HEADING */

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

        /* GENERAL SETTINGS */

        .section-title {
            font-size: 20px;
            font-weight: 800;
            margin: 0 0 30px 10px;
        }

        .settings-section {
            width: 100%;
            margin: 0 auto;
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
            background: #ffffff;
            color: var(--text);
            font-family: inherit;
            font-size: 16px;
            font-weight: 600;
            outline: none;
            transition: border 0.3s ease, box-shadow 0.3s ease;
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
            height: 55px;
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
            padding: 0 80px;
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

        /* NOTIFICATION */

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
                padding: 28px 6% 120px;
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
                margin-bottom: 35px;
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

            textarea.form-control {
                height: 105px;
            }

            .bottom-nav {
                height: 63px;
                padding: 0 15px;
            }

            .bottom-nav a {
                font-size: 25px;
                height: 50px;
            }

            .toast {
                left: 20px;
                right: 20px;
                text-align: center;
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
    <header class="top-header">

        <img
            src="{{ asset('assets/images/logo-tripora.png') }}"
            alt="Tripora Logo"
            class="header-logo"
        >

        <h2 class="header-title">Dashboard Admin</h2>

<a href="{{ route('admin.account') }}" class="profile-link">
    <img
        src="{{ asset('assets/images/profile-admin.png') }}"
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
                    class="back-button"
                    onclick="window.location.href='{{ route('admin.dashboard') }}'">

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


                    <!-- DEFAULT LANGUAGE -->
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

        </div>

    </main>



<!-- BOTTOM NAVIGATION -->
<nav class="bottom-nav">

    <!-- DASHBOARD -->
    <a href="{{ route('admin.dashboard') }}"
        title="Dashboard">
        <i class="fa-solid fa-house"></i>
    </a>

    <!-- DESTINATIONS -->
    <a href="{{ route('admin.destinations') }}"
        title="Destinations">
        <i class="fa-solid fa-map"></i>
    </a>

    <!-- GALLERY -->
    <a href="{{ route('admin.gallery') }}"
        title="Gallery">
        <i class="fa-solid fa-book-open"></i>
    </a>

    <!-- USERS -->
    <a
        href="{{ route('admin.users') }}"
        title="Users"
    >
        <i class="fa-solid fa-user-group"></i>
    </a>

    <!-- PROMOTIONS -->
    <a href="{{ route('admin.promotions') }}"
        title="Promotions">
        <i class="fa-solid fa-tag"></i>
    </a>

    <!-- SETTINGS -->
<a href="{{ route('admin.settings') }}"
    class="active"
    title="Settings"
    aria-label="Settings">

</nav>



    <!-- NOTIFICATION -->
    <div class="toast" id="toast">
        Settings saved successfully!
    </div>


    <!-- JAVASCRIPT -->
    <script>

        // LOAD SAVED SETTINGS
        document.addEventListener('DOMContentLoaded', function () {

            const savedName = localStorage.getItem('triporaWebsiteName');
            const savedDescription = localStorage.getItem('triporaWebsiteDescription');
            const savedLanguage = localStorage.getItem('triporaLanguage');

            if (savedName) {
                document.getElementById('websiteName').value = savedName;
            }

            if (savedDescription) {
                document.getElementById('websiteDescription').value = savedDescription;
            }

            if (savedLanguage) {
                document.getElementById('language').value = savedLanguage;
            }

        });


        // SAVE SETTINGS
        document.getElementById('settingsForm')
            .addEventListener('submit', function (event) {

                event.preventDefault();

                const websiteName =
                    document.getElementById('websiteName').value;

                const description =
                    document.getElementById('websiteDescription').value;

                const language =
                    document.getElementById('language').value;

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
