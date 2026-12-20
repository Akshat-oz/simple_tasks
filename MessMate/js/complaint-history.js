/* ==========================================================
   MessMate - complaint-history.js (backend version)
   Data ab PHP se aata hai. JS ka kaam sirf:
     1. Status filter badalte hi form submit karna
     2. "View Details" par modal bharna (data-* attributes se)
   ========================================================== */

document.addEventListener('DOMContentLoaded', function () {

    var filter = document.getElementById('statusFilter');
    if (filter) {
        filter.addEventListener('change', function () {
            document.getElementById('filterForm').submit();
        });
    }

    var modal = document.getElementById('detailsModal');
    modal.addEventListener('show.bs.modal', function (event) {
        var btn = event.relatedTarget;
        if (!btn) { return; }
        var d = btn.dataset;

        document.getElementById('detailId').textContent = d.id;
        document.getElementById('detailCategory').textContent = d.category;
        document.getElementById('detailMeal').textContent = d.meal;
        document.getElementById('detailDate').textContent = d.date;
        document.getElementById('detailDescription').textContent = d.description;

        var badge = document.getElementById('detailStatus');
        badge.className = 'badge-status ' + d.statusClass;
        badge.textContent = d.status;

        var response = document.getElementById('detailResponse');
        response.textContent = d.response ? d.response : 'No response from the admin yet.';
    });
});
