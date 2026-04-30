# MediBook — Doctor Appointment Booking System
## Complete Beginner's Guide

---

## 1. Project Overview

We are building **MediBook** — a web application that lets:

- **Patients** register, browse doctors, and book appointments
- **Doctors** log in, manage their schedule, and update appointment statuses
- **Admins** approve doctors, manage users, and view all system data

It is built with **PHP (no framework)**, **MySQL**, **HTML**, **CSS**, and **JavaScript**. It follows a clean **MVC pattern** (Model–View–Controller).

---

## 2. Folder Structure Explained

```
my-project/
│
├── index.php            ← ENTRY POINT. Every URL hits this file first.
├── .htaccess            ← Tells Apache to route all URLs through index.php
│
├── config/
│   └── database.php     ← Database credentials and connection class
│
├── app/
│   ├── Core/
│   │   ├── Router.php       ← Reads the URL, calls the right controller
│   │   ├── Controller.php   ← Base class all controllers extend
│   │   └── Model.php        ← Base class all models extend (DB methods)
│   │
│   ├── Controllers/
│   │   ├── HomeController.php        ← Public home/landing page
│   │   ├── AuthController.php        ← Login, register, logout
│   │   ├── PatientController.php     ← Patient dashboard, profile
│   │   ├── DoctorController.php      ← Doctor dashboard, schedule
│   │   ├── AppointmentController.php ← Book, cancel, view appointments
│   │   └── AdminController.php       ← Admin panel
│   │
│   ├── Models/
│   │   ├── UserModel.php        ← Patient/admin database operations
│   │   ├── DoctorModel.php      ← Doctor database operations
│   │   └── AppointmentModel.php ← Appointment database operations
│   │
│   ├── Views/
│   │   ├── partials/
│   │   │   ├── header.php   ← Navigation bar + flash messages (shared)
│   │   │   └── footer.php   ← Footer (shared)
│   │   ├── home/index.php         ← Landing page
│   │   ├── auth/
│   │   │   ├── login.php
│   │   │   ├── register.php
│   │   │   ├── doctor-login.php
│   │   │   └── doctor-register.php
│   │   ├── patient/
│   │   │   ├── dashboard.php
│   │   │   ├── appointments.php
│   │   │   ├── profile.php
│   │   │   └── doctors.php
│   │   ├── doctor/
│   │   │   ├── dashboard.php
│   │   │   ├── appointments.php
│   │   │   ├── schedule.php
│   │   │   └── profile.php
│   │   ├── appointment/
│   │   │   ├── book.php
│   │   │   └── view.php
│   │   ├── admin/
│   │   │   ├── dashboard.php
│   │   │   ├── doctors.php
│   │   │   ├── patients.php
│   │   │   └── appointments.php
│   │   └── errors/404.php
│   │
│   └── helpers.php      ← Utility functions (redirect, sanitize, etc.)
│
├── assets/
│   ├── css/style.css    ← All styling
│   └── js/main.js       ← All JavaScript
│
├── uploads/             ← Profile image uploads stored here
└── sql/
    └── schema.sql       ← Run this to create all database tables
```

---

## 3. Step-by-Step Setup Guide (FOR COMPLETE BEGINNERS)

### Step 1 — Install XAMPP

XAMPP gives you Apache (web server), MySQL (database), and PHP all in one installer.

1. Go to: **https://www.apachefriends.org**
2. Download **XAMPP for Windows** (or Mac)
3. Install it with default settings
4. Open the **XAMPP Control Panel**

### Step 2 — Start the Servers

In the XAMPP Control Panel:
- Click **Start** next to **Apache**
- Click **Start** next to **MySQL**

Both should turn green. If Apache shows red, port 80 may be in use — change Apache port to 8080 in Config.

### Step 3 — Place the Project Folder

