/* ==========================================================
   MessMate - dashboard.js
   Used by student and admin dashboards.
   Counts numbers up from 0 for any element that has a
   data-count attribute:  <div data-count="25">0</div>
   FRONTEND DEMO: the numbers are typed in the HTML.
   Later PHP will print the real values from MySQL.
   ========================================================== */

document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('[data-count]').forEach(function (element) {

        var target = parseInt(element.dataset.count, 10);   // final number
        var current = 0;
        var step = Math.max(1, Math.ceil(target / 30));     // about 30 small steps

        var timer = setInterval(function () {
            current += step;
            if (current >= target) {
                current = target;
                clearInterval(timer);
            }
            element.textContent = current;
        }, 30);
    });
});
