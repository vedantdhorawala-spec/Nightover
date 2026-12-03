document.addEventListener("DOMContentLoaded", function () {
    // 1. Live Price Calculation on Booking Form
    const courtSelect = document.getElementById("court_id");
    const startSelect = document.getElementById("start_time");
    const endSelect = document.getElementById("end_time");
    const durationDisplay = document.getElementById("calc_hours");
    const totalDisplay = document.getElementById("calc_total");

    function updatePricePreview() {
        if (!courtSelect || !startSelect || !endSelect) return;

        const selectedOption = courtSelect.options[courtSelect.selectedIndex];
        const hourlyRate = parseFloat(selectedOption.getAttribute("data-rate")) || 0;

        const startHour = parseInt(startSelect.value.split(":")[0], 10);
        const endHour = parseInt(endSelect.value.split(":")[0], 10);

        if (endHour > startHour && hourlyRate > 0) {
            const hours = endHour - startHour;
            const total = hours * hourlyRate;
            durationDisplay.textContent = hours + (hours === 1 ? " Hour" : " Hours");
            totalDisplay.textContent = "₹" + total.toFixed(2);
        } else {
            durationDisplay.textContent = "Invalid Range";
            totalDisplay.textContent = "₹0.00";
        }
    }

    if (courtSelect && startSelect && endSelect) {
        courtSelect.addEventListener("change", updatePricePreview);
        startSelect.addEventListener("change", updatePricePreview);
        endSelect.addEventListener("change", updatePricePreview);
        updatePricePreview(); // Run once on page load
    }

    // 2. Client-Side Booking Form Validation
    const bookingForm = document.getElementById("bookingForm");
    if (bookingForm) {
        bookingForm.addEventListener("submit", function (e) {
            const phone = document.getElementById("customer_phone").value.trim();
            const players = parseInt(document.getElementById("players_count").value, 10);
            const startHour = parseInt(startSelect.value.split(":")[0], 10);
            const endHour = parseInt(endSelect.value.split(":")[0], 10);

            if (!/^[0-9]{10}$/.test(phone)) {
                alert("Please enter a valid 10-digit mobile number.");
                e.preventDefault();
                return;
            }

            if (endHour <= startHour) {
                alert("End time must be at least 1 hour after start time.");
                e.preventDefault();
                return;
            }

            if (players < 2 || players > 30) {
                alert("Number of players must be between 2 and 30.");
                e.preventDefault();
                return;
            }
        });
    }

    // 3. Client-Side Registration Validation
    const registerForm = document.getElementById("registerForm");
    if (registerForm) {
        registerForm.addEventListener("submit", function (e) {
            const phone = document.getElementById("phone").value.trim();
            const pass = document.getElementById("password").value;

            if (!/^[0-9]{10}$/.test(phone)) {
                alert("Please enter a valid 10-digit mobile number.");
                e.preventDefault();
                return;
            }

            if (pass.length < 6) {
                alert("Password must be at least 6 characters long.");
                e.preventDefault();
                return;
            }
        });
    }
});