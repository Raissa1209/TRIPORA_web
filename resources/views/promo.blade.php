<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tripora - Promo</title>

    <!-- Font Awesome -->
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- Promo CSS -->
<<<<<<< HEAD
    <link rel="stylesheet" href="{{ asset('css/promo.css') }}">
=======
    <link rel="stylesheet" href="../css/promo.css">
>>>>>>> 6d09f88c9e19e035105fba3022e69f5dbede1b23
</head>

<body>

<!-- ==================================================
     NAVBAR
================================================== -->

<header class="navbar">

    <!-- LOGO -->
    <a href="home.html" class="logo-area">
        <img src="../assets/images/logo-tripora.png" alt="Tripora">
    </a>

    <!-- MENU -->
    <nav class="nav-menu">

        <a href="home.html">Home</a>

        <a href="destination.html">Destinations</a>

        <a href="experience.html">Experiences</a>

        <a href="promo.html" class="active">Promo</a>

        <a href="gallery.html">Gallery</a>

        <a href="contact.html">Contact</a>

        <span class="nav-indicator"></span>

    </nav>

    <!-- RIGHT NAV -->
    <div class="nav-right">

        <div class="search-small">
            <i class="fa-solid fa-magnifying-glass"></i>

            <input
                type="text"
                placeholder="Search">
        </div>

        <button class="favorite-btn">
            <i class="fa-regular fa-heart"></i>
        </button>

        <!-- PROFILE -->
        <a href="account.html" class="profile">
            <img
                src="../assets/images/profile.png"
                alt="Profile">
        </a>

    </div>

</header>


<!-- ==================================================
     HERO
================================================== -->

<section class="promo-hero">

    <div class="hero-overlay"></div>

    <div class="hero-content">

        <div class="hero-small">
            Travel Promo
        </div>

        <h1>
            Special Travel<br>
            Offers <em>for you</em>
        </h1>

        <p>
            Discover amazing deals and make
            your next journey unforgettable.
        </p>

    </div>

</section>


<!-- ==================================================
     CATEGORY BAR
================================================== -->

<section class="promo-category">

    <button class="category-item active">

        <i class="fa-solid fa-plane"></i>

        <span>
            Flight Deals
        </span>

    </button>


    <button class="category-item">

        <i class="fa-solid fa-bed"></i>

        <span>
            Hotel Deals
        </span>

    </button>


    <button class="category-item">

        <i class="fa-solid fa-ticket"></i>

        <span>
            Tour Packages
        </span>

    </button>


    <button class="category-item">

        <i class="fa-solid fa-ticket-simple"></i>

        <span>
            Attraction Tickets
        </span>

    </button>


    <button class="category-item">

        <i class="fa-solid fa-suitcase"></i>

        <span>
            Tour Packages
        </span>

    </button>

</section>


<!-- ==================================================
     MAIN
================================================== -->

