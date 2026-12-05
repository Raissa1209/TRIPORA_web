document.addEventListener("DOMContentLoaded", function () {

    const loadingProgress = document.querySelector(".loading-progress");

    // Jalankan animasi loading
    if (loadingProgress) {
        loadingProgress.style.width = "100%";
    }

    // Setelah splash selesai, masuk ke halaman Login
    setTimeout(function () {
        window.location.href = "login.html";
    }, 2500);

});