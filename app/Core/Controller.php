<?php
// ============================================================
// app/Core/Controller.php
// This is the BASE (parent) Controller
// ALL other controllers "extend" this one (inherit from it)
//
// SIMPLE EXPLANATION:
// Think of this like a parent class.
// Every controller in our app is like a "child" that gets
// all the tools defined here for FREE.
// ============================================================

class Controller {
    
    // -------------------------------------------------------
    // view($viewFile, $data)
    // Loads and displays a View (HTML page)
    //
    // $viewFile = path like 'auth/login' (without .php)
    // $data = array of variables to pass to the view
    //
    // Example:
    //   $this->view('auth/login', ['error' => 'Wrong password']);
    //   Then in the view file you can use: echo $error;
    // -------------------------------------------------------
    protected function view($viewFile, $data = []) {
        // Convert data array into variables
        // ['name' => 'John'] becomes $name = 'John' in the view
        if (!empty($data)) {
            extract($data);
        }
        
        // Build the full path to the view file
        $viewPath = __DIR__ . '/../Views/' . $viewFile . '.php';
        
        // Check if view file exists
        if (!file_exists($viewPath)) {
            die("❌ View file not found: Views/{$viewFile}.php");
        }
        
        // Load and run the view file
        // All the extracted variables ($name, $error, etc.) are available here
        require_once $viewPath;
    }
    
    // -------------------------------------------------------
    // model($modelName)
    // Loads and creates a Model object
    //
    // Example: $userModel = $this->model('UserModel');
    // Now you can do: $userModel->findById(5);
    // -------------------------------------------------------
    protected function model($modelName) {
        $modelFile = __DIR__ . '/../Models/' . $modelName . '.php';
        
        if (!file_exists($modelFile)) {
            die("❌ Model file not found: Models/{$modelName}.php");
        }
        
        require_once $modelFile;
        return new $modelName();
    }
    
    // -------------------------------------------------------
    // json($data, $statusCode)
    // Returns data as JSON (used for AJAX requests)
    // -------------------------------------------------------
    protected function json($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit();
    }
    
    // -------------------------------------------------------
    // isPost()
    // Checks if the current request is a form submission
    // -------------------------------------------------------
    protected function isPost() {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }
    
    // -------------------------------------------------------
    // post($key, $default)
    // Safely gets a POST value (form data)
    // -------------------------------------------------------
    protected function post($key, $default = '') {
        return isset($_POST[$key]) ? trim($_POST[$key]) : $default;
    }
    
    // -------------------------------------------------------
    // get($key, $default)
    // Safely gets a GET value (URL parameter)
    // -------------------------------------------------------
    protected function get($key, $default = '') {
        return isset($_GET[$key]) ? trim($_GET[$key]) : $default;
    }
}