<main class="promo-main">


    <!-- ==================================================
         TOP PROMO
    ================================================== -->

    <section class="top-promo">

        <div class="section-heading">

            <div>

                <div class="section-label">
                    TOP PROMO
                </div>

                <h2>
                    Best Deals This Month
                </h2>

            </div>

        </div>


        <!-- PROMO GRID -->

        <div class="promo-grid">


            <!-- CARD 1 -->

            <article class="promo-card">

                <div class="promo-image">

                    <img
                        src="../assets/images/home/bali.jpg"
                        alt="Bali">

                    <span class="promo-badge">
                        Hot Deal
                    </span>

                    <button class="card-heart">
                        <i class="fa-regular fa-heart"></i>
                    </button>

                    <div class="discount">
                        35%
                    </div>

                </div>

                <div class="promo-info">

                    <h3>
                        Bali Paradise Escape
                    </h3>

                    <p class="promo-location">
                        <i class="fa-solid fa-location-dot"></i>
                        Bali, Indonesia
                    </p>

                    <div class="price-row">

                        <span class="old-price">
                            Rp 3.500.000
                        </span>

                        <strong>
                            Rp 2.475.000
                        </strong>

                    </div>

                </div>

            </article>


            <!-- CARD 2 -->

            <article class="promo-card">

                <div class="promo-image">

                    <img
                        src="../assets/images/home/maldives.jpe"
                        alt="Maldives">

                    <span class="promo-badge">
                        Limited Offer
                    </span>

                    <button class="card-heart">
                        <i class="fa-regular fa-heart"></i>
                    </button>

                    <div class="discount">
                        40%
                    </div>

                </div>

                <div class="promo-info">

                    <h3>
                        Nusa Island Day Trip
                    </h3>

                    <p class="promo-location">
                        <i class="fa-solid fa-location-dot"></i>
                        Nusa Penida, Indonesia
                    </p>

                    <div class="price-row">

                        <span class="old-price">
                            Rp 1.250.000
                        </span>

                        <strong>
                            Rp 750.000
                        </strong>

                    </div>

                </div>

            </article>


            <!-- CARD 3 -->

            <article class="promo-card">

                <div class="promo-image">

                    <img
                        src="../assets/images/home/kyoto.jpe"
                        alt="Japan">

                    <span class="promo-badge">
                        Flash Sale
                    </span>

                    <button class="card-heart">
                        <i class="fa-regular fa-heart"></i>
                    </button>

                    <div class="discount">
                        30%
                    </div>

                </div>

                <div class="promo-info">

                    <h3>
                        Tokyo Highlights Tour
                    </h3>

                    <p class="promo-location">
                        <i class="fa-solid fa-location-dot"></i>
                        Tokyo, Japan
                    </p>

                    <div class="price-row">

                        <span class="old-price">
                            Rp 5.800.000
                        </span>

                        <strong>
                            Rp 4.060.000
                        </strong>

                    </div>

                </div>

            </article>

        </div>

    </section>


    <!-- ==================================================
         PROMOTION CONTENT
    ================================================== -->

    <section class="promotion-layout">


        <!-- LEFT -->

        <div class="seasonal-promotions">


            <!-- SEASONAL CARD 1 -->

            <article class="large-promo-card">

                <img
                    src="../assets/images/home/europe.webp"
                    alt="Europe">

                <div class="large-overlay"></div>

                <div class="large-content">

                    <span>
                        SEASONAL PROMOTION
                    </span>

                    <h2>
                        Summer Gateway<br>
                        in Europe
                    </h2>

                    <p>
                        Explore with up to 50% OFF
                        on selected tours.
                    </p>

                    <a href="#">
                        Book Now
                    </a>

                </div>

                <div class="large-discount">
                    Up to<br>
                    <strong>50%</strong>
                    <small>OFF</small>
                </div>

            </article>


            <!-- SEASONAL CARD 2 -->

            <article class="large-promo-card">

                <img
                    src="../assets/images/home/Bali.jpg"
                    alt="Labuan Bajo">

                <div class="large-overlay"></div>

                <div class="large-content">

                    <span>
                        TROPICAL PARADISE
                    </span>

                    <h2>
                        Hidden Gems<br>
                        of Labuan Bajo
                    </h2>

                    <p>
                        Enjoy special prices
                        for your tropical escape.
                    </p>

                    <a href="#">
                        Book Now
                    </a>

                </div>

                <div class="large-discount">
                    Up to<br>
                    <strong>40%</strong>
                    <small>OFF</small>
                </div>

            </article>


            <!-- SEASONAL CARD 3 -->

            <article class="large-promo-card">

                <img
                    src="../assets/images/home/korea.jpe"
                    alt="Korea">

                <div class="large-overlay"></div>

                <div class="large-content">

                    <span>
                        SPRING PROMOTION
                    </span>

                    <h2>
                        Cherry Blossom<br>
                        in Seoul
                    </h2>

                    <p>
                        Experience spring with
                        special travel deals.
                    </p>

                    <a href="#">
                        Book Now
                    </a>

                </div>

                <div class="large-discount">
                    Up to<br>
                    <strong>35%</strong>
                    <small>OFF</small>
                </div>

            </article>

        </div>


        <!-- ==================================================
             OTHER SPECIAL OFFERS
        ================================================== -->

        <aside class="special-offers">

            <div class="special-header">

                <div class="section-label">
                    OTHER SPECIAL OFFERS
                </div>

                <a href="#">
                    See More
                    <i class="fa-solid fa-arrow-right"></i>
                </a>

            </div>


            <!-- OFFER 1 -->

            <a href="#" class="offer-card">

                <img
                    src="../assets/images/home/maldives.jpe"
                    alt="Maldives">

                <div class="offer-info">

                    <h3>
                        Tropical Escape in Maldives
                    </h3>

                    <p>
                        Save up to 25% on selected hotels
                    </p>

                </div>

                <span class="offer-arrow">
                    <i class="fa-solid fa-chevron-right"></i>
                </span>

            </a>


            <!-- OFFER 2 -->

            <a href="#" class="offer-card">

                <img
                    src="../assets/images/home/singapore.jpe"
                    alt="Singapore">

                <div class="offer-info">

                    <h3>
                        City Break in Singapore
                    </h3>

                    <p>
                        Get 20% off hotel stays
                    </p>

                </div>

                <span class="offer-arrow">
                    <i class="fa-solid fa-chevron-right"></i>
                </span>

            </a>


            <!-- OFFER 3 -->

            <a href="#" class="offer-card">

                <img
                    src="../assets/images/home/switzerland.jpg"
                    alt="Switzerland">

                <div class="offer-info">

                    <h3>
                        Swiss Winter Tour
                    </h3>

                    <p>
                        Enjoy up to 30% OFF
                    </p>

                </div>

                <span class="offer-arrow">
                    <i class="fa-solid fa-chevron-right"></i>
                </span>

            </a>


            <!-- OFFER 4 -->

            <a href="#" class="offer-card">

                <img
                    src="../assets/images/home/winter.jpe"
                    alt="Winter">

                <div class="offer-info">

                    <h3>
                        Winter Wonderland Swiss Alps
                    </h3>

                    <p>
                        Save up to 35% on selected tours
                    </p>

                </div>

                <span class="offer-arrow">
                    <i class="fa-solid fa-chevron-right"></i>
                </span>

            </a>

        </aside>

    </section>

