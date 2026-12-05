
document.addEventListener("DOMContentLoaded", function () {

    const form = document.getElementById("bookingForm");

    const startDate = document.getElementById("startDate");
    const endDate = document.getElementById("endDate");
    const travelers = document.getElementById("travelers");
    const tripType = document.getElementById("tripType");
    const notes = document.getElementById("notes");
    const dateError = document.getElementById("dateError");

    const summaryTravelers = document.getElementById("summaryTravelers");
    const summaryDuration = document.getElementById("summaryDuration");
    const summaryTripType = document.getElementById("summaryTripType");
    const summaryTotal = document.getElementById("summaryTotal");

    const ticketPrice = 150000;

    // TANGGAL MINIMAL HARI INI
    const today = new Date();
    const todayString =
        today.getFullYear() + "-" +
        String(today.getMonth() + 1).padStart(2, "0") + "-" +
        String(today.getDate()).padStart(2, "0");

    startDate.min = todayString;
    endDate.min = todayString;

    // FORMAT RUPIAH
    function rupiah(value) {
        return new Intl.NumberFormat("id-ID", {
            style: "currency",
            currency: "IDR",
            maximumFractionDigits: 0
        }).format(value);
    }

    // HITUNG DURASI
    function getDuration() {
        if (!startDate.value || !endDate.value) {
            return 0;
        }

        const start = new Date(startDate.value + "T00:00:00");
        const end = new Date(endDate.value + "T00:00:00");

        return Math.round((end - start) / 86400000);
    }

    // UPDATE SUMMARY
    function updateSummary() {
        const people = Number(travelers.value);
        const duration = getDuration();

        summaryTravelers.textContent =
            people + (people === 1 ? " Person" : " People");

        summaryTripType.textContent = tripType.value;

        summaryTotal.textContent = rupiah(ticketPrice * people);

        summaryDuration.textContent = duration > 0
            ? duration + (duration === 1 ? " Day" : " Days")
            : "Not selected";
    }

    // TANGGAL MULAI BERUBAH
    startDate.addEventListener("change", function () {
        endDate.min = startDate.value || todayString;

        if (endDate.value && endDate.value <= startDate.value) {
            endDate.value = "";
        }

        dateError.textContent = "";
        updateSummary();
    });

    // TANGGAL SELESAI BERUBAH
    endDate.addEventListener("change", function () {
        dateError.textContent = "";
        updateSummary();
    });

    // JUMLAH TRAVELER DAN JENIS TRIP
    travelers.addEventListener("change", updateSummary);
    tripType.addEventListener("change", updateSummary);

    // SUBMIT BOOKING
    form.addEventListener("submit", function (event) {
        event.preventDefault();

        if (!startDate.value || !endDate.value) {
            dateError.textContent = "Please select your travel dates.";
            return;
        }

        if (endDate.value <= startDate.value) {
            dateError.textContent =
                "Check-out date must be after check-in date.";
            return;
        }

        const people = Number(travelers.value);
        const duration = getDuration();
        const total = ticketPrice * people;

        const params = new URLSearchParams({
            destination: "Bali",
            start_date: startDate.value,
            end_date: endDate.value,
            travelers: people,
            duration: duration,
            trip_type: tripType.value,
            notes: notes.value,
            total: total
        });

        window.location.href = "/payment?" + params.toString();
    });

    // ANIMASI SAAT SCROLL
    const revealItems = document.querySelectorAll(".reveal");

    if ("IntersectionObserver" in window) {
        const observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add("show");
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.12
        });

        revealItems.forEach(function (item) {
            observer.observe(item);
        });
    } else {
        revealItems.forEach(function (item) {
            item.classList.add("show");
        });
    }

    // NAVBAR FAVORITE BUTTON
    const favoriteButton = document.querySelector(".favorite-btn");

    if (favoriteButton) {
        favoriteButton.addEventListener("click", function () {
            const icon = favoriteButton.querySelector("i");
            icon.classList.toggle("fa-regular");
            icon.classList.toggle("fa-solid");
            favoriteButton.classList.toggle("favorite-active");
        });
    }

    updateSummary();

});
