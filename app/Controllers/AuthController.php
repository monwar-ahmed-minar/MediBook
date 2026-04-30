<?php
// ============================================================
// app/Controllers/AuthController.php
// Handles ALL login/logout/registration actions
// ============================================================

require_once __DIR__ . '/../Core/Controller.php';
require_once __DIR__ . '/../Models/UserModel.php';
require_once __DIR__ . '/../Models/DoctorModel.php';

class AuthController extends Controller {
    
    private $userModel;
    private $doctorModel;
    
    public function __construct() {
        $this->userModel = new UserModel();
        $this->doctorModel = new DoctorModel();
    }
    
    // -------------------------------------------------------
    // loginPage()
    // Shows the patient/admin login form
    // URL: /auth/login
    // -------------------------------------------------------
    public function loginPage() {
        // If already logged in, redirect to dashboard
        if (isLoggedIn()) {
            redirect('patient/dashboard');
        }
        $this->view('auth/login', ['title' => 'Patient Login']);
    }
    
    // -------------------------------------------------------
    // loginProcess()
    // Processes the login form submission
    // URL: POST /auth/login
    // -------------------------------------------------------
    public function loginProcess() {
        $email    = $this->post('email');
        $password = $this->post('password');
        
        // Basic validation
        if (empty($email) || empty($password)) {
            setFlash('error', 'Email and password are required.');
            redirect('auth/login');
        }
        
        // Try to login
        $result = $this->userModel->login($email, $password);
        
        if ($result['success']) {
            $user = $result['user'];
            
            // Store user info in SESSION (like a cookie but server-side)
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['user_email']= $user['email'];
            $_SESSION['role']      = $user['role'];
            
            setFlash('success', 'Welcome back, ' . $user['full_name'] . '!');
            
            // Redirect based on role
            if ($user['role'] === 'admin') {
                redirect('admin/dashboard');
            } else {
                redirect('patient/dashboard');
            }
        } else {
            setFlash('error', $result['message']);
            redirect('auth/login');
        }
    }
    
    // -------------------------------------------------------
    // registerPage()
    // Shows the patient registration form
    // URL: /auth/register
    // -------------------------------------------------------
    public function registerPage() {
        if (isLoggedIn()) {
            redirect('patient/dashboard');
        }
        $this->view('auth/register', ['title' => 'Patient Registration']);
    }
    
    // -------------------------------------------------------
    // registerProcess()
    // Processes the registration form
    // -------------------------------------------------------
    public function registerProcess() {
        $name     = sanitize($this->post('full_name'));
        $email    = sanitize($this->post('email'));
        $password = $this->post('password');
        $confirm  = $this->post('confirm_password');
        $phone    = sanitize($this->post('phone'));
        $gender   = $this->post('gender');
        $dob      = $this->post('date_of_birth');
        
        // Validation
        if (empty($name) || empty($email) || empty($password)) {
            setFlash('error', 'Name, email, and password are required.');
            redirect('auth/register');
        }
        
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            setFlash('error', 'Please enter a valid email address.');
            redirect('auth/register');
        }
        
        if (strlen($password) < 6) {
            setFlash('error', 'Password must be at least 6 characters.');
            redirect('auth/register');
        }
        
        if ($password !== $confirm) {
            setFlash('error', 'Passwords do not match.');
            redirect('auth/register');
        }
        
        // Register the user
        $result = $this->userModel->register([
            'full_name'     => $name,
            'email'         => $email,
            'password'      => $password,
            'phone'         => $phone,
            'gender'        => $gender,
            'date_of_birth' => $dob ?: null,
        ]);
        
