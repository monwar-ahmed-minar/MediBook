<?php
// ============================================================
// app/Controllers/AppointmentController.php
// Handles booking, viewing, cancelling appointments
// ============================================================

require_once __DIR__ . '/../Core/Controller.php';
require_once __DIR__ . '/../Models/AppointmentModel.php';
require_once __DIR__ . '/../Models/DoctorModel.php';
require_once __DIR__ . '/../Models/UserModel.php';

class AppointmentController extends Controller {
    
    private $appointmentModel;
    private $doctorModel;
    
    public function __construct() {
        $this->appointmentModel = new AppointmentModel();
        $this->doctorModel      = new DoctorModel();
    }
    
    // -------------------------------------------------------
    // bookPage() — Shows the Book Appointment wizard
    // URL: GET /appointment/book
    // -------------------------------------------------------
    public function bookPage() {
        requireLogin();
        
        $doctors         = $this->doctorModel->getApprovedDoctors();
        $specializations = $this->doctorModel->getAllSpecializations();
        
        $selectedDoctorId = $this->get('doctor_id');
        $selectedDoctor   = null;
        if ($selectedDoctorId) {
            $selectedDoctor = $this->doctorModel->findById((int)$selectedDoctorId);
        }
        
        $this->view('appointment/book', [
            'title'           => 'Book Appointment',
            'doctors'         => $doctors,
            'specializations' => $specializations,
            'selectedDoctor'  => $selectedDoctor,
        ]);
    }
    
    // -------------------------------------------------------
    // bookProcess() — Saves the booking
    // URL: POST /appointment/book
    // -------------------------------------------------------
    public function bookProcess() {
        requireLogin();
        
        $doctorId = (int)$this->post('doctor_id');
        $date     = trim($this->post('appointment_date'));
        $time     = trim($this->post('appointment_time'));
        $symptoms = sanitize($this->post('symptoms'));

        // ── Validation ──────────────────────────────────────
        if (empty($doctorId)) {
            setFlash('error', 'Please select a doctor.');
            redirect('appointment/book');
            return;
        }

        if (empty($date)) {
            setFlash('error', 'Please select a date.');
            redirect('appointment/book');
            return;
        }

        if (empty($time)) {
            setFlash('error', 'Please select a time slot.');
            redirect('appointment/book?doctor_id=' . $doctorId);
            return;
        }

        // Date must not be in the past
        if (strtotime($date) < strtotime('today')) {
            setFlash('error', 'Cannot book an appointment in the past.');
            redirect('appointment/book');
            return;
        }

        // Verify doctor exists and is approved
        $doctor = $this->doctorModel->findById($doctorId);
        if (!$doctor || !$doctor['is_approved']) {
            setFlash('error', 'Selected doctor is not available.');
            redirect('appointment/book');
            return;
        }

        // Normalise time to H:i:s so it always matches DB format
        // e.g. "9:00" or "09:00" both become "09:00:00"
        $time = date('H:i:s', strtotime($time));
        
        // ── Book ─────────────────────────────────────────────
        $result = $this->appointmentModel->book([
            'patient_id'       => $_SESSION['user_id'],
            'doctor_id'        => $doctorId,
            'appointment_date' => $date,
            'appointment_time' => $time,
            'symptoms'         => $symptoms,
            'status'           => 'pending',
        ]);
        
        if ($result['success']) {
            setFlash('success', 'Appointment booked successfully! Waiting for doctor confirmation.');
            redirect('patient/appointments');
        } else {
            setFlash('error', $result['message']);
            redirect('appointment/book?doctor_id=' . $doctorId);
        }
    }
    
