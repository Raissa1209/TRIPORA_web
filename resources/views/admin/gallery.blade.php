
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Gallery | Tripora Admin</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        :root {
            --navy: #214b69;
            --text: #17344f;
            --muted: #b8c6d2;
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
            font-family: "DM Sans", sans-serif;
            background: #f8fbff;
            color: var(--text);
            min-height: 100vh;
            overflow-x: hidden;
            animation: pageAppear .5s ease both;
        }

        .app {
            width: 100%;
            min-height: 100vh;
            background: white;
            padding-bottom: 105px;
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
            padding: 10px 50px;
            animation: fadeDown .6s ease both;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            color: white;
            text-decoration: none;
            width: fit-content;
            transition: transform .3s ease;
        }

        .logo:hover {
            transform: translateY(-2px);
        }

        .logo img {
            width: 70px;
            height: 70px;
            object-fit: contain;
        }

        .logo span {
            font-size: 19px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .topbar h1 {
            text-align: center;
            font-family: "Playfair Display", serif;
            font-size: 38px;
            font-weight: 600;
            color: white;
            white-space: nowrap;
        }

        .profile-wrapper {
            display: flex;
            justify-content: flex-end;
        }

        .header-profile {
            display: block;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            overflow: hidden;
            border: 2px solid white;
            transition: transform .3s ease;
        }

        .header-profile:hover {
            transform: scale(1.07);
        }

        .header-profile img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        /* GALLERY CONTENT */

        .content {
            width: 90%;
            max-width: 1450px;
            margin: 0 auto;
            padding: 45px 0 35px;
            animation: fadeUp .7s ease .15s both;
        }

        .gallery-header {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            margin-bottom: 25px;
        }

        .upload-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            min-height: 50px;
            padding: 0 22px;
            background: var(--navy);
            color: white;
            border: none;
            border-radius: 12px;
            font-family: "DM Sans", sans-serif;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: background .25s ease, transform .25s ease, box-shadow .25s ease;
        }

        .upload-button:hover {
            background: #183b55;
            transform: translateY(-3px);
            box-shadow: 0 6px 15px rgba(33, 75, 105, .2);
        }

        #photoUpload {
            display: none;
        }

        /* PHOTO GRID */

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 20px;
            width: 100%;
        }

        .gallery-item {
            position: relative;
            width: 100%;
            aspect-ratio: 1 / .78;
            overflow: hidden;
            border-radius: 13px;
            background: #eaf1f6;
            cursor: pointer;
            opacity: 0;
            animation: photoAppear .65s ease forwards;
            transition: transform .3s ease, box-shadow .3s ease;
        }

        .gallery-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 22px rgba(33, 75, 105, .2);
        }

        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform .5s ease;
        }

        .gallery-item:hover img {
            transform: scale(1.08);
        }

        .gallery-overlay {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: flex-end;
            justify-content: flex-start;
            padding: 16px;
            background: linear-gradient(to top, rgba(0, 0, 0, .55), transparent 60%);
            opacity: 0;
            transition: opacity .3s ease;
            pointer-events: none;
        }

        .gallery-item:hover .gallery-overlay {
            opacity: 1;
        }

        .gallery-overlay span {
            color: white;
            font-size: 15px;
            font-weight: 700;
        }

        .gallery-item:nth-child(1) { animation-delay: .05s; }
        .gallery-item:nth-child(2) { animation-delay: .10s; }
        .gallery-item:nth-child(3) { animation-delay: .15s; }
        .gallery-item:nth-child(4) { animation-delay: .20s; }
        .gallery-item:nth-child(5) { animation-delay: .25s; }
        .gallery-item:nth-child(6) { animation-delay: .30s; }
        .gallery-item:nth-child(7) { animation-delay: .35s; }
        .gallery-item:nth-child(8) { animation-delay: .40s; }
        .gallery-item:nth-child(9) { animation-delay: .45s; }
        .gallery-item:nth-child(10) { animation-delay: .50s; }
        .gallery-item:nth-child(11) { animation-delay: .55s; }
        .gallery-item:nth-child(12) { animation-delay: .60s; }
        .gallery-item:nth-child(13) { animation-delay: .65s; }
        .gallery-item:nth-child(14) { animation-delay: .70s; }

        /* IMAGE PREVIEW */

        .image-preview {
            position: fixed;
            inset: 0;
            z-index: 2000;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 25px;
            background: rgba(10, 27, 42, .88);
            backdrop-filter: blur(5px);
        }

        .image-preview.show {
            display: flex;
            animation: fadeIn .25s ease;
        }

        .image-preview img {
            max-width: 90%;
            max-height: 85vh;
            object-fit: contain;
            border-radius: 12px;
            animation: zoomIn .3s ease;
        }

        .preview-close {
            position: absolute;
            top: 25px;
            right: 35px;
            color: white;
            font-size: 35px;
            background: none;
            border: none;
            cursor: pointer;
        }

