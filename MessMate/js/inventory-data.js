/* ==========================================================
   MessMate - inventory-data.js
   Dummy inventory data + helper functions shared by:
     inventory.js, stock-monitor.js (and later reports.js)
   Load this file BEFORE those scripts.

   FRONTEND DEMO: later PHP + MySQL will replace this file.

   STOCK STATUS RULES (checked in this order):
     1. Expired      -> expiry date is before today
     2. Out of Stock -> quantity is 0
     3. Near Expiry  -> expires within 7 days
     4. Low Stock    -> quantity <= minimum stock level
     5. In Stock     -> everything is fine
   ========================================================== */

var MessMateInventory = (function () {

    var NEAR_EXPIRY_DAYS = 7;

    // Date -> "yyyy-mm-dd" (local time)
    function toISO(date) {
        var m = String(date.getMonth() + 1).padStart(2, '0');
        var d = String(date.getDate()).padStart(2, '0');
        return date.getFullYear() + '-' + m + '-' + d;
    }

    // today + N days as "yyyy-mm-dd"
    function dateFromToday(offsetDays) {
        var d = new Date();
        d.setDate(d.getDate() + offsetDays);
        return toISO(d);
    }

    // whole days from today to a date (negative = in the past)
    function daysUntil(isoDate) {
        var today = new Date();
        today.setHours(0, 0, 0, 0);
        return Math.round((new Date(isoDate + 'T00:00:00') - today) / 86400000);
    }

    function formatDate(isoDate) {
        return new Date(isoDate + 'T00:00:00').toLocaleDateString('en-IN', { day: '2-digit', month: 'short', year: 'numeric' });
    }

    // Stops typed text from being treated as HTML
    function escapeHtml(text) {
        var div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    // The status rules written above
    function getStatus(item) {
        var days = item.expiry ? daysUntil(item.expiry) : null;

        if (days !== null && days < 0) { return 'Expired'; }
        if (item.quantity <= 0) { return 'Out of Stock'; }
        if (days !== null && days <= NEAR_EXPIRY_DAYS) { return 'Near Expiry'; }
        if (item.quantity <= item.min) { return 'Low Stock'; }
        return 'In Stock';
    }

    // Dummy data (dates are relative to today so every status shows)
    var items = [
        { id: 'INV-001', name: 'Rice',            category: 'Grains',     quantity: 8,  unit: 'kg', supplier: 'Sharma Traders',    purchase: dateFromToday(-20), expiry: dateFromToday(200), min: 20 },
        { id: 'INV-002', name: 'Wheat Flour',     category: 'Grains',     quantity: 60, unit: 'kg', supplier: 'Sharma Traders',    purchase: dateFromToday(-15), expiry: dateFromToday(90),  min: 25 },
        { id: 'INV-003', name: 'Cooking Oil',     category: 'Oils',       quantity: 5,  unit: 'L',  supplier: 'Krishna Agro',      purchase: dateFromToday(-30), expiry: dateFromToday(120), min: 10 },
        { id: 'INV-004', name: 'Milk',            category: 'Dairy',      quantity: 30, unit: 'L',  supplier: 'Amul Dairy Supply', purchase: dateFromToday(-3),  expiry: dateFromToday(2),   min: 15 },
        { id: 'INV-005', name: 'Vegetables',      category: 'Vegetables', quantity: 25, unit: 'kg', supplier: 'Local Mandi',       purchase: dateFromToday(-5),  expiry: dateFromToday(-1),  min: 10 },
        { id: 'INV-006', name: 'Toor Dal',        category: 'Pulses',     quantity: 45, unit: 'kg', supplier: 'Annapurna Foods',   purchase: dateFromToday(-25), expiry: dateFromToday(180), min: 20 },
        { id: 'INV-007', name: 'Sugar',           category: 'Grocery',    quantity: 40, unit: 'kg', supplier: 'Mehta Wholesale',   purchase: dateFromToday(-12), expiry: dateFromToday(300), min: 15 },
        { id: 'INV-008', name: 'Salt',            category: 'Grocery',    quantity: 0,  unit: 'kg', supplier: 'Mehta Wholesale',   purchase: dateFromToday(-40), expiry: '',                 min: 5 },
        { id: 'INV-009', name: 'Turmeric Powder', category: 'Spices',     quantity: 6,  unit: 'kg', supplier: 'Krishna Agro',      purchase: dateFromToday(-18), expiry: dateFromToday(60),  min: 3 },
        { id: 'INV-010', name: 'Paneer',          category: 'Dairy',      quantity: 8,  unit: 'kg', supplier: 'Amul Dairy Supply', purchase: dateFromToday(-2),  expiry: dateFromToday(3),   min: 5 }
    ];

    // Everything other scripts may use
    return {
        NEAR_EXPIRY_DAYS: NEAR_EXPIRY_DAYS,
        items: items,
        dateFromToday: dateFromToday,
        daysUntil: daysUntil,
        formatDate: formatDate,
        escapeHtml: escapeHtml,
        getStatus: getStatus
    };
})();