</main>


<!-- ==================================================
     CTA
================================================== -->

<section class="promo-cta">

    <div class="cta-overlay"></div>

    <div class="cta-content">

        <p>
            READY FOR YOUR NEXT ADVENTURE?
        </p>

        <h2>
            Start Your Journey with Tripora
        </h2>

        <span>
            Plan. Explore. Experience.
        </span>

        <a href="destination.html">
            Explore Destinations
            <i class="fa-solid fa-arrow-right"></i>
        </a>

    </div>

    <div class="cta-plane">
        <i class="fa-solid fa-paper-plane"></i>
    </div>

</section>


<!-- ==================================================
     FOOTER
================================================== -->

<footer class="footer">

    <div class="footer-logo">

        <img
            src="../assets/images/logo-tripora.png"
            alt="Tripora">

        <p>
            Explore. Experience. Together.
        </p>

    </div>


    <div class="footer-links">

<<<<<<< HEAD
<a href="{{ route('home.page') }}">Home</a>

<a href="{{ route('destination') }}">Destination</a>

<a href="{{ route('experience') }}">Experience</a>

<a href="{{ route('promo') }}">Promo</a>
=======
        <a href="home.html">Home</a>

        <a href="destination.html">
            Destinations
        </a>

        <a href="experience.html">
            Experiences
        </a>

        <a href="promo.html">
            Promo
        </a>
