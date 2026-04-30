<?php
// ============================================================
// config/database.php
// This file connects our PHP application to MySQL database
// Think of this as the "bridge" between our code and data
// ============================================================

// --- YOUR DATABASE SETTINGS ---
// Change these values to match YOUR computer's setup
define('DB_HOST', '127.0.0.1:3307');          // Usually "localhost" on your computer
define('DB_USER', 'root');              // MySQL username (XAMPP default is "root")
define('DB_PASS', '');                  // MySQL password (XAMPP default is empty "")
define('DB_NAME', 'doctor_appointment_db'); // The database name we created

// --- OTHER APP SETTINGS ---

// BASE_URL is detected AUTOMATICALLY from the server.
// This means it works on any computer, any port, any folder name.
// You do NOT need to change this line — it figures itself out!
//
// How it works:
//   $_SERVER['HTTP_HOST']   = "localhost" or "localhost:8080"
//   $_SERVER['SCRIPT_NAME'] = "/my-project/index.php"
//   dirname(...)            = "/my-project"
//   Result: "http://localhost/my-project"
//
// If you rename your folder from "my-project" to "medibook",
// BASE_URL automatically becomes "http://localhost/medibook". 
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host     = $_SERVER['HTTP_HOST'] ?? 'localhost';
$basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
define('BASE_URL', $protocol . '://' . $host . $basePath);

define('UPLOAD_PATH', __DIR__ . '/../uploads/');   // Where uploaded files go
define('APP_NAME', 'MediBook');                    // Name of our app

// ============================================================
// Database CLASS
// This creates a single database connection we reuse everywhere
// It uses the "Singleton" pattern - fancy term for:
// "Only create ONE connection, reuse it everywhere"
// ============================================================
class Database {
    
    // This holds our single database connection
    private static $instance = null;
    
    // The actual PDO connection object
    private $connection;
    
    // Private constructor - means you can't do "new Database()" from outside
    // You MUST use Database::getInstance() instead
    private function __construct() {
        try {
            // PDO = PHP Data Objects - the modern way to talk to MySQL
            // The string "mysql:host=..." tells PHP which database to connect to
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
            
            $this->connection = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // Show errors clearly
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, // Return data as arrays
                PDO::ATTR_EMULATE_PREPARES => false, // Use real prepared statements (safer)
            ]);
        } catch (PDOException $e) {
            // If connection fails, show a friendly error and stop
            die("<h2 style='color:red;font-family:sans-serif;'>
                ❌ Database Connection Failed!<br>
                <small>" . $e->getMessage() . "</small><br>
                <small>Check your config/database.php settings.</small>
            </h2>");
        }
    }
    
    // Call this method to get the database connection
    // Example: $db = Database::getInstance();
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new Database(); // Create connection only once
        }
        return self::$instance->connection; // Return the connection
    }
}
