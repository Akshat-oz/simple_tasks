/* ==========================================================
   MessMate - students.js
   FRONTEND DEMO: students below are dummy data and every change
   (edit, disable, delete) is lost when the page is refreshed.
   Later PHP + MySQL will do this with SELECT / UPDATE / DELETE.
   ========================================================== */

document.addEventListener('DOMContentLoaded', function () {

    // ---------- Dummy data (one object = one database row) ----------
    var students = [
        { id: '2512105201', name: 'Rahul Sharma',   email: 'rahul.sharma@example.com',  phone: '9876543210', hostel: 'Boys Hostel A', room: '204', status: 'Active',   date: '2026-07-10' },
        { id: '2512105202', name: 'Aman Verma',     email: 'aman.verma@example.com',    phone: '9876501234', hostel: 'Boys Hostel A', room: '112', status: 'Active',   date: '2026-07-11' },
        { id: '2512105203', name: 'Priya Singh',    email: 'priya.singh@example.com',   phone: '9811122233', hostel: 'Girls Hostel',  room: '305', status: 'Active',   date: '2026-07-12' },
        { id: '2512105204', name: 'Neha Gupta',     email: 'neha.gupta@example.com',    phone: '9899900011', hostel: 'Girls Hostel',  room: '210', status: 'Active',   date: '2026-07-14' },
        { id: '2512105205', name: 'Karan Mehta',    email: 'karan.mehta@example.com',   phone: '9955512345', hostel: 'Boys Hostel B', room: '118', status: 'Disabled', date: '2026-07-15' },
        { id: '2512105206', name: 'Sneha Yadav',    email: 'sneha.yadav@example.com',   phone: '9810098100', hostel: 'Girls Hostel',  room: '402', status: 'Active',   date: '2026-07-18' },
        { id: '2512105207', name: 'Vikas Tiwari',   email: 'vikas.tiwari@example.com',  phone: '9712345678', hostel: 'Boys Hostel B', room: '231', status: 'Active',   date: '2026-07-20' },
        { id: '2512105208', name: 'Pooja Mishra',   email: 'pooja.mishra@example.com',  phone: '9654321098', hostel: 'Girls Hostel',  room: '117', status: 'Active',   date: '2026-07-22' },
        { id: '2512105209', name: 'Ankit Pandey',   email: 'ankit.pandey@example.com',  phone: '9988776655', hostel: 'Boys Hostel A', room: '309', status: 'Disabled', date: '2026-07-25' },
        { id: '2512105210', name: 'Ritu Srivastava', email: 'ritu.sri@example.com',     phone: '9123456780', hostel: 'Girls Hostel',  room: '220', status: 'Active',   date: '2026-08-01' }
    ];

    var PER_PAGE = 5;
    var currentPage = 1;
    var selectedId = null;   // student chosen in a modal

    // Page elements
    var tableBody = document.getElementById('studentTableBody');
    var searchInput = document.getElementById('searchInput');
    var hostelFilter = document.getElementById('hostelFilter');
    var statusFilter = document.getElementById('statusFilter');
    var pagination = document.getElementById('pagination');
    var infoText = document.getElementById('tableInfo');
    var emptyState = document.getElementById('emptyState');
    var tableCard = document.getElementById('tableCard');

    var viewModal = new bootstrap.Modal(document.getElementById('viewModal'));
    var editModal = new bootstrap.Modal(document.getElementById('editModal'));
    var deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
    var editForm = document.getElementById('editForm');

    // ---------- Helpers ----------
    function formatDate(isoDate) {
        return new Date(isoDate + 'T00:00:00').toLocaleDateString('en-IN', { day: '2-digit', month: 'short', year: 'numeric' });
    }

    // Stops typed text from being treated as HTML
    function escapeHtml(text) {
        var div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    function findStudent(id) {
        return students.find(function (s) { return s.id === id; });
    }

    // Apply search + filters and return the matching students
    function getFiltered() {
        var text = searchInput.value.trim().toLowerCase();
        var hostel = hostelFilter.value;
        var status = statusFilter.value;

        return students.filter(function (s) {
            var matchText = s.name.toLowerCase().includes(text) ||
                            s.id.includes(text) ||
                            s.email.toLowerCase().includes(text);
            var matchHostel = hostel === 'all' || s.hostel === hostel;
            var matchStatus = status === 'all' || s.status === status;
            return matchText && matchHostel && matchStatus;
        });
    }

    // ---------- Draw table + pagination ----------
    function render() {
        var list = getFiltered();
        var totalPages = Math.max(1, Math.ceil(list.length / PER_PAGE));
        if (currentPage > totalPages) { currentPage = totalPages; }

        var start = (currentPage - 1) * PER_PAGE;
        var pageItems = list.slice(start, start + PER_PAGE);

        // Table rows
        var rows = '';
        pageItems.forEach(function (s) {
            var badge = s.status === 'Active' ? 'badge-available' : 'badge-expired';
            var toggleIcon = s.status === 'Active' ? 'bi-slash-circle' : 'bi-check-circle';
            var toggleText = s.status === 'Active' ? 'Disable' : 'Enable';

            rows += '<tr>' +
                '<td class="fw-semibold">' + s.id + '</td>' +
                '<td>' + escapeHtml(s.name) + '</td>' +
                '<td>' + escapeHtml(s.email) + '</td>' +
                '<td>' + s.hostel + '</td>' +
                '<td>' + escapeHtml(s.room) + '</td>' +
                '<td><span class="badge-status ' + badge + '">' + s.status + '</span></td>' +
                '<td>' + formatDate(s.date) + '</td>' +
                '<td class="text-nowrap">' +
                    '<button class="btn btn-outline-primary btn-sm me-1" data-action="view" data-id="' + s.id + '" title="View" aria-label="View ' + escapeHtml(s.name) + '"><i class="bi bi-eye"></i></button>' +
                    '<button class="btn btn-outline-primary btn-sm me-1" data-action="edit" data-id="' + s.id + '" title="Edit" aria-label="Edit ' + escapeHtml(s.name) + '"><i class="bi bi-pencil"></i></button>' +
                    '<button class="btn btn-outline-secondary btn-sm me-1" data-action="toggle" data-id="' + s.id + '" title="' + toggleText + '" aria-label="' + toggleText + ' ' + escapeHtml(s.name) + '"><i class="bi ' + toggleIcon + '"></i></button>' +
                    '<button class="btn btn-outline-danger btn-sm" data-action="delete" data-id="' + s.id + '" title="Delete" aria-label="Delete ' + escapeHtml(s.name) + '"><i class="bi bi-trash"></i></button>' +
                '</td>' +
                '</tr>';
        });
        tableBody.innerHTML = rows;

        // Empty state and info text
        var isEmpty = list.length === 0;
        emptyState.classList.toggle('d-none', !isEmpty);
        tableCard.classList.toggle('d-none', isEmpty);
        infoText.textContent = isEmpty ? '' :
            'Showing ' + (start + 1) + '-' + (start + pageItems.length) + ' of ' + list.length + ' students';

        // Pagination buttons
        var html = '<li class="page-item' + (currentPage === 1 ? ' disabled' : '') + '">' +
                   '<button class="page-link" data-page="' + (currentPage - 1) + '">Previous</button></li>';
        for (var p = 1; p <= totalPages; p++) {
            html += '<li class="page-item' + (p === currentPage ? ' active' : '') + '">' +
                    '<button class="page-link" data-page="' + p + '">' + p + '</button></li>';
        }
        html += '<li class="page-item' + (currentPage === totalPages ? ' disabled' : '') + '">' +
                '<button class="page-link" data-page="' + (currentPage + 1) + '">Next</button></li>';
        pagination.innerHTML = html;
    }

    // ---------- Search and filters: go back to page 1 and redraw ----------
    [searchInput, hostelFilter, statusFilter].forEach(function (control) {
        control.addEventListener('input', function () { currentPage = 1; render(); });
    });

    // ---------- Pagination clicks ----------
    pagination.addEventListener('click', function (event) {
        var button = event.target.closest('button[data-page]');
        if (!button || button.parentElement.classList.contains('disabled')) { return; }
        currentPage = parseInt(button.dataset.page, 10);
        render();
    });

    // ---------- Row action buttons (View / Edit / Disable / Delete) ----------
    tableBody.addEventListener('click', function (event) {
        var button = event.target.closest('button[data-action]');
        if (!button) { return; }

        var s = findStudent(button.dataset.id);
        selectedId = s.id;

        if (button.dataset.action === 'view') {
            document.getElementById('viewName').textContent = s.name;
            document.getElementById('viewId').textContent = s.id;
            document.getElementById('viewEmail').textContent = s.email;
            document.getElementById('viewPhone').textContent = s.phone;
            document.getElementById('viewHostel').textContent = s.hostel + ', Room ' + s.room;
            document.getElementById('viewDate').textContent = formatDate(s.date);
            var badge = document.getElementById('viewStatus');
            badge.textContent = s.status;
            badge.className = 'badge-status ' + (s.status === 'Active' ? 'badge-available' : 'badge-expired');
            viewModal.show();
        }

        if (button.dataset.action === 'edit') {
            editForm.elements['student_id'].value = s.id;
            editForm.elements['name'].value = s.name;
            editForm.elements['email'].value = s.email;
            editForm.elements['phone'].value = s.phone;
            editForm.elements['hostel'].value = s.hostel;
            editForm.elements['room'].value = s.room;
            editForm.elements['status'].value = s.status;
            editForm.classList.remove('was-validated');
            editModal.show();
        }

        if (button.dataset.action === 'toggle') {
            s.status = s.status === 'Active' ? 'Disabled' : 'Active';
            render();
            showToast(s.name + ' is now ' + s.status + '.', s.status === 'Active' ? 'success' : 'warning');
        }

        if (button.dataset.action === 'delete') {
            document.getElementById('deleteName').textContent = s.name;
            deleteModal.show();
        }
    });

    // ---------- Save edited student ----------
    editForm.addEventListener('submit', function (event) {
        event.preventDefault();
        if (!editForm.checkValidity()) {
            editForm.classList.add('was-validated');
            return;
        }
        var s = findStudent(selectedId);
        s.name = editForm.elements['name'].value.trim();
        s.email = editForm.elements['email'].value.trim();
        s.phone = editForm.elements['phone'].value.trim();
        s.hostel = editForm.elements['hostel'].value;
        s.room = editForm.elements['room'].value.trim();
        s.status = editForm.elements['status'].value;

        editModal.hide();
        render();
        showToast('Student details updated (demo only).', 'success');
    });

    // ---------- Confirm delete ----------
    document.getElementById('confirmDelete').addEventListener('click', function () {
        students = students.filter(function (s) { return s.id !== selectedId; });
        deleteModal.hide();
        render();
        showToast('Student deleted (demo only).', 'danger');
    });

    render();   // first draw
});
