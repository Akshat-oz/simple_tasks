/* ==========================================================
   MessMate - register.js
   Form register_process.php ko POST hota hai (wahi password_hash() karke
   users table me save karta hai aur duplicate email/ID check karta hai).
   JS sirf form check karta hai aur password match dekhta hai.
   ========================================================== */

document.addEventListener('DOMContentLoaded', function () {

    var form = document.getElementById('registerForm');
    var password = document.getElementById('password');
    var confirmPassword = document.getElementById('confirm_password');

    // Mark "confirm password" invalid when it does not match "password"
    function checkPasswordMatch() {
        if (confirmPassword.value !== password.value) {
            confirmPassword.setCustomValidity('Passwords do not match');
        } else {
            confirmPassword.setCustomValidity('');   // empty text = valid
        }
    }

    // Re-check while typing in either field
    password.addEventListener('input', checkPasswordMatch);
    confirmPassword.addEventListener('input', checkPasswordMatch);

    form.addEventListener('submit', function (event) {
        checkPasswordMatch();

        // Galat form: red messages dikhao aur rok do. Sahi form PHP tak jata hai.
        if (!form.checkValidity()) {
            event.preventDefault();
            form.classList.add('was-validated');
        }
    });
});
