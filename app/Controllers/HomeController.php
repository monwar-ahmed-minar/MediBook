<?php
// ============================================================
// app/Controllers/HomeController.php
// Handles the public home/landing page
// ============================================================

require_once __DIR__ . '/../Core/Controller.php';
require_once __DIR__ . '/../Models/DoctorModel.php';

class HomeController extends Controller {
    
    public function index() {
        $doctorModel = new DoctorModel();
        $doctors = $doctorModel->getApprovedDoctors();
        $specializations = $doctorModel->getAllSpecializations();
        
        $this->view('home/index', [
            'title'           => 'Welcome to MediBook',
            'doctors'         => $doctors,
            'specializations' => $specializations,
        ]);
    }
}
