<?php
// ============================================================
// app/Models/AppointmentModel.php
// Handles all appointment operations
// ============================================================

require_once __DIR__ . '/../Core/Model.php';

class AppointmentModel extends Model {
    
    protected $table = 'appointments';
    
    // -------------------------------------------------------
    // book($data)
    // Books a new appointment
    // Checks for time conflicts before booking
    // -------------------------------------------------------
    public function book($data) {
        // Check if this time slot is already taken for this doctor
        // TIME_FORMAT ensures consistent HH:MM:SS comparison
        $conflict = $this->query(
            "SELECT id FROM appointments 
             WHERE doctor_id = ? 
             AND appointment_date = ? 
             AND TIME_FORMAT(appointment_time, '%H:%i:%s') = TIME_FORMAT(?, '%H:%i:%s') 
             AND status != 'cancelled'",
            [$data['doctor_id'], $data['appointment_date'], $data['appointment_time']]
        )->fetch();
        
        if ($conflict) {
            return ['success' => false, 'message' => 'This time slot is already booked. Please choose another time.'];
        }
        
        // Check if patient already has an appointment with this doctor on this date
        $duplicate = $this->query(
            "SELECT id FROM appointments 
             WHERE patient_id = ? AND doctor_id = ? AND appointment_date = ? AND status NOT IN ('cancelled')",
            [$data['patient_id'], $data['doctor_id'], $data['appointment_date']]
        )->fetch();
        
        if ($duplicate) {
            return ['success' => false, 'message' => 'You already have an appointment with this doctor on this date.'];
        }
        
        $id = $this->create($data);
        
        if ($id) {
            return ['success' => true, 'id' => $id, 'message' => 'Appointment booked successfully!'];
        }
        
        return ['success' => false, 'message' => 'Failed to book appointment. Try again.'];
    }
    
    // -------------------------------------------------------
    // cancel($appointmentId, $userId, $reason, $userType)
    // Cancels an appointment
    // Only the patient who booked OR the doctor can cancel
    // -------------------------------------------------------
    public function cancel($appointmentId, $userId, $reason = '', $userType = 'patient') {
        // Get the appointment
        $appointment = $this->findById($appointmentId);
        
        if (!$appointment) {
            return ['success' => false, 'message' => 'Appointment not found.'];
        }
        
        // Make sure only the right person can cancel
        if ($userType === 'patient' && $appointment['patient_id'] != $userId) {
            return ['success' => false, 'message' => 'You can only cancel your own appointments.'];
        }
        
        if ($userType === 'doctor' && $appointment['doctor_id'] != $userId) {
            return ['success' => false, 'message' => 'You can only cancel your own appointments.'];
        }
        
        // Can't cancel already completed or cancelled appointments
        if (in_array($appointment['status'], ['completed', 'cancelled'])) {
            return ['success' => false, 'message' => 'This appointment cannot be cancelled.'];
        }
        
        $this->update($appointmentId, [
            'status' => 'cancelled',
            'cancellation_reason' => $reason
        ]);
        
        return ['success' => true, 'message' => 'Appointment cancelled successfully.'];
    }
    
    // -------------------------------------------------------
    // getPatientAppointments($patientId)
    // Gets all appointments for a patient (with doctor info)
    // -------------------------------------------------------
    public function getPatientAppointments($patientId) {
        return $this->query(
            "SELECT a.*, d.full_name as doctor_name, d.specialization, d.profile_image as doctor_image
             FROM appointments a
             JOIN doctors d ON a.doctor_id = d.id
             WHERE a.patient_id = ?
             ORDER BY a.appointment_date DESC, a.appointment_time DESC",
            [$patientId]
        )->fetchAll();
    }
    
