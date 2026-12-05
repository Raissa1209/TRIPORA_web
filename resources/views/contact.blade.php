<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tripora - Contact Us</title>

    <link rel="stylesheet" href="{{ asset('css/contact.css') }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

    <!-- NAVBAR -->
    <header class="navbar">
        <a href="{{ url('/home') }}" class="logo">
            <img src="{{ asset('assets/images/logo-tripora.png') }}" alt="Tripora">
        </a>

        <nav class="nav-menu">
            <a href="{{ url('/home') }}">Home</a>
            <a href="{{ url('/destination') }}">Destinations</a>
            <a href="{{ url('/experience') }}">Experiences</a>
            <a href="{{ url('/promo') }}">Promo</a>
            <a href="{{ url('/gallery') }}">Gallery</a>
            <a href="{{ url('/contact') }}" class="active">Contact</a>
        </nav>

        <div class="nav-right">
            <button class="nav-icon" aria-label="Search">
                <i class="fa-solid fa-magnifying-glass"></i>
            </button>

            <button class="nav-icon" aria-label="Favorites">
                <i class="fa-regular fa-heart"></i>
            </button>

            <a href="{{ url('/destination') }}" class="nav-explore">
                Explore More
                <i class="fa-solid fa-arrow-right"></i>
            </a>

            <a href="{{ route('account') }}" class="profile">

    <img
        src="../assets/images/profile.png"
        alt="Profile"
    >

