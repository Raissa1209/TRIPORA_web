<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tripora - Gallery</title>

    <link rel="stylesheet" href="{{ asset('css/gallery.css') }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

    <!-- ================= NAVBAR ================= -->
    <header class="navbar">
        <a href="{{ url('/home') }}" class="logo">
            <img src="{{ asset('assets/images/logo-tripora.png') }}" alt="Tripora">
        </a>

        <nav class="nav-menu">
            <a href="{{ url('/home') }}">Home</a>
            <a href="{{ url('/destination') }}">Destinations</a>
            <a href="{{ url('/experience') }}">Experiences</a>
            <a href="{{ url('/promo') }}">Promo</a>
            <a href="{{ url('/gallery') }}" class="active">Gallery</a>
            <a href="{{ url('/contact') }}">Contact</a>
        </nav>

        <div class="nav-right">
            <div class="nav-search">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" placeholder="Search">
            </div>

            <button class="favorite-btn" aria-label="Favorites">
                <i class="fa-regular fa-heart"></i>
            </button>

            <a href="{{ route('account') }}" class="profile">

    <img
        src="../assets/images/profile.png"
        alt="Profile"
    >

</a>
        </div>
    </header>


    <section class="gallery-hero">

    <img
        src="{{ asset('assets/images/home/prambanan-hero.jpe') }}"
        alt="Prambanan hero"
        class="hero-bg"
    >

    <div class="hero-overlay"></div>

    <div class="hero-content reveal">
        <p class="hero-label">TRAVEL GALLERY</p>

        <h1>
            Capture the<br>
            World with<br>
            Tripora
        </h1>

        <p class="hero-description">
            Explore stunning destinations and gather<br>
            inspiration for your next journey.
        </p>
    </div>

</section>


    <!-- ================= CATEGORY ================= -->
    <section class="gallery-filter reveal">

        <button class="filter-btn active">Hotel Deals</button>
        <button class="filter-btn">Hotel Deals</button>
        <button class="filter-btn">Hotel Deals</button>
        <button class="filter-btn">Hotel Deals</button>
        <button class="filter-btn">Hotel Deals</button>
        <button class="filter-btn">Hotel Deals</button>

    </section>


    <!-- ================= GALLERY ================= -->
    <main class="gallery-main">

        <div class="gallery-heading reveal">
            <div class="heading-label">
                <span></span>
                OUR GALLERY
                <span></span>
            </div>

            <h2>Beautiful Places, Unforgettable Moments</h2>

            <p>
                Discover breathtaking views from around the world.
            </p>
        </div>


        <!-- PHOTO GRID -->
        <div class="gallery-grid">

            <div class="gallery-item item-one reveal">
                <img src="{{ asset('assets/images/home/paris.jpg') }}" alt="Eiffel Tower Paris">
                <div class="photo-overlay">
                    <span>Paris, France</span>
                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                </div>
            </div>

            <div class="gallery-item item-two reveal">
                <img src="{{ asset('assets/images/home/bali.jpg') }}" alt="Bali Beach">
                <div class="photo-overlay">
                    <span>Bali, Indonesia</span>
                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                </div>
            </div>

            <div class="gallery-item item-three reveal">
                <img src="{{ asset('assets/images/home/kyoto.jpe') }}" alt="Mount Fuji Japan">
                <div class="photo-overlay">
                    <span>Mount Fuji, Japan</span>
                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                </div>
            </div>

            <div class="gallery-item item-four reveal">
                <img src="{{ asset('assets/images/home/santorini-land.jpe') }}" alt="Santorini Greece">
                <div class="photo-overlay">
                    <span>Santorini, Greece</span>
                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                </div>
            </div>

            <div class="gallery-item item-five reveal">
                <img src="{{ asset('assets/images/home/maldives.jpe') }}" alt="Maldives Resort">
                <div class="photo-overlay">
                    <span>Maldives</span>
                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                </div>
            </div>

            <div class="gallery-item item-six reveal">
                <img src="{{ asset('assets/images/home/venice-italy.jpe') }}" alt="Venice Italy">
                <div class="photo-overlay">
                    <span>Venice, Italy</span>
                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                </div>
            </div>

            <div class="gallery-item item-seven reveal">
                <img src="{{ asset('assets/images/home/borobudur.jpg') }}" alt="Borobudur Temple">
                <div class="photo-overlay">
                    <span>Borobudur, Indonesia</span>
                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                </div>
            </div>

        </div>


        <div class="load-more-wrap reveal">
            <button class="load-more">
                Load More Photos
                <i class="fa-solid fa-arrow-down"></i>
            </button>
        </div>


        <!-- ================= CTA ================= -->
