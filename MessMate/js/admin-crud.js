/* ==========================================================
   MessMate - admin-crud.js
   Admin pages (Students, Inventory, Menu Management) ke modals ke liye
   ek hi generic script. Data PHP se aata hai.

   Kaise kaam karta hai:
   - Table ke button par   data-bs-toggle="modal" data-bs-target="#someModal"
                           data-row='{"name":"Rahul", ...}'  (PHP json_encode se)
   - Modal khulte hi:
       form.reset() -> phir row ki har key ko  <... name="key">  me bharta hai
       data-view="key"   wale elements me text daalta hai
       data-title / data-submit wale button attributes se modal ka title/button badalta hai
   - Form submit: galat ho to rokta hai, sahi ho to PHP ko jane deta hai.
   - <form data-autosubmit> ke select badalte hi submit.
   ========================================================== */

document.addEventListener('DOMContentLoaded', function () {

    // Filter form: select badalte hi submit
    document.querySelectorAll('form[data-autosubmit] select').forEach(function (sel) {
        sel.addEventListener('change', function () { sel.form.submit(); });
    });

    document.querySelectorAll('.modal').forEach(function (modal) {
        modal.addEventListener('show.bs.modal', function (event) {
            var btn = event.relatedTarget;
            if (!btn) { return; }

            var row = {};
            if (btn.dataset.row) {
                try { row = JSON.parse(btn.dataset.row); } catch (e) { row = {}; }
            }

            // 1. Forms: reset, phir bharo
            modal.querySelectorAll('form').forEach(function (form) {
                form.reset();
                form.classList.remove('was-validated');

                // Hidden id fields par reset() kaam nahi karta, isliye haath se khali karo
                // (warna Edit ke baad Add dabane par purana id reh jata)
                form.querySelectorAll('input[type="hidden"]').forEach(function (h) {
                    if (['csrf', 'action', 'from'].indexOf(h.name) === -1) { h.value = ''; }
                });
                Object.keys(row).forEach(function (key) {
                    var field = form.elements[key];
                    if (field && field.type !== 'file' && !(field instanceof RadioNodeList)) {
                        field.value = row[key] === null ? '' : row[key];
                    }
                });
            });

            // 2. Sirf dikhane wale elements
            modal.querySelectorAll('[data-view]').forEach(function (el) {
                var v = row[el.dataset.view];
                el.textContent = (v === undefined || v === null || v === '') ? '-' : v;
            });
            modal.querySelectorAll('[data-view-badge]').forEach(function (el) {
                var key = el.dataset.viewBadge;
                el.className = 'badge-status ' + (row[key + '_class'] || '');
                el.textContent = row[key] || '';
            });

            // 3. Title aur submit button ka text (Add / Edit)
            if (btn.dataset.title) {
                var title = modal.querySelector('.modal-title');
                if (title) { title.textContent = btn.dataset.title; }
            }
            if (btn.dataset.submit) {
                var sub = modal.querySelector('button[type="submit"]');
                if (sub) { sub.textContent = btn.dataset.submit; }
            }
        });
    });

    // Menu form: meal chunte hi default time bhar do (sirf jab time khali ho)
    var defaultTimes = { Breakfast: ['07:30', '09:00'], Lunch: ['12:30', '14:00'], Dinner: ['19:30', '21:00'] };
    document.querySelectorAll('.modal form').forEach(function (form) {
        var meal = form.elements['meal_type'];
        var from = form.elements['start_time'];
        var to = form.elements['end_time'];
        if (meal && from && to) {
            meal.addEventListener('change', function () {
                if (!from.value && !to.value && defaultTimes[meal.value]) {
                    from.value = defaultTimes[meal.value][0];
                    to.value = defaultTimes[meal.value][1];
                }
            });
        }
    });

    // Form check: galat form ko rok do, sahi form PHP ko jaye
    document.querySelectorAll('.modal form.needs-validation').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            var purchase = form.elements['purchase_date'];
            var expiry = form.elements['expiry_date'];
            if (purchase && expiry) {
                var bad = expiry.value && purchase.value && expiry.value < purchase.value;
                expiry.setCustomValidity(bad ? 'Expiry cannot be before the purchase date.' : '');
            }
            var from = form.elements['start_time'];
            var to = form.elements['end_time'];
            if (from && to) {
                to.setCustomValidity(from.value && to.value && to.value <= from.value ? 'End time must be after start time.' : '');
            }
            if (!form.checkValidity()) {
                event.preventDefault();
                form.classList.add('was-validated');
            }
        });
    });
});
