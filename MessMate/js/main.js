/* ==========================================================
   MessMate - main.js
   Small helpers shared by every page.
   FRONTEND DEMO ONLY: no server calls here.
   ========================================================== */

document.addEventListener('DOMContentLoaded', function () {

    /* ---------- 1. Sidebar open/close (mobile) ---------- */
    var sidebar = document.getElementById('sidebar');
    var openBtn = document.getElementById('sidebarToggle');
    var overlay = document.getElementById('sidebarOverlay');

    if (sidebar && openBtn) {
        openBtn.addEventListener('click', function () {
            sidebar.classList.toggle('show');
        });
    }
    if (sidebar && overlay) {
        overlay.addEventListener('click', function () {
            sidebar.classList.remove('show');
        });
    }

    /* ---------- 2. Password show/hide ----------
       Usage: <button type="button" class="toggle-password" data-target="password"> */
    document.querySelectorAll('.toggle-password').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var input = document.getElementById(btn.dataset.target);
            var icon = btn.querySelector('.bi');
            var isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            icon.classList.toggle('bi-eye', !isHidden);
            icon.classList.toggle('bi-eye-slash', isHidden);
        });
    });

    /* ---------- 3. Footer year ---------- */
    var yearSpan = document.getElementById('currentYear');
    if (yearSpan) { yearSpan.textContent = new Date().getFullYear(); }
});

/* ---------- 4. Toast notification (call from any page) ----------
   Example: showToast('Feedback submitted!', 'success');
   type can be: success | danger | warning | info
   Needs a <div id="toastContainer" class="toast-container ..."></div> in the page. */
function showToast(message, type) {
    type = type || 'success';
    var container = document.getElementById('toastContainer');
    if (!container) { return; }

    var toast = document.createElement('div');
    toast.className = 'toast align-items-center text-bg-' + type + ' border-0';
    toast.setAttribute('role', 'alert');
    toast.innerHTML =
        '<div class="d-flex">' +
        '<div class="toast-body">' + message + '</div>' +
        '<button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>' +
        '</div>';
    container.appendChild(toast);

    var bsToast = new bootstrap.Toast(toast, { delay: 3000 });
    bsToast.show();
    toast.addEventListener('hidden.bs.toast', function () { toast.remove(); });
}
