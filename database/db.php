<?php
// Load environment variables
function load_env($path) {
    if (!file_exists($path)) return;
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $line = trim($line);
        if (strpos($line, '#') === 0 || strpos($line, '=') === false) continue;
        list($name, $value) = explode('=', $line, 2);
        putenv(trim($name) . "=" . trim($value));
        $_ENV[trim($name)] = trim($value);
    }
}
load_env(__DIR__ . '/../.env');

// Database configuration
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
define('DB_NAME', getenv('DB_NAME') ?: 'student_management');
define('DB_PORT', getenv('DB_PORT') ?: 3307);

// Disable mysqli reporting for constructor to handle manually
mysqli_report(MYSQLI_REPORT_OFF);

// Create connection
$conn = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);

if ($conn->connect_error) {
    die("<div style='padding: 20px; background: #fee2e2; color: #991b1b; border: 1px solid #ef4444; border-radius: 8px; font-family: sans-serif;'>
        <h2 style='margin-top:0'>Environment Configuration Error</h2>
        <p>Could not connect to database using <code>.env</code> settings.</p>
        <p>Error details: <code>" . $conn->connect_error . "</code></p>
    </div>");
}

// Set charset to prevent SQL injection
$conn->set_charset("utf8mb4");

// Security headers

header("X-Content-Type-Options: nosniff");
header("X-Frame-Options: DENY");
header("X-XSS-Protection: 1; mode=block");

// Session configuration
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_only_cookies', 1);
    ini_set('session.cookie_secure', 0); // Set to 1 if using HTTPS
    session_start();
}

// Helper function to sanitize input
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

// Helper function to hash passwords
function hash_password($password) {
    return password_hash($password, PASSWORD_BCRYPT, ['cost' => 10]);
}

// Helper function to verify passwords
function verify_password($password, $hash) {
    return password_verify($password, $hash);
}

// Helper function to check if admin is logged in
function is_admin_logged_in() {
    return isset($_SESSION['admin_id']) && isset($_SESSION['admin_username']);
}

// Helper function to check if student is logged in
function is_student_logged_in() {
    return isset($_SESSION['student_id']) && isset($_SESSION['student_roll']);
}

// Helper function to redirect
function redirect($url) {
    header("Location: $url");
    exit();
}

// Helper function to generate CSRF token
function generate_csrf_token() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Helper function to verify CSRF token
function verify_csrf_token($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// Set timezone
date_default_timezone_set('Asia/Kolkata'); // Change as needed

// Helper function to log activity
function log_activity($user_type, $user_id, $action, $details = null) {
    global $conn;
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $stmt = $conn->prepare("INSERT INTO audit_logs (user_type, user_id, action, details, ip_address) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sisss", $user_type, $user_id, $action, $details, $ip);
    $stmt->execute();
    $stmt->close();
}

// Helper function to generate breadcrumbs
if (!function_exists('show_breadcrumbs')) {
    function show_breadcrumbs($items, $is_admin = false) {
        $base = $is_admin ? 'admin_dashboard.php' : 'student_dashboard.php';
        echo '<nav aria-label="breadcrumb" style="margin-bottom: 2rem; display: flex; align-items: center; gap: 0.75rem; font-size: 0.85rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em;">';
        echo '<a href="' . $base . '" style="color: var(--primary); text-decoration: none;">' . ($is_admin ? 'Admin' : 'Student') . '</a>';
        foreach ($items as $label => $link) {
            echo '<span style="color: var(--gray-300);">/</span>';
            if ($link) {
                echo '<a href="' . $link . '" style="color: var(--primary); text-decoration: none;">' . $label . '</a>';
            } else {
                echo '<span style="color: var(--gray-400);">' . $label . '</span>';
            }
        }
        echo '</nav>';
    }
}
?>