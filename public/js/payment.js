
document.addEventListener("DOMContentLoaded", function () {
    const params = new URLSearchParams(window.location.search);

    const vehicle = params.get("vehicle") || "Honda Beat";
    const price = Number(params.get("total") || 225000);
    const image = params.get("vehicle_image") || "/assets/images/vehicle/honda-beat.png";
    const start = params.get("start_date") || "2026-11-26";
    const end = params.get("end_date") || "2026-11-28";

    function money(value) {
        return new Intl.NumberFormat("id-ID", {
            style: "currency",
            currency: "IDR",
            maximumFractionDigits: 0
        }).format(value);
    }

    function dateRange() {
        const a = new Date(start + "T00:00:00");
        const b = new Date(end + "T00:00:00");
        const fmt = date => date.toLocaleDateString("en-GB", {
            day: "2-digit", month: "short", year: "numeric"
        });
        return fmt(a) + " - " + fmt(b);
    }

    const vehicleImage = document.getElementById("paymentVehicleImage");
    if (vehicleImage) {
        vehicleImage.src = image;
        document.getElementById("paymentVehicleName").textContent = vehicle;
        document.getElementById("paymentRentalDate").textContent = dateRange();
        document.getElementById("paymentTotal").textContent = money(price);
    }

    const qrImage = document.getElementById("qrVehicleImage");
    if (qrImage) {
        qrImage.src = image;
        document.getElementById("qrVehicleName").textContent = vehicle;
        document.getElementById("qrRentalDate").textContent = dateRange();
    }

    const amount = document.getElementById("transferAmount");
    if (amount) amount.value = money(price);

    // PILIH BANK
    document.querySelectorAll(".bank-option").forEach(button => {
        button.addEventListener("click", function () {
            const bank = button.dataset.bank;
            const transferParams = new URLSearchParams({
                bank: bank,
                vehicle: vehicle,
                total: price,
                start_date: start,
                end_date: end
            });
            window.location.href = "/bank-transfer?" + transferParams.toString();
        });
    });

    // PILIH E-WALLET / QRIS
    document.querySelectorAll(".wallet-option").forEach(button => {
        button.addEventListener("click", function () {
            const method = button.dataset.wallet;
            const qrParams = new URLSearchParams({
                method: method,
                vehicle: vehicle,
                total: price,
                vehicle_image: image,
                start_date: start,
                end_date: end
            });
            window.location.href = "/payment-detail?" + qrParams.toString();
        });
    });

    // INFORMASI BANK PADA FORM
    const bankNames = {
        BCA: "Bank Central Asia",
        BRI: "Bank Rakyat Indonesia",
        BNI: "Bank Negara Indonesia",
        Mandiri: "Bank Mandiri",
        BSI: "Bank Syariah Indonesia"
    };

    const sourceName = document.getElementById("sourceBankName");
    if (sourceName) {
        const bank = params.get("bank") || "BCA";
        sourceName.textContent = bankNames[bank] || bank;
        document.getElementById("sourceBankLogo").textContent = bank;
    }

    // FORM TRANSFER DEMO
    const transferForm = document.getElementById("transferForm");
    if (transferForm) {
        transferForm.addEventListener("submit", function (event) {
            event.preventDefault();
            alert("This is a demo. Bank transfer has not been processed.");
        });
    }

    // TIMER PEMBAYARAN 57 MENIT 32 DETIK
    const countdown = document.getElementById("paymentCountdown");
    if (countdown) {
        let remaining = 57 * 60 + 32;

        function tick() {
            const hours = Math.floor(remaining / 3600);
            const minutes = Math.floor((remaining % 3600) / 60);
            const seconds = remaining % 60;

            countdown.textContent =
                String(hours).padStart(2, "0") + " : " +
                String(minutes).padStart(2, "0") + " : " +
                String(seconds).padStart(2, "0");

            if (remaining > 0) remaining--;
            else clearInterval(timer);
        }

        tick();
        const timer = setInterval(tick, 1000);
    }

    const cancel = document.getElementById("cancelPayment");
    if (cancel) {
        cancel.addEventListener("click", function () {
            if (confirm("Are you sure you want to cancel this payment?")) {
                window.location.href = "/payment";
            }
        });
    }

    // ANIMASI SCROLL
    document.querySelectorAll(".reveal").forEach(item => {
        if (!("IntersectionObserver" in window)) {
            item.classList.add("show");
            return;
        }

        const observer = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add("show");
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });

        observer.observe(item);
    });
});

