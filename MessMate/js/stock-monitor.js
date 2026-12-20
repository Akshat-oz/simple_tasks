/* ==========================================================
   MessMate - stock-monitor.js
   Builds three warning lists from the inventory data:
     1. Low Stock   -> quantity <= minimum level (includes 0)
     2. Near Expiry -> expires today or within 7 days
     3. Expired     -> expiry date is already over
   An item can be in more than one list (e.g. expired AND low).

   FRONTEND DEMO: data comes from inventory-data.js.
   Later PHP will use the same conditions in SQL, for example:
     SELECT * FROM inventory WHERE expiry_date < CURDATE()
   ========================================================== */

document.addEventListener('DOMContentLoaded', function () {

    var inv = MessMateInventory;
    var items = inv.items;

    // ---------- Build the three lists ----------
    function daysLeft(item) {
        return item.expiry ? inv.daysUntil(item.expiry) : null;   // null = no expiry date
    }

    var lowItems = items.filter(function (i) { return i.quantity <= i.min; })
        .sort(function (a, b) { return a.quantity - b.quantity; });

    var nearItems = items.filter(function (i) {
        var d = daysLeft(i);
        return d !== null && d >= 0 && d <= inv.NEAR_EXPIRY_DAYS;
    }).sort(function (a, b) { return daysLeft(a) - daysLeft(b); });

    var expiredItems = items.filter(function (i) {
        var d = daysLeft(i);
        return d !== null && d < 0;
    }).sort(function (a, b) { return daysLeft(a) - daysLeft(b); });

    // ---------- Fill the numbers on the three alert cards ----------
    document.getElementById('lowCount').textContent = lowItems.length;
    document.getElementById('nearCount').textContent = nearItems.length;
    document.getElementById('expiredCount').textContent = expiredItems.length;

    // ---------- Top message (most serious problem first) ----------
    var alertBox = document.getElementById('summaryAlert');
    if (expiredItems.length > 0) {
        alertBox.className = 'alert alert-danger d-flex align-items-center gap-2';
        alertBox.innerHTML = '<i class="bi bi-x-octagon-fill"></i><span><strong>' + expiredItems.length +
            ' item(s) have expired.</strong> Remove them from the kitchen and update the inventory.</span>';
    } else if (nearItems.length > 0 || lowItems.length > 0) {
        alertBox.className = 'alert alert-warning d-flex align-items-center gap-2';
        alertBox.innerHTML = '<i class="bi bi-exclamation-triangle-fill"></i><span>Some items need attention soon. Check the lists below.</span>';
    } else {
        alertBox.className = 'alert alert-success d-flex align-items-center gap-2';
        alertBox.innerHTML = '<i class="bi bi-check-circle-fill"></i><span>All stock is in good condition.</span>';
    }

    // ---------- Small helpers to build table rows ----------
    function emptyRow(columns, message) {
        return '<tr><td colspan="' + columns + '" class="text-center text-muted py-4">' + message + '</td></tr>';
    }

    // 1) Low stock table
    var lowRows = '';
    lowItems.forEach(function (i) {
        var out = i.quantity <= 0;
        lowRows += '<tr>' +
            '<td class="fw-semibold">' + inv.escapeHtml(i.name) + '</td>' +
            '<td>' + i.category + '</td>' +
            '<td>' + i.quantity + ' ' + i.unit + '</td>' +
            '<td>' + i.min + ' ' + i.unit + '</td>' +
            '<td>' + inv.escapeHtml(i.supplier) + '</td>' +
            '<td><span class="badge-status ' + (out ? 'badge-out-of-stock' : 'badge-low-stock') + '">' +
                (out ? 'Out of Stock' : 'Low Stock') + '</span></td>' +
            '</tr>';
    });
    document.getElementById('lowTableBody').innerHTML = lowRows || emptyRow(6, 'No low stock items. Great!');

    // 2) Near expiry table
    var nearRows = '';
    nearItems.forEach(function (i) {
        var d = daysLeft(i);
        var text = d === 0 ? 'Expires today' : 'Expires in ' + d + ' day(s)';
        nearRows += '<tr>' +
            '<td class="fw-semibold">' + inv.escapeHtml(i.name) + '</td>' +
            '<td>' + i.category + '</td>' +
            '<td>' + i.quantity + ' ' + i.unit + '</td>' +
            '<td>' + inv.formatDate(i.expiry) + '</td>' +
            '<td><span class="badge-status badge-near-expiry">' + text + '</span></td>' +
            '<td>' + inv.escapeHtml(i.supplier) + '</td>' +
            '</tr>';
    });
    document.getElementById('nearTableBody').innerHTML = nearRows || emptyRow(6, 'Nothing is close to expiry.');

    // 3) Expired table
    var expiredRows = '';
    expiredItems.forEach(function (i) {
        var d = Math.abs(daysLeft(i));
        expiredRows += '<tr>' +
            '<td class="fw-semibold">' + inv.escapeHtml(i.name) + '</td>' +
            '<td>' + i.category + '</td>' +
            '<td>' + i.quantity + ' ' + i.unit + '</td>' +
            '<td>' + inv.formatDate(i.expiry) + '</td>' +
            '<td><span class="badge-status badge-expired">Expired ' + d + ' day(s) ago</span></td>' +
            '<td>' + inv.escapeHtml(i.supplier) + '</td>' +
            '</tr>';
    });
    document.getElementById('expiredTableBody').innerHTML = expiredRows || emptyRow(6, 'No expired items.');
});