        if ($result['success']) {
            setFlash('success', 'Registration successful! Please login.');
            redirect('auth/login');
        } else {
            setFlash('error', $result['message']);
            redirect('auth/register');
        }
    }
    
    // -------------------------------------------------------
    // doctorLoginPage()
    // Shows doctor login form
    // URL: /auth/doctor-login
    // -------------------------------------------------------
    public function doctorLoginPage() {
        if (isDoctorLoggedIn()) {
            redirect('doctor/dashboard');
        }
        $this->view('auth/doctor-login', ['title' => 'Doctor Login']);
    }
    
    // -------------------------------------------------------
    // doctorLoginProcess()
    // Processes doctor login
    // -------------------------------------------------------
    public function doctorLoginProcess() {
        $email    = $this->post('email');
        $password = $this->post('password');
        
        if (empty($email) || empty($password)) {
            setFlash('error', 'Email and password are required.');
            redirect('auth/doctor-login');
        }
        
        $result = $this->doctorModel->login($email, $password);
        
        if ($result['success']) {
            $doctor = $result['doctor'];
            
            $_SESSION['doctor_id']    = $doctor['id'];
            $_SESSION['doctor_name']  = $doctor['full_name'];
            $_SESSION['doctor_email'] = $doctor['email'];
            $_SESSION['doctor_spec']  = $doctor['specialization'];
            
            setFlash('success', 'Welcome, Dr. ' . $doctor['full_name'] . '!');
            redirect('doctor/dashboard');
        } else {
            setFlash('error', $result['message']);
            redirect('auth/doctor-login');
        }
    }
    
    // -------------------------------------------------------
    // doctorRegisterPage()
    // Doctor registration form
    // -------------------------------------------------------
    public function doctorRegisterPage() {
        if (isDoctorLoggedIn()) {
            redirect('doctor/dashboard');
        }
        $this->view('auth/doctor-register', ['title' => 'Doctor Registration']);
    }
    
    // -------------------------------------------------------
    // doctorRegisterProcess()
    // -------------------------------------------------------
    public function doctorRegisterProcess() {
        $name    = sanitize($this->post('full_name'));
        $email   = sanitize($this->post('email'));
        $password= $this->post('password');
        $confirm = $this->post('confirm_password');
        $phone   = sanitize($this->post('phone'));
        $spec    = sanitize($this->post('specialization'));
        $qual    = sanitize($this->post('qualification'));
        $exp     = (int)$this->post('experience_years');
        $bio     = sanitize($this->post('bio'));
        $fee     = (float)$this->post('consultation_fee');
        
        if (empty($name) || empty($email) || empty($password) || empty($spec)) {
            setFlash('error', 'Please fill all required fields.');
            redirect('auth/doctor-register');
        }
        
        if ($password !== $confirm) {
            setFlash('error', 'Passwords do not match.');
            redirect('auth/doctor-register');
        }
        
        if (strlen($password) < 6) {
            setFlash('error', 'Password must be at least 6 characters.');
            redirect('auth/doctor-register');
        }
        
        $result = $this->doctorModel->register([
            'full_name'        => $name,
            'email'            => $email,
            'password'         => $password,
            'phone'            => $phone,
            'specialization'   => $spec,
            'qualification'    => $qual,
            'experience_years' => $exp,
            'bio'              => $bio,
            'consultation_fee' => $fee,
        ]);
        
        if ($result['success']) {
            setFlash('success', 'Registration submitted! Admin will review and approve your account.');
            redirect('auth/doctor-login');
        } else {
            setFlash('error', $result['message']);
            redirect('auth/doctor-register');
        }
    }
    
    // -------------------------------------------------------
    // logout()
    // Logs out any user (patient, doctor, or admin)
    // -------------------------------------------------------
    public function logout() {
        // Clear all session data
        session_destroy();
        setcookie(session_name(), '', time() - 3600, '/');
        header("Location: " . BASE_URL . "/auth/login");
        exit();
    }
    
    // -------------------------------------------------------
    // doctorLogout()
    // -------------------------------------------------------
    public function doctorLogout() {
        session_destroy();
        header("Location: " . BASE_URL . "/auth/doctor-login");
        exit();
    }
}