<section class="gallery-cta reveal">

    <!-- GAMBAR BACKGROUND -->
    <img
        src="{{ asset('assets/images/home/airport.jpe') }}"
        alt="Travel Adventure"
        class="cta-bg"
    >

    <div class="cta-overlay"></div>

    <div class="cta-content">
        <h2>Plan Your Next Adventure</h2>

        <p>
            Let the beauty of the world guide you.
        </p>

        <a href="{{ url('/destination') }}">
            Explore Destinations
            <i class="fa-solid fa-arrow-right"></i>
        </a>
    </div>

</section>


    <!-- ================= NEWSLETTER ================= -->
    <section class="newsletter-section">

        <div class="palm palm-left"></div>
        <div class="palm palm-right"></div>

        <div class="newsletter-box reveal">

            <div class="newsletter-text">
                <h3>Join Our Newsletter</h3>
                <p>Get the latest travel inspiration and exclusive offers.</p>
            </div>

            <form class="newsletter-form">
                <input type="email" placeholder="Enter your email address" required>

                <button type="submit">
                    Subscribe
                    <i class="fa-solid fa-arrow-right"></i>
                </button>
            </form>

        </div>

    </section>


    <!-- ================= FOOTER ================= -->
    <footer class="footer">

        <div class="footer-main">

            <div class="footer-brand">
                <img src="{{ asset('assets/images/logo-tripora.png') }}" alt="Tripora">

                <p>Explore. Experience. Together.</p>
            </div>

            <div class="footer-divider"></div>

            <nav class="footer-links">
                <a href="{{ url('/home') }}">Home</a>
                <a href="{{ url('/destination') }}">Destinations</a>
                <a href="{{ url('/experience') }}">Experiences</a>
                <a href="{{ url('/promo') }}">Promo</a>
                <a href="{{ url('/gallery') }}">Gallery</a>
                <a href="{{ url('/contact') }}">Contact</a>
            </nav>

            <div class="footer-social">
                <a href="#"><i class="fa-brands fa-instagram"></i></a>
                <a href="#"><i class="fa-brands fa-youtube"></i></a>
                <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="#"><i class="fa-brands fa-x-twitter"></i></a>
            </div>

        </div>

        <div class="footer-bottom">
            © 2026 Tripora. All rights reserved.
        </div>

    </footer>


    <!-- ================= JAVASCRIPT ================= -->
    <script>
        // Reveal animation saat elemen masuk layar
        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('show');
                    revealObserver.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.12
        });

        document.querySelectorAll('.reveal').forEach(element => {
            revealObserver.observe(element);
        });


        // Filter kategori
        const filterButtons = document.querySelectorAll('.filter-btn');

        filterButtons.forEach(button => {
            button.addEventListener('click', () => {
                filterButtons.forEach(item => item.classList.remove('active'));
                button.classList.add('active');
            });
        });


        // Load More Photos
        const loadMoreButton = document.querySelector('.load-more');

        loadMoreButton.addEventListener('click', () => {
            loadMoreButton.innerHTML =
                'More Photos Coming Soon <i class="fa-solid fa-check"></i>';

            loadMoreButton.disabled = true;
        });


        // Newsletter demo
        document.querySelector('.newsletter-form').addEventListener('submit', function(event) {
            event.preventDefault();
            alert('Thank you for subscribing to Tripora!');
            this.reset();
        });
    </script>

</body>
</html>