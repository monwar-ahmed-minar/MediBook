<?php
// ============================================================
// index.php  — THE SINGLE ENTRY POINT
// ============================================================
// Every URL in this project is routed through this one file.
// The .htaccess file makes that happen automatically.
//
// FLOW:
//  Browser request
//    → .htaccess rewrites to index.php
//      → index.php loads config, helpers, core files
//        → Router reads the URL
//          → Router calls the right Controller method
//            → Controller uses Models and renders a View
// ============================================================

// Start the session (needed for login/logout, flash messages)
session_start();

// ── 1. LOAD CONFIG ───────────────────────────────────────────
require_once __DIR__ . '/config/database.php';   // DB settings + Database class

// ── 2. LOAD CORE CLASSES ────────────────────────────────────
require_once __DIR__ . '/app/Core/Model.php';        // Base Model
require_once __DIR__ . '/app/Core/Controller.php';   // Base Controller
require_once __DIR__ . '/app/Core/Router.php';       // URL Router

// ── 3. LOAD HELPERS ─────────────────────────────────────────
require_once __DIR__ . '/app/helpers.php';           // Utility functions

// ── 4. CREATE ROUTER & DEFINE ALL ROUTES ────────────────────
$router = new Router();

// ─────────────────────────────────────────────────────────────
// PUBLIC ROUTES (anyone can access)
// ─────────────────────────────────────────────────────────────
$router->get('',                         'HomeController@index');
$router->get('home',                     'HomeController@index');

// Patient Auth
$router->get('auth/login',               'AuthController@loginPage');
$router->post('auth/login',              'AuthController@loginProcess');
$router->get('auth/register',            'AuthController@registerPage');
$router->post('auth/register',           'AuthController@registerProcess');
$router->get('auth/logout',              'AuthController@logout');

// Doctor Auth
$router->get('auth/doctor-login',        'AuthController@doctorLoginPage');
$router->post('auth/doctor-login',       'AuthController@doctorLoginProcess');
$router->get('auth/doctor-register',     'AuthController@doctorRegisterPage');
$router->post('auth/doctor-register',    'AuthController@doctorRegisterProcess');
$router->get('auth/doctor-logout',       'AuthController@doctorLogout');

// ─────────────────────────────────────────────────────────────
// PATIENT ROUTES (must be logged in as patient)
// ─────────────────────────────────────────────────────────────
$router->get('patient/dashboard',        'PatientController@dashboard');
$router->get('patient/appointments',     'PatientController@appointments');
$router->get('patient/profile',          'PatientController@profile');
$router->post('patient/update-profile',  'PatientController@updateProfile');
$router->get('patient/doctors',          'PatientController@doctors');

// ─────────────────────────────────────────────────────────────
// APPOINTMENT ROUTES
// ─────────────────────────────────────────────────────────────
$router->get('appointment/book',         'AppointmentController@bookPage');
$router->post('appointment/book',        'AppointmentController@bookProcess');
$router->get('appointment/get-slots',    'AppointmentController@getSlots');   // AJAX
$router->post('appointment/cancel',      'AppointmentController@cancel');
$router->get('appointment/view/{id}',    'AppointmentController@detail');
$router->post('appointment/doctor-update','AppointmentController@doctorUpdate');

// ─────────────────────────────────────────────────────────────
// DOCTOR ROUTES (must be logged in as doctor)
// ─────────────────────────────────────────────────────────────
$router->get('doctor/dashboard',         'DoctorController@dashboard');
$router->get('doctor/appointments',      'DoctorController@appointments');
$router->get('doctor/schedule',          'DoctorController@schedule');
$router->post('doctor/save-schedule',    'DoctorController@saveSchedule');
$router->get('doctor/profile',           'DoctorController@profile');
$router->post('doctor/update-profile',   'DoctorController@updateProfile');

// ─────────────────────────────────────────────────────────────
// ADMIN ROUTES (must be logged in as admin)
// ─────────────────────────────────────────────────────────────
$router->get('admin/dashboard',          'AdminController@dashboard');
$router->get('admin/doctors',            'AdminController@doctors');
$router->get('admin/approve-doctor/{id}','AdminController@approveDoctor');
$router->get('admin/reject-doctor/{id}', 'AdminController@rejectDoctor');
$router->get('admin/delete-doctor/{id}', 'AdminController@deleteDoctor');
$router->get('admin/patients',           'AdminController@patients');
$router->get('admin/toggle-patient/{id}','AdminController@togglePatient');
$router->get('admin/appointments',       'AdminController@appointments');

// ── 5. DISPATCH — Let the router handle the current request ──
$router->dispatch();