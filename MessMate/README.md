## Projects

- [MessMate](./MessMate): hostel mess management system (PHP, MySQL, Bootstrap)

# MessMate

**A web-based hostel mess management system** for managing daily menus, student feedback, complaints, and kitchen inventory in one place.

**Live demo:** [messmate.xo.je](http://messmate.xo.je)

---

## Overview

In many hostels, the mess menu, feedback, and complaints are handled on paper or over chat groups, which makes them hard to track. MessMate replaces that with a simple web app that has two roles:

- **Students** view the menu, rate meals, and raise complaints with photos.
- **Admins** manage the menu, students, inventory, and complaints, and review feedback reports.

## Features

### Student
- Register (only if listed in the hostel's authorized list), log in, edit profile, and change password
- View today's menu and the full weekly menu
- Rate meals and submit feedback
- Raise complaints with an optional photo, and track status (Pending, In Progress, Resolved)
- Read admin replies in complaint history
- Notification bell showing recent complaint updates

### Admin
- Dashboard summarizing students, complaints, and stock
- Manage students: enable, disable, edit, delete
- **Authorized List:** add students one by one or import from CSV; only listed students can register
- Menu management with duplicate protection (one entry per date and meal type)
- Inventory management with automatic stock status (In Stock, Low Stock, Near Expiry, Expired, Out of Stock)
- Stock Monitor for low-stock and expiring items
- Complaint handling: change status and reply to students
- Feedback overview with average ratings
- Reports with charts (Chart.js)

## Tech Stack

| Layer | Technology |
|---|---|
| Frontend | HTML5, CSS3, Bootstrap 5, JavaScript |
| Backend | PHP 8 (mysqli, prepared statements) |
| Database | MySQL |
| Charts | Chart.js |
| Local server | XAMPP (Apache + MySQL) |

## Security

- Passwords hashed with `password_hash()` and checked with `password_verify()`
- Role-based access control on every protected page
- CSRF tokens on all forms
- Prepared statements to prevent SQL injection; output escaped to prevent XSS
- Login lockout: 5 failed attempts lock the account and IP for 15 minutes
- Session cookies set to `HttpOnly` and `SameSite=Lax`; session ID regenerated on login
- Server-side validation on every form, so bypassing JavaScript does not help
- Image uploads checked for real MIME type, size (2 MB), and stored under random names
- PHP execution blocked in the `uploads/` folder via `.htaccess`
- Contact form protected by a honeypot field and a cooldown

## Getting Started (Local Setup)

**Requirements:** [XAMPP](https://www.apachefriends.org/) with PHP 8 and MySQL.

1. Clone or download this repository into `C:\xampp\htdocs\messmate`.
2. Start **Apache** and **MySQL** in the XAMPP control panel.
3. Open `http://localhost/phpmyadmin`, go to **Import**, and import `database/messmate_db.sql`.
4. Open `http://localhost/messmate/` in your browser.

The SQL file also creates two default accounts:

| Role | ID | Password |
|---|---|---|
| Admin | `admin` | `Admin@123` |
| Demo student | `2512105201` | `Student@123` |

> **Change the admin password after your first login.** Never keep default credentials on a public server.

**Optional:** open `http://localhost/messmate/setup.php` once to add sample menu, inventory, feedback, and complaints. It only runs from localhost, and you should delete it afterwards.

Database settings are in `config/db.php` (default: user `root`, empty password, database `messmate_db`).

## Deployment

MessMate needs a host that supports **PHP and MySQL**. It will not run on static hosts such as Netlify or GitHub Pages.

1. Create a MySQL database in your host's control panel.
2. Import `database/messmate_db.sql` through phpMyAdmin. If your host does not allow creating databases, remove the `CREATE DATABASE` and `USE` lines first.
3. Edit `config/db.php` **on the server** with the host, username, password, and database name. Do not commit real credentials.
4. Upload the project files to the web root (for example `htdocs`).
5. Change the default admin password.

## Project Structure

```
index.php             Home page (guests)
pages/                Login, register, menu, about, contact, terms
student/              Student dashboard, menu, feedback, complaints, profile
admin/                Dashboard, students, authorized list, inventory,
                      stock monitor, menu management, feedback, complaints, reports
includes/             Auth/session/CSRF helpers, shared layout, menu and inventory helpers
config/db.php         Database connection
database/             SQL schema and upgrade script
uploads/              Complaint photos (PHP execution blocked)
css/  js/  assets/    Frontend files
```

## Database

The schema has 8 tables: `users`, `menu`, `feedback`, `complaints`, `inventory`, `contact_messages`, `login_attempts`, and `hostel_students`. Inventory stock status is calculated at runtime from quantity, minimum stock, and expiry date rather than stored.

## Known Limitations

- "Remember me" and "Forgot password" are not implemented (they need email setup)
- No email notifications
- Notifications have no read/unread tracking

## Author

**Akshat Jaiswal**
BCA student | [LinkedIn](https://www.linkedin.com/in/akshatjais22)
