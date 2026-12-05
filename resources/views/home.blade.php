<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Tripora - Home</title>

<<<<<<< HEAD
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
=======
    <link
        rel="stylesheet"
        href="../css/home.css"
    >
>>>>>>> 6d09f88c9e19e035105fba3022e69f5dbede1b23

</head>


<body>


<!-- ==================================================
     NAVBAR
================================================== -->

<header class="navbar">
    

    <div class="logo-area">

        <img
            src="../assets/images/logo-tripora.png"
            alt="Tripora Logo"
        >

    </div>


<<<<<<< HEAD
   
<nav class="nav-menu">
    <span class="nav-indicator"></span>

    <a href="{{ route('home.page') }}" class="active">
        Home
    </a>

    <a href="{{ route('destination') }}">
        Destinations
    </a>

    <a href="{{ route('experience') }}">
        Experiences
    </a>

    <a href="{{ route('promo') }}">
        Promo
    </a>

    <a href="{{ route('gallery') }}">
        Gallery
    </a>

    <a href="{{ route('contact') }}">
        Contact
    </a>

</nav>

=======
    <nav class="nav-menu">
<span class="nav-indicator"></span>
        <a
            href="home.html"
            class="active"
        >
            Home
        </a>

        <a href="destination.html">
            Destinations
        </a>

        <a href="experience.html">
            Experiences
        </a>

        <a href="promo.html">
            Promo
        </a>

        <a href="gallery.html">
            Gallery
        </a>

        <a href="contact.html">
            Contact
        </a>

    </nav>
>>>>>>> 6d09f88c9e19e035105fba3022e69f5dbede1b23


    <div class="nav-right">

        <div class="search-small">

            <span>⌕</span>

            <input
                type="text"
                placeholder="Search"
            >

        </div>


        <button class="favorite-btn">
            ♡
        </button>


<<<<<<< HEAD
<a href="{{ route('account') }}" class="profile">
=======
<a href="account.html" class="profile">
>>>>>>> 6d09f88c9e19e035105fba3022e69f5dbede1b23

    <img
        src="../assets/images/profile.png"
        alt="Profile"
    >

</a>

    </div>

</header>



<!-- ==================================================
     HERO
================================================== -->

<section class="hero">

    <div class="hero-overlay"></div>


    <div class="hero-content">

        <p class="hero-small">
            EXPLORE THE WORLD
        </p>

        <h1>
            Discover Your Next Destination
        </h1>

        <p class="hero-description">
            From iconic landmarks to hidden gems,
            <br>
            finds the perfect place for your next journey
        </p>

    </div>


    <!-- SEARCH BOX -->

    <div class="travel-search">

        <div class="search-item">

            <span>⌕</span>

            <input
                type="text"
                placeholder="Search destination"
            >

        </div>


        <div class="search-item">

            <span>📍</span>

            <button>
                Where to?
            </button>

        </div>


        <div class="search-item">

            <span>▣</span>

            <button>
                When
            </button>

        </div>


        <div class="search-item">

            <span>▣</span>

            <button>
                Travel Style
            </button>

        </div>


        <button class="search-button">
            Explore Destinations
        </button>

    </div>

</section>



<!-- ==================================================
     MAIN CONTENT
================================================== -->

<main class="main-content">


<!-- ==================================================
     POPULAR DESTINATIONS
================================================== -->

<section class="section">

    <div class="section-title">

        <h2>
            Explore Popular Destinations
        </h2>

        <span></span>

    </div>


    <div class="destination-grid">


        <!-- Raja Ampat -->

        <article class="destination-card">

            <div class="destination-image">

                <img
                    src="../assets/images/home/raja-ampat.jpg"
                    alt="Raja Ampat"
                >

                <button class="heart">
                    ♡
                </button>

            </div>

            <div class="destination-info">

                <h3>
                    📍 Raja Ampat, Indonesia
                </h3>

                <div class="rating">
                    ★★★★★
                </div>

            </div>

        </article>



        <!-- Kyoto -->

        <article class="destination-card">

            <div class="destination-image">

                <img
                    src="../assets/images/home/kyoto.jpg"
                    alt="Kyoto"
                >

                <button class="heart">
                    ♡
                </button>

            </div>

            <div class="destination-info">

                <h3>
                    📍 Kyoto, Japan
                </h3>

                <div class="rating">
                    ★★★★★
                </div>

            </div>

        </article>



        <!-- Swiss -->

        <article class="destination-card">

            <div class="destination-image">

                <img
                    src="../assets/images/home/swiss.jpg"
                    alt="Swiss Alps"
                >

                <button class="heart">
                    ♡
                </button>

            </div>

            <div class="destination-info">

                <h3>
                    📍 Swiss Alps, Switzerland
                </h3>

                <div class="rating">
                    ★★★★★
                </div>

            </div>

        </article>



        <!-- Cappadocia -->

        <article class="destination-card">

            <div class="destination-image">

                <img
                    src="../assets/images/home/cappadocia.jpg"
                    alt="Cappadocia"
                >

                <button class="heart">
                    ♡
                </button>

            </div>

            <div class="destination-info">

                <h3>
                    📍 Cappadocia, Türkiye
                </h3>

                <div class="rating">
                    ★★★★★
                </div>

            </div>

        </article>

    </div>

