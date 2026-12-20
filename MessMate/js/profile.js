/* ==========================================================
   MessMate - profile.js (backend version)
   Profile ka data PHP dikhata aur save karta hai (profile_update.php).
   JS sirf form check karta hai: galat form ko rokta hai,
   sahi form ko PHP tak jaane deta hai.
   ========================================================== */

document.addEventListener('DOMContentLoaded', function () {

    var editForm = document.getElementById('editProfileForm');
    var passForm = document.getElementById('passwordForm');
    var newPass = document.getElementById('new_password');
    var confirmPass = document.getElementById('confirm_new_password');

    function checkMatch() {
        confirmPass.setCustomValidity(confirmPass.value !== newPass.value ? 'Passwords do not match' : '');
    }
    newPass.addEventListener('input', checkMatch);
    confirmPass.addEventListener('input', checkMatch);

    [editForm, passForm].forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (form === passForm) { checkMatch(); }
            if (!form.checkValidity()) {
                event.preventDefault();
                form.classList.add('was-validated');
            }
        });
    });

    // Modal dobara kholne par purane red messages hata do
    document.querySelectorAll('.modal').forEach(function (m) {
        m.addEventListener('show.bs.modal', function () {
            m.querySelectorAll('form').forEach(function (f) { f.classList.remove('was-validated'); });
        });
    });
});
