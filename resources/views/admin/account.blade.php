
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Account | Tripora</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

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
            --light-blue: #e7f4f9;
            --text: #214b69;
            --border: #9bb5c5;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #f2f6f9;
            color: var(--text);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* =========================
           HERO HEADER
        ========================= */

        .hero-header {
            width: 100%;
            min-height: 340px;
            position: relative;
            background:
                linear-gradient(
                    90deg,
                    rgba(13, 43, 62, .35),
                    rgba(13, 43, 62, .05)
                ),
                url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=2000&q=85')
                center 55% / cover no-repeat;

            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 25px 6% 65px;
            animation: heroEnter 1s ease;
        }

        .hero-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .hero-logo {
            width: 85px;
            height: 75px;
            object-fit: contain;
        }

        .home-link {
            color: white;
            text-decoration: none;
            background: rgba(23, 56, 79, .8);
            padding: 12px 22px;
            border-radius: 30px;
            font-size: 14px;
            transition: .3s;
        }

        .home-link:hover {
            background: white;
            color: var(--navy);
            transform: translateY(-3px);
        }

        .hero-text {
            color: white;
            margin-left: 2%;
        }

        .hero-text h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(34px, 4vw, 55px);
            line-height: 1.15;
            margin-bottom: 8px;
        }

        .hero-text p {
            font-size: 18px;
            letter-spacing: .5px;
        }

        /* =========================
           MAIN CONTENT
        ========================= */

        .account-container {
            width: 90%;
            max-width: 1450px;
            margin: -45px auto 60px;
            position: relative;
            z-index: 2;

            background: var(--light-blue);
            border-radius: 30px;
            padding: 35px 5% 55px;

            box-shadow: 0 12px 35px rgba(25, 63, 86, .09);

            animation: contentEnter .8s ease both;
        }

        /* BACK BUTTON */

        .back-button {
            display: inline-flex;
            align-items: center;
            gap: 12px;

            color: var(--navy);
            text-decoration: none;

            font-family: 'Playfair Display', serif;
            font-size: 20px;
            font-weight: 700;

            transition: .3s;
        }

        .back-button i {
            font-size: 24px;
        }

        .back-button:hover {
            transform: translateX(-7px);
        }

        /* =========================
           PROFILE TOP
        ========================= */

        .profile-top {
            display: flex;
            align-items: center;
            gap: 35px;

            padding: 30px 0 40px;
            border-bottom: 1px solid rgba(33, 75, 105, .15);
            margin-bottom: 35px;
        }

        .profile-image-wrapper {
            position: relative;
            flex-shrink: 0;
        }

        .profile-image {
            width: 145px;
            height: 145px;
            border-radius: 50%;
            object-fit: cover;
            border: 5px solid white;
            box-shadow: 0 5px 15px rgba(0,0,0,.15);
            transition: .4s;
        }

        .profile-image:hover {
            transform: scale(1.05);
        }

        .profile-description h2 {
            font-family: 'Playfair Display', serif;
            font-size: 28px;
            margin-bottom: 8px;
        }

        .profile-description p {
            color: #648096;
            font-size: 15px;
        }

        .edit-profile {
            margin-top: 16px;
            border: none;
            border-radius: 30px;
            background: white;
            color: var(--navy);

            padding: 11px 23px;
            font-family: inherit;
            font-size: 14px;
            font-weight: 700;

            cursor: pointer;
            box-shadow: 0 4px 10px rgba(0,0,0,.1);
            transition: .3s;
        }

        .edit-profile:hover {
            background: var(--navy);
            color: white;
            transform: translateY(-3px);
        }

        /* =========================
           FORM LAYOUT
        ========================= */

        .form-layout {
            display: grid;
            grid-template-columns: 1.3fr .9fr;
            gap: 55px;
        }

        .section-title {
            font-size: 21px;
            font-weight: 800;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 23px;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        .form-control {
            width: 100%;
            min-height: 50px;
            border: 1px solid var(--border);
            border-radius: 11px;

            background: rgba(255,255,255,.25);
            padding: 13px 17px;

            font-family: inherit;
            font-size: 14px;
            color: var(--navy);
            outline: none;

            transition: .3s;
        }

        .form-control:focus {
            border-color: #327d9c;
            background: white;
            box-shadow: 0 0 0 4px rgba(50,125,156,.1);
        }

        textarea.form-control {
            height: 145px;
            resize: vertical;
        }

        /* LOCATION AND LANGUAGE */

        .preference-group {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .preference-icon {
            width: 35px;
            flex-shrink: 0;
            font-size: 21px;
            text-align: center;
        }

        .preference-input {
            flex: 1;
        }

        .preference-input label {
            display: block;
            font-size: 15px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        /* =========================
           SAVE BUTTON
        ========================= */

        .save-area {
            display: flex;
            justify-content: flex-end;
            margin-top: 35px;
        }

        .save-button {
            min-width: 260px;
            height: 55px;
            border: none;
            border-radius: 15px;

            background: var(--navy);
            color: white;

            font-family: inherit;
            font-size: 16px;
            font-weight: 800;

            cursor: pointer;
            transition: .3s;
        }

        .save-button:hover {
            background: var(--navy-dark);
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(33,75,105,.2);
        }

        .save-button:active {
            transform: scale(.97);
        }

        /* =========================
           TOAST
        ========================= */

        .toast {
            position: fixed;
            top: 25px;
            right: 30px;
            background: var(--navy);
            color: white;
            padding: 15px 25px;
            border-radius: 12px;
            z-index: 1000;

            opacity: 0;
            transform: translateY(-20px);
            pointer-events: none;
            transition: .4s;
        }

        .toast.show {
            opacity: 1;
            transform: translateY(0);
        }

        /* =========================
           ANIMATIONS
        ========================= */

        @keyframes heroEnter {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes contentEnter {
            from {
                opacity: 0;
                transform: translateY(35px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* =========================
           RESPONSIVE
        ========================= */

        @media (max-width: 850px) {

            .hero-header {
                min-height: 280px;
            }

            .account-container {
                width: 94%;
                padding: 30px 5%;
            }

            .form-layout {
                grid-template-columns: 1fr;
                gap: 30px;
            }

            .profile-top {
                flex-wrap: wrap;
                gap: 20px;
            }

            .save-area {
                justify-content: center;
            }
        }

        @media (max-width: 600px) {

            .hero-header {
                min-height: 260px;
                padding: 20px 5% 65px;
            }

            .hero-logo {
                width: 65px;
            }

            .hero-text h1 {
                font-size: 32px;
            }

            .hero-text p {
                font-size: 14px;
            }

            .account-container {
                margin-top: -35px;
                border-radius: 25px;
                padding: 25px 6% 40px;
            }

            .profile-top {
                flex-direction: column;
                text-align: center;
            }

            .profile-image {
                width: 125px;
                height: 125px;
            }

            .profile-description h2 {
                font-size: 23px;
            }

            .save-button {
                width: 100%;
                min-width: 0;
            }

        }
    </style>
</head>

<body>

    <!-- HERO HEADER -->
    <header class="hero-header">

        <div class="hero-top">

            <img
                src="{{ asset('assets/images/logo-tripora.png') }}"
                class="hero-logo"
                alt="Tripora Logo"
            >

            <a href="{{ route('admin.dashboard') }}" class="home-link">
                Dashboard <i class="fa-solid fa-arrow-right"></i>
            </a>

        </div>

<div class="hero-text">
    <h1>
        Welcome Back,<br>
        {{ $profile->profile_username }}!
    </h1>
    <p>Manage your Tripora account.</p>
</div>

    </header>


    <!-- ACCOUNT CONTENT -->
    <main class="account-container">

        <!-- BACK BUTTON -->
        <a href="{{ route('admin.settings') }}" class="back-button">
            <i class="fa-solid fa-arrow-left"></i>
            Back
        </a>


        <!-- PROFILE TOP -->
        <section class="profile-top">

            <div class="profile-image-wrapper">

                <img
                    src="{{ asset('assets/images/profile-admin.png') }}"
                    id="profilePreview"
                    class="profile-image"
                    alt="Admin Profile"
                >

            </div>

            <div class="profile-description">

                <h2>{{ $profile->profile_username }}</h2>

                <p>Manage your personal information and account preferences.</p>

                <input
                    type="file"
                    id="profileUpload"
                    accept="image/*"
                    hidden
                >

                <button
                    type="button"
                    class="edit-profile"
                    onclick="document.getElementById('profileUpload').click()">

                    <i class="fa-solid fa-camera"></i>
                    &nbsp; Edit Profile

                </button>

            </div>

        </section>


        <!-- FORM -->
        <form id="accountForm"
      action="{{ route('admin.account.update') }}"
      method="POST">

    @csrf
    @method('PUT')

            <div class="form-layout">

                <!-- PROFILE INFORMATION -->
                <section>

                    <h2 class="section-title">
                        Profile Information
                    </h2>

<div class="form-group">

    <label for="profile_username">User Name</label>

    <input
        type="text"
        id="profile_username"
        name="profile_username"
        class="form-control"
        value="{{ old('profile_username', $profile->profile_username) }}"
        placeholder="Enter username"
        minlength="3"
        maxlength="30"
        pattern="[a-zA-Z0-9_]+"
        required
    >

    @error('profile_username')
        <small style="color: red; display: block; margin-top: 7px;">
            {{ $message }}
        </small>
    @enderror

</div>


                    <div class="form-group">

                        <label for="email">Email</label>

                        <input
                            type="email"
                            id="email"
                            class="form-control"
                            placeholder="admin@tripora.id"
                            value="admin@tripora.id"
                            required
                        >

                    </div>


                    <div class="form-group">

                        <label for="bio">Bio</label>

                        <textarea
                            id="bio"
                            class="form-control"
                            placeholder="Write your bio..."
                        >Manage all views and user data in the Tripora application.</textarea>

                    </div>

                </section>


                <!-- LOCATION & PREFERENCE -->
                <section>

                    <h2 class="section-title">
                        Location & Preference
                    </h2>


                    <div class="form-group preference-group">

                        <div class="preference-icon">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>

                        <div class="preference-input">

                            <label for="location">Location</label>

                            <input
                                type="text"
                                id="location"
                                class="form-control"
                                value="Indonesia"
                                placeholder="Enter location"
                            >

                        </div>

                    </div>


                    <div class="form-group preference-group">

                        <div class="preference-icon">
                            <i class="fa-solid fa-globe"></i>
                        </div>

                        <div class="preference-input">

                            <label for="language">Language</label>

                            <select id="language" class="form-control">

                                <option value="English">English</option>
                                <option value="Indonesia">Indonesia</option>

                            </select>

                        </div>

                    </div>

                </section>

            </div>


            <!-- SAVE -->
            <div class="save-area">

                <button type="submit" class="save-button">

                    <i class="fa-solid fa-floppy-disk"></i>
                    &nbsp; Save Changes

                </button>

            </div>

        </form>

    </main>


    <!-- TOAST -->
    <div class="toast" id="toast">
        Profile updated successfully!
    </div>


    <!-- JAVASCRIPT -->
    <script>

      // LOAD PROFILE DATA
document.addEventListener('DOMContentLoaded', function () {

    const fields = [
        'email',
        'bio',
        'location',
        'language'
    ];

    fields.forEach(function (field) {

        const savedValue = localStorage.getItem('admin_' + field);

        if (savedValue !== null) {
            document.getElementById(field).value = savedValue;
        }

    });

    const savedImage = localStorage.getItem('admin_profile_image');

    if (savedImage) {
        document.getElementById('profilePreview').src = savedImage;
    }

});


        // EDIT PROFILE IMAGE
        document.getElementById('profileUpload')
            .addEventListener('change', function () {

                const file = this.files[0];

                if (!file) return;

                if (!file.type.startsWith('image/')) {
                    alert('Please select an image file.');
                    return;
                }

                const reader = new FileReader();

                reader.onload = function (event) {

                    document.getElementById('profilePreview').src =
                        event.target.result;

                    localStorage.setItem(
                        'admin_profile_image',
                        event.target.result
                    );

                };

                reader.readAsDataURL(file);

            });


// SAVE PROFILE
document.getElementById('accountForm')
    .addEventListener('submit', function (event) {

        event.preventDefault();

        const fields = [
            'username',
            'email',
            'bio',
            'location',
            'language'
        ];

        fields.forEach(function (field) {

            localStorage.setItem(
                'admin_' + field,
                document.getElementById(field).value
            );

        });

        showToast('Profile updated successfully!');

    });
                showToast('Profile updated successfully!');

            });


        // TOAST ANIMATION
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