</section>




<!-- ==================================================
     EXPLORE BY EXPERIENCE
================================================== -->

<section class="experience-section">

    <div class="section-title">
        <h2>Explore by Experience</h2>
        <span></span>
    </div>

    <div class="experience-grid">

        <a href="experience.html?category=beach" class="experience-item">
            <div class="experience-icon">🌴</div>
            <p>Beach & Island</p>
        </a>

        <a href="experience.html?category=nature" class="experience-item">
            <div class="experience-icon">⛰</div>
            <p>Nature</p>
        </a>

        <a href="experience.html?category=culture" class="experience-item">
            <div class="experience-icon">🏛</div>
            <p>Culture</p>
        </a>

        <a href="experience.html?category=adventure" class="experience-item">
            <div class="experience-icon">🧗</div>
            <p>Adventure</p>
        </a>

        <a href="experience.html?category=culinary" class="experience-item">
            <div class="experience-icon">🍴</div>
            <p>Culinary</p>
        </a>

        <a href="experience.html?category=city" class="experience-item">
            <div class="experience-icon">🏙</div>
            <p>City Escape</p>
        </a>

    </div>

</section>




<!-- ==================================================
     FEATURED TRAVEL
================================================== -->

<section class="feature-section">


    <div class="feature-card large">

        <img
            src="../assets/images/home/into-wild.jpg"
            alt="Into The Wild"
        >

        <div class="feature-overlay"></div>

        <div class="feature-content">

            <h2>
                Into The Wild
            </h2>

            <p>
                Feel the thrill of nature's beauty
                <br>
                in every step.
            </p>

            <a href="#">
                Discover →
            </a>

        </div>

    </div>



    <div class="feature-card large">

        <img
            src="../assets/images/home/slow-days.jpg"
            alt="Slow Days by the Sea"
        >

        <div class="feature-overlay"></div>

        <div class="feature-content">

            <h2>
                Slow Days by the Sea
            </h2>

            <p>
                Let the ocean calm
                <br>
                your soul.
            </p>

            <a href="#">
                Discover →
            </a>

        </div>

    </div>

</section>



<!-- ==================================================
     TRAVEL TIPS
================================================== -->

<section class="tips-section">


    <div class="tips-main">

        <img
            src="../assets/images/home/santorini-land.jpe"
            alt="Santorini"
        >

        <div class="tips-overlay"></div>

        <div class="tips-content">

            <h2>
                10 Tips for a
                <br>
                More Meaningful Trip
            </h2>

            <a href="#">
                Read More →
            </a>

        </div>

    </div>



    <div class="tips-small">


        <article>

            <img
                src="../assets/images/home/kyoto-tips.jpg"
                alt="Kyoto"
            >

            <div>

                <h3>
                    Best Time to Visit Japan
                </h3>

                <p>
                    Read More →
                </p>

            </div>

        </article>



        <article>

            <img
                src="../assets/images/home/aurora.jpg"
                alt="Northern Lights"
            >

            <div>

                <h3>
                    Chasing the Northern Lights
                </h3>

                <p>
                    Read More →
                </p>

            </div>

        </article>

    </div>

</section>



<!-- ==================================================
     DESTINATION PHOTO GRID
================================================== -->

<section class="photo-grid">

    <img
        src="../assets/images/home/beach-small.jpg"
        alt="Beach"
    >

    <img
        src="../assets/images/home/italy.jpg"
        alt="City"
    >

    <img
        src="../assets/images/home/Bali.jpg"
        alt="Sunset"
    >

    <img
        src="../assets/images/home/sahara.jpg"
        alt="Desert"
    >

