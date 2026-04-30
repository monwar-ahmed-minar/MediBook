<?php
// ============================================================
// app/helpers.php
// Helper functions are small reusable tools used everywhere
// Think of them as your personal "utility belt"
// ============================================================

// -------------------------------------------------------
// redirect($url)
// Sends the user to a different page
// Usage: redirect('auth/login');
// -------------------------------------------------------
function redirect($url) {
    header("Location: " . BASE_URL . "/" . $url);
    exit(); // Always stop code after redirect
}

// -------------------------------------------------------
// sanitize($data)
// Cleans user input to prevent hacking (XSS attacks)
// Always use this before displaying user-typed content
// -------------------------------------------------------
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

// -------------------------------------------------------
// isLoggedIn()
// Checks if a patient is currently logged in
// Returns: true or false
// -------------------------------------------------------
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

// -------------------------------------------------------
// isDoctorLoggedIn()
// Checks if a doctor is currently logged in
// -------------------------------------------------------
function isDoctorLoggedIn() {
    return isset($_SESSION['doctor_id']) && !empty($_SESSION['doctor_id']);
}

// -------------------------------------------------------
// isAdminLoggedIn()
// Checks if admin is logged in
// -------------------------------------------------------
function isAdminLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

// -------------------------------------------------------
// requireLogin()
// Forces user to login before accessing a page
// Use at top of pages that need login
// -------------------------------------------------------
function requireLogin() {
    if (!isLoggedIn()) {
        $_SESSION['flash_error'] = 'Please login to continue.';
        redirect('auth/login');
    }
}

// -------------------------------------------------------
// requireDoctorLogin()
// Forces doctor to login before accessing doctor pages
// -------------------------------------------------------
function requireDoctorLogin() {
    if (!isDoctorLoggedIn()) {
        $_SESSION['flash_error'] = 'Please login as a doctor to continue.';
        redirect('auth/doctor-login');
    }
}

// -------------------------------------------------------
// requireAdminLogin()
// Forces admin login for admin pages
// -------------------------------------------------------
function requireAdminLogin() {
    if (!isAdminLoggedIn()) {
        $_SESSION['flash_error'] = 'Admin access required.';
        redirect('auth/login');
    }
}

// -------------------------------------------------------
// setFlash($type, $message)
// Sets a one-time message shown after redirect
// $type = 'success', 'error', 'info', 'warning'
// Usage: setFlash('success', 'Appointment booked!');
// -------------------------------------------------------
function setFlash($type, $message) {
    $_SESSION['flash_' . $type] = $message;
}

// -------------------------------------------------------
// getFlash($type)
// Gets and clears a flash message
// -------------------------------------------------------
function getFlash($type) {
    if (isset($_SESSION['flash_' . $type])) {
        $msg = $_SESSION['flash_' . $type];
        unset($_SESSION['flash_' . $type]); // Remove after reading (one-time use)
        return $msg;
    }
    return null;
}

// -------------------------------------------------------
// formatDate($date)
// Converts "2024-01-15" to "January 15, 2024"
// -------------------------------------------------------
function formatDate($date) {
    if (empty($date)) return 'N/A';
    return date('F j, Y', strtotime($date));
}

// -------------------------------------------------------
// formatTime($time)
// Converts "09:00:00" to "9:00 AM"
// -------------------------------------------------------
function formatTime($time) {
    if (empty($time)) return 'N/A';
    return date('g:i A', strtotime($time));
}

// -------------------------------------------------------
// getStatusBadgeClass($status)
// Returns CSS class for appointment status badge
// -------------------------------------------------------
function getStatusBadgeClass($status) {
    $classes = [
        'pending'   => 'badge-warning',
        'confirmed' => 'badge-success',
        'cancelled' => 'badge-danger',
        'completed' => 'badge-info',
    ];
    return $classes[$status] ?? 'badge-secondary';
}

// -------------------------------------------------------
// uploadImage($fileInput, $folder)
// Handles profile image uploads
// $fileInput = the name="" of the file input field
// Returns the filename or null
// -------------------------------------------------------
function uploadImage($fileInput, $folder = 'profiles') {
    if (!isset($_FILES[$fileInput]) || $_FILES[$fileInput]['error'] !== UPLOAD_ERR_OK) {
        return null; // No file or error
    }
    
    $file = $_FILES[$fileInput];
    
    // Check file type - only allow images
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    if (!in_array($file['type'], $allowedTypes)) {
        setFlash('error', 'Only JPG, PNG, GIF, WEBP images are allowed.');
        return null;
    }
    
    // Check file size (max 2MB)
    if ($file['size'] > 2 * 1024 * 1024) {
        setFlash('error', 'Image must be smaller than 2MB.');
        return null;
    }
    
    // Create upload directory if it doesn't exist
    $uploadDir = UPLOAD_PATH . $folder . '/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    // Generate a unique filename to avoid conflicts
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid() . '_' . time() . '.' . $extension;
    $destination = $uploadDir . $filename;
    
    if (move_uploaded_file($file['tmp_name'], $destination)) {
        return $folder . '/' . $filename; // Return relative path
    }
    
    return null;
}

// -------------------------------------------------------
// getProfileImage($imagePath, $type)
// Returns the full URL for a profile image
// If no image, returns a default avatar
// -------------------------------------------------------
function getProfileImage($imagePath, $type = 'user') {
    if (!empty($imagePath) && file_exists(UPLOAD_PATH . $imagePath)) {
        return BASE_URL . '/uploads/' . $imagePath;
    }
    // Default avatar based on type
    return BASE_URL . '/assets/img/default-' . $type . '.png';
}

// -------------------------------------------------------
// generateTimeSlots($startTime, $endTime, $duration)
// Creates appointment time slots (e.g., every 30 minutes)
// Example: 09:00, 09:30, 10:00, 10:30 ...
// -------------------------------------------------------
function generateTimeSlots($startTime, $endTime, $duration = 30) {
    $slots = [];
    $start = strtotime($startTime);
    $end = strtotime($endTime);
    
    while ($start < $end) {
        $slots[] = date('H:i:s', $start);
        $start += $duration * 60; // Add minutes in seconds
    }
    
    return $slots;
}

// -------------------------------------------------------
// truncateText($text, $length)
// Shortens long text with "..." at the end
// -------------------------------------------------------
function truncateText($text, $length = 100) {
    if (strlen($text) <= $length) return $text;
    return substr($text, 0, $length) . '...';
}
