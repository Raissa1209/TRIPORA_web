document.addEventListener("DOMContentLoaded", function () {

    // ==========================================
    // ACCOUNT MENU
    // ==========================================

    const menuItems = document.querySelectorAll(".account-menu-item");
    const pages = document.querySelectorAll(".account-page");


    // ==========================================
    // FUNCTION UNTUK MEMBUKA PAGE
    // ==========================================

    function showPage(pageName) {

        // Sembunyikan semua halaman
        pages.forEach(function (page) {

            page.classList.remove("active-page");

        });


        // Hapus active dari semua menu
        menuItems.forEach(function (item) {

            item.classList.remove("active");

        });


        // Tampilkan halaman yang dipilih
        const selectedPage =
            document.getElementById(pageName);

        if (selectedPage) {

            selectedPage.classList.add("active-page");

        }


        // Aktifkan menu yang dipilih
        const selectedMenu =
            document.querySelector(
                `.account-menu-item[data-page="${pageName}"]`
            );

        if (selectedMenu) {

            selectedMenu.classList.add("active");

        }


        // Scroll kembali ke atas content
        window.scrollTo({
            top: 0,
            behavior: "smooth"
        });

    }


    // ==========================================
    // KLIK ACCOUNT MENU
    // ==========================================

    menuItems.forEach(function (item) {

        item.addEventListener("click", function () {

            const pageName =
                this.getAttribute("data-page");

            showPage(pageName);

        });

    });


    // ==========================================
    // SEE ALL BUTTON
    // ==========================================

    const seeAllButtons =
        document.querySelectorAll(".see-all");

    seeAllButtons.forEach(function (button) {

        button.addEventListener("click", function () {

            const pageName =
                this.getAttribute("data-page");

            showPage(pageName);

        });

    });


    // ==========================================
    // LOGOUT CONFIRMATION
    // ==========================================

    const logoutConfirm =
        document.querySelector(".logout-confirm");

    if (logoutConfirm) {

        logoutConfirm.addEventListener("click", function () {

            // Kembali ke halaman login
            window.location.href = "login.html";

        });

    }


    // ==========================================
    // LOGOUT CANCEL
    // ==========================================

    const logoutCancel =
        document.querySelector(".logout-cancel");

    if (logoutCancel) {

        logoutCancel.addEventListener("click", function () {

            showPage("profile");

        });

    }


    // ==========================================
    // PROFILE TOP BUTTON
    // ==========================================

    const profileTop =
        document.querySelector(".profile-top");

    if (profileTop) {

        profileTop.addEventListener("click", function () {

            showPage("profile");

        });

    }


    // ==========================================
    // FAVORITE TOP BUTTON
    // ==========================================

    const favoriteTop =
        document.querySelector(".favorite-top");

    if (favoriteTop) {

        favoriteTop.addEventListener("click", function () {

            showPage("wishlist");

        });

    }


});
/* ==================================================
   NAVBAR MOVING INDICATOR
================================================== */

document.addEventListener("DOMContentLoaded", function () {

    const navMenu = document.querySelector(".nav-menu");
    const navIndicator = document.querySelector(".nav-indicator");
    const navLinks = document.querySelectorAll(".nav-menu a");

    if (!navMenu || !navIndicator || navLinks.length === 0) {
        return;
    }


    /* ----------------------------------------------
       PINDAHKAN GARIS KE MENU
    ---------------------------------------------- */

    function moveIndicator(link) {

        const menuRect = navMenu.getBoundingClientRect();
        const linkRect = link.getBoundingClientRect();

        const left =
            linkRect.left -
            menuRect.left;

        navIndicator.style.left = `${left}px`;

        navIndicator.style.width =
            `${linkRect.width}px`;
    }


    /* ----------------------------------------------
       SAAT CURSOR MASUK KE MENU
    ---------------------------------------------- */

    navLinks.forEach(function (link) {

        link.addEventListener("mouseenter", function () {

            moveIndicator(this);

        });

    });


    /* ----------------------------------------------
       SAAT CURSOR KELUAR DARI NAVBAR
       KEMBALI KE MENU AKTIF
    ---------------------------------------------- */

    navMenu.addEventListener("mouseleave", function () {

        const currentPage =
            window.location.pathname
                .split("/")
                .pop()
                .toLowerCase();

        let activeLink = null;


        navLinks.forEach(function (link) {

            const href =
                link.getAttribute("href")
                    .split("/")
                    .pop()
                    .toLowerCase();

            if (href === currentPage) {
                activeLink = link;
            }

        });


        if (activeLink) {

            moveIndicator(activeLink);

        } else {

            navIndicator.style.width = "0";

        }

    });


    /* ----------------------------------------------
       POSISI AWAL
    ---------------------------------------------- */

    const currentPage =
        window.location.pathname
            .split("/")
            .pop()
            .toLowerCase();

    let activeLink = null;


    navLinks.forEach(function (link) {

        const href =
            link.getAttribute("href")
                .split("/")
                .pop()
                .toLowerCase();

        if (href === currentPage) {
            activeLink = link;
        }

    });


    if (activeLink) {

        moveIndicator(activeLink);

    }

});