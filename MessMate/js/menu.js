/* ==========================================================
   MessMate - menu.js
   Opens the tab of the CURRENT weekday in "Upcoming Menu"
   and shows today's date. Pure DOM example, easy for viva.
   ========================================================== */

document.addEventListener('DOMContentLoaded', function () {

    var today = new Date();

    // Tab buttons have ids like day-monday, day-tuesday ...
    var dayNames = ['sunday', 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday'];
    var todayName = dayNames[today.getDay()];

    var todayTab = document.getElementById('day-' + todayName);
    if (todayTab) {
        new bootstrap.Tab(todayTab).show();   // Bootstrap's own tab API
    }

    // Show date like "Friday, 2 October 2026"
    var dateBox = document.getElementById('todayDate');
    if (dateBox) {
        dateBox.textContent = today.toLocaleDateString('en-IN', {
            weekday: 'long', day: 'numeric', month: 'long', year: 'numeric'
        });
    }
});
