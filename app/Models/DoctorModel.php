<?php
// ============================================================
// app/Models/DoctorModel.php
// Handles everything related to DOCTORS
// ============================================================

require_once __DIR__ . '/../Core/Model.php';

class DoctorModel extends Model {
    
    protected $table = 'doctors';
    
    // -------------------------------------------------------
    // register($data)
    // Creates a new doctor account (pending admin approval)
    // -------------------------------------------------------
    public function register($data) {
        // Check for duplicate email
        $existing = $this->findBy('email', $data['email']);
        if ($existing) {
            return ['success' => false, 'message' => 'This email is already registered.'];
        }
        
        // Hash the password
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        $data['is_approved'] = 0; // Must be approved by admin first
        
        $id = $this->create($data);
        
        if ($id) {
            return ['success' => true, 'id' => $id, 'message' => 'Registration submitted! Wait for admin approval.'];
        }
        
        return ['success' => false, 'message' => 'Registration failed.'];
    }
    
    // -------------------------------------------------------
    // login($email, $password)
    // Doctor login with approval check
    // -------------------------------------------------------
    public function login($email, $password) {
        $doctor = $this->findBy('email', $email);
        
        if (!$doctor) {
            return ['success' => false, 'message' => 'No doctor account found with this email.'];
        }
        
        if (!$doctor['is_active']) {
            return ['success' => false, 'message' => 'Your account has been deactivated.'];
        }
        
        if (!$doctor['is_approved']) {
            return ['success' => false, 'message' => 'Your account is awaiting admin approval.'];
        }
        
        if (!password_verify($password, $doctor['password'])) {
            return ['success' => false, 'message' => 'Incorrect password.'];
        }
        
        return ['success' => true, 'doctor' => $doctor];
    }
    
    // -------------------------------------------------------
    // getApprovedDoctors()
    // Gets all approved doctors for the booking page
    // -------------------------------------------------------
    public function getApprovedDoctors() {
        return $this->query(
            "SELECT * FROM doctors WHERE is_approved = 1 AND is_active = 1 ORDER BY full_name"
        )->fetchAll();
    }
    
    // -------------------------------------------------------
    // getBySpecialization($spec)
    // Filters doctors by their specialty
    // -------------------------------------------------------
    public function getBySpecialization($spec) {
        return $this->query(
            "SELECT * FROM doctors WHERE specialization = ? AND is_approved = 1 AND is_active = 1",
            [$spec]
        )->fetchAll();
    }
    
    // -------------------------------------------------------
    // getAllSpecializations()
    // Gets list of all unique specializations (for filter dropdown)
    // -------------------------------------------------------
    public function getAllSpecializations() {
        return $this->query(
            "SELECT DISTINCT specialization FROM doctors WHERE is_approved = 1 ORDER BY specialization"
        )->fetchAll();
    }
    
    // -------------------------------------------------------
    // getSchedule($doctorId)
    // Gets a doctor's weekly availability schedule
    // -------------------------------------------------------
    public function getSchedule($doctorId) {
        return $this->query(
            "SELECT * FROM doctor_schedules WHERE doctor_id = ? ORDER BY FIELD(day_of_week, 'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday')",
            [$doctorId]
        )->fetchAll();
    }
    
    // -------------------------------------------------------
    // getScheduleForDay($doctorId, $dayOfWeek)
    // Gets schedule for a specific day (used when booking)
    // -------------------------------------------------------
    public function getScheduleForDay($doctorId, $dayOfWeek) {
        return $this->query(
            "SELECT * FROM doctor_schedules WHERE doctor_id = ? AND day_of_week = ? AND is_available = 1",
            [$doctorId, $dayOfWeek]
        )->fetch();
    }
    
    // -------------------------------------------------------
    // saveSchedule($doctorId, $schedules)
    // Saves/updates a doctor's schedule
    // -------------------------------------------------------
    public function saveSchedule($doctorId, $schedules) {
        // Delete old schedule for this doctor
        $this->query("DELETE FROM doctor_schedules WHERE doctor_id = ?", [$doctorId]);
        
        // Insert new schedule entries
        foreach ($schedules as $schedule) {
            if (isset($schedule['day']) && !empty($schedule['start']) && !empty($schedule['end'])) {
                $this->query(
                    "INSERT INTO doctor_schedules (doctor_id, day_of_week, start_time, end_time, slot_duration, is_available) VALUES (?, ?, ?, ?, ?, ?)",
                    [
                        $doctorId,
                        $schedule['day'],
                        $schedule['start'],
                        $schedule['end'],
                        $schedule['duration'] ?? 30,
                        $schedule['available'] ?? 1
                    ]
                );
            }
        }
        
        return true;
    }
    
    // -------------------------------------------------------
    // getDoctorStats($doctorId)
    // Stats for doctor dashboard
    // -------------------------------------------------------
    public function getDoctorStats($doctorId) {
        $total = $this->query(
            "SELECT COUNT(*) as total FROM appointments WHERE doctor_id = ?", [$doctorId]
        )->fetch()['total'];
        
        $pending = $this->query(
            "SELECT COUNT(*) as total FROM appointments WHERE doctor_id = ? AND status = 'pending'", [$doctorId]
        )->fetch()['total'];
        
        $today = $this->query(
            "SELECT COUNT(*) as total FROM appointments WHERE doctor_id = ? AND appointment_date = CURDATE()", [$doctorId]
        )->fetch()['total'];
        
        $completed = $this->query(
            "SELECT COUNT(*) as total FROM appointments WHERE doctor_id = ? AND status = 'completed'", [$doctorId]
        )->fetch()['total'];
        
        return compact('total', 'pending', 'today', 'completed');
    }
    
    // -------------------------------------------------------
    // updateProfile($id, $data)
    // -------------------------------------------------------
    public function updateProfile($id, $data) {
        if (empty($data['password'])) {
            unset($data['password']);
        } else {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }
        return $this->update($id, $data);
    }
    
    // -------------------------------------------------------
    // getPendingDoctors()
    // Admin sees doctors waiting for approval
    // -------------------------------------------------------
    public function getPendingDoctors() {
        return $this->query(
            "SELECT * FROM doctors WHERE is_approved = 0 ORDER BY created_at DESC"
        )->fetchAll();
    }
    
    // -------------------------------------------------------
    // approveDoctor($id) / rejectDoctor($id)
    // -------------------------------------------------------
    public function approveDoctor($id) {
        return $this->update($id, ['is_approved' => 1, 'is_active' => 1]);
    }
    
    public function rejectDoctor($id) {
        return $this->update($id, ['is_approved' => 0, 'is_active' => 0]);
    }
    
    // -------------------------------------------------------
    // getStats() - Admin dashboard stats
    // -------------------------------------------------------
    public function getStats() {
        $total = $this->count();
        $approved = $this->countBy('is_approved', 1);
        $pending = $this->countBy('is_approved', 0);
        return compact('total', 'approved', 'pending');
    }
}
