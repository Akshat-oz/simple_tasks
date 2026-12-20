/* ==========================================================
   MessMate - feedback-management.js
   FRONTEND DEMO: feedback below is dummy data.
   Later PHP will read it from the "feedback" table, joined
   with "users" to get the student name:
     SELECT f.*, u.name FROM feedback f JOIN users u ON ...
   The averages can be done in SQL with AVG(taste), AVG(quality)...
   ========================================================== */

document.addEventListener('DOMContentLoaded', function () {

    // ---------- Helpers ----------
    function toISO(date) {                         // Date -> "yyyy-mm-dd" (local time)
        var m = String(date.getMonth() + 1).padStart(2, '0');
        var d = String(date.getDate()).padStart(2, '0');
        return date.getFullYear() + '-' + m + '-' + d;
    }
    function dateFromToday(offsetDays) {           // today + N days
        var d = new Date();
        d.setDate(d.getDate() + offsetDays);
        return toISO(d);
    }
    function formatDate(isoDate) {
        return new Date(isoDate + 'T00:00:00').toLocaleDateString('en-IN', { day: '2-digit', month: 'short', year: 'numeric' });
    }
    function escapeHtml(text) {                    // stops typed text from becoming HTML
        var div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    // Dummy data lives in feedback-data.js (shared with the Reports page)
    var feedbackList = MessMateFeedback.items;

    // ---------- Page elements ----------
    var tableBody = document.getElementById('feedbackTableBody');
    var searchInput = document.getElementById('searchInput');
    var ratingFilter = document.getElementById('ratingFilter');
    var mealFilter = document.getElementById('mealFilter');
    var dateFilter = document.getElementById('dateFilter');
    var clearBtn = document.getElementById('clearFilters');
    var resultInfo = document.getElementById('resultInfo');
    var emptyState = document.getElementById('emptyState');
    var tableCard = document.getElementById('tableCard');

    // One rating cell: star + number (low ratings in red)
    function ratingCell(value) {
        var lowClass = value <= 2 ? ' text-danger fw-semibold' : '';
        return '<td class="text-nowrap' + lowClass + '"><i class="bi bi-star-fill text-accent me-1"></i>' + value + '</td>';
    }

    // Average of one field for a list, shown with 1 decimal
    function average(list, field) {
        if (list.length === 0) { return '-'; }
        var sum = list.reduce(function (total, item) { return total + item[field]; }, 0);
        return (sum / list.length).toFixed(1);
    }

    // ---------- Draw table + summary ----------
    function render() {
        var text = searchInput.value.trim().toLowerCase();
        var rating = ratingFilter.value;
        var meal = mealFilter.value;
        var date = dateFilter.value;

        var list = feedbackList.filter(function (f) {
            var matchText = f.student.toLowerCase().includes(text) || f.comment.toLowerCase().includes(text);
            var matchRating = rating === 'all' || f.rating === parseInt(rating, 10);
            var matchMeal = meal === 'all' || f.meal === meal;
            var matchDate = date === '' || f.date === date;
            return matchText && matchRating && matchMeal && matchDate;
        });

        // Newest first
        list.sort(function (a, b) {
            return a.date === b.date ? b.id - a.id : b.date.localeCompare(a.date);
        });

        var rows = '';
        list.forEach(function (f) {
            rows += '<tr>' +
                '<td class="fw-semibold text-nowrap">' + escapeHtml(f.student) + '</td>' +
                '<td>' + f.meal + '</td>' +
                '<td class="text-nowrap">' + formatDate(f.date) + '</td>' +
                ratingCell(f.taste) + ratingCell(f.quality) + ratingCell(f.hygiene) + ratingCell(f.quantity) +
                '<td class="text-nowrap"><span class="badge-status ' + (f.rating >= 4 ? 'badge-resolved' : f.rating === 3 ? 'badge-pending' : 'badge-expired') + '">' +
                    '<i class="bi bi-star-fill me-1"></i>' + f.rating + '</span></td>' +
                '<td>' + escapeHtml(f.comment) + '</td>' +
                '</tr>';
        });
        tableBody.innerHTML = rows;

        // Empty state and count
        var isEmpty = list.length === 0;
        emptyState.classList.toggle('d-none', !isEmpty);
        tableCard.classList.toggle('d-none', isEmpty);
        resultInfo.textContent = 'Showing ' + list.length + ' of ' + feedbackList.length + ' feedback entries';

        // Summary averages (they follow the current filters)
        document.getElementById('avgCount').textContent = list.length;
        document.getElementById('avgTaste').textContent = average(list, 'taste');
        document.getElementById('avgQuality').textContent = average(list, 'quality');
        document.getElementById('avgHygiene').textContent = average(list, 'hygiene');
        document.getElementById('avgQuantity').textContent = average(list, 'quantity');
        document.getElementById('avgOverall').textContent = average(list, 'rating');
    }

    // ---------- Search and filters ----------
    [searchInput, ratingFilter, mealFilter, dateFilter].forEach(function (control) {
        control.addEventListener('input', render);
    });
    clearBtn.addEventListener('click', function () {
        searchInput.value = '';
        ratingFilter.value = 'all';
        mealFilter.value = 'all';
        dateFilter.value = '';
        render();
    });

    render();   // first draw
});
