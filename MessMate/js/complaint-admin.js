// Admin Complaints page: sirf modal bharna aur response check karna.
// Data ab PHP se aata hai (View button ke data-* attributes me), dummy data nahi.

document.addEventListener('DOMContentLoaded', function () {
    var modal = document.getElementById('detailsModal');
    var form = document.getElementById('responseForm');
    var textarea = document.getElementById('adminResponse');
    var progressBtn = document.getElementById('markProgressBtn');
    var resolvedBtn = document.getElementById('markResolvedBtn');

    function setText(id, value) {
        document.getElementById(id).textContent = value || '-';
    }

    // View button dabne par modal bharo
    modal.addEventListener('show.bs.modal', function (event) {
        var btn = event.relatedTarget;
        if (!btn) { return; }
        var d = btn.dataset;

        document.getElementById('complaintIdField').value = d.id;
        setText('dId', 'C-' + d.id);
        setText('dCategory', d.category);
        setText('dMeal', d.meal);
        setText('dDate', d.date);
        setText('dDescription', d.description);
        setText('dStudentName', d.name);
        setText('dStudentId', d.studentId);
        setText('dHostel', d.hostel);
        setText('dPhone', d.phone);

        // Status badge ka rang table wale badge se copy karo
        var rowBadge = btn.closest('tr').querySelector('.badge-status');
        var modalBadge = document.getElementById('dStatus');
        modalBadge.className = rowBadge.className;
        modalBadge.textContent = d.status;

        // Photo
        var img = document.getElementById('dImage');
        var noImg = document.getElementById('dNoImage');
        if (d.image) {
            img.src = d.image;
            img.classList.remove('d-none');
            noImg.classList.add('d-none');
        } else {
            img.removeAttribute('src');
            img.classList.add('d-none');
            noImg.classList.remove('d-none');
        }

        textarea.value = d.response || '';
        textarea.classList.remove('is-invalid');

        // Galat status buttons band
        progressBtn.disabled = (d.status !== 'Pending');
        resolvedBtn.disabled = (d.status === 'Resolved');
    });

    // Resolved ke liye response zaruri. (Server bhi check karta hai.)
    form.addEventListener('submit', function (event) {
        var action = event.submitter ? event.submitter.value : '';
        if (action === 'resolved' && textarea.value.trim() === '') {
            event.preventDefault();
            textarea.classList.add('is-invalid');
            textarea.focus();
        }
    });

    textarea.addEventListener('input', function () {
        textarea.classList.remove('is-invalid');
    });
});
