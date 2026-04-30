<?php
// ============================================================
// app/Controllers/PatientController.php
// Patient dashboard, profile, appointments list
// ============================================================

require_once __DIR__ . '/../Core/Controller.php';
require_once __DIR__ . '/../Models/UserModel.php';
require_once __DIR__ . '/../Models/AppointmentModel.php';
require_once __DIR__ . '/../Models/DoctorModel.php';

class PatientController extends Controller {
    
    private $userModel;
    private $appointmentModel;
    private $doctorModel;
    
    public function __construct() {
        $this->userModel        = new UserModel();
        $this->appointmentModel = new AppointmentModel();
        $this->doctorModel      = new DoctorModel();
    }
    
    // -------------------------------------------------------
    // dashboard()
    // Patient's home page after login
    // URL: /patient/dashboard
    // -------------------------------------------------------
    public function dashboard() {
        requireLogin();
        
        $userId = $_SESSION['user_id'];
        $user   = $this->userModel->findById($userId);
        
        // Get patient's appointments
        $appointments = $this->appointmentModel->getPatientAppointments($userId);
        
        // Count stats
        $stats = [
            'total'     => count($appointments),
            'pending'   => count(array_filter($appointments, fn($a) => $a['status'] === 'pending')),
            'upcoming'  => count(array_filter($appointments, fn($a) => in_array($a['status'], ['pending','confirmed']) && $a['appointment_date'] >= date('Y-m-d'))),
            'completed' => count(array_filter($appointments, fn($a) => $a['status'] === 'completed')),
        ];
        
        // Get recent appointments (last 3)
        $recentAppointments = array_slice($appointments, 0, 3);
        
        // Get available doctors
        $doctors = $this->doctorModel->getApprovedDoctors();
        
        $this->view('patient/dashboard', [
            'title'              => 'My Dashboard',
            'user'               => $user,
            'stats'              => $stats,
            'recentAppointments' => $recentAppointments,
            'doctors'            => $doctors,
        ]);
    }
    
    // -------------------------------------------------------
    // appointments()
    // Full list of patient's appointments
    // URL: /patient/appointments
    // -------------------------------------------------------
    public function appointments() {
        requireLogin();
        
        $appointments = $this->appointmentModel->getPatientAppointments($_SESSION['user_id']);
        
        $this->view('patient/appointments', [
            'title'        => 'My Appointments',
            'appointments' => $appointments,
        ]);
    }
    
    // -------------------------------------------------------
    // profile()
    // Shows patient's profile page
    // -------------------------------------------------------
    public function profile() {
        requireLogin();
        
        $user = $this->userModel->findById($_SESSION['user_id']);
        
        $this->view('patient/profile', [
            'title' => 'My Profile',
            'user'  => $user,
        ]);
    }
    
    // -------------------------------------------------------
    // updateProfile()
    // Saves profile changes
    // -------------------------------------------------------
    public function updateProfile() {
        requireLogin();
        
        $data = [
            'full_name'     => sanitize($this->post('full_name')),
            'phone'         => sanitize($this->post('phone')),
            'gender'        => $this->post('gender'),
            'date_of_birth' => $this->post('date_of_birth') ?: null,
            'address'       => sanitize($this->post('address')),
        ];
        
        // Handle profile image upload
        $image = uploadImage('profile_image', 'profiles');
        if ($image) {
            $data['profile_image'] = $image;
        }
        
        $this->userModel->updateProfile($_SESSION['user_id'], $data);
        
        // Update session name
        $_SESSION['user_name'] = $data['full_name'];
        
        setFlash('success', 'Profile updated successfully.');
        redirect('patient/profile');
    }
    
    // -------------------------------------------------------
    // doctors()
    // Shows list of all available doctors
    // -------------------------------------------------------
    public function doctors() {
        requireLogin();
        
        $specialization = $this->get('specialization');
        
        if ($specialization) {
            $doctors = $this->doctorModel->getBySpecialization($specialization);
        } else {
            $doctors = $this->doctorModel->getApprovedDoctors();
        }
        
        $specializations = $this->doctorModel->getAllSpecializations();
        
        $this->view('patient/doctors', [
            'title'           => 'Find Doctors',
            'doctors'         => $doctors,
            'specializations' => $specializations,
            'selected'        => $specialization,
        ]);
    }
}
