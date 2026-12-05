
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tripora - Destinations</title>

    <link rel="stylesheet" href="{{ asset('css/destination.css') }}">
</head>

<body>

    <!-- NAVBAR -->
    <header class="navbar">

        <a href="{{ route('home.page') }}" class="logo-area">
            <img src="{{ asset('assets/images/logo-tripora.png') }}" alt="Tripora Logo">
        </a>

        <nav class="nav-menu">
            <a href="{{ route('home.page') }}">Home</a>
            <a href="{{ route('destination') }}" class="active">Destinations</a>
            <a href="{{ route('experience') }}">Experiences</a>
            <a href="{{ route('promo') }}">Promo</a>
            <a href="{{ route('gallery') }}">Gallery</a>
            <a href="{{ route('contact') }}">Contact</a>
            <span class="nav-indicator"></span>
        </nav>

        <div class="nav-right">
            <div class="search-small">
                <span>⌕</span>
                <input type="text" placeholder="Search">
            </div>

            <a href="{{ route('wishlist') }}" class="favorite-btn">♡</a>

            <a href="{{ route('account') }}" class="profile">
                <img src="{{ asset('assets/images/profile.png') }}" alt="Profile">
            </a>
        </div>

    </header>


    <!-- HERO -->
    <section class="destination-hero">

        <div class="hero-overlay"></div>

        <div class="hero-content">
            <p class="hero-small">EXPLORE THE WORLD</p>

            <h1>
                Discover<br>
                Your Next Destination
            </h1>

            <p class="hero-description">
                From iconic landmarks to hidden gems,<br>
                find the perfect place for your next journey.
            </p>
        </div>

        <!-- SEARCH -->
        <div class="destination-search">

            <div class="search-item">
                <span>⌕</span>
                <input type="text" id="destinationSearch" placeholder="Search destination">
            </div>

            <div class="search-item">
                <span>📍</span>
                <button type="button">All Countries</button>
            </div>

            <div class="search-item">
                <span>▦</span>
                <button type="button">All Categories</button>
            </div>

            <button type="button" class="search-button" id="searchButton">
                Search →
            </button>

        </div>

    </section>


    <!-- MAIN -->
    <main class="destination-main">

        <!-- CONTINENT FILTER -->
        <section class="continent-filter">

            <button type="button" class="continent active" data-continent="all">🌐 All</button>
            <button type="button" class="continent" data-continent="asia">🏯 Asia</button>
            <button type="button" class="continent" data-continent="europe">🗼 Europe</button>
            <button type="button" class="continent" data-continent="america">🗽 America</button>
            <button type="button" class="continent" data-continent="africa">🏔 Africa</button>
            <button type="button" class="continent" data-continent="oceania">🌊 Oceania</button>

        </section>


        <!-- POPULAR DESTINATIONS -->
        <section class="popular-section">

            <div class="section-heading">
                <div>
                    <p class="section-label">POPULAR DESTINATIONS</p>
                    <h2>Top Destinations Right Now</h2>
                </div>

                <a href="#destination-list" class="see-all">
                    See All Destinations →
                </a>
            </div>


            <div class="destination-grid" id="destination-list">

                <!-- BALI -->
                <article class="destination-card" data-continent="asia" data-name="bali indonesia">

                    <a href="{{ route('booking') }}" class="card-image">
                        <img src="{{ asset('assets/images/home/bali .jpg') }}" alt="Bali">
                    </a>

                    <button type="button" class="card-heart" aria-label="Add Bali to wishlist">♡</button>

                    <div class="card-info">
                        <div>
                            <h3>📍 Bali</h3>
                            <p>Indonesia</p>
                        </div>

                        <div class="card-rating">★ <span>4.9</span></div>
                    </div>

                </article>


                <!-- TOKYO -->
                <article class="destination-card" data-continent="asia" data-name="tokyo japan">

                    <a href="{{ route('booking') }}" class="card-image">
                        <img src="{{ asset('assets/images/home/kyoto-tips.jpg') }}" alt="Tokyo">
                    </a>

                    <button type="button" class="card-heart" aria-label="Add Tokyo to wishlist">♡</button>

                    <div class="card-info">
                        <div>
                            <h3>📍 Tokyo</h3>
                            <p>Japan</p>
                        </div>

                        <div class="card-rating">★ <span>4.8</span></div>
                    </div>

                </article>


                <!-- PARIS -->
                <article class="destination-card" data-continent="europe" data-name="paris france">

                    <a href="{{ route('booking') }}" class="card-image">
                        <img src="{{ asset('assets/images/home/paris.jpg') }}" alt="Paris">
                    </a>

                    <button type="button" class="card-heart" aria-label="Add Paris to wishlist">♡</button>

                    <div class="card-info">
                        <div>
                            <h3>📍 Paris</h3>
                            <p>France</p>
                        </div>

                        <div class="card-rating">★ <span>4.9</span></div>
                    </div>

                </article>


                <!-- SANTORINI -->
                <article class="destination-card" data-continent="europe" data-name="santorini greece">

                    <a href="{{ route('booking') }}" class="card-image">
                        <img src="{{ asset('assets/images/home/santorini-land.jpe') }}" alt="Santorini">
                    </a>

                    <button type="button" class="card-heart" aria-label="Add Santorini to wishlist">♡</button>

                    <div class="card-info">
                        <div>
                            <h3>📍 Santorini</h3>
                            <p>Greece</p>
                        </div>

                        <div class="card-rating">★ <span>4.8</span></div>
                    </div>

                </article>


                <!-- SWITZERLAND -->
                <article class="destination-card" data-continent="europe" data-name="switzerland">

                    <a href="{{ route('booking') }}" class="card-image">
                        <img src="{{ asset('assets/images/home/swiss.jpg') }}" alt="Switzerland">
                    </a>

                    <button type="button" class="card-heart" aria-label="Add Switzerland to wishlist">♡</button>

                    <div class="card-info">
                        <div>
                            <h3>📍 Switzerland</h3>
                            <p>Europe</p>
                        </div>

                        <div class="card-rating">★ <span>4.9</span></div>
                    </div>

                </article>


                <!-- NEW YORK -->
                <article class="destination-card" data-continent="america" data-name="new york usa">

                    <a href="{{ route('booking') }}" class="card-image">
                        <img src="{{ asset('assets/images/home/new-york.jpg') }}" alt="New York">
                    </a>

                    <button type="button" class="card-heart" aria-label="Add New York to wishlist">♡</button>

                    <div class="card-info">
                        <div>
                            <h3>📍 New York</h3>
                            <p>USA</p>
                        </div>

                        <div class="card-rating">★ <span>4.8</span></div>
                    </div>

                </article>


                <!-- RIO DE JANEIRO -->
                <article class="destination-card" data-continent="america" data-name="rio de janeiro brazil">

                    <a href="{{ route('booking') }}" class="card-image">
                        <img src="{{ asset('assets/images/home/rio.jpg') }}" alt="Rio de Janeiro">
                    </a>

                    <button type="button" class="card-heart" aria-label="Add Rio to wishlist">♡</button>

                    <div class="card-info">
                        <div>
                            <h3>📍 Rio de Janeiro</h3>
                            <p>Brazil</p>
                        </div>

                        <div class="card-rating">★ <span>4.7</span></div>
                    </div>

                </article>


                <!-- TAJ MAHAL -->
                <article class="destination-card" data-continent="asia" data-name="taj mahal india">

                    <a href="{{ route('booking') }}" class="card-image">
                        <img src="{{ asset('assets/images/home/taj-mahal.jpg') }}" alt="Taj Mahal">
                    </a>

                    <button type="button" class="card-heart" aria-label="Add Taj Mahal to wishlist">♡</button>

                    <div class="card-info">
                        <div>
                            <h3>📍 Taj Mahal</h3>
                            <p>India</p>
                        </div>

                        <div class="card-rating">★ <span>4.9</span></div>
                    </div>

                </article>


                <!-- BOROBUDUR -->
                <article class="destination-card" data-continent="asia" data-name="borobudur indonesia">

                    <a href="{{ route('booking') }}" class="card-image">
                        <img src="{{ asset('assets/images/home/borobudur.jpg') }}" alt="Borobudur">
                    </a>

                    <button type="button" class="card-heart" aria-label="Add Borobudur to wishlist">♡</button>

                    <div class="card-info">
                        <div>
                            <h3>📍 Borobudur</h3>
                            <p>Indonesia</p>
                        </div>

                        <div class="card-rating">★ <span>4.8</span></div>
                    </div>

                </article>

            </div>

        </section>


        <!-- EXPLORE BY CONTINENT -->
        <section class="continent-section">

            <div class="section-heading">
                <div>
                    <p class="section-label">EXPLORE BY CONTINENT</p>
                    <h2>Find Destinations Across the Globe</h2>
                </div>
            </div>

            <div class="continent-grid">

                <div class="continent-card">
                    <img src="{{ asset('assets/images/home/asia.jpg') }}" alt="Asia">
                    <span>Asia</span>
                </div>

                <div class="continent-card">
                    <img src="{{ asset('assets/images/home/europe.webp') }}" alt="Europe">
                    <span>Europe</span>
                </div>

                <div class="continent-card">
                    <img src="{{ asset('assets/images/home/america.jpg') }}" alt="America">
                    <span>America</span>
                </div>

                <div class="continent-card">
                    <img src="{{ asset('assets/images/home/africa.jpg') }}" alt="Africa">
                    <span>Africa</span>
                </div>

                <div class="continent-card">
                    <img src="{{ asset('assets/images/home/oceania.jpg') }}" alt="Oceania">
                    <span>Oceania</span>
                </div>

            </div>

        </section>


        <!-- SPECIAL OFFER -->
        <section class="special-offer">

            <img src="{{ asset('assets/images/home/airport.jpe') }}" alt="Travel Offer">

            <div class="offer-overlay"></div>

            <div class="offer-content">
                <p>✈ SPECIAL TRAVEL OFFER</p>
                <h2>Plan Your Dream Trip Today</h2>
                <span>Get exclusive deals and make your travel more affordable.</span>
                <a href="{{ route('promo') }}">View Promo →</a>
            </div>

        </section>

    </main>


    <!-- FOOTER -->
    <footer class="footer">

        <div class="footer-logo">
            <img src="{{ asset('assets/images/logo-tripora.png') }}" alt="Tripora">
            <p>Explore. Experience. Together.</p>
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
            <span>◎</span>
            <span>▶</span>
            <span>♪</span>
            <span>X</span>
        </div>

    </footer>


    <script>
        document.addEventListener("DOMContentLoaded", function () {

            // NAVBAR INDICATOR
            const navMenu = document.querySelector(".nav-menu");
            const navLinks = document.querySelectorAll(".nav-menu a");
            const indicator = document.querySelector(".nav-indicator");

            if (navMenu && indicator && navLinks.length) {
                const activeLink = navMenu.querySelector("a.active");

                function moveIndicator(link) {
                    if (!link) return;

                    indicator.style.left = link.offsetLeft + "px";
                    indicator.style.width = link.offsetWidth + "px";
                }

                moveIndicator(activeLink);

                navLinks.forEach(link => {
                    link.addEventListener("mouseenter", () => moveIndicator(link));
                });

                navMenu.addEventListener("mouseleave", () => moveIndicator(activeLink));
                window.addEventListener("resize", () => moveIndicator(activeLink));
            }


            // ANIMASI SCROLL
            const animatedElements = document.querySelectorAll(
                ".destination-card, .continent-card, .special-offer"
            );

            if ("IntersectionObserver" in window) {
                const observer = new IntersectionObserver(entries => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add("show");
                            observer.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.1 });

                animatedElements.forEach(element => observer.observe(element));
            } else {
                animatedElements.forEach(element => element.classList.add("show"));
            }


            // FILTER CONTINENT
            const continentButtons = document.querySelectorAll(".continent");
            const destinationCards = document.querySelectorAll(".destination-card");

            continentButtons.forEach(button => {
                button.addEventListener("click", function () {
                    continentButtons.forEach(item => item.classList.remove("active"));
                    this.classList.add("active");

                    const selected = this.dataset.continent;

                    destinationCards.forEach(card => {
                        const matches = selected === "all" || card.dataset.continent === selected;
                        card.style.display = matches ? "" : "none";
                    });
                });
            });


            // SEARCH DESTINATION
            const searchInput = document.getElementById("destinationSearch");
            const searchButton = document.getElementById("searchButton");

            function searchDestinations() {
                const keyword = searchInput.value.toLowerCase().trim();

                destinationCards.forEach(card => {
                    const name = card.dataset.name.toLowerCase();
                    card.style.display = name.includes(keyword) ? "" : "none";
                });
            }

            searchButton.addEventListener("click", searchDestinations);

            searchInput.addEventListener("keydown", function (event) {
                if (event.key === "Enter") searchDestinations();
            });


            // FAVORITE BUTTON VISUAL
            document.querySelectorAll(".card-heart").forEach(button => {
                button.addEventListener("click", function (event) {
                    event.preventDefault();
                    this.classList.toggle("liked");
                    this.textContent = this.classList.contains("liked") ? "♥" : "♡";
                });
            });

        });
    </script>

</body>
</html>