/* BOTTOM NAVIGATION - 6 MENUS */

.bottom-nav {
    position: fixed;
    left: 0;
    right: 0;
    bottom: 0;
    width: 100%;
    height: 76px;
    background: var(--navy);
    z-index: 1000;
    box-shadow: 0 -3px 12px rgba(0, 0, 0, .08);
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
    font-size: 26px;
    transition: transform .2s ease, opacity .2s ease;
}

.bottom-nav a:hover {
    transform: translateY(-3px);
    opacity: .85;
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

        @keyframes pageAppear {
            from { opacity: 0; }
            to { opacity: 1; }
        }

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
                transform: translateY(25px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes photoAppear {
            from {
                opacity: 0;
                transform: translateY(25px) scale(.97);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes zoomIn {
            from {
                opacity: 0;
                transform: scale(.92);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        /* TABLET */

        @media (max-width: 1100px) {
            .topbar {
                padding: 10px 30px;
            }

            .content {
                width: 92%;
            }

            .gallery-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 17px;
            }
        }

        /* MOBILE */

        @media (max-width: 750px) {
            .app {
                padding-bottom: 90px;
            }

            .topbar {
                min-height: 85px;
                grid-template-columns: 1fr auto;
                padding: 0 20px;
            }

            .topbar h1 {
                display: none;
            }

            .logo img {
                width: 58px;
                height: 58px;
            }

            .logo span {
                display: none;
            }

            .header-profile {
                width: 50px;
                height: 50px;
            }

            .content {
                width: 100%;
                padding: 20px 25px 30px;
            }

            .gallery-header {
                margin-bottom: 15px;
            }

            .upload-button {
                min-height: 42px;
                padding: 0 15px;
                font-size: 13px;
                border-radius: 11px;
            }

            .gallery-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 10px 12px;
            }

            .gallery-item {
                aspect-ratio: 1 / .78;
                border-radius: 10px;
            }

            .gallery-overlay {
                display: none;
            }

            .bottom-nav {
                height: 70px;
            }

            .bottom-nav-inner {
                padding: 0 5px;
            }

            .bottom-nav a {
                width: 42px;
                height: 48px;
                font-size: 21px;
            }

            .bottom-nav a.active::after {
                width: 25px;
            }
        }

        @media (max-width: 380px) {
            .content {
                padding-left: 17px;
                padding-right: 17px;
            }

            .gallery-grid {
                gap: 9px;
            }

            .bottom-nav a {
                font-size: 19px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation-duration: .01ms !important;
                transition-duration: .01ms !important;
                scroll-behavior: auto !important;
            }
        }
    </style>
</head>

<body>

<main class="app">

    <header class="topbar">

        <a class="logo" href="{{ route('admin.dashboard') }}">
            <img src="{{ asset('assets/images/logo-tripora.png') }}" alt="TRIPORA Logo">
            <span>TRIPORA</span>
        </a>

        <h1>Gallery</h1>

        <div class="profile-wrapper">
            <a href="{{ route('admin.account') }}" class="header-profile">
                <img src="{{ asset('assets/images/profile-admin.png') }}" alt="Profile">
            </a>
        </div>

    </header>

    <section class="content">

        <div class="gallery-header">
            <label for="photoUpload" class="upload-button">
                <i class="fa-solid fa-plus"></i>
                Upload Photos
            </label>

            <input
                type="file"
                id="photoUpload"
                accept="image/*"
                multiple
            >
        </div>

        <div class="gallery-grid" id="galleryGrid">

            <div class="gallery-item">
                <img src="{{ asset('assets/images/home/kyoto.jpe') }}" alt="Mount Fuji Japan">
                <div class="gallery-overlay"><span>Japan</span></div>
            </div>

            <div class="gallery-item">
                <img src="{{ asset('assets/images/home/bali.jpg') }}" alt="Bali">
                <div class="gallery-overlay"><span>Bali, Indonesia</span></div>
            </div>

            <div class="gallery-item">
                <img src="{{ asset('assets/images/home/egypt.jpe') }}" alt="Egypt">
                <div class="gallery-overlay"><span>Egypt</span></div>
            </div>

            <div class="gallery-item">
                <img src="{{ asset('assets/images/home/dalmatia-river.jpe') }}" alt="River Adventure">
                <div class="gallery-overlay"><span>Dalmatia, Croatia</span></div>
            </div>

            <div class="gallery-item">
                <img src="{{ asset('assets/images/home/italy.jpg') }}" alt="Italy">
                <div class="gallery-overlay"><span>Italy</span></div>
            </div>

            <div class="gallery-item">
                <img src="{{ asset('assets/images/home/santorini-land.jpe') }}" alt="Santorini">
                <div class="gallery-overlay"><span>Santorini, Greece</span></div>
            </div>

            <div class="gallery-item">
                <img src="{{ asset('assets/images/home/rio.jpg') }}" alt="Rio de Janeiro">
                <div class="gallery-overlay"><span>Rio de Janeiro, Brazil</span></div>
            </div>

            <div class="gallery-item">
                <img src="{{ asset('assets/images/home/paris.jpg') }}" alt="Paris">
                <div class="gallery-overlay"><span>Paris, France</span></div>
            </div>

            <div class="gallery-item">
                <img src="{{ asset('assets/images/home/kyoto-tips.jpg') }}" alt="Tokyo">
                <div class="gallery-overlay"><span>Tokyo, Japan</span></div>
            </div>

            <div class="gallery-item">
                <img src="{{ asset('assets/images/home/angkor-wat.jpe') }}" alt="Angkor Wat">
                <div class="gallery-overlay"><span>Angkor Wat, Cambodia</span></div>
            </div>

            <div class="gallery-item">
                <img src="{{ asset('assets/images/home/shanghai.jpe') }}" alt="Shanghai">
                <div class="gallery-overlay"><span>Shanghai, China</span></div>
            </div>

            <div class="gallery-item">
                <img src="{{ asset('assets/images/home/saint-basil.jpe') }}" alt="Saint Basil Cathedral">
                <div class="gallery-overlay"><span>St. Basil Cathedral, Russia</span></div>
            </div>

            <div class="gallery-item">
                <img src="{{ asset('assets/images/home/winter.jpe') }}" alt="Winter Palace">
                <div class="gallery-overlay"><span>Winter Palace, Europe</span></div>
            </div>

            <div class="gallery-item">
                <img src="{{ asset('assets/images/home/cologne-ct.jpe') }}" alt="Cologne Cathedral">
                <div class="gallery-overlay"><span>Cologne Cathedral, Germany</span></div>
            </div>

        </div>

    </section>

</main>

<!-- IMAGE PREVIEW -->

<div class="image-preview" id="imagePreview">
    <button class="preview-close" id="previewClose" type="button" aria-label="Close preview">
        &times;
    </button>

    <img src="" id="previewImage" alt="Gallery Preview">
</div>

<!-- BOTTOM NAVIGATION: 7 ITEMS -->

<!-- BOTTOM NAVIGATION: EXACTLY 6 MENUS -->

<nav class="bottom-nav">
    <div class="bottom-nav-inner">

        <a href="{{ route('admin.dashboard') }}"
           title="Dashboard"
           aria-label="Dashboard">
            <i class="fa-solid fa-house"></i>
        </a>

        <a href="{{ route('admin.destinations') }}"
           title="Destinations"
           aria-label="Destinations">
            <i class="fa-solid fa-map"></i>
        </a>

        <a href="{{ route('admin.gallery') }}"
           class="active"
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

    </div>
</nav>

<script>
    /* UPLOAD PHOTOS - PREVIEW */

    const photoUpload = document.getElementById("photoUpload");
    const galleryGrid = document.getElementById("galleryGrid");

    photoUpload.addEventListener("change", function () {
        const files = Array.from(this.files);

        files.forEach(function (file) {
            if (!file.type.startsWith("image/")) {
                return;
            }

            const imageURL = URL.createObjectURL(file);

            const item = document.createElement("div");
            item.className = "gallery-item";

            const image = document.createElement("img");
            image.src = imageURL;
            image.alt = file.name;

            const overlay = document.createElement("div");
            overlay.className = "gallery-overlay";

            const title = document.createElement("span");
            title.textContent = file.name;

            overlay.appendChild(title);
            item.appendChild(image);
            item.appendChild(overlay);

            galleryGrid.prepend(item);

            requestAnimationFrame(function () {
                item.style.opacity = "1";
            });
        });

        this.value = "";
    });

    /* IMAGE PREVIEW */

    const imagePreview = document.getElementById("imagePreview");
    const previewImage = document.getElementById("previewImage");
    const previewClose = document.getElementById("previewClose");

    galleryGrid.addEventListener("click", function (event) {
        const image = event.target.closest(".gallery-item img");

        if (!image) {
            return;
        }

        previewImage.src = image.src;
        imagePreview.classList.add("show");
    });

    function closePreview() {
        imagePreview.classList.remove("show");
        previewImage.src = "";
    }

    previewClose.addEventListener("click", closePreview);

    imagePreview.addEventListener("click", function (event) {
        if (event.target === imagePreview) {
            closePreview();
        }
    });

    document.addEventListener("keydown", function (event) {
        if (event.key === "Escape") {
            closePreview();
        }
    });
</script>

</body>
</html>
