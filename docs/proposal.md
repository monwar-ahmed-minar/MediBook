# MediBook — Full Project Reference
## Every File Explained, Every Connection Described

---

## SECTION 1 — What We Built

MediBook is a **Doctor Appointment Booking System** with three separate user roles:

| Role | What they can do |
|------|-----------------|
| **Patient** | Register, login, browse doctors, book appointments, cancel appointments, view history, edit profile |
| **Doctor** | Login, see today's schedule, manage all appointments, set weekly availability, update profile |
| **Admin** | Login, approve/reject doctors, activate/deactivate patients, view all appointments, see system stats |

The system uses a **custom MVC architecture** — no Laravel, no CodeIgniter — just raw PHP organized into folders that separate concerns cleanly.

---

## SECTION 2 — The MVC Pattern Explained Simply

**MVC = Model + View + Controller**

Think of a restaurant:

- **Model** = The kitchen. It handles the actual data (database). It doesn't know what the customer looks like.
- **View** = The dining room. It shows things to the user. It doesn't talk to the database directly.
- **Controller** = The waiter. It takes the customer's request, tells the kitchen what to make, then brings the food back.

In our project:

```
Patient clicks "Book Appointment"
        ↓
CONTROLLER (AppointmentController.php)
  — Receives the form data
  — Validates the inputs
  — Calls the Model
        ↓
MODEL (AppointmentModel.php)
  — Talks to MySQL database
  — Checks if slot is available
  — Inserts the booking row
  — Returns success/failure
        ↓
CONTROLLER (again)
  — Gets result from Model
  — If success: sets flash message, redirects
        ↓
VIEW (patient/appointments.php)
  — Shows the appointments list
  — Patient sees their new booking
```

---

## SECTION 3 — File-by-File Explanation

### `index.php` — The Front Door

Every single URL in the project goes through this one file. This is called the **Front Controller Pattern**.

When you visit `http://localhost/my-project/auth/login`:
1. Apache reads `.htaccess` and sends the request to `index.php`
2. `index.php` starts the session
3. Loads config, core classes, helpers
4. Creates a Router object
5. Registers all routes (URL → Controller@method mappings)
6. Calls `$router->dispatch()` which reads the URL and calls the right method

Without `index.php` as the entry point, you'd need a separate PHP file for every single page.

---

### `.htaccess` — The URL Rewriter

Apache configuration file. Its job:

```apache
RewriteEngine On
RewriteCond %{REQUEST_FILENAME} !-f   ← Skip if it's a real file (CSS, JS, images)
RewriteCond %{REQUEST_FILENAME} !-d   ← Skip if it's a real folder
RewriteRule ^(.*)$ index.php [QSA,L]  ← Send everything else to index.php
```

It also blocks direct access to PHP files inside `/uploads/` for security.

**Without this file:** URLs like `/auth/login` would give 404 errors because no file called `auth/login` exists. Everything would need `?page=login` style URLs.

---

### `config/database.php` — Database Connection

Defines 5 constants (settings you can change):
- `DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME` — MySQL credentials
- `BASE_URL` — the full URL prefix for your project

Also defines the `Database` class using the **Singleton Pattern**:
- First time `Database::getInstance()` is called → creates a new PDO connection
- Every time after → returns the SAME connection (not a new one)
- This prevents 100 database connections being opened on one page load

**PDO** (PHP Data Objects) is the modern, safe way to talk to MySQL. It uses **prepared statements** which prevent SQL injection attacks.

---

### `app/helpers.php` — Your Utility Belt

A collection of small functions used everywhere. Key ones:

```php
redirect('auth/login')        // Send user to a different URL
sanitize($userInput)          // Clean input to prevent XSS attacks
isLoggedIn()                  // Returns true/false — is a patient logged in?
isDoctorLoggedIn()            // Is a doctor logged in?
isAdminLoggedIn()             // Is an admin logged in?
requireLogin()                // If NOT logged in, redirect to login page
setFlash('success', 'Done!')  // Save a one-time message for after redirect
getFlash('success')           // Retrieve and delete that message
formatDate('2024-01-15')      // Returns "January 15, 2024"
formatTime('09:00:00')        // Returns "9:00 AM"
generateTimeSlots(...)        // Creates ["09:00", "09:30", "10:00"...] array
uploadImage('profile_image')  // Handles file upload, returns saved filename
getStatusBadgeClass($status)  // Returns CSS class for coloured status badge
```

