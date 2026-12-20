/* ==========================================================
   MessMate - complaints.js
   Form complaint_process.php ko POST hota hai (photo uploads/ folder me save hoti hai).
   JS sirf photo preview/check aur form validation karta hai.
   ========================================================== */

document.addEventListener('DOMContentLoaded', function () {

    var form = document.getElementById('complaintForm');
    var dateInput = document.getElementById('complaint_date');
    var imageInput = document.getElementById('complaint_image');
    var previewBox = document.getElementById('previewBox');
    var previewImg = document.getElementById('previewImg');
    var removeBtn = document.getElementById('removeImage');

    var MAX_SIZE_MB = 2;

    // Date box: default today, no future dates
    function setToday() {
        var now = new Date();
        var today = now.getFullYear() + '-' + String(now.getMonth() + 1).padStart(2, '0') + '-' + String(now.getDate()).padStart(2, '0');   // yyyy-mm-dd (local time)
        dateInput.value = today;
        dateInput.max = today;
    }
    setToday();

    // ---------- Image preview (only in the browser, no upload) ----------
    function clearImage() {
        imageInput.value = '';
        imageInput.setCustomValidity('');
        previewImg.src = '';
        previewBox.classList.add('d-none');
    }

    imageInput.addEventListener('change', function () {
        var file = imageInput.files[0];
        if (!file) { clearImage(); return; }

        // Check type and size
        if (!file.type.startsWith('image/')) {
            imageInput.setCustomValidity('Please choose an image file.');
            document.getElementById('imageError').textContent = 'Please choose an image file (JPG, PNG).';
            previewBox.classList.add('d-none');
            form.classList.add('was-validated');
            return;
        }
        if (file.size > MAX_SIZE_MB * 1024 * 1024) {
            imageInput.setCustomValidity('Image is too large.');
            document.getElementById('imageError').textContent = 'Image must be smaller than ' + MAX_SIZE_MB + ' MB.';
            previewBox.classList.add('d-none');
            form.classList.add('was-validated');
            return;
        }

        // Good file: show preview
        imageInput.setCustomValidity('');
        previewImg.src = URL.createObjectURL(file);
        previewBox.classList.remove('d-none');
    });

    removeBtn.addEventListener('click', clearImage);

    // ---------- Submit ----------
    form.addEventListener('submit', function (event) {
        // Galat form rok do. Sahi form (photo ke saath) PHP tak jata hai.
        if (!form.checkValidity()) {
            event.preventDefault();
            form.classList.add('was-validated');
        }
    });
});
