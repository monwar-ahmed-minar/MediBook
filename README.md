# 🏥 MediBook — Doctor Appointment Booking System

A complete, beginner-friendly Doctor Appointment Booking System built with **pure PHP (OOP, no framework)**, **MySQL**, **HTML**, **CSS**, and **JavaScript**.

---

## ✅ Features

| Feature | Patient | Doctor | Admin |
|---------|:-------:|:------:|:-----:|
| Register & Login | ✓ | ✓ | ✓ |
| Dashboard | ✓ | ✓ | ✓ |
| Book Appointment | ✓ | — | — |
| View Appointments | ✓ | ✓ | ✓ |
| Cancel Appointment | ✓ | ✓ | — |
| Confirm / Complete Appointment | — | ✓ | — |
| Manage Weekly Schedule | — | ✓ | — |
| Approve / Reject Doctors | — | — | ✓ |
| Activate / Deactivate Patients | — | — | ✓ |
| Edit Profile + Upload Photo | ✓ | ✓ | — |
| Filter by Specialization | ✓ | — | — |
| Live Time Slot Picker (AJAX) | ✓ | — | — |

---

## 🚀 Quick Start

### 1. Requirements
- XAMPP (Apache + MySQL + PHP 8.0+)
- A browser

### 2. Install
```bash
# Place this folder inside:
C:\xampp\htdocs\my-project\

# Start Apache + MySQL in XAMPP Control Panel
```

### 3. Create Database
1. Go to `http://localhost/phpmyadmin`
2. Create database: `doctor_appointment_db`
3. Import `sql/schema.sql`

### 4. Configure
Edit `config/database.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'doctor_appointment_db');
define('BASE_URL', 'http://localhost/my-project');
```

### 5. Open
Visit: **http://localhost/my-project**

---

## 🔑 Demo Accounts (password: `password`)

| Role | Email |
|------|-------|
| Patient | patient@test.com |
| Admin | admin@hospital.com |
| Doctor | sarah@hospital.com |
| Doctor | rahim@hospital.com |
| Doctor | fatima@hospital.com |

---

## 📁 Project Structure

```
my-project/
├── index.php              ← Single entry point (Front Controller)
├── .htaccess              ← URL rewriting rules
├── config/database.php    ← DB credentials + connection class
├── app/
│   ├── Core/              ← Router, Base Controller, Base Model
│   ├── Controllers/       ← AuthController, AppointmentController, etc.
│   ├── Models/            ← UserModel, DoctorModel, AppointmentModel
│   ├── Views/             ← All HTML pages (partials, auth, patient, doctor, admin)
│   └── helpers.php        ← Utility functions
├── assets/
│   ├── css/style.css      ← All styles (2000+ lines, fully responsive)
│   └── js/main.js         ← Global JS + booking wizard logic
├── uploads/               ← Profile image uploads
├── sql/schema.sql         ← Full database schema + sample data
└── docs/
    ├── proposal.md        ← Full technical documentation
    └── user-guide.md      ← Setup guide + testing instructions
```

---

## 🛠 Tech Stack

- **Backend:** PHP 8.0+ (OOP, custom MVC, no framework)
- **Database:** MySQL with PDO prepared statements
- **Frontend:** HTML5, CSS3 (CSS Variables, Grid, Flexbox), Vanilla JS
- **Icons:** Font Awesome 6
- **Fonts:** DM Sans + DM Serif Display (Google Fonts)
- **Server:** Apache with mod_rewrite

---

## 🔒 Security

- Passwords hashed with `password_hash()` (bcrypt)
- SQL injection prevented via PDO prepared statements
- XSS prevented via `htmlspecialchars()` on all output
- PHP files in `/uploads/` blocked by `.htaccess`
- Session-based authentication with role checks on every route
- Appointment ownership verified before cancel/update

---

## 📖 Full Documentation

See `docs/proposal.md` for:
- Every file explained line by line
- Complete request lifecycle walkthrough
- Database schema with relationships
- CSS architecture breakdown
- JavaScript explained
- Final checklist before running

See `docs/user-guide.md` for:
- Step-by-step XAMPP setup
- How to test each user role
- Common problems and solutions
- How to extend the project
