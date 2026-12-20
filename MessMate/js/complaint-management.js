/* ==========================================================
   MessMate - complaint-management.js
   FRONTEND DEMO: complaints below are dummy data; status and
   response changes only change the screen and are lost on refresh.
   Later PHP + MySQL will do this with:
     SELECT ... FROM complaints JOIN users ...
     UPDATE complaints SET status = ?, admin_response = ? WHERE id = ?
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
    function badgeClass(status) {
        if (status === 'Pending') { return 'badge-pending'; }
        if (status === 'In Progress') { return 'badge-in-progress'; }
        return 'badge-resolved';
    }

    // Placeholder picture (a real project would show the uploaded file instead)
    var PLACEHOLDER_IMAGE = 'data:image/svg+xml;utf8,' + encodeURIComponent(
        '<svg xmlns="http://www.w3.org/2000/svg" width="480" height="260">' +
        '<rect width="100%" height="100%" fill="#eaf5ef"/>' +
        '<text x="50%" y="50%" text-anchor="middle" dominant-baseline="middle" ' +
        'fill="#1e8a56" font-family="Poppins, sans-serif" font-size="20">Photo uploaded by the student</text></svg>');

    // Dummy data lives in complaint-data.js (shared with the Reports page)
    var complaints = MessMateComplaints.items;

    // ---------- Page elements ----------
    var tableBody = document.getElementById('complaintTableBody');
    var searchInput = document.getElementById('searchInput');
    var statusFilter = document.getElementById('statusFilter');
    var categoryFilter = document.getElementById('categoryFilter');
    var clearBtn = document.getElementById('clearFilters');
    var resultInfo = document.getElementById('resultInfo');
    var emptyState = document.getElementById('emptyState');
    var tableCard = document.getElementById('tableCard');

    var detailsModal = new bootstrap.Modal(document.getElementById('detailsModal'));
    var responseForm = document.getElementById('responseForm');
    var responseBox = document.getElementById('adminResponse');
    var progressBtn = document.getElementById('markProgressBtn');
    var resolvedBtn = document.getElementById('markResolvedBtn');

    var selectedId = null;   // complaint open in the modal

    function findComplaint(id) {
        return complaints.find(function (c) { return c.id === id; });
    }

    // ---------- Draw the table + status counters ----------
    function render() {
        var text = searchInput.value.trim().toLowerCase();
        var status = statusFilter.value;
        var category = categoryFilter.value;

        var list = complaints.filter(function (c) {
            var matchText = c.id.toLowerCase().includes(text) ||
                            c.student.toLowerCase().includes(text) ||
                            c.description.toLowerCase().includes(text);
            return matchText &&
                   (status === 'all' || c.status === status) &&
                   (category === 'all' || c.category === category);
        });

        // Newest first
        list.sort(function (a, b) {
            return a.date === b.date ? b.id.localeCompare(a.id) : b.date.localeCompare(a.date);
        });

        var rows = '';
        list.forEach(function (c) {
            rows += '<tr>' +
                '<td class="fw-semibold">' + c.id + '</td>' +
                '<td class="text-nowrap">' + escapeHtml(c.student) + '</td>' +
                '<td class="text-nowrap">' + c.category + '</td>' +
                '<td>' + c.meal + '</td>' +
                '<td class="text-nowrap">' + formatDate(c.date) + '</td>' +
                '<td>' + escapeHtml(c.description) + '</td>' +
                '<td><span class="badge-status ' + badgeClass(c.status) + '">' + c.status + '</span></td>' +
                '<td class="text-nowrap"><button class="btn btn-outline-primary btn-sm" data-id="' + c.id + '">' +
                    '<i class="bi bi-eye me-1"></i>View</button></td>' +
                '</tr>';
        });
        tableBody.innerHTML = rows;

        var isEmpty = list.length === 0;
        emptyState.classList.toggle('d-none', !isEmpty);
        tableCard.classList.toggle('d-none', isEmpty);
        resultInfo.textContent = 'Showing ' + list.length + ' of ' + complaints.length + ' complaints';

        // Counters at the top (always count ALL complaints)
        ['Pending', 'In Progress', 'Resolved'].forEach(function (name) {
            var count = complaints.filter(function (c) { return c.status === name; }).length;
            document.getElementById('count' + name.replace(' ', '')).textContent = count;
        });
    }

    // ---------- Search and filters ----------
    [searchInput, statusFilter, categoryFilter].forEach(function (control) {
        control.addEventListener('input', render);
    });
    clearBtn.addEventListener('click', function () {
        searchInput.value = '';
        statusFilter.value = 'all';
        categoryFilter.value = 'all';
        render();
    });

    // ---------- Open the details modal ----------
    function openDetails(c) {
        selectedId = c.id;

        document.getElementById('dId').textContent = c.id;
        document.getElementById('dCategory').textContent = c.category;
        document.getElementById('dMeal').textContent = c.meal;
        document.getElementById('dDate').textContent = formatDate(c.date);
        document.getElementById('dDescription').textContent = c.description;

        document.getElementById('dStudentName').textContent = c.student;
        document.getElementById('dStudentId').textContent = c.studentId;
        document.getElementById('dHostel').textContent = c.hostel;
        document.getElementById('dPhone').textContent = c.phone;

        var statusBadge = document.getElementById('dStatus');
        statusBadge.textContent = c.status;
        statusBadge.className = 'badge-status ' + badgeClass(c.status);

        // Student photo (placeholder in this demo)
        var image = document.getElementById('dImage');
        image.classList.toggle('d-none', !c.hasImage);
        image.src = c.hasImage ? PLACEHOLDER_IMAGE : '';
        document.getElementById('dNoImage').classList.toggle('d-none', c.hasImage);

        // Response box
        responseBox.value = c.response;
        responseBox.classList.remove('is-invalid');

        // Only show sensible buttons for the current status
        progressBtn.disabled = c.status !== 'Pending';
        resolvedBtn.disabled = c.status === 'Resolved';

        detailsModal.show();
    }

    tableBody.addEventListener('click', function (event) {
        var button = event.target.closest('button[data-id]');
        if (button) { openDetails(findComplaint(button.dataset.id)); }
    });

    responseBox.addEventListener('input', function () {
        responseBox.classList.remove('is-invalid');
    });

    // ---------- Save response / Mark In Progress / Mark Resolved ----------
    // All three are submit buttons; event.submitter tells us which one was pressed.
    responseForm.addEventListener('submit', function (event) {
        event.preventDefault();

        var action = event.submitter ? event.submitter.value : 'save_response';
        var c = findComplaint(selectedId);
        var reply = responseBox.value.trim();

        // A resolved complaint must have a response for the student
        if (action === 'resolved' && reply === '') {
            responseBox.classList.add('is-invalid');
            responseBox.focus();
            return;
        }

        c.response = reply;
        var message = 'Response saved for ' + c.id + ' (demo only).';

        if (action === 'in_progress') {
            c.status = 'In Progress';
            message = c.id + ' marked In Progress (demo only).';
        }
        if (action === 'resolved') {
            c.status = 'Resolved';
            message = c.id + ' marked Resolved (demo only).';
        }

        detailsModal.hide();
        render();
        showToast(message, 'success');
    });

    render();   // first draw
});
