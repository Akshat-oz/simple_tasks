/* ==========================================================
   MessMate - validation.js
   Frontend-only form validation using Bootstrap's built-in
   validation styles. Works for ANY form with class "needs-validation".

   How to use in HTML:
     <form class="needs-validation" novalidate data-success="Message sent!">
        <input name="email" type="email" class="form-control" required>
        <div class="invalid-feedback">Enter a valid email.</div>
     </form>

   Agar form me action="..." hai to sahi form PHP ko chala jata hai.
   Bina action wale form me sirf demo toast dikhta hai.
   ========================================================== */

document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('form.needs-validation').forEach(function (form) {

        form.addEventListener('submit', function (event) {

            // Pages with their own special rules (e.g. login) can add data-custom="true"
            if (form.dataset.custom === 'true') { return; }

            if (!form.checkValidity()) {
                // Invalid: stop and show red messages
                event.preventDefault();
                event.stopPropagation();
            } else if (form.getAttribute('action')) {
                // Valid aur action hai: form PHP ko jane do
                return;
            } else {
                // Valid par action nahi: DEMO behaviour
                event.preventDefault();
                showToast(form.dataset.success || 'Form submitted successfully!', 'success');
                form.reset();
                form.classList.remove('was-validated');
                return;
            }

            form.classList.add('was-validated');
        });
    });
});
