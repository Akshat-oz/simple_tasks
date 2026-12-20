/* ==========================================================
   MessMate - menu-management.js
   FRONTEND DEMO: menus below are dummy data; add / edit / delete
   only change the screen and are lost on refresh.
   Later PHP + MySQL will use INSERT / UPDATE / DELETE / SELECT
   on a "menu" table.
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
    function formatDate(isoDate) {                 // "Sat, 03 Oct 2026"
        return new Date(isoDate + 'T00:00:00').toLocaleDateString('en-IN',
            { weekday: 'short', day: '2-digit', month: 'short', year: 'numeric' });
    }
    function to12Hour(time) {                      // "14:00" -> "2:00 PM"
        var parts = time.split(':');
        var hour = parseInt(parts[0], 10);
        var suffix = hour >= 12 ? 'PM' : 'AM';
        hour = hour % 12 || 12;
        return hour + ':' + parts[1] + ' ' + suffix;
    }
    function escapeHtml(text) {                    // stops typed text from becoming HTML
        var div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    var mealOrder = { 'Breakfast': 1, 'Lunch': 2, 'Dinner': 3 };
    var mealIcon = { 'Breakfast': 'bi-cup-hot', 'Lunch': 'bi-sun', 'Dinner': 'bi-moon-stars' };
    var defaultTimes = {
        'Breakfast': ['07:30', '09:00'],
        'Lunch': ['12:30', '14:00'],
        'Dinner': ['19:30', '21:00']
    };

    // ---------- Dummy data (dates are relative to today) ----------
    var menus = [
        { id: 1, date: dateFromToday(0), meal: 'Breakfast', items: 'Aloo Paratha, Curd and Pickle, Banana, Tea / Milk', start: '07:30', end: '09:00', availability: 'Available' },
        { id: 2, date: dateFromToday(0), meal: 'Lunch',     items: 'Dal Tadka, Jeera Rice, Roti, Mix Veg and Salad',    start: '12:30', end: '14:00', availability: 'Available' },
        { id: 3, date: dateFromToday(0), meal: 'Dinner',    items: 'Paneer Butter Masala, Roti and Rice, Dal Fry, Kheer', start: '19:30', end: '21:00', availability: 'Available' },
        { id: 4, date: dateFromToday(1), meal: 'Breakfast', items: 'Puri, Aloo Sabzi, Tea',                              start: '07:30', end: '09:00', availability: 'Available' },
        { id: 5, date: dateFromToday(1), meal: 'Lunch',     items: 'Veg Pulao, Raita, Papad',                            start: '12:30', end: '14:00', availability: 'Available' },
        { id: 6, date: dateFromToday(1), meal: 'Dinner',    items: 'Dal Fry, Mix Veg, Roti, Gulab Jamun',                start: '19:30', end: '21:00', availability: 'Available' },
        { id: 7, date: dateFromToday(2), meal: 'Breakfast', items: 'Chole Bhature, Lassi',                               start: '08:00', end: '09:30', availability: 'Available' },
        { id: 8, date: dateFromToday(2), meal: 'Lunch',     items: 'Special Thali (Dal, Sabzi, Rice, Roti, Sweet)',      start: '12:30', end: '14:00', availability: 'Available' },
        { id: 9, date: dateFromToday(2), meal: 'Dinner',    items: 'Veg Biryani, Raita, Ice Cream',                      start: '19:30', end: '21:00', availability: 'Unavailable' }
    ];

    // ---------- Page elements ----------
    var tableBody = document.getElementById('menuTableBody');
    var searchInput = document.getElementById('searchInput');
    var mealFilter = document.getElementById('mealFilter');
    var dateFilter = document.getElementById('dateFilter');
    var clearBtn = document.getElementById('clearFilters');
    var resultInfo = document.getElementById('resultInfo');
    var emptyState = document.getElementById('emptyState');
    var tableCard = document.getElementById('tableCard');

    var menuModal = new bootstrap.Modal(document.getElementById('menuModal'));
    var deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
    var form = document.getElementById('menuForm');
    var duplicateAlert = document.getElementById('duplicateAlert');

    var editingId = null;     // null = adding a new menu
    var selectedId = null;    // menu chosen for delete

    function findMenu(id) {
        return menus.find(function (m) { return m.id === id; });
    }

    // ---------- Draw the table ----------
    function render() {
        var text = searchInput.value.trim().toLowerCase();
        var meal = mealFilter.value;
        var date = dateFilter.value;
        var today = dateFromToday(0);

        var list = menus.filter(function (m) {
            return m.items.toLowerCase().includes(text) &&
                   (meal === 'all' || m.meal === meal) &&
                   (date === '' || m.date === date);
        });

        // Sort: by date, then Breakfast -> Lunch -> Dinner
        list.sort(function (a, b) {
            if (a.date !== b.date) { return a.date.localeCompare(b.date); }
            return mealOrder[a.meal] - mealOrder[b.meal];
        });

        var rows = '';
        list.forEach(function (m) {
            var todayTag = m.date === today ? ' <span class="badge-status badge-in-progress ms-1">Today</span>' : '';
            var badge = m.availability === 'Available' ? 'badge-available' : 'badge-unavailable';

            rows += '<tr>' +
                '<td class="text-nowrap">' + formatDate(m.date) + todayTag + '</td>' +
                '<td class="text-nowrap"><i class="bi ' + mealIcon[m.meal] + ' text-accent me-2"></i>' + m.meal + '</td>' +
                '<td>' + escapeHtml(m.items) + '</td>' +
                '<td class="text-nowrap">' + to12Hour(m.start) + ' - ' + to12Hour(m.end) + '</td>' +
                '<td><span class="badge-status ' + badge + '">' + m.availability + '</span></td>' +
                '<td class="text-nowrap">' +
                    '<button class="btn btn-outline-primary btn-sm me-1" data-action="edit" data-id="' + m.id + '" title="Edit" aria-label="Edit ' + m.meal + ' menu"><i class="bi bi-pencil"></i></button>' +
                    '<button class="btn btn-outline-danger btn-sm" data-action="delete" data-id="' + m.id + '" title="Delete" aria-label="Delete ' + m.meal + ' menu"><i class="bi bi-trash"></i></button>' +
                '</td>' +
                '</tr>';
        });
        tableBody.innerHTML = rows;

        var isEmpty = list.length === 0;
        emptyState.classList.toggle('d-none', !isEmpty);
        tableCard.classList.toggle('d-none', isEmpty);
        resultInfo.textContent = 'Showing ' + list.length + ' of ' + menus.length + ' menus';
    }

    // ---------- Search and filters ----------
    [searchInput, mealFilter, dateFilter].forEach(function (control) {
        control.addEventListener('input', render);
    });
    clearBtn.addEventListener('click', function () {
        searchInput.value = '';
        mealFilter.value = 'all';
        dateFilter.value = '';
        render();
    });

    // ---------- Add / Edit form ----------
    // End time must be after start time
    function checkTimes() {
        var start = form.elements['start_time'].value;
        var end = form.elements['end_time'];
        if (start && end.value && end.value <= start) {
            end.setCustomValidity('End time must be after start time');
        } else {
            end.setCustomValidity('');
        }
    }
    form.elements['start_time'].addEventListener('input', checkTimes);
    form.elements['end_time'].addEventListener('input', checkTimes);

    // Choosing a meal type fills the usual times (only if the time boxes are empty)
    form.elements['meal_type'].addEventListener('change', function () {
        var times = defaultTimes[form.elements['meal_type'].value];
        if (times && !form.elements['start_time'].value && !form.elements['end_time'].value) {
            form.elements['start_time'].value = times[0];
            form.elements['end_time'].value = times[1];
        }
    });

    function openForm(menu) {
        form.reset();
        form.classList.remove('was-validated');
        duplicateAlert.classList.add('d-none');
        editingId = menu ? menu.id : null;

        document.getElementById('menuModalLabel').textContent = menu ? 'Edit Menu' : 'Add Menu';
        document.getElementById('saveMenuBtn').textContent = menu ? 'Save Changes' : 'Add Menu';

        if (menu) {
            form.elements['menu_date'].value = menu.date;
            form.elements['meal_type'].value = menu.meal;
            form.elements['food_items'].value = menu.items;
            form.elements['start_time'].value = menu.start;
            form.elements['end_time'].value = menu.end;
            form.elements['availability'].value = menu.availability;
        } else {
            form.elements['menu_date'].value = dateFromToday(0);
        }
        menuModal.show();
    }

    document.getElementById('addMenuBtn').addEventListener('click', function () { openForm(null); });

    // ---------- Save (add or edit) ----------
    form.addEventListener('submit', function (event) {
        event.preventDefault();
        checkTimes();
        duplicateAlert.classList.add('d-none');

        if (!form.checkValidity()) {
            form.classList.add('was-validated');
            return;
        }

        var data = {
            date: form.elements['menu_date'].value,
            meal: form.elements['meal_type'].value,
            items: form.elements['food_items'].value.trim(),
            start: form.elements['start_time'].value,
            end: form.elements['end_time'].value,
            availability: form.elements['availability'].value
        };

        // One menu per meal per day
        var duplicate = menus.some(function (m) {
            return m.date === data.date && m.meal === data.meal && m.id !== editingId;
        });
        if (duplicate) {
            duplicateAlert.classList.remove('d-none');
            return;
        }

        if (editingId) {
            Object.assign(findMenu(editingId), data);
            showToast('Menu updated (demo only).', 'success');
        } else {
            var maxId = menus.reduce(function (max, m) { return Math.max(max, m.id); }, 0);
            data.id = maxId + 1;
            menus.push(data);
            showToast('Menu added (demo only).', 'success');
        }

        menuModal.hide();
        render();
    });

    // ---------- Row buttons: Edit / Delete ----------
    tableBody.addEventListener('click', function (event) {
        var button = event.target.closest('button[data-action]');
        if (!button) { return; }

        var menu = findMenu(parseInt(button.dataset.id, 10));
        selectedId = menu.id;

        if (button.dataset.action === 'edit') { openForm(menu); }

        if (button.dataset.action === 'delete') {
            document.getElementById('deleteName').textContent = menu.meal + ' menu of ' + formatDate(menu.date);
            deleteModal.show();
        }
    });

    document.getElementById('confirmDelete').addEventListener('click', function () {
        menus = menus.filter(function (m) { return m.id !== selectedId; });
        deleteModal.hide();
        render();
        showToast('Menu deleted (demo only).', 'danger');
    });

    render();   // first draw
});
