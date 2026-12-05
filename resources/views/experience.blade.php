<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tripora - Experiences</title>

    <link rel="stylesheet" href="../css/experience.css">

    <!-- Font Awesome -->
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    >

</head>


<body>

<!-- ==================================================
     NAVBAR
================================================== -->


<header class="navbar">

    <!-- LOGO -->
    <a href="{{ route('home.page') }}" class="logo-area">
        <img
            src="{{ asset('assets/images/logo-tripora.png') }}"
            alt="Tripora Logo"
        >
    </a>

    <!-- MENU -->
    <nav class="nav-menu">

        <span class="nav-indicator"></span>

        <a href="{{ route('home.page') }}">
            Home
        </a>

        <a href="{{ route('destination') }}">
            Destinations
        </a>

        <a href="{{ route('experience') }}" class="active">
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

    <!-- RIGHT NAV -->
    <div class="nav-right">

        <div class="search-small">
            <i class="fa-solid fa-magnifying-glass"></i>

            <input
                type="text"
                placeholder="Search"
            >
        </div>

        <button class="favorite-btn">
            <i class="fa-regular fa-heart"></i>
        </button>

        <a href="{{ route('account') }}" class="profile">
            <img
                src="{{ asset('assets/images/profile.png') }}"
                alt="Profile"
            >
        </a>

    </div>

</header>




<!-- ==================================================
     HERO
================================================== -->

<section class="experience-hero">

    <div class="hero-overlay"></div>


    <div class="hero-content">

        <p class="hero-small">
            TRAVEL INSPIRATION
        </p>


        <h1>
            Discover
            <br>
            Unforgettable
            <br>
            Experiences
        </h1>


        <p class="hero-description">
            Create memories that stay with you forever.
        </p>

    </div>



    <!-- PLANE -->

    <div class="plane-path">

        <span class="plane">

            <i class="fa-solid fa-paper-plane"></i>

        </span>

    </div>

</section>



<!-- ==================================================
     SEARCH
================================================== -->

<section class="experience-search reveal">

    <div class="search-field">

        <i class="fa-solid fa-magnifying-glass"></i>

        <input
            type="text"
            placeholder="Search destination"
        >

    </div>



    <div class="search-field select-field">

        <span>
            All Categories
        </span>

        <i class="fa-solid fa-chevron-down"></i>

    </div>



    <div class="search-field select-field">

        <span>
            All Destinations
        </span>

        <i class="fa-solid fa-chevron-down"></i>

    </div>



    <button class="search-submit">

        Search

        <i class="fa-solid fa-arrow-right"></i>

    </button>

</section>



<!-- ==================================================
     CATEGORY
================================================== -->

<section class="category-section reveal">

    <div class="category-header">

        <h2>
            Find Your Perfect Experience
        </h2>

    </div>



    <div class="category-list">


        <button class="category-card active">

            <div class="category-icon">

                <i class="fa-solid fa-mountain"></i>

            </div>

            <span>
                Nature &
                <br>
                Adventure
            </span>

        </button>



        <button class="category-card">

            <div class="category-icon">

                <i class="fa-solid fa-water"></i>

            </div>

            <span>
                Beach &
                <br>
                Island
            </span>

        </button>



        <button class="category-card">

            <div class="category-icon">

                <i class="fa-solid fa-landmark"></i>

            </div>

            <span>
                Culture &
                <br>
                Experience
            </span>

        </button>



        <button class="category-card">

            <div class="category-icon">

                <i class="fa-solid fa-utensils"></i>

            </div>

            <span>
                Food &
                <br>
                Culinary
            </span>

        </button>



        <button class="category-card">

            <div class="category-icon">

                <i class="fa-solid fa-heart"></i>

            </div>

            <span>
                Romantic
                <br>
                Getaway
            </span>

        </button>



        <button class="category-card">

            <div class="category-icon">

                <i class="fa-solid fa-person-hiking"></i>

            </div>

            <span>
                Camping &
                <br>
                Hiking
            </span>

        </button>

    </div>

</section>



<!-- ==================================================
     MAIN CONTENT
================================================== -->

<main class="main-content">


<!-- ==================================================
     POPULAR EXPERIENCES
================================================== -->

