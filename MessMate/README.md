# MessMate - Hostel Mess Management & Food Feedback System

HTML5 + CSS3 + JavaScript + Bootstrap 5 (frontend) and **PHP 8 + MySQL (mysqli)** (backend).

## Setup (XAMPP)
1. Project folder ko `C:\xampp\htdocs\` me rakho (jaise `htdocs\claude1`).
2. XAMPP me **Apache** aur **MySQL** start karo.
3. `http://localhost/phpmyadmin` -> **Import** -> `database/messmate_db.sql`.
4. Browser me `http://localhost/<folder>/setup.php` kholo (ek baar). Ye sirf localhost se chalta hai aur kaam ke baad
   khud ko delete karne ki koshish karta hai (na ho paye to khud delete kar do). Isse ye ban jata hai:
   - Admin: ID `admin` / Password `Admin@123`  (**pehle login ke baad badal do**)
   - Demo student: ID `2512105201` / Password `Student@123`
   - Is hafte ka menu, 10 inventory items, kuch feedback aur complaints
5. Agar `setup.php` abhi bhi folder me dikhe to use delete kar do.
6. `http://localhost/<folder>/index.php` kholo.
7. Background photo: `assets/images/login-bg.jpg`.

DB settings `config/db.php` me hain (default: user `root`, password khali, database `messmate_db`).

## Folder structure
```
index.php                     Home (guest)
pages/                        login, register, menu, about, contact (+ *_process.php, logout.php)
student/                      dashboard, menu, feedback, complaints, complaint-history, profile (+ *_process / *_update.php)
admin/                        dashboard, students, inventory, stock-monitor, menu-management,
                              feedback, complaints, reports (+ *_action.php, complaint_update.php)
includes/                     auth.php (session, guards, CSRF, flash), layout.php (sidebar/topbar),
                              menu_helpers.php, inventory_helpers.php, public.php
config/db.php                 mysqli connection
database/messmate_db.sql      6 tables
uploads/                      complaint photos (PHP execution blocked by .htaccess)
css/  js/  assets/            frontend
```

## Backend kaise kaam karta hai
| Cheez | Kahan |
|---|---|
| Register (hash, duplicate check) | `pages/register_process.php` |
| Login (password_verify, role, disabled check, session) | `pages/login_process.php` |
| Role guard har protected page par | `require_role('student'/'admin')` in `includes/auth.php` |
| Student: feedback / complaint (photo upload) / profile | `student/*_process.php`, `profile_update.php` |
| Admin: students / inventory / menu / complaints | `admin/*_action.php`, `complaint_update.php` |
| Contact form | `pages/contact_process.php` -> `contact_messages` table |
| Stock status (NOT stored in DB) | `includes/inventory_helpers.php` (`stock_status()`) |

Security: login attempts limit (5 galat koshish par 15 min lock, `login_attempts` table), safe session cookie (httponly, SameSite),
CSRF token sab forms me (login/register/contact bhi), error message URL me nahi (session flash), password min 8 characters,
contact form par honeypot + 30 sec cooldown, prepared statements (SQL injection), `htmlspecialchars` via `e()` (XSS), `password_hash()`,
CSRF token on logged-in forms, session id regenerate on login, server-side validation (JS bypass safe),
upload checks (real MIME type, 2 MB, random file name).

## Frontend JS (data ab PHP se aata hai)
`main.js` (sidebar, toast, password eye) · `validation.js` (generic form check; form me `action` ho to PHP ko submit)
· `admin-crud.js` (admin modals) · baaki ek-ek page ke chhote scripts.

## Abhi nahi bana
"Remember me" / "Forgot password" (email setup chahiye), pagination ke bina chhote lists, email notifications.

## Authorized registration (sirf hostel / mess students)
- Admin panel > **Authorized List**: student add karo ya CSV import (`student_id,name,phone,hostel,room`).
- Student register page par **Student ID + hostel office me registered phone** daalta hai. List me match ho tabhi account banta hai;
  name/hostel/room list se aate hain. Galat koshishon par IP lock (8 fail = 15 min).
- Admin kisi ko Block kare to uska login bhi band ho jata hai.

## Login nahi ho raha?
1. Naya DB: `database/messmate_db.sql` import (admin + demo student ab isme hi bante hain).
2. Purana DB: `database/upgrade_existing_db.sql` import. 3. Ya `setup.php` kholo (admin password `Admin@123` reset kar deta hai).
Login page par **Login As = Admin** chuno, ID `admin`.

## Live demo / deployment note
`config/db.php` in this repository uses XAMPP defaults (user `root`, empty password).
When deploying, edit that file on the server only and never commit real credentials.
Delete `setup.php` from any public server after running it, and change the default
admin password (`Admin@123`) immediately.