**Why flash messages?** After a form submission you always `redirect()`. But redirecting loses all variables. Flash messages are stored in `$_SESSION` temporarily — they survive the redirect, then are deleted after being read once.

---

### `app/Core/Router.php` — The Traffic Director

Reads the current URL and maps it to the right controller method.

```php
// Registration example in index.php:
$router->get('auth/login',    'AuthController@loginPage');
$router->post('auth/login',   'AuthController@loginProcess');

// Dynamic route with parameter:
$router->get('appointment/view/{id}', 'AppointmentController@view');
// When user visits /appointment/view/7
// Router calls: AppointmentController->view(7)
```

Two types of routes:
- **Static**: `auth/login` — exact match
- **Dynamic**: `appointment/view/{id}` — `{id}` is a wildcard captured and passed to the method

The `dispatch()` method:
1. Gets current URL from `$_SERVER['REQUEST_URI']`
2. Strips the base path (`/my-project/`)
3. Gets HTTP method (`GET` or `POST`)
4. Searches the routes array for a match
5. Loads the controller file, creates an object, calls the method

---

### `app/Core/Controller.php` — Base Controller

All controllers extend this. It gives them three key methods:

**`view($file, $data)`** — Loads a view file and makes data available inside it:
```php
// In a controller:
$this->view('auth/login', ['error' => 'Wrong password', 'name' => 'John']);

// In auth/login.php view:
echo $error; // "Wrong password"
echo $name;  // "John"
```
The `extract($data)` call converts the array into individual variables automatically.

**`model($name)`** — Loads and returns a model object:
```php
$userModel = $this->model('UserModel');
$user = $userModel->findById(5);
```

**`json($data)`** — Returns JSON for AJAX requests:
```php
$this->json(['slots' => [...], 'message' => 'ok']);
// Outputs: {"slots":[...],"message":"ok"}
// Used by the time slot loader in the booking page
```

---

### `app/Core/Model.php` — Base Model

All models extend this. It gives them ready-made database methods:

| Method | SQL equivalent | Example |
|--------|---------------|---------|
| `findAll()` | `SELECT * FROM table` | Get all users |
| `findById(5)` | `SELECT * WHERE id=5` | Get one user |
| `findBy('email', 'x@y.com')` | `SELECT * WHERE email=?` | Find by email |
| `findAllBy('doctor_id', 3)` | `SELECT * WHERE doctor_id=3` | All of doctor's data |
| `create(['name'=>'John'])` | `INSERT INTO ...` | Add new row |
| `update(5, ['name'=>'Jane'])` | `UPDATE ... WHERE id=5` | Edit a row |
| `delete(5)` | `DELETE WHERE id=5` | Remove a row |
| `count()` | `SELECT COUNT(*)` | Total rows |
| `query($sql, $params)` | Custom SQL | Complex queries |

The `create()` method is clever — it builds the SQL dynamically:
```php
$this->create(['full_name' => 'John', 'email' => 'j@j.com', 'role' => 'patient']);
// Automatically becomes:
// INSERT INTO users (full_name, email, role) VALUES (?, ?, ?)
// with values: ['John', 'j@j.com', 'patient']
```

---

## SECTION 4 — Models Deep Dive

### `UserModel.php`

Handles patients and admins. Key methods beyond the base:

**`register($data)`**
- Checks email isn't already taken
- Hashes the password: `password_hash($pass, PASSWORD_DEFAULT)`
  - This produces something like: `$2y$10$abc123...` (60 characters)
  - The original password is mathematically impossible to recover from this
- Inserts into `users` table
- Returns `['success' => true/false, 'message' => '...']`

**`login($email, $password)`**
- Finds user by email
- Checks `is_active` — admin can block accounts
- Calls `password_verify($entered, $storedHash)` — this is the secure comparison
- Returns the user array on success

**Why not compare passwords directly?**
```php
// WRONG (never do this):
if ($password === $storedPassword) { ... }

// RIGHT (what we do):
if (password_verify($password, $storedHash)) { ... }
```
Because even if the database is stolen, attackers get only hashes, not real passwords.

---

### `DoctorModel.php`

Same structure as UserModel but with extra doctor-specific methods:

**`getScheduleForDay($doctorId, $dayOfWeek)`**
Called by the AJAX time-slot loader. Returns the doctor's start/end times for a specific day, e.g.:
```
{ start_time: "09:00:00", end_time: "17:00:00", slot_duration: 30 }
```

**`saveSchedule($doctorId, $schedules)`**
Replaces the entire schedule in one transaction:
1. `DELETE FROM doctor_schedules WHERE doctor_id = ?` — wipe old schedule
2. Loop and `INSERT` each new day row