<section class="popular-section reveal">

    <div class="section-heading">

        <div>

            <p class="section-label">
                TOP EXPERIENCES
            </p>

            <h2>
                Popular Experiences
            </h2>

            <p class="section-description">
                Try these amazing experiences loved by travelers around the world.
            </p>

        </div>



        <a href="#" class="view-all">

            View All Experiences

            <i class="fa-solid fa-arrow-right"></i>

        </a>

    </div>



    <div class="experience-grid">


        <!-- CARD 1 -->

        <article class="experience-card">

            <div class="experience-image">

                <img
                    src="../assets/images/home/cappadocia.jpg"
                    alt="Cappadocia Hot Air Balloon"
                >


                <span class="experience-badge">

                    <i class="fa-solid fa-fire"></i>

                    Trending

                </span>



                <button class="card-heart">

                    <i class="fa-regular fa-heart"></i>

                </button>

            </div>



            <div class="experience-info">

                <h3>
                    Hot Air Balloon Ride
                </h3>


                <p class="location">

                    <i class="fa-solid fa-location-dot"></i>

                    Cappadocia, Türkiye

                </p>



                <div class="experience-bottom">

                    <span class="rating">

                        <i class="fa-solid fa-star"></i>

                        4.9

                    </span>


                    <span>

                        From

                        <strong>
                            $120
                        </strong>

                    </span>

                </div>

            </div>

        </article>



        <!-- CARD 2 -->

        <article class="experience-card">

            <div class="experience-image">

                <img
                    src="../assets/images/home/raja-ampat.jpg"
                    alt="Raja Ampat"
                >


                <span class="experience-badge loved">

                    <i class="fa-solid fa-heart"></i>

                    Most Loved

                </span>



                <button class="card-heart">

                    <i class="fa-regular fa-heart"></i>

                </button>

            </div>



            <div class="experience-info">

                <h3>
                    Snorkeling in Paradise
                </h3>


                <p class="location">

                    <i class="fa-solid fa-location-dot"></i>

                    Raja Ampat, Indonesia

                </p>



                <div class="experience-bottom">

                    <span class="rating">

                        <i class="fa-solid fa-star"></i>

                        4.9

                    </span>


                    <span>

                        From

                        <strong>
                            $85
                        </strong>

                    </span>

                </div>

            </div>

        </article>



        <!-- CARD 3 -->

        <article class="experience-card">

            <div class="experience-image">

                <img
                    src="../assets/images/home/kyoto.jpg"
                    alt="Kyoto Cherry Blossom"
                >


                <span class="experience-badge must">

                    <i class="fa-solid fa-star"></i>

                    Must Try

                </span>



                <button class="card-heart">

                    <i class="fa-regular fa-heart"></i>

                </button>

            </div>



            <div class="experience-info">

                <h3>
                    Cherry Blossom View
                </h3>


                <p class="location">

                    <i class="fa-solid fa-location-dot"></i>

                    Kyoto, Japan

                </p>



                <div class="experience-bottom">

                    <span class="rating">

                        <i class="fa-solid fa-star"></i>

                        4.8

                    </span>


                    <span>

                        From

                        <strong>
                            $70
                        </strong>

                    </span>

                </div>

            </div>

        </article>

    </div>

</section>



<!-- ==================================================
     FEATURED EXPERIENCE
================================================== -->

<section class="featured-experience reveal">

    <img
        src="../assets/images/home/into-wild.jpg"
        alt="Live the Experience"
    >


    <div class="featured-overlay"></div>



    <div class="featured-content">

        <h2>
            Live the Experience
        </h2>


        <p>
            Collect moments, not things.
        </p>


        <a href="#">

            Explore More

            <i class="fa-solid fa-arrow-right"></i>

        </a>

    </div>

</section>



<!-- ==================================================
     TRAVEL STORIES
================================================== -->

<section class="stories-section reveal">


    <div class="stories-intro">

        <p class="section-label">
            TRAVEL STORIES
        </p>


        <h2>
            Get Inspired
        </h2>


        <p>
            Read stories, tips and travel guides from our community.
        </p>


        <a href="#" class="read-more">

            Read More

            <i class="fa-solid fa-arrow-right"></i>

        </a>

    </div>



    <div class="stories-grid">


        <article class="story-card">

            <img
                src="../assets/images/home/swiss.jpg"
                alt="Europe"
            >


            <div class="story-info">

                <h3>
                    10 Tips for Your First Trip to Europe
                </h3>


                <a href="#">

                    <i class="fa-solid fa-arrow-right"></i>

                </a>

            </div>

        </article>



        <article class="story-card">

            <img
                src="../assets/images/home/kyoto-tips.jpg"
                alt="Kyoto"
            >


            <div class="story-info">

                <h3>
                    Exploring the Hidden Gems of Asia
                </h3>


                <a href="#">

                    <i class="fa-solid fa-arrow-right"></i>

                </a>

            </div>

        </article>



        <article class="story-card">

            <img
                src="../assets/images/home/aurora.jpg"
                alt="Northern Lights"
            >


            <div class="story-info">

                <h3>
                    Chasing the Northern Lights
                </h3>


                <a href="#">

                    <i class="fa-solid fa-arrow-right"></i>

                </a>

            </div>

        </article>

    </div>