</section>



<!-- ==================================================
     TESTIMONIAL
================================================== -->
<section class="reviews-section">

    <!-- REVIEW 1 -->
    <div class="review-card">

        <div class="review-profile">
            <img src="../assets/images/profile-maria.jpg" alt="Gisele Kpop">
        </div>

        <div class="review-text">
            <p>"Feel the thrill of nature's beauty in every step."</p>
            <strong>Gisele Kpop</strong>
        </div>

        <div class="review-stars">
            ★★★★★
        </div>

    </div>


    <!-- REVIEW 2 -->
    <div class="review-card">

        <div class="review-profile">
            <img src="../assets/images/profile-nicolas.jpeg" alt="Icut Kiyut">
        </div>

        <div class="review-text">
            <p>"This travel platform makes every trip easier!"</p>
            <strong>Icut Kiyut</strong>
        </div>

        <div class="review-stars">
            ★★★★★
        </div>

    </div>


    <!-- REVIEW 3 -->
    <div class="review-card">

        <div class="review-profile">
            <img src="../assets/images/profile-rikky.jpg" alt="Abel Ibrahim">
        </div>

        <div class="review-text">
            <p>"Beautiful destinations and amazing experiences."</p>
            <strong>Abel Brahim</strong>
        </div>

        <div class="review-stars">
            ★★★★★
        </div>

    </div>

</section>


</main>



<!-- ==================================================
     FOOTER
================================================== -->

<footer class="footer">

    <div class="footer-logo">

        <img
            src="../assets/images/logo-tripora.png"
            alt="Tripora"
        >

        <p>
            Explore. Experience. Together.
        </p>

    </div>


    <div class="footer-links">

        <a href="#">
            Home
        </a>

        <a href="#">
            Destinations
        </a>

        <a href="#">
            Experiences
        </a>

        <a href="#">
            Promo
        </a>

        <a href="#">
            Gallery
        </a>

        <a href="#">
            Contact
        </a>

    </div>


    <div class="social">

        <span>
            ◎
        </span>

        <span>
            ▶
        </span>

        <span>
            ♪
        </span>

        <span>
            X
        </span>

    </div>

</footer>

<script>
document.addEventListener("DOMContentLoaded", function () {

<<<<<<< HEAD
=======
    const navMenu = document.querySelector(".nav-menu");
    const indicator = document.querySelector(".nav-indicator");
    const links = document.querySelectorAll(".nav-menu a");

    if (!navMenu || !indicator || links.length === 0) {
        return;
    }

    function moveIndicator(link) {

        const menuRect = navMenu.getBoundingClientRect();
        const linkRect = link.getBoundingClientRect();

        indicator.style.left =
            `${linkRect.left - menuRect.left}px`;

        indicator.style.width =
            `${linkRect.width}px`;
    }

    // Saat cursor masuk ke menu
    links.forEach(link => {

        link.addEventListener("mouseenter", function () {
            moveIndicator(this);
        });

    });

    // Saat cursor keluar dari navbar
    navMenu.addEventListener("mouseleave", function () {

        const active =
            document.querySelector(".nav-menu a.active");

        if (active) {
            moveIndicator(active);
        }

    });

    // Posisi awal
    const active =
        document.querySelector(".nav-menu a.active");

    if (active) {
        moveIndicator(active);
    }

});

</script>

<script>
document.addEventListener("DOMContentLoaded", function () {

>>>>>>> 6d09f88c9e19e035105fba3022e69f5dbede1b23
    const params = new URLSearchParams(window.location.search);
    const category = params.get("category");

    if (!category) {
        return;
    }

    const categoryMap = {
        beach: "Beach & Island",
        nature: "Nature",
        culture: "Culture",
        adventure: "Adventure",
        culinary: "Culinary",
        city: "City Escape"
    };

    const selectedCategory = categoryMap[category];

    if (!selectedCategory) {
        return;
    }

    /*
     * Cari elemen kategori berdasarkan nama teksnya.
     * Jadi tidak perlu mengubah struktur
     * experience.html yang sudah ada.
     */

    const categoryElements =
        document.querySelectorAll(".category-item, .experience-category, .category-card");

    categoryElements.forEach(function (element) {

        const text = element.textContent.trim();

        if (text.includes(selectedCategory)) {

            element.scrollIntoView({
                behavior: "smooth",
                block: "center"
            });

            element.classList.add("selected-category");

        }

    });

});
</script>

</body>

</html>