<?php
// ============================================================
// app/Controllers/AdminController.php
// Admin panel - manages users, doctors, appointments
// ============================================================

require_once __DIR__ . '/../Core/Controller.php';
require_once __DIR__ . '/../Models/UserModel.php';
require_once __DIR__ . '/../Models/DoctorModel.php';
require_once __DIR__ . '/../Models/AppointmentModel.php';

class AdminController extends Controller {
    
    private $userModel;
    private $doctorModel;
    private $appointmentModel;
    
    public function __construct() {
        $this->userModel        = new UserModel();
        $this->doctorModel      = new DoctorModel();
        $this->appointmentModel = new AppointmentModel();
    }
    
    // -------------------------------------------------------
    // dashboard()
    // Admin's main dashboard with system statistics
    // URL: /admin/dashboard
    // -------------------------------------------------------
    public function dashboard() {
        requireAdminLogin();
        
        $userStats        = $this->userModel->getStats();
        $doctorStats      = $this->doctorModel->getStats();
        $appointmentStats = $this->appointmentModel->getStats();
        $recentAppointments = $this->appointmentModel->getRecentAppointments(5);
        $pendingDoctors   = $this->doctorModel->getPendingDoctors();
        
        $this->view('admin/dashboard', [
            'title'              => 'Admin Dashboard',
            'userStats'          => $userStats,
            'doctorStats'        => $doctorStats,
            'appointmentStats'   => $appointmentStats,
            'recentAppointments' => $recentAppointments,
            'pendingDoctors'     => $pendingDoctors,
        ]);
    }
    
    // -------------------------------------------------------
    // doctors()
    // List all doctors
    // URL: /admin/doctors
    // -------------------------------------------------------
    public function doctors() {
        requireAdminLogin();
        
        $doctors = $this->doctorModel->findAll();
        
        $this->view('admin/doctors', [
            'title'   => 'Manage Doctors',
            'doctors' => $doctors,
        ]);
    }
    
    // -------------------------------------------------------
    // approveDoctor($id)
    // Admin approves a doctor registration
    // URL: /admin/approve-doctor/5
    // -------------------------------------------------------
    public function approveDoctor($id) {
        requireAdminLogin();
        
        $this->doctorModel->approveDoctor($id);
        setFlash('success', 'Doctor approved successfully.');
        redirect('admin/doctors');
    }
    
    // -------------------------------------------------------
    // rejectDoctor($id)
    // Admin rejects/deactivates a doctor
    // -------------------------------------------------------
    public function rejectDoctor($id) {
        requireAdminLogin();
        
        $this->doctorModel->rejectDoctor($id);
        setFlash('success', 'Doctor has been deactivated.');
        redirect('admin/doctors');
    }
    
    // -------------------------------------------------------
    // patients()
    // List all patients
    // -------------------------------------------------------
    public function patients() {
        requireAdminLogin();
        
        $patients = $this->userModel->getAllPatients();
        
        $this->view('admin/patients', [
            'title'    => 'Manage Patients',
            'patients' => $patients,
        ]);
    }
    
    // -------------------------------------------------------
    // togglePatient($id)
    // Activate or deactivate a patient account
    // -------------------------------------------------------
    public function togglePatient($id) {
        requireAdminLogin();
        
        $user = $this->userModel->findById($id);
        if ($user) {
            $newStatus = $user['is_active'] ? 0 : 1;
            $this->userModel->update($id, ['is_active' => $newStatus]);
            $msg = $newStatus ? 'Patient activated.' : 'Patient deactivated.';
            setFlash('success', $msg);
        }
        redirect('admin/patients');
    }
    
    // -------------------------------------------------------
    // appointments()
    // List all appointments in the system
    // -------------------------------------------------------
    public function appointments() {
        requireAdminLogin();
        
        $appointments = $this->appointmentModel->getAllAppointments();
        
        $this->view('admin/appointments', [
            'title'        => 'All Appointments',
            'appointments' => $appointments,
        ]);
    }
    
    // -------------------------------------------------------
    // deleteDoctor($id)
    // Permanently removes a doctor
    // -------------------------------------------------------
    public function deleteDoctor($id) {
        requireAdminLogin();
        
        $this->doctorModel->delete($id);
        setFlash('success', 'Doctor removed from system.');
        redirect('admin/doctors');
    }
}
