<?php
// ============================================================
// app/Controllers/DoctorController.php
// Doctor dashboard, appointments, and schedule management
// ============================================================

require_once __DIR__ . '/../Core/Controller.php';
require_once __DIR__ . '/../Models/DoctorModel.php';
require_once __DIR__ . '/../Models/AppointmentModel.php';

class DoctorController extends Controller {
    
    private $doctorModel;
    private $appointmentModel;
    
    public function __construct() {
        $this->doctorModel      = new DoctorModel();
        $this->appointmentModel = new AppointmentModel();
    }
    
    // -------------------------------------------------------
    // dashboard()
    // Doctor's home after login
    // URL: /doctor/dashboard
    // -------------------------------------------------------
    public function dashboard() {
        requireDoctorLogin();
        
        $doctorId     = $_SESSION['doctor_id'];
        $doctor       = $this->doctorModel->findById($doctorId);
        $stats        = $this->doctorModel->getDoctorStats($doctorId);
        $todayAppointments = $this->appointmentModel->getTodayAppointments($doctorId);
        
        $this->view('doctor/dashboard', [
            'title'             => 'Doctor Dashboard',
            'doctor'            => $doctor,
            'stats'             => $stats,
            'todayAppointments' => $todayAppointments,
        ]);
    }
    
    // -------------------------------------------------------
    // appointments()
    // All appointments for this doctor
    // -------------------------------------------------------
    public function appointments() {
        requireDoctorLogin();
        
        $appointments = $this->appointmentModel->getDoctorAppointments($_SESSION['doctor_id']);
        
        $this->view('doctor/appointments', [
            'title'        => 'My Appointments',
            'appointments' => $appointments,
        ]);
    }
    
    // -------------------------------------------------------
    // schedule()
    // Shows and manages doctor's weekly schedule
    // -------------------------------------------------------
    public function schedule() {
        requireDoctorLogin();
        
        $schedule = $this->doctorModel->getSchedule($_SESSION['doctor_id']);
        
        $this->view('doctor/schedule', [
            'title'    => 'My Schedule',
            'schedule' => $schedule,
        ]);
    }
    
    // -------------------------------------------------------
    // saveSchedule()
    // Saves the schedule form submission
    // -------------------------------------------------------
    public function saveSchedule() {
        requireDoctorLogin();
        
        $days      = $_POST['day'] ?? [];
        $starts    = $_POST['start'] ?? [];
        $ends      = $_POST['end'] ?? [];
        $durations = $_POST['duration'] ?? [];
        $available = $_POST['available'] ?? [];
        
        $schedules = [];
        foreach ($days as $key => $day) {
            if (!empty($day)) {
                $schedules[] = [
                    'day'       => $day,
                    'start'     => $starts[$key] ?? '09:00',
                    'end'       => $ends[$key] ?? '17:00',
                    'duration'  => $durations[$key] ?? 30,
                    'available' => isset($available[$key]) ? 1 : 1,
                ];
            }
        }
        
        $this->doctorModel->saveSchedule($_SESSION['doctor_id'], $schedules);
        
        setFlash('success', 'Schedule updated successfully.');
        redirect('doctor/schedule');
    }
    
    // -------------------------------------------------------
    // profile()
    // Doctor profile page
    // -------------------------------------------------------
    public function profile() {
        requireDoctorLogin();
        
        $doctor = $this->doctorModel->findById($_SESSION['doctor_id']);
        
        $this->view('doctor/profile', [
            'title'  => 'My Profile',
            'doctor' => $doctor,
        ]);
    }
    
    // -------------------------------------------------------
    // updateProfile()
    // -------------------------------------------------------
    public function updateProfile() {
        requireDoctorLogin();
        
        $data = [
            'full_name'        => sanitize($this->post('full_name')),
            'phone'            => sanitize($this->post('phone')),
            'specialization'   => sanitize($this->post('specialization')),
            'qualification'    => sanitize($this->post('qualification')),
            'experience_years' => (int)$this->post('experience_years'),
            'bio'              => sanitize($this->post('bio')),
            'consultation_fee' => (float)$this->post('consultation_fee'),
        ];
        
        $image = uploadImage('profile_image', 'doctors');
        if ($image) $data['profile_image'] = $image;
        
        $this->doctorModel->updateProfile($_SESSION['doctor_id'], $data);
        $_SESSION['doctor_name'] = $data['full_name'];
        
        setFlash('success', 'Profile updated.');
        redirect('doctor/profile');
    }
}
