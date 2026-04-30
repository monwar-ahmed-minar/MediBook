<?php
// ============================================================
// app/Models/UserModel.php
// Handles everything related to PATIENTS (users)
// Extends Model so it gets all the basic database methods
// ============================================================

require_once __DIR__ . '/../Core/Model.php';

class UserModel extends Model {
    
    // Tell the base model which table we work with
    protected $table = 'users';
    
    // -------------------------------------------------------
    // register($data)
    // Creates a new patient account
    // Called when someone fills the registration form
    // -------------------------------------------------------
    public function register($data) {
        // First check if this email is already registered
        $existing = $this->findBy('email', $data['email']);
        if ($existing) {
            return ['success' => false, 'message' => 'This email is already registered.'];
        }
        
        // Hash (encrypt) the password for security
        // NEVER store plain text passwords in a database!
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        
        // Set default role as patient
        $data['role'] = 'patient';
        
        // Insert into database
        $id = $this->create($data);
        
        if ($id) {
            return ['success' => true, 'id' => $id, 'message' => 'Registration successful!'];
        }
        
        return ['success' => false, 'message' => 'Registration failed. Please try again.'];
    }
    
    // -------------------------------------------------------
    // login($email, $password)
    // Checks login credentials for patients and admins
    // -------------------------------------------------------
    public function login($email, $password) {
        // Find user by email
        $user = $this->findBy('email', $email);
        
        if (!$user) {
            return ['success' => false, 'message' => 'No account found with this email.'];
        }
        
        // Check if account is active
        if (!$user['is_active']) {
            return ['success' => false, 'message' => 'Your account has been deactivated. Contact admin.'];
        }
        
        // Verify the password (compare plain text with the hash)
        if (!password_verify($password, $user['password'])) {
            return ['success' => false, 'message' => 'Incorrect password.'];
        }
        
        // Login successful!
        return ['success' => true, 'user' => $user];
    }
    
    // -------------------------------------------------------
    // updateProfile($id, $data)
    // Updates a patient's profile information
    // -------------------------------------------------------
    public function updateProfile($id, $data) {
        // Remove password from data if it's empty (user didn't want to change it)
        if (empty($data['password'])) {
            unset($data['password']);
        } else {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }
        
        return $this->update($id, $data);
    }
    
    // -------------------------------------------------------
    // changePassword($id, $currentPassword, $newPassword)
    // Allows user to change their password safely
    // -------------------------------------------------------
    public function changePassword($id, $currentPassword, $newPassword) {
        $user = $this->findById($id);
        
        if (!password_verify($currentPassword, $user['password'])) {
            return ['success' => false, 'message' => 'Current password is incorrect.'];
        }
        
        $hashed = password_hash($newPassword, PASSWORD_DEFAULT);
        $this->update($id, ['password' => $hashed]);
        
        return ['success' => true, 'message' => 'Password changed successfully.'];
    }
    
    // -------------------------------------------------------
    // getAllPatients()
    // Gets all users with role=patient (for admin panel)
    // -------------------------------------------------------
    public function getAllPatients() {
        return $this->query(
            "SELECT * FROM users WHERE role = 'patient' ORDER BY created_at DESC"
        )->fetchAll();
    }
    
    // -------------------------------------------------------
    // getStats()
    // Returns count statistics for admin dashboard
    // -------------------------------------------------------
    public function getStats() {
        $total = $this->countBy('role', 'patient');
        $active = $this->query(
            "SELECT COUNT(*) as total FROM users WHERE role='patient' AND is_active=1"
        )->fetch()['total'];
        
        return ['total' => $total, 'active' => $active];
    }
}
