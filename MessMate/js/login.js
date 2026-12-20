/* ==========================================================
   MessMate - login.js (backend version)
   Demo login hata diya gaya hai. Ab form login_process.php ko
   POST hota hai, aur wahi password_verify() aur $_SESSION karta hai.

   JS ka kaam ab sirf:
     1. Khali fields par red validation dikhana (submit rokna)
     2. Sahi form ko PHP tak jaane dena
     3. URL ke ?registered=1 / ?logged_out=1 par toast dikhana
     4. Forgot Password ka message
   ========================================================== */

document.addEventListener('DOMContentLoaded', function () {

    var form = document.getElementById('loginForm');
    var forgotLink = document.getElementById('forgotLink');

    // 1 + 2: sirf tab rokte hain jab form galat ho.
    // Sahi form par preventDefault NAHI hai, to wo login_process.php tak jata hai.
    if (form) {
        form.addEventListener('submit', function (event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                form.classList.add('was-validated');
            }
        });
    }

    // 3: register / logout ke baad aaya message
    var params = new URLSearchParams(window.location.search);
    if (params.get('registered') === '1') {
        showToast('Account created! Please login.', 'success');
    } else if (params.get('logged_out') === '1') {
        showToast('You have been logged out.', 'info');
    }

    // 4: Forgot password: abhi backend nahi hai, isliye sirf message
    if (forgotLink) {
        forgotLink.addEventListener('click', function (event) {
            event.preventDefault();
            showToast('Password reset will be available after backend integration.', 'info');
        });
    }
});
