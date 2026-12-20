/* ==========================================================
   MessMate - reports.js
   Numbers aur summary text PHP (reports.php) database se nikalta hai.
   Ye script sirf Print button aur Chart.js ke charts banata hai.
   Chart ka data window.MessMateReport me PHP se aata hai.
   ========================================================== */

document.addEventListener('DOMContentLoaded', function () {

    var data = window.MessMateReport;     // PHP ne database se numbers diye hain

    // Theme colours (same as style.css)
    var GREEN = '#1e8a56';
    var AMBER = '#f59f00';
    var BLUE = '#0d8abc';
    var RED = '#dc3545';
    var ORANGE = '#fd7e14';

    var ratingLabels = data.ratings.labels;
    var averages = data.ratings.values;
    var pending = data.complaints[0];
    var inProgress = data.complaints[1];
    var resolved = data.complaints[2];
    var statusCount = data.inventory;

    // Print button (the browser's print dialog can also "Save as PDF")
    document.getElementById('printBtn').addEventListener('click', function () { window.print(); });

    // ---------- CHARTS ----------
    // If Chart.js could not load (for example no internet), show a message instead.
    if (typeof Chart === 'undefined') {
        document.querySelectorAll('.chart-wrap').forEach(function (box) {
            box.innerHTML = '<p class="text-muted text-center my-4">Charts need an internet connection to load Chart.js.</p>';
        });
        return;
    }

    Chart.defaults.font.family = "'Poppins', sans-serif";
    Chart.defaults.color = '#6b7a75';

    // Chart 1: average ratings (bar)
    new Chart(document.getElementById('feedbackChart'), {
        type: 'bar',
        data: {
            labels: ratingLabels,
            datasets: [{
                label: 'Average rating',
                data: averages,
                backgroundColor: GREEN,
                borderRadius: 8
            }]
        },
        options: {
            aspectRatio: 1.3,
            plugins: { legend: { display: false } },
            scales: { y: { min: 0, max: 5, ticks: { stepSize: 1 } } }
        }
    });

    // Chart 2: complaint status (doughnut)
    new Chart(document.getElementById('complaintChart'), {
        type: 'doughnut',
        data: {
            labels: ['Pending', 'In Progress', 'Resolved'],
            datasets: [{ data: [pending, inProgress, resolved], backgroundColor: [AMBER, BLUE, GREEN], borderWidth: 2 }]
        },
        options: {
            aspectRatio: 1.3,
            plugins: { legend: { position: 'bottom' } }
        }
    });

    // Chart 3: inventory status (bar)
    new Chart(document.getElementById('inventoryChart'), {
        type: 'bar',
        data: {
            labels: Object.keys(statusCount),
            datasets: [{
                label: 'Items',
                data: Object.keys(statusCount).map(function (name) { return statusCount[name]; }),
                backgroundColor: [GREEN, AMBER, RED, ORANGE, '#a02334'],
                borderRadius: 8
            }]
        },
        options: {
            aspectRatio: 1.3,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, ticks: { stepSize: 1, precision: 0 } } }
        }
    });
});