This "delete and re-insert" approach is simpler than trying to update individual rows.

**`getDoctorStats($doctorId)`**
Runs 4 separate COUNT queries and returns them as one array for the dashboard cards.

---

### `AppointmentModel.php`

The most complex model. Key methods:

**`book($data)`** — The booking logic with two conflict checks:
1. **Slot conflict**: Is this exact doctor + date + time already booked?
2. **Duplicate booking**: Does this patient already have ANY appointment with this doctor on this date?

Both checks exclude `cancelled` appointments (so you can re-book a cancelled slot).

**`getBookedSlots($doctorId, $date)`**
Returns an array of already-taken times for a doctor on a date:
```php
['09:00:00', '10:30:00', '14:00:00']
```
The JavaScript booking page uses this to mark those time buttons as "Booked" (greyed out).

**`cancel($appointmentId, $userId, $reason, $userType)`**
Security check: verifies the person cancelling actually owns the appointment. A patient cannot cancel another patient's appointment even by guessing the ID.

---

## SECTION 5 — Controllers Deep Dive

### `AuthController.php`

Manages all login/logout/registration for all three user types.

**Pattern for every login method:**
```
1. Get POST data (email, password)
2. Validate (not empty, valid email format)
3. Call model login() method
4. If success:
     - Store user data in $_SESSION
     - Redirect to the right dashboard
5. If failure:
     - Store error in flash message
     - Redirect back to login page
```

**Sessions explained simply:**
```php
// After successful login, store info:
$_SESSION['user_id']   = 5;
$_SESSION['user_name'] = 'John Doe';
$_SESSION['role']      = 'patient';

// On any other page, check if logged in:
if (isset($_SESSION['user_id'])) {
    echo "Hello " . $_SESSION['user_name'];
}

// On logout, destroy everything:
session_destroy();
```
Sessions are stored on the server. The browser only gets a session ID cookie. This is more secure than storing user data in cookies.

---

### `AppointmentController.php`

**`bookPage()`** — Shows the booking form with:
- All approved doctors (for the selection grid)
- All specializations (for the filter buttons)
- Pre-selected doctor if `?doctor_id=5` is in the URL (coming from "Find Doctors" page)

**`bookProcess()`** — Processes form submission:
1. Validates doctor, date, and time are all provided
2. Checks date is not in the past
3. Calls `$appointmentModel->book(...)` 
4. On success: redirects to appointments list with success message
5. On failure: redirects back to booking page with error

**`getSlots()`** — The AJAX endpoint (called by JavaScript, not a browser page):
```
JavaScript calls: /appointment/get-slots?doctor_id=1&date=2024-03-15
                          ↓
PHP converts date to day name: "Friday"
Looks up doctor's Friday schedule
Generates all 30-min slots between start and end times
Fetches already-booked slots from database
Returns JSON like:
{
  "slots": [
    {"time": "09:00:00", "display": "9:00 AM", "available": true},
    {"time": "09:30:00", "display": "9:30 AM", "available": false},
    ...
  ]
}
```
JavaScript then renders the time slot buttons based on this response.

---

### `AdminController.php`

All methods start with `requireAdminLogin()` — if anyone tries to access `/admin/...` without being logged in as admin, they're immediately redirected to the login page.

**`approveDoctor($id)`**:
```php
// Updates: is_approved = 1, is_active = 1
$this->doctorModel->approveDoctor($id);
```
This is a GET request (clicking a link), not POST. For a production app you'd want POST with CSRF token protection. This is fine for a learning project.

**`togglePatient($id)`**: Reads current `is_active` status, flips it (0→1 or 1→0), saves. One method handles both activate and deactivate.

---

## SECTION 6 — Views Deep Dive

### The Partial System

Every page (except auth pages) includes two partials:

```php
<?php require_once __DIR__ . '/../partials/header.php'; ?>

<!-- page content here -->

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
```

**`header.php`** outputs:
- Full `<html>`, `<head>`, font/icon/CSS links
- The navbar with dynamic links based on who is logged in
- Flash message display (checks all 4 types: success/error/info/warning)
- Opens `<main class="main-content">`

**`footer.php`** outputs:
- Closes `</main>`
- The footer section
- `<script>` tag for `main.js`
- Closes `</body>` and `</html>`

This means changing the navbar or footer in ONE place updates every page.

---

### `Views/appointment/book.php` — The Most Complex View