1. Navigate to: `C:\xampp\htdocs\` (on Windows) or `/Applications/XAMPP/htdocs/` (on Mac)
2. Create a folder named **`my-project`** there
3. Copy ALL project files into `C:\xampp\htdocs\my-project\`

Your structure should look like:
```
C:\xampp\htdocs\my-project\
    ├── index.php
    ├── .htaccess
    ├── config\
    ├── app\
    ├── assets\
    ├── uploads\
    └── sql\
```

### Step 4 — Create the Database

1. Open your browser and go to: **http://localhost/phpmyadmin**
2. Click **"New"** on the left sidebar
3. Type the database name: `doctor_appointment_db`
4. Click **Create**
5. Click on `doctor_appointment_db` in the left sidebar
6. Click the **SQL** tab at the top
7. Open the file `sql/schema.sql` from your project
8. Copy ALL its contents and paste into the SQL box
9. Click **Go**

You will see tables created and sample data inserted.

### Step 5 — Check Database Config

Open `config/database.php` and verify:

```php
define('DB_HOST', 'localhost');   // Leave as is
define('DB_USER', 'root');        // XAMPP default is "root"
define('DB_PASS', '');            // XAMPP default is empty
define('DB_NAME', 'doctor_appointment_db');
define('BASE_URL', 'http://localhost/my-project'); // Match your folder name
```

> **If your XAMPP runs on port 8080**, change BASE_URL to:
> `'http://localhost:8080/my-project'`

### Step 6 — Enable mod_rewrite (for .htaccess to work)

1. In XAMPP Control Panel, click **Config** next to Apache
2. Open **httpd.conf**
3. Find this line: `#LoadModule rewrite_module modules/mod_rewrite.so`
4. Remove the `#` at the start to uncomment it
5. Find `AllowOverride None` and change it to `AllowOverride All`
6. Save and restart Apache

### Step 7 — Open the Project

Go to: **http://localhost/my-project**

You should see the MediBook home page!

---

## 4. Database Design

### Tables Overview

| Table | Purpose |
|-------|---------|
| `users` | Stores patients and admins |
| `doctors` | Stores doctor accounts |
| `doctor_schedules` | Which days/times each doctor is available |
| `appointments` | All appointment bookings |
| `notifications` | Simple notification messages |

### Table Details

**users** — Every patient who registers gets a row here. The `role` column is either `patient` or `admin`. Passwords are always stored hashed (never plain text).

**doctors** — Every doctor who registers. The `is_approved` column starts as `0` and admin must set it to `1` before the doctor can log in. The `is_active` column lets admin deactivate accounts.

**doctor_schedules** — Each row is one working day for a doctor. For example, "Dr. Sarah works Monday from 09:00 to 17:00 with 30-minute slots". Multiple rows per doctor for multiple days.

**appointments** — Each row is one booking. It connects a `patient_id` to a `doctor_id` with a date, time, and status (`pending` → `confirmed` → `completed` or `cancelled`).

---

## 5. How the MVC System Works

### The Flow (Every Page Request)

```
User types URL in browser
        ↓
.htaccess catches it → sends to index.php
        ↓
index.php loads: config, core files, helpers
        ↓
Router reads the URL path (e.g., "auth/login")
        ↓
Router finds: auth/login → AuthController@loginPage
        ↓
Router loads AuthController.php, creates AuthController object
        ↓
Calls loginPage() method
        ↓
loginPage() calls: $this->view('auth/login', [...])
        ↓
View file (auth/login.php) renders HTML
        ↓
HTML sent to browser → User sees the page
```

### When a Form is Submitted

```
User fills login form → clicks "Sign In"
        ↓
Browser sends POST to /auth/login
        ↓
Router → AuthController@loginProcess()
        ↓
loginProcess() gets form data: $_POST['email'], $_POST['password']
        ↓
Creates UserModel, calls $userModel->login($email, $password)
        ↓
UserModel queries the database, returns result
        ↓
If success: saves user info in $_SESSION, redirect to dashboard
If failure: saves error flash message, redirect back to login
        ↓
User sees dashboard or error message
```