</section>

</main>



<!-- ==================================================
     CTA
================================================== -->

<section class="cta-section reveal">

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

<footer class="footer reveal">

    <div class="footer-logo">

        <img
            src="../assets/images/logo-tripora.png"
            alt="Tripora"
        >


        <p>
            Explore. Experience. Together.
        </p>

    </div>



 
<footer class="footer reveal">

    <div class="footer-logo">

        <img
            src="{{ asset('assets/images/logo-tripora.png') }}"
            alt="Tripora"
        >

        <p>
            Explore. Experience. Together.
        </p>

    </div>

    <div class="footer-links">

        <a href="{{ route('home.page') }}">Home</a>

        <a href="{{ route('destination') }}">Destinations</a>

        <a href="{{ route('experience') }}">Experiences</a>

        <a href="{{ route('promo') }}">Promo</a>

        <a href="{{ route('gallery') }}">Gallery</a>

        <a href="{{ route('contact') }}">Contact</a>

    </div>

    <div class="social">

        <i class="fa-brands fa-instagram"></i>

        <i class="fa-brands fa-youtube"></i>

        <i class="fa-brands fa-tiktok"></i>

        <i class="fa-brands fa-x-twitter"></i>

    </div>

</footer>



<!-- ==================================================
     JAVASCRIPT
================================================== -->

<script>


document.addEventListener("DOMContentLoaded", function () {

    /* ==================================================
       NAVBAR ANIMATED INDICATOR
    ================================================== */

    const navMenu = document.querySelector(".nav-menu");
    const indicator = document.querySelector(".nav-indicator");
    const navLinks = document.querySelectorAll(".nav-menu a");
    const activeNav = document.querySelector(".nav-menu a.active");

    function moveIndicator(link) {
        if (!link || !indicator || !navMenu) return;

        const menuRect = navMenu.getBoundingClientRect();
        const linkRect = link.getBoundingClientRect();

        indicator.style.left =
            `${linkRect.left - menuRect.left}px`;

        indicator.style.width =
            `${linkRect.width}px`;
    }

    if (activeNav) moveIndicator(activeNav);

    navLinks.forEach(function (link) {
        link.addEventListener("mouseenter", function () {
            moveIndicator(this);
        });
    });

    if (navMenu) {
        navMenu.addEventListener("mouseleave", function () {
            if (activeNav) moveIndicator(activeNav);
        });
    }

    window.addEventListener("resize", function () {
        if (activeNav) moveIndicator(activeNav);
    });


    /* ==================================================
       FAVORITE BUTTON
    ================================================== */

    document.querySelectorAll(".favorite-btn, .card-heart")
        .forEach(function (button) {

            button.addEventListener("click", function (event) {
                event.preventDefault();

                const icon = this.querySelector("i");

                if (icon) {
                    icon.classList.toggle("fa-regular");
                    icon.classList.toggle("fa-solid");
                }

                this.classList.toggle("liked");
            });
        });


/* ==================================================
   CATEGORY BUTTON
================================================== */

const categoryButtons =
    document.querySelectorAll(".category-card");

categoryButtons.forEach(function (button, index) {

    button.style.setProperty(
        "--delay",
        `${index * 100}ms`
    );

    button.addEventListener("click", function () {

        categoryButtons.forEach(function (item) {
            item.classList.remove("active");
        });

        this.classList.add("active");

    });

});


    /* ==================================================
       SCROLL REVEAL - EXPERIENCES
    ================================================== */

    const revealElements =
        document.querySelectorAll(".reveal");

    if ("IntersectionObserver" in window) {

        const revealObserver = new IntersectionObserver(
            function (entries, observer) {

                entries.forEach(function (entry) {

                    if (entry.isIntersecting) {

                        entry.target.classList.add("show");

                        observer.unobserve(entry.target);
                    }
                });
            },
            {
                threshold: 0.05
            }
        );

        revealElements.forEach(function (element) {
            revealObserver.observe(element);
        });

    } else {

        revealElements.forEach(function (element) {
            element.classList.add("show");
        });
    }


    /* ==================================================
       PLANE ANIMATION
    ================================================== */

    const plane = document.querySelector(".cta-plane");

    if (plane) {

        plane.animate(
            [
                {
                    transform:
                        "translateX(-20px) translateY(8px) rotate(-25deg)"
                },
                {
                    transform:
                        "translateX(20px) translateY(-8px) rotate(-25deg)"
                },
                {
                    transform:
                        "translateX(-20px) translateY(8px) rotate(-25deg)"
                }
            ],
            {
                duration: 4000,
                iterations: Infinity,
                easing: "ease-in-out"
            }
        );
    }

});


</script>

</body>

</html>