/* ==========================================================
   MessMate - inventory.js
   FRONTEND DEMO: items come from inventory-data.js; add / edit / delete
   only change the screen and are lost on refresh.
   Later PHP + MySQL will use INSERT / UPDATE / DELETE / SELECT.

   STOCK STATUS RULES (checked in this order):
     1. Expired      -> expiry date is before today
     2. Out of Stock -> quantity is 0
     3. Near Expiry  -> expires within 7 days
     4. Low Stock    -> quantity <= minimum stock level
     5. In Stock     -> everything is fine
   ========================================================== */

document.addEventListener('DOMContentLoaded', function () {

    // Shared helpers and dummy data live in inventory-data.js
    var NEAR_EXPIRY_DAYS = MessMateInventory.NEAR_EXPIRY_DAYS;
    var dateFromToday = MessMateInventory.dateFromToday;
    var daysUntil = MessMateInventory.daysUntil;
    var formatDate = MessMateInventory.formatDate;
    var escapeHtml = MessMateInventory.escapeHtml;
    var getStatus = MessMateInventory.getStatus;
    var items = MessMateInventory.items;

    // ---------- Page elements ----------
    var tableBody = document.getElementById('inventoryTableBody');
    var searchInput = document.getElementById('searchInput');
    var categoryFilter = document.getElementById('categoryFilter');
    var statusFilter = document.getElementById('statusFilter');
    var resultInfo = document.getElementById('resultInfo');
    var emptyState = document.getElementById('emptyState');
    var tableCard = document.getElementById('tableCard');

    var itemModalEl = document.getElementById('itemModal');
    var itemModal = new bootstrap.Modal(itemModalEl);
    var viewModal = new bootstrap.Modal(document.getElementById('viewModal'));
    var deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
    var form = document.getElementById('itemForm');

    var sortKey = 'id';          // which column is sorted
    var sortDirection = 'asc';   // asc or desc
    var editingId = null;        // null = adding a new item
    var selectedId = null;       // item chosen for view/delete

    // Status text -> badge class (all defined in style.css)
    function badgeClass(status) {
        return {
            'In Stock': 'badge-in-stock',
            'Low Stock': 'badge-low-stock',
            'Out of Stock': 'badge-out-of-stock',
            'Near Expiry': 'badge-near-expiry',
            'Expired': 'badge-expired'
        }[status];
    }

    function expiryHtml(item) {
        if (!item.expiry) { return '<span class="text-muted">No expiry</span>'; }
        var days = daysUntil(item.expiry);
        var note = '';
        if (days < 0) { note = 'Expired ' + Math.abs(days) + ' day(s) ago'; }
        else if (days === 0) { note = 'Expires today'; }
        else if (days <= NEAR_EXPIRY_DAYS) { note = 'Expires in ' + days + ' day(s)'; }
        return formatDate(item.expiry) + (note ? '<br><small class="text-muted">' + note + '</small>' : '');
    }

    function findItem(id) {
        return items.find(function (i) { return i.id === id; });
    }

    // ---------- Search + filters, then sorting ----------
    function getVisibleItems() {
        var text = searchInput.value.trim().toLowerCase();
        var category = categoryFilter.value;
        var status = statusFilter.value;

        var list = items.filter(function (i) {
            var matchText = i.name.toLowerCase().includes(text) ||
                            i.id.toLowerCase().includes(text) ||
                            i.supplier.toLowerCase().includes(text);
            var matchCategory = category === 'all' || i.category === category;
            var matchStatus = status === 'all' || getStatus(i) === status;
            return matchText && matchCategory && matchStatus;
        });

        list.sort(function (a, b) {
            var x, y;
            if (sortKey === 'status') { x = getStatus(a); y = getStatus(b); }
            else if (sortKey === 'expiry') { x = a.expiry || '9999-12-31'; y = b.expiry || '9999-12-31'; }
            else { x = a[sortKey]; y = b[sortKey]; }

            var result = (typeof x === 'number') ? x - y : String(x).localeCompare(String(y));
            return sortDirection === 'asc' ? result : -result;
        });
        return list;
    }

    // ---------- Draw the table ----------
    function render() {
        var list = getVisibleItems();
        var rows = '';

        list.forEach(function (i) {
            var status = getStatus(i);
            rows += '<tr>' +
                '<td class="fw-semibold">' + i.id + '</td>' +
                '<td>' + escapeHtml(i.name) + '</td>' +
                '<td>' + i.category + '</td>' +
                '<td>' + i.quantity + '</td>' +
                '<td>' + i.unit + '</td>' +
                '<td>' + escapeHtml(i.supplier) + '</td>' +
                '<td>' + expiryHtml(i) + '</td>' +
                '<td><span class="badge-status ' + badgeClass(status) + '">' + status + '</span></td>' +
                '<td class="text-nowrap">' +
                    '<button class="btn btn-outline-primary btn-sm me-1" data-action="view" data-id="' + i.id + '" title="View" aria-label="View ' + escapeHtml(i.name) + '"><i class="bi bi-eye"></i></button>' +
                    '<button class="btn btn-outline-primary btn-sm me-1" data-action="edit" data-id="' + i.id + '" title="Edit" aria-label="Edit ' + escapeHtml(i.name) + '"><i class="bi bi-pencil"></i></button>' +
                    '<button class="btn btn-outline-danger btn-sm" data-action="delete" data-id="' + i.id + '" title="Delete" aria-label="Delete ' + escapeHtml(i.name) + '"><i class="bi bi-trash"></i></button>' +
                '</td>' +
                '</tr>';
        });
        tableBody.innerHTML = rows;

        var isEmpty = list.length === 0;
        emptyState.classList.toggle('d-none', !isEmpty);
        tableCard.classList.toggle('d-none', isEmpty);
        resultInfo.textContent = 'Showing ' + list.length + ' of ' + items.length + ' items';

        // Sort arrows in the table header
        document.querySelectorAll('[data-sort]').forEach(function (button) {
            var icon = button.querySelector('i');
            if (button.dataset.sort === sortKey) {
                icon.className = 'bi ' + (sortDirection === 'asc' ? 'bi-caret-up-fill' : 'bi-caret-down-fill');
            } else {
                icon.className = 'bi bi-arrow-down-up';
            }
        });
    }

    // ---------- Search / filter events ----------
    [searchInput, categoryFilter, statusFilter].forEach(function (control) {
        control.addEventListener('input', render);
    });

    // ---------- Sorting: click a column heading ----------
    document.querySelector('thead').addEventListener('click', function (event) {
        var button = event.target.closest('[data-sort]');
        if (!button) { return; }
        if (sortKey === button.dataset.sort) {
            sortDirection = sortDirection === 'asc' ? 'desc' : 'asc';   // same column: flip
        } else {
            sortKey = button.dataset.sort;
            sortDirection = 'asc';
        }
        render();
    });

    // ---------- Add / Edit form helpers ----------
    // Expiry date cannot be before the purchase date
    function checkDates() {
        var purchase = form.elements['purchase_date'].value;
        var expiry = form.elements['expiry_date'];
        if (expiry.value && purchase && expiry.value < purchase) {
            expiry.setCustomValidity('Expiry date is before purchase date');
        } else {
            expiry.setCustomValidity('');
        }
    }
    form.elements['purchase_date'].addEventListener('input', checkDates);
    form.elements['expiry_date'].addEventListener('input', checkDates);

    function openForm(item) {
        form.reset();
        form.classList.remove('was-validated');
        form.elements['purchase_date'].max = dateFromToday(0);   // no future purchase dates
        editingId = item ? item.id : null;

        document.getElementById('itemModalLabel').textContent = item ? 'Edit Item' : 'Add Inventory Item';
        document.getElementById('saveItemBtn').textContent = item ? 'Save Changes' : 'Add Item';

        if (item) {
            form.elements['item_name'].value = item.name;
            form.elements['category'].value = item.category;
            form.elements['quantity'].value = item.quantity;
            form.elements['unit'].value = item.unit;
            form.elements['supplier'].value = item.supplier;
            form.elements['purchase_date'].value = item.purchase;
            form.elements['expiry_date'].value = item.expiry;
            form.elements['min_stock'].value = item.min;
        } else {
            form.elements['purchase_date'].value = dateFromToday(0);
        }
        itemModal.show();
    }

    document.getElementById('addItemBtn').addEventListener('click', function () { openForm(null); });

    // ---------- Save (add or edit) ----------
    form.addEventListener('submit', function (event) {
        event.preventDefault();
        checkDates();

        if (!form.checkValidity()) {
            form.classList.add('was-validated');
            return;
        }

        var data = {
            name: form.elements['item_name'].value.trim(),
            category: form.elements['category'].value,
            quantity: parseFloat(form.elements['quantity'].value),
            unit: form.elements['unit'].value,
            supplier: form.elements['supplier'].value.trim(),
            purchase: form.elements['purchase_date'].value,
            expiry: form.elements['expiry_date'].value,
            min: parseFloat(form.elements['min_stock'].value)
        };

        if (editingId) {
            Object.assign(findItem(editingId), data);
            showToast('Item updated (demo only).', 'success');
        } else {
            // Next ID: INV-011, INV-012 ...
            var maxNumber = items.reduce(function (max, i) { return Math.max(max, parseInt(i.id.slice(4), 10)); }, 0);
            data.id = 'INV-' + String(maxNumber + 1).padStart(3, '0');
            items.push(data);
            showToast('Item added (demo only).', 'success');
        }

        itemModal.hide();
        render();
    });

    // ---------- Row buttons: View / Edit / Delete ----------
    tableBody.addEventListener('click', function (event) {
        var button = event.target.closest('button[data-action]');
        if (!button) { return; }

        var item = findItem(button.dataset.id);
        selectedId = item.id;

        if (button.dataset.action === 'view') {
            var status = getStatus(item);
            document.getElementById('viewName').textContent = item.name;
            document.getElementById('viewId').textContent = item.id;
            document.getElementById('viewCategory').textContent = item.category;
            document.getElementById('viewQuantity').textContent = item.quantity + ' ' + item.unit;
            document.getElementById('viewMin').textContent = item.min + ' ' + item.unit;
            document.getElementById('viewSupplier').textContent = item.supplier;
            document.getElementById('viewPurchase').textContent = formatDate(item.purchase);
            document.getElementById('viewExpiry').textContent = item.expiry ? formatDate(item.expiry) : 'No expiry';
            var badge = document.getElementById('viewStatus');
            badge.textContent = status;
            badge.className = 'badge-status ' + badgeClass(status);
            viewModal.show();
        }

        if (button.dataset.action === 'edit') { openForm(item); }

        if (button.dataset.action === 'delete') {
            document.getElementById('deleteName').textContent = item.name;
            deleteModal.show();
        }
    });

    document.getElementById('confirmDelete').addEventListener('click', function () {
        items = items.filter(function (i) { return i.id !== selectedId; });
        deleteModal.hide();
        render();
        showToast('Item deleted (demo only).', 'danger');
    });

    render();   // first draw
});