This is a **3-step wizard** implemented in pure HTML/CSS/JavaScript:

**Step 1 — Doctor Selection:**
- Shows all doctors as clickable cards
- Clicking a card sets a hidden input `<input name="doctor_id">`
- Filter buttons show/hide cards by specialization using JavaScript
- "Continue" button is disabled until a doctor is selected

**Step 2 — Date & Time:**
- Date input has `min` set to tomorrow (can't book in the past)
- When date changes, JavaScript fires a `fetch()` AJAX call to `/appointment/get-slots`
- Renders time slot buttons from the JSON response
- Available slots are clickable; booked slots are grey and `disabled`
- Clicking a slot sets hidden `<input name="appointment_time">`

**Step 3 — Confirm:**
- Fills a summary table from JavaScript variables
- The actual `<form>` submit happens here
- All inputs from Steps 1 and 2 are hidden fields inside this same form

The "Back" buttons just show/hide `<div>` sections with `style.display` — the user never leaves the page until the final submit.

---

## SECTION 7 — Database Schema Relationships

```
users (patients)          doctors
     │                       │
     │ patient_id             │ doctor_id
     └───────────────┬────────┘
                     │
               appointments
               ┌────────────┐
               │ id         │
               │ patient_id │──→ users.id
               │ doctor_id  │──→ doctors.id
               │ date       │
               │ time       │
               │ status     │
               │ symptoms   │
               │ notes      │
               └────────────┘

doctors ──── doctor_schedules
  id    ────  doctor_id
              day_of_week
              start_time
              end_time
              slot_duration
```

**Foreign Keys** enforce integrity:
- If a doctor is deleted, all their `appointments` are deleted too (`ON DELETE CASCADE`)
- If a user is deleted, all their `appointments` are deleted too
- You cannot insert an appointment with a `doctor_id` that doesn't exist in `doctors`

---

## SECTION 8 — CSS Architecture

The stylesheet is organized in clear sections:

```
1. CSS Variables (design tokens)
2. Reset & base styles
3. Typography
4. Container
5. Navbar
6. Buttons
7. Alerts
8. Badges
9. Cards
10. Forms
11. Auth layout (split-screen login pages)
12. Dashboard layout (sidebar + main)
13. Stats cards
14. Tables
15. Home page sections (hero, steps, doctors, CTA)
16. Booking wizard styles
17. Schedule management styles
18. Profile styles
19. Modals
20. Admin-specific styles
21. Footer
22. Responsive breakpoints (1024px, 768px, 480px)
```

**CSS Variables** (at the top) mean you can change the entire colour scheme by editing 5 lines:
```css
--primary:   #2563eb;  /* Change this → entire site changes colour */
--secondary: #0d9488;
--success:   #16a34a;
--danger:    #dc2626;
--warning:   #d97706;
```

---

## SECTION 9 — JavaScript Explained

`main.js` runs after the DOM is loaded. It sets up:

1. **Mobile nav toggle** — hamburger button shows/hides nav links
2. **Auto-close alerts** — flash messages disappear after 5 seconds
3. **Confirm dangerous links** — elements with `data-confirm="..."` show a confirm dialog
4. **Table search** — if `#tableSearch` input exists, filters table rows live
5. **Escape key closes modals** — press Escape to close any open modal
6. **File input size check** — prevents uploading images over 2MB
7. **Form validation highlight** — turns required fields red if empty on submit

The **booking page** has its own embedded JavaScript because it's complex and self-contained:

```javascript
// Key variables tracking state:
let selectedDoctorId   = '';
let selectedDoctorName = '';
let selectedTime       = '';

// When doctor card is clicked:
function selectDoctor(id, name, spec, fee) {
    selectedDoctorId = id;
    document.getElementById('doctorIdInput').value = id;
    // Highlight selected card, enable "Continue" button
}

// When date is picked:
document.getElementById('appointment_date').addEventListener('change', function() {
    loadTimeSlots(selectedDoctorId, this.value);
    // Calls fetch() to /appointment/get-slots
    // Renders returned slots as buttons
});

// When time slot is clicked:
function selectTime(time, display, btn) {
    selectedTime = time;
    document.getElementById('timeInput').value = time;
    // Enable "Review Booking" button
}
```

---

## SECTION 10 — The Complete Request Lifecycle

### Example: Patient Books an Appointment

```
1. Patient is on dashboard, clicks "Book Appointment"

2. Browser sends: GET /my-project/appointment/book
   ↓
3. .htaccess rewrites to: GET /my-project/index.php
   ↓
4. index.php runs:
   - session_start() → reads existing session
   - Loads all files
   - Creates Router
   - Registers routes
   - $router->dispatch() called
   ↓
5. Router reads REQUEST_URI = "/my-project/appointment/book"
   Strips base path → "appointment/book"
   Method = GET
   Finds route: 'appointment/book' → 'AppointmentController@bookPage'
   ↓
6. Router loads AppointmentController.php
   Creates: $controller = new AppointmentController()
   Calls:   $controller->bookPage()
   ↓
7. AppointmentController::bookPage():
   requireLogin() → checks $_SESSION['user_id'] exists → OK
   $doctors = $this->doctorModel->getApprovedDoctors()
   → DoctorModel queries: SELECT * FROM doctors WHERE is_approved=1
   → Returns array of doctor rows
   $this->view('appointment/book', ['doctors' => $doctors, ...])
   ↓
8. Controller::view() in base Controller:
   extract(['doctors' => [...], ...]) → $doctors is now a variable
   require_once app/Views/appointment/book.php
   ↓
9. book.php runs, outputs HTML:
   - Includes header.php (navbar, CSS links)
   - Loops through $doctors → renders doctor cards
   - Includes footer.php (JS links)
   ↓
10. Browser receives HTML, renders the booking page

--- Patient selects doctor, picks date, picks time, submits ---

11. Browser sends: POST /my-project/appointment/book
    Form data: doctor_id=1, appointment_date=2024-03-20,
               appointment_time=10:00:00, symptoms=headache
    ↓
12. Router → AppointmentController@bookProcess()
    ↓
13. bookProcess():
    $doctorId = (int)$this->post('doctor_id')  → 1
    $date     = $this->post('appointment_date') → "2024-03-20"
    $time     = $this->post('appointment_time') → "10:00:00"
    
    Validation:
    - All fields present? ✓
    - Date not in past?   ✓
    ↓
14. $result = $appointmentModel->book([
        'patient_id'       => 5,  (from $_SESSION)
        'doctor_id'        => 1,
        'appointment_date' => '2024-03-20',
        'appointment_time' => '10:00:00',
        'symptoms'         => 'headache',
        'status'           => 'pending'
    ]);
    ↓
15. AppointmentModel::book():
    Runs conflict check query → no conflict found
    Runs duplicate check query → no duplicate
    INSERT INTO appointments (...) VALUES (...)
    Returns ['success' => true, 'id' => 42, 'message' => '...']
    ↓
16. Back in bookProcess():
    result is success
    setFlash('success', 'Appointment booked! Waiting for confirmation.')
    → Stores in $_SESSION['flash_success']
    redirect('patient/appointments')
    → header("Location: http://localhost/my-project/patient/appointments")
    ↓
17. Browser follows redirect: GET /patient/appointments
    ↓
18. PatientController@appointments():
    $appointments = $appointmentModel->getPatientAppointments(5)
    → JOIN query returns all patient's appointments with doctor names
    $this->view('patient/appointments', ['appointments' => [...]])
    ↓
19. patient/appointments.php renders
    header.php runs → sees $_SESSION['flash_success']
    → Outputs green alert: "Appointment booked! Waiting for confirmation."
    → Deletes flash from session (one-time use)
    Table shows the new appointment with status "Pending"
    ↓
20. Patient sees their new appointment on screen ✓
```

---

## SECTION 11 — Final Checklist Before Running

Go through this list in order:

- [ ] XAMPP installed and Apache + MySQL both showing green
- [ ] Project folder placed at `C:\xampp\htdocs\my-project\`
- [ ] Database `doctor_appointment_db` created in phpMyAdmin
- [ ] `sql/schema.sql` fully executed (all tables visible in phpMyAdmin)
- [ ] `config/database.php` — BASE_URL matches your setup
- [ ] mod_rewrite enabled in Apache config (`AllowOverride All`)
- [ ] `uploads/` folder exists (it does — `.gitkeep` is inside it)
- [ ] Open browser: `http://localhost/my-project` — home page loads
- [ ] Test login: `patient@test.com` / `password` → patient dashboard
- [ ] Test login: `admin@hospital.com` / `password` → admin dashboard
- [ ] Test login: `sarah@hospital.com` / `password` (Doctor login page) → doctor dashboard
- [ ] Book an appointment end-to-end as patient
- [ ] Confirm it as doctor
- [ ] Check it appears in admin appointments list

If all boxes are checked — your system is fully working. 🎉
