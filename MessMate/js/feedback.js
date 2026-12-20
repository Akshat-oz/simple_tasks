/* ==========================================================
   MessMate - feedback.js
   Form feedback_process.php ko POST hota hai (wahi database me save karta hai).
   JS sirf date set karta hai aur galat form ko rokta hai.
   ========================================================== */

document.addEventListener('DOMContentLoaded', function () {

    var form = document.getElementById('feedbackForm');
    var dateInput = document.getElementById('feedback_date');

    // Set the date box to today and block future dates
    function setToday() {
        var now = new Date();
        var today = now.getFullYear() + '-' + String(now.getMonth() + 1).padStart(2, '0') + '-' + String(now.getDate()).padStart(2, '0');   // yyyy-mm-dd (local time)
        dateInput.value = today;
        dateInput.max = today;
    }
    setToday();

    form.addEventListener('submit', function (event) {
        // Galat form: red messages dikhao aur rok do. Sahi form PHP tak jata hai.
        if (!form.checkValidity()) {
            event.preventDefault();
            form.classList.add('was-validated');
        }
    });
});