    // -------------------------------------------------------
    // getSlots() — AJAX: time slots for a doctor + date
    // URL: GET /appointment/get-slots?doctor_id=1&date=2024-01-15
    // -------------------------------------------------------
    public function getSlots() {
        // Always return JSON - set header immediately
        header('Content-Type: application/json');

        $doctorId = (int)$this->get('doctor_id');
        $date     = trim($this->get('date'));
        
        if (!$doctorId || !$date) {
            echo json_encode(['slots' => [], 'error' => 'Missing doctor_id or date parameter.']);
            exit;
        }
        
        // Convert date to day name e.g. "2024-03-15" → "Friday"
        $dayOfWeek = date('l', strtotime($date));
        
        // Get doctor's schedule for that day
        $schedule = $this->doctorModel->getScheduleForDay($doctorId, $dayOfWeek);
        
        if (!$schedule) {
            echo json_encode([
                'slots'   => [],
                'message' => 'Doctor is not available on ' . $dayOfWeek . '. Please choose another date.'
            ]);
            exit;
        }
        
        // Generate all time slots e.g. ["09:00:00","09:30:00",...]
        $allSlots = generateTimeSlots(
            $schedule['start_time'],
            $schedule['end_time'],
            (int)$schedule['slot_duration']
        );

        if (empty($allSlots)) {
            echo json_encode(['slots' => [], 'message' => 'No slots available for this day.']);
            exit;
        }
        
        // Get already-booked slots (returns array of "H:i:s" strings)
        $bookedSlots = $this->appointmentModel->getBookedSlots($doctorId, $date);

        // Build slots array with availability flag
        $slots = [];
        foreach ($allSlots as $slot) {
            // Normalise to H:i:s for consistent comparison
            $normalised = date('H:i:s', strtotime($slot));
            $slots[] = [
                'time'      => $normalised,
                'display'   => formatTime($normalised),
                'available' => !in_array($normalised, $bookedSlots),
            ];
        }
        
        echo json_encode(['slots' => $slots]);
        exit;
    }
    
    // -------------------------------------------------------
    // cancel() — Patient cancels their appointment
    // URL: POST /appointment/cancel
    // -------------------------------------------------------
    public function cancel() {
        requireLogin();
        
        $appointmentId = (int)$this->post('appointment_id');
        $reason        = sanitize($this->post('reason'));
        
        if (!$appointmentId) {
            setFlash('error', 'Invalid appointment.');
            redirect('patient/appointments');
            return;
        }

        $result = $this->appointmentModel->cancel(
            $appointmentId,
            $_SESSION['user_id'],
            $reason,
            'patient'
        );
        
        if ($result['success']) {
            setFlash('success', $result['message']);
        } else {
            setFlash('error', $result['message']);
        }
        
        redirect('patient/appointments');
    }
    
    // -------------------------------------------------------
    // detail($id) — Appointment detail page
    // URL: GET /appointment/view/5
    // -------------------------------------------------------
    public function detail($id) {
        requireLogin();
        
        $appointment = $this->appointmentModel->findById((int)$id);
        
        if (!$appointment || $appointment['patient_id'] != $_SESSION['user_id']) {
            setFlash('error', 'Appointment not found.');
            redirect('patient/appointments');
            return;
        }
        
        $doctor = $this->doctorModel->findById($appointment['doctor_id']);
        
        $this->view('appointment/view', [
            'title'       => 'Appointment Details',
            'appointment' => $appointment,
            'doctor'      => $doctor,
        ]);
    }
    
    // -------------------------------------------------------
    // doctorUpdate() — Doctor confirms/completes/cancels
    // URL: POST /appointment/doctor-update
    // -------------------------------------------------------
    public function doctorUpdate() {
        requireDoctorLogin();
        
        $appointmentId   = (int)$this->post('appointment_id');
        $status          = $this->post('status');
        $notes           = sanitize($this->post('notes'));
        $allowedStatuses = ['confirmed', 'completed', 'cancelled'];

        if (!$appointmentId || !in_array($status, $allowedStatuses)) {
            setFlash('error', 'Invalid request.');
            redirect('doctor/appointments');
            return;
        }
        
        $appointment = $this->appointmentModel->findById($appointmentId);
        if (!$appointment || $appointment['doctor_id'] != $_SESSION['doctor_id']) {
            setFlash('error', 'Appointment not found.');
            redirect('doctor/appointments');
            return;
        }
        
        $this->appointmentModel->updateStatus($appointmentId, $status, $notes);
        setFlash('success', 'Appointment status updated to ' . ucfirst($status) . '.');
        redirect('doctor/appointments');
    }
}