/* =========================================================
   TRIPORA GLOBAL ANIMATION JS
========================================================= */

document.addEventListener("DOMContentLoaded", () => {

    /* =====================================================
       SCROLL REVEAL
    ===================================================== */

    const revealElements = document.querySelectorAll(
        ".reveal, .reveal-left, .reveal-right, .reveal-scale, .stagger"
    );

    const revealObserver = new IntersectionObserver(
        (entries) => {

            entries.forEach((entry) => {

                if (entry.isIntersecting) {

                    entry.target.classList.add("active");

                    revealObserver.unobserve(entry.target);

                }

            });

        },
        {
            threshold: 0.12
        }
    );


    revealElements.forEach((element) => {
        revealObserver.observe(element);
    });


    /* =====================================================
       HEART BUTTON
    ===================================================== */

    document.querySelectorAll(".card-heart").forEach((button) => {

        button.addEventListener("click", function (e) {

            e.preventDefault();

            this.classList.toggle("liked");

            const icon = this.querySelector("i");

            if (icon) {

                if (this.classList.contains("liked")) {

                    icon.classList.remove("fa-regular");

                    icon.classList.add("fa-solid");

                } else {

                    icon.classList.remove("fa-solid");

                    icon.classList.add("fa-regular");

                }

            }

        });

    });


    /* =====================================================
       PROFILE CLICK
    ===================================================== */

    document.querySelectorAll(".profile").forEach((profile) => {

        profile.addEventListener("click", function () {

            this.classList.add("profile-click");

            setTimeout(() => {

                this.classList.remove("profile-click");

            }, 400);

        });

    });


    /* =====================================================
       PAGE TRANSITION
    ===================================================== */

    document.querySelectorAll("a").forEach((link) => {

        const href = link.getAttribute("href");

        if (
            !href ||
            href.startsWith("#") ||
            href.startsWith("javascript:") ||
            href.startsWith("mailto:") ||
            href.startsWith("tel:") ||
            link.target === "_blank"
        ) {
            return;
        }


        link.addEventListener("click", function (e) {

            const destination =
                this.href;

            if (
                destination &&
                destination !== window.location.href
            ) {

                e.preventDefault();

                document.body.classList.add("page-exit");

                setTimeout(() => {

                    window.location.href =
                        destination;

                }, 350);

            }

        });

    });


    /* =====================================================
       BUTTON RIPPLE
    ===================================================== */

    document.querySelectorAll(
        ".btn, .search-submit, .view-all, button"
    ).forEach((button) => {

        button.addEventListener("click", function (e) {

            const ripple =
                document.createElement("span");

            ripple.classList.add("ripple");

            const rect =
                this.getBoundingClientRect();

            const size =
                Math.max(
                    rect.width,
                    rect.height
                );

            ripple.style.width =
                size + "px";

            ripple.style.height =
                size + "px";

            ripple.style.left =
                (e.clientX - rect.left - size / 2) + "px";

            ripple.style.top =
                (e.clientY - rect.top - size / 2) + "px";

            this.appendChild(ripple);


            setTimeout(() => {
                ripple.remove();
            }, 600);

        });

    });


    /* =====================================================
       SPLASH SCREEN
    ===================================================== */

    const splash =
        document.querySelector(".splash-screen");


    if (splash) {

        setTimeout(() => {

            splash.classList.add("hide");

        }, 1800);

    }


    /* =====================================================
       NAVBAR SCROLL EFFECT
    ===================================================== */

    const navbar =
        document.querySelector(".navbar");


    if (navbar) {

        window.addEventListener(
            "scroll",
            () => {

                if (window.scrollY > 50) {

                    navbar.classList.add("navbar-scrolled");

                } else {

                    navbar.classList.remove(
                        "navbar-scrolled"
                    );

                }

            }
        );

    }

});