>>>>>>> 6d09f88c9e19e035105fba3022e69f5dbede1b23

        <a href="gallery.html">
            Gallery
        </a>

        <a href="contact.html">
            Contact
        </a>

    </div>


    <div class="social">

        <a href="#">
            <i class="fa-brands fa-instagram"></i>
        </a>

        <a href="#">
            <i class="fa-brands fa-youtube"></i>
        </a>

        <a href="#">
            <i class="fa-brands fa-tiktok"></i>
        </a>

        <a href="#">
            <i class="fa-brands fa-x-twitter"></i>
        </a>

    </div>

</footer>


<script>

/* ==================================================
   DOM READY
================================================== */

document.addEventListener("DOMContentLoaded", function () {


    /* ==================================================
       NAVBAR ANIMATED UNDERLINE
    ================================================== */

    const navMenu =
        document.querySelector(".nav-menu");

    const navLinks =
        document.querySelectorAll(".nav-menu a");

    const indicator =
        document.querySelector(".nav-indicator");


    function moveIndicator(element) {

        if (!element || !indicator || !navMenu) {
            return;
        }

        const navRect =
            navMenu.getBoundingClientRect();

        const linkRect =
            element.getBoundingClientRect();


        indicator.style.left =
            `${linkRect.left - navRect.left}px`;

        indicator.style.width =
            `${linkRect.width}px`;
    }


    let activeLink =
        document.querySelector(".nav-menu a.active");


    if (activeLink) {
        moveIndicator(activeLink);
    }


    navLinks.forEach(function (link) {

        link.addEventListener("mouseenter", function () {

            moveIndicator(this);

        });

    });


    navMenu?.addEventListener("mouseleave", function () {

        if (activeLink) {
            moveIndicator(activeLink);
        }

    });


    window.addEventListener("resize", function () {

        activeLink =
            document.querySelector(".nav-menu a.active");

        if (activeLink) {
            moveIndicator(activeLink);
        }

    });


    /* ==================================================
       FAVORITE NAV BUTTON
    ================================================== */

    const favoriteButton =
        document.querySelector(".favorite-btn");


    if (favoriteButton) {

        favoriteButton.addEventListener("click", function () {

            const icon =
                this.querySelector("i");


            icon.classList.toggle("fa-regular");
            icon.classList.toggle("fa-solid");

            this.classList.toggle("liked");

        });

    }


    /* ==================================================
       PROMO CARD HEART
    ================================================== */

    const cardHearts =
        document.querySelectorAll(".card-heart");


    cardHearts.forEach(function (button) {

        button.addEventListener("click", function (event) {

            event.preventDefault();
            event.stopPropagation();


            const icon =
                this.querySelector("i");


            icon.classList.toggle("fa-regular");
            icon.classList.toggle("fa-solid");

            this.classList.toggle("liked");

        });

    });


    /* ==================================================
       CATEGORY BUTTON
    ================================================== */

    const categories =
        document.querySelectorAll(".category-item");


    categories.forEach(function (category) {

        category.addEventListener("click", function () {

            categories.forEach(function (item) {

                item.classList.remove("active");

            });


            this.classList.add("active");

        });

    });


    /* ==================================================
       SCROLL REVEAL
    ================================================== */

    const animatedElements =
        document.querySelectorAll(
            ".promo-card, .large-promo-card, .offer-card"
        );


    animatedElements.forEach(function (element) {

        element.classList.add("scroll-hidden");

    });


    const observer =
        new IntersectionObserver(
            function (entries, observer) {

                entries.forEach(function (entry) {

                    if (entry.isIntersecting) {

                        entry.target.classList.add("show");

                        observer.unobserve(entry.target);

                    }

                });

            },
            {
                threshold: 0.12
            }
        );


    animatedElements.forEach(function (element) {

        observer.observe(element);

    });

});

</script>

</body>
</html>