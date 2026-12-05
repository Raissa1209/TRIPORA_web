
document.addEventListener("DOMContentLoaded", function () {
    const options = document.querySelectorAll(".vehicle-option");
    const start = document.getElementById("rentalStart");
    const end = document.getElementById("rentalEnd");
    const durationText = document.getElementById("rentalDuration");
    const totalText = document.getElementById("rentalTotal");
    const dateText = document.getElementById("rentalDateText");
    const error = document.getElementById("rentalError");

    let selected = {
        name: "Honda Beat",
        price: 75000,
        image: options[0].dataset.image
    };

    function money(value) {
        return new Intl.NumberFormat("id-ID", {
            style: "currency",
            currency: "IDR",
            maximumFractionDigits: 0
        }).format(value);
    }

    function days() {
        if (!start.value || !end.value) return 0;
        const a = new Date(start.value + "T00:00:00");
        const b = new Date(end.value + "T00:00:00");
        return Math.round((b - a) / 86400000) + 1;
    }

    function update() {
        const count = days();
        durationText.textContent = count > 0 ? count + (count === 1 ? " Day" : " Days") : "-";
        totalText.textContent = money(selected.price * Math.max(count, 0));

        if (start.value && end.value) {
            const format = value => new Date(value + "T00:00:00")
                .toLocaleDateString("en-GB", { day: "2-digit", month: "short" });
            dateText.textContent = format(start.value) + " - " + format(end.value);
        } else {
            dateText.textContent = "Select your dates";
        }
    }

    options.forEach(option => {
        option.addEventListener("click", function () {
            options.forEach(item => item.classList.remove("selected"));
            option.classList.add("selected");

            selected = {
                name: option.dataset.name,
                price: Number(option.dataset.price),
                image: option.dataset.image
            };

            update();
        });
    });

    start.addEventListener("change", function () {
        end.min = start.value;
        if (end.value && end.value < start.value) end.value = "";
        error.textContent = "";
        update();
    });

    end.addEventListener("change", function () {
        error.textContent = "";
        update();
    });

    document.getElementById("rentalContinue").addEventListener("click", function () {
        if (!start.value || !end.value || days() <= 0) {
            error.textContent = "Please select valid rental dates.";
            return;
        }

        const params = new URLSearchParams({
            vehicle: selected.name,
            vehicle_price: selected.price,
            vehicle_image: selected.image,
            start_date: start.value,
            end_date: end.value,
            duration: days(),
            total: selected.price * days()
        });

        window.location.href = "/payment?" + params.toString();
    });

    const today = new Date().toISOString().slice(0, 10);
    start.min = today;
    end.min = today;

    update();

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

