<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'MediBook' ?> | MediBook</title>
    
    <!-- Google Fonts: DM Serif Display + DM Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&display=swap" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <!-- Our Main CSS -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>

<!-- ========================================================
     TOP NAVIGATION BAR
     Shown on every page (except auth pages)
     ======================================================== -->
<nav class="navbar">
    <div class="container navbar-inner">
        
        <!-- Logo -->
        <a href="<?= BASE_URL ?>/" class="navbar-brand">
            <span class="brand-icon">⚕</span>
            <span class="brand-text">Medi<em>Book</em></span>
        </a>
        
        <!-- Navigation Links -->
        <ul class="nav-links" id="navLinks">
            <li><a href="<?= BASE_URL ?>/">Home</a></li>
            <li><a href="<?= BASE_URL ?>/patient/doctors">Doctors</a></li>
            
            <?php if (isLoggedIn()): ?>
                <?php if (isAdminLoggedIn()): ?>
                    <li><a href="<?= BASE_URL ?>/admin/dashboard">Admin Panel</a></li>
                <?php else: ?>
                    <li><a href="<?= BASE_URL ?>/patient/dashboard">Dashboard</a></li>
                    <li><a href="<?= BASE_URL ?>/appointment/book" class="btn btn-sm btn-primary">+ Book</a></li>
                <?php endif; ?>
                
                <li class="nav-user-menu">
                    <a href="#" class="nav-user-toggle">
                        <i class="fa fa-user-circle"></i>
                        <?= sanitize($_SESSION['user_name'] ?? 'User') ?>
                        <i class="fa fa-chevron-down fa-xs"></i>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a href="<?= BASE_URL ?>/patient/profile"><i class="fa fa-user"></i> My Profile</a></li>
                        <li><a href="<?= BASE_URL ?>/patient/appointments"><i class="fa fa-calendar"></i> Appointments</a></li>
                        <li class="divider"></li>
                        <li><a href="<?= BASE_URL ?>/auth/logout" class="text-danger"><i class="fa fa-sign-out-alt"></i> Logout</a></li>
                    </ul>
                </li>
                
            <?php elseif (isDoctorLoggedIn()): ?>
                <li><a href="<?= BASE_URL ?>/doctor/dashboard">Dashboard</a></li>
                <li class="nav-user-menu">
                    <a href="#" class="nav-user-toggle">
                        <i class="fa fa-user-md"></i>
                        Dr. <?= sanitize($_SESSION['doctor_name'] ?? 'Doctor') ?>
                        <i class="fa fa-chevron-down fa-xs"></i>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a href="<?= BASE_URL ?>/doctor/profile"><i class="fa fa-user"></i> My Profile</a></li>
                        <li><a href="<?= BASE_URL ?>/doctor/schedule"><i class="fa fa-clock"></i> My Schedule</a></li>
                        <li class="divider"></li>
                        <li><a href="<?= BASE_URL ?>/auth/doctor-logout" class="text-danger"><i class="fa fa-sign-out-alt"></i> Logout</a></li>
                    </ul>
                </li>
                
            <?php else: ?>
                <li><a href="<?= BASE_URL ?>/auth/login">Patient Login</a></li>
                <li><a href="<?= BASE_URL ?>/auth/doctor-login">Doctor Login</a></li>
                <li><a href="<?= BASE_URL ?>/auth/register" class="btn btn-sm btn-primary">Sign Up</a></li>
            <?php endif; ?>
        </ul>
        
        <!-- Mobile menu toggle -->
        <button class="nav-toggle" id="navToggle" aria-label="Menu">
            <span></span><span></span><span></span>
        </button>
    </div>
</nav>

<!-- Main content starts here -->
<main class="main-content">

<?php
// -------------------------------------------------------
// FLASH MESSAGES - shown once after redirect
// Success, error, info, warning messages
// -------------------------------------------------------
$flashTypes = ['success', 'error', 'info', 'warning'];
foreach ($flashTypes as $type) {
    $msg = getFlash($type);
    if ($msg): ?>
        <div class="alert alert-<?= $type ?> container" role="alert">
            <i class="fa <?= [
                'success' => 'fa-check-circle',
                'error'   => 'fa-exclamation-circle',
                'info'    => 'fa-info-circle',
                'warning' => 'fa-exclamation-triangle',
            ][$type] ?>"></i>
            <?= sanitize($msg) ?>
            <button class="alert-close" onclick="this.parentElement.remove()">×</button>
        </div>
    <?php endif;
}
?>