---

## 6. Demo Login Accounts

All demo accounts use the password: **`password`**

| Role | Email | Password |
|------|-------|----------|
| Patient | patient@test.com | password |
| Admin | admin@hospital.com | password |
| Doctor 1 | sarah@hospital.com | password |
| Doctor 2 | rahim@hospital.com | password |
| Doctor 3 | fatima@hospital.com | password |

---

## 7. How to Test Everything

### Test Patient Flow
1. Go to `http://localhost/my-project`
2. Click **Sign Up** → register a new patient account
3. Login with your new account
4. Go to **Book Appointment**
5. Choose a doctor → pick a date → pick a time slot → submit
6. Go to **My Appointments** to see your booking
7. Try clicking **Cancel** on an appointment

### Test Doctor Flow
1. Go to `http://localhost/my-project/auth/doctor-login`
2. Login as `sarah@hospital.com` / `password`
3. View today's appointments on the dashboard
4. Go to **Appointments** → update a status to "Confirmed"
5. Go to **My Schedule** → add/remove availability days

### Test Admin Flow
1. Go to `http://localhost/my-project/auth/login`
2. Login as `admin@hospital.com` / `password`
3. View the dashboard statistics
4. Go to **Manage Doctors** → approve or deactivate a doctor
5. Go to **All Appointments** → see all system bookings

### Test Doctor Registration + Admin Approval
1. Register a new doctor at `/auth/doctor-register`
2. Try to login as that doctor → you'll see "Pending approval"
3. Login as admin → go to Manage Doctors → Approve the doctor
4. Now login as the doctor → it works!

---

## 8. Common Problems & Solutions

### "Page Not Found" for all pages
- **Cause:** mod_rewrite is not enabled
- **Fix:** Follow Step 6 in the setup guide above. Make sure `AllowOverride All` is set.

### "Database Connection Failed"
- **Cause:** Wrong credentials in `config/database.php`
- **Fix:** Make sure DB_USER is `root`, DB_PASS is `""` (empty), and the database `doctor_appointment_db` was created.

### Blank white page
- **Cause:** PHP error with error display off
- **Fix:** Add these lines at the top of `index.php` temporarily:
  ```php
  ini_set('display_errors', 1);
  error_reporting(E_ALL);
  ```

### Images not uploading
- **Cause:** `uploads/` folder not writable
- **Fix:** Right-click the `uploads` folder → Properties → give write permissions. On Linux: `chmod 755 uploads/`

### "Call to undefined function" errors
- **Cause:** A helper function is missing or file not loaded
- **Fix:** Check that `require_once` paths in `index.php` are correct and all files exist.

---

## 9. Security Features Built In

- All passwords hashed with `password_hash()` (bcrypt) — never stored plain
- All user input cleaned with `sanitize()` / `htmlspecialchars()` before display
- SQL injection prevented with **PDO prepared statements** throughout
- PHP files inside `uploads/` folder blocked by `.htaccess`
- Session-based authentication — not cookie manipulation
- Role checks on every protected route (`requireLogin()`, `requireDoctorLogin()`, `requireAdminLogin()`)
- Appointment ownership verified before cancel/update — patients can only cancel their own

---

## 10. Extending the Project

Here are things you can add to make it more complete:

| Feature | Where to add |
|---------|-------------|
| Email notifications | Create a `MailHelper` in `app/helpers.php` using PHP's `mail()` or PHPMailer |
| Pagination | Add `LIMIT` and `OFFSET` to model queries + page links in views |
| Search | Add a search input that filters the `doctors` table by name/specialization |
| Payment integration | Add a `payments` table and integrate bKash/Stripe before booking confirmation |
| Doctor ratings | Add a `ratings` table, let patients rate after `completed` appointments |
| Print appointment | Add a print button on the appointment detail view |
| Password reset | Add a `password_resets` table with token-based email reset flow |