</a>
        </div>
    </header>


    <!-- HERO -->
    <section class="contact-hero">

        <div class="hero-overlay"></div>

        <div class="hero-content reveal">
            <p class="hero-label">CONTACT TRIPORA</p>

            <h1>
                We'd Love to<br>
                Hear From You
            </h1>

            <p class="hero-description">
                Have a question, need assistance, or just<br>
                want to say hello? We're here for you.
            </p>
        </div>

    </section>


    <!-- CONTACT INFORMATION -->
    <section class="contact-info reveal">

        <div class="info-card">
            <div class="info-icon">
                <i class="fa-regular fa-envelope"></i>
            </div>

            <div>
                <span>Email Us</span>
                <p>hello@tripora.com</p>
            </div>
        </div>

        <div class="info-card">
            <div class="info-icon">
                <i class="fa-solid fa-phone"></i>
            </div>

            <div>
                <span>Call Us</span>
                <p>+62 859 7031 1962</p>
            </div>
        </div>

        <div class="info-card">
            <div class="info-icon">
                <i class="fa-solid fa-location-dot"></i>
            </div>

            <div>
                <span>Our Office</span>
                <p>Jl. Perjalanan No. 11</p>
            </div>
        </div>

        <div class="info-card">
            <div class="info-icon">
                <i class="fa-regular fa-clock"></i>
            </div>

            <div>
                <span>Business Hours</span>
                <p>Mon - Fri, 09:00 - 18:00 (SGT)</p>
            </div>
        </div>

    </section>


    <!-- CONTACT FORM -->
    <main class="contact-main">

        <section class="message-section reveal">

            <div class="section-label">
                SEND US A MESSAGE
                <span></span>
            </div>

            <div class="section-heading">
                <h2>Let's Plan Your Next Adventure Together</h2>

                <p>
                    Fill out the form below and we'll get back to you as soon as possible.
                </p>
            </div>

            <form class="contact-form" id="contactForm">

                <div class="form-field">
                    <i class="fa-regular fa-user"></i>
                    <input type="text" name="name" placeholder="Your Name" required>
                </div>

                <div class="form-field">
                    <i class="fa-regular fa-paper-plane"></i>
                    <input type="email" name="email" placeholder="Your Email" required>
                </div>

                <div class="form-field">
                    <i class="fa-solid fa-pen"></i>
                    <input type="text" name="message" placeholder="Your Message" required>
                </div>

                <div class="form-field">
                    <i class="fa-solid fa-flag"></i>
                    <input type="text" name="subject" placeholder="Subject" required>
                </div>

                <button type="submit" class="send-btn">
                    Send Message
                    <i class="fa-solid fa-angle-right"></i>
                </button>

            </form>

        </section>


        <!-- FAQ -->
        <section class="faq-section reveal">

            <div class="section-label">
                FAQ
                <span></span>
            </div>

            <div class="faq-heading">
                <h2>Frequently Asked Questions</h2>
                <p>Find quick answers to common questions about Tripora.</p>
            </div>

            <div class="faq-list">

                <div class="faq-item">
                    <button class="faq-question">
                        <span>How do I book a trip on Tripora?</span>
                        <i class="fa-solid fa-plus"></i>
                    </button>

                    <div class="faq-answer">
                        <p>
                            Browse your favorite destinations, choose your preferred
                            travel experience, and follow the booking steps provided
                            on Tripora.
                        </p>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-question">
                        <span>Can I cancel or change my booking?</span>
                        <i class="fa-solid fa-plus"></i>
                    </button>

                    <div class="faq-answer">
                        <p>
                            Booking changes and cancellations depend on the terms
                            and conditions of each selected service.
                        </p>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-question">
                        <span>Are the prices on Tripora accurate?</span>
                        <i class="fa-solid fa-plus"></i>
                    </button>

                    <div class="faq-answer">
                        <p>
                            We aim to display the latest available prices.
                            However, prices may change depending on the provider
                            and booking date.
                        </p>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-question">
                        <span>Do you offer travel insurance?</span>
                        <i class="fa-solid fa-plus"></i>
                    </button>

                    <div class="faq-answer">
                        <p>
                            Please check the details of each travel service
                            to see whether insurance options are available.
                        </p>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-question">
                        <span>How can I contact customer support?</span>
                        <i class="fa-solid fa-plus"></i>
                    </button>

                    <div class="faq-answer">
                        <p>
                            You can reach our team through the email address
                            or phone number displayed above.
                        </p>
                    </div>
                </div>

            </div>

        </section>


        <!-- MAP -->
        <section class="map-section reveal">

            <iframe
                src="https://www.openstreetmap.org/export/embed.html?bbox=115.15%2C-8.75%2C115.27%2C-8.62&layer=mapnik"
                loading="lazy"
                title="Tripora location map">
            </iframe>

            <div class="map-label">
                <i class="fa-solid fa-location-dot"></i>
                Explore Our Location
            </div>

        </section>


        <!-- NEWSLETTER CTA -->
        <section class="contact-cta reveal">

            <div class="cta-overlay"></div>

            <div class="cta-content">
                <div class="cta-icon">
                    <i class="fa-regular fa-paper-plane"></i>
                </div>

                <h2>Follow Our Journey</h2>

                <p>
                    Get the latest travel inspiration,<br>
                    promo, and more.
                </p>
            </div>

            <form class="cta-form" id="newsletterForm">
                <input type="email" placeholder="Enter your email address" required>

                <button type="submit">
                    Search
                    <i class="fa-solid fa-arrow-right"></i>
                </button>
            </form>

        </section>

    </main>


    <!-- FOOTER -->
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
                <a href="{{ url('/experience') }}">Experience</a>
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


    <!-- JAVASCRIPT -->
    <script>

        // SCROLL REVEAL
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('show');
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.12
        });

        document.querySelectorAll('.reveal').forEach(element => {
            observer.observe(element);
        });


        // FAQ ACCORDION
        const faqItems = document.querySelectorAll('.faq-item');

        faqItems.forEach(item => {
            const question = item.querySelector('.faq-question');

            question.addEventListener('click', () => {

                const isActive = item.classList.contains('active');

                faqItems.forEach(faq => {
                    faq.classList.remove('active');
                });

                if (!isActive) {
                    item.classList.add('active');
                }

            });
        });


        // CONTACT FORM DEMO
        document.getElementById('contactForm').addEventListener('submit', function(event) {
            event.preventDefault();

            alert('Thank you! Your message has been received.');

            this.reset();
        });


        // NEWSLETTER DEMO
        document.getElementById('newsletterForm').addEventListener('submit', function(event) {
            event.preventDefault();

            alert('Thank you for joining Tripora!');

            this.reset();
        });

    </script>

</body>
</html>