    // -------------------------------------------------------
    // getDoctorAppointments($doctorId)
    // Gets all appointments for a doctor (with patient info)
    // -------------------------------------------------------
    public function getDoctorAppointments($doctorId) {
        return $this->query(
            "SELECT a.*, u.full_name as patient_name, u.phone as patient_phone, u.email as patient_email
             FROM appointments a
             JOIN users u ON a.patient_id = u.id
             WHERE a.doctor_id = ?
             ORDER BY a.appointment_date DESC, a.appointment_time DESC",
            [$doctorId]
        )->fetchAll();
    }
    
    // -------------------------------------------------------
    // getTodayAppointments($doctorId)
    // Gets only today's appointments for a doctor
    // -------------------------------------------------------
    public function getTodayAppointments($doctorId) {
        return $this->query(
            "SELECT a.*, u.full_name as patient_name, u.phone as patient_phone
             FROM appointments a
             JOIN users u ON a.patient_id = u.id
             WHERE a.doctor_id = ? AND a.appointment_date = CURDATE() AND a.status != 'cancelled'
             ORDER BY a.appointment_time ASC",
            [$doctorId]
        )->fetchAll();
    }
    
    // -------------------------------------------------------
    // getBookedSlots($doctorId, $date)
    // Gets already-booked time slots for a date (for booking UI)
    // -------------------------------------------------------
    public function getBookedSlots($doctorId, $date) {
        // Use TIME_FORMAT to ensure MySQL returns time as HH:MM:SS
        // This guarantees consistent format for PHP in_array() comparison
        $rows = $this->query(
            "SELECT TIME_FORMAT(appointment_time, '%H:%i:%s') as appointment_time 
              FROM appointments 
              WHERE doctor_id = ? AND appointment_date = ? AND status NOT IN ('cancelled')",
            [$doctorId, $date]
        )->fetchAll();
        
        return array_column($rows, 'appointment_time');
    }
    
    // -------------------------------------------------------
    // updateStatus($id, $status, $notes)
    // Doctor updates appointment status
    // -------------------------------------------------------
    public function updateStatus($id, $status, $notes = '') {
        return $this->update($id, [
            'status' => $status,
            'notes' => $notes
        ]);
    }
    
    // -------------------------------------------------------
    // getAllAppointments()
    // Admin gets all appointments with doctor + patient names
    // -------------------------------------------------------
    public function getAllAppointments() {
        return $this->query(
            "SELECT a.*, 
                    u.full_name as patient_name, u.email as patient_email,
                    d.full_name as doctor_name, d.specialization
             FROM appointments a
             JOIN users u ON a.patient_id = u.id
             JOIN doctors d ON a.doctor_id = d.id
             ORDER BY a.created_at DESC"
        )->fetchAll();
    }
    
    // -------------------------------------------------------
    // getStats() - Dashboard statistics
    // -------------------------------------------------------
    public function getStats() {
        $total = $this->count();
        $pending = $this->countBy('status', 'pending');
        $confirmed = $this->countBy('status', 'confirmed');
        $completed = $this->countBy('status', 'completed');
        $cancelled = $this->countBy('status', 'cancelled');
        $today = $this->query(
            "SELECT COUNT(*) as total FROM appointments WHERE appointment_date = CURDATE()"
        )->fetch()['total'];
        
        return compact('total', 'pending', 'confirmed', 'completed', 'cancelled', 'today');
    }
    
    // -------------------------------------------------------
    // getRecentAppointments($limit)
    // Gets most recent appointments for admin dashboard
    // -------------------------------------------------------
    public function getRecentAppointments($limit = 5) {
        // Cast to int and embed directly - PDO LIMIT ? binding fails on some MySQL versions
        $limit = (int)$limit;
        return $this->query(
            "SELECT a.*, u.full_name as patient_name, d.full_name as doctor_name
             FROM appointments a
             JOIN users u ON a.patient_id = u.id
             JOIN doctors d ON a.doctor_id = d.id
             ORDER BY a.created_at DESC
             LIMIT {$limit}"
        )->fetchAll();
    }
}
