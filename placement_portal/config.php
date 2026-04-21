<?php
// isme DataBase connection aur kuch function hai

// Database credention 
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', 'kanpur');
define('DB_NAME', 'placement_portal');
// database connection
$conn = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);
// Check connection
if(!$conn){
    die("ERROR: Could not connect to database. " . mysqli_connect_error());
}
// Set charset to UTF-8
mysqli_set_charset($conn, "utf8");

/**
 * Sanitize user input to prevent SQL injection
 */
function clean_input($data) {
    global $conn;
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    $data = mysqli_real_escape_string($conn, $data);
    return $data;
}

/**
 * Check if user is logged in
 */
function is_logged_in($role) {
    if(!isset($_SESSION[$role . '_id'])) {
        header("location: ../login.php?role=" . $role);
        exit();
    }
}

/**
 * Generate alert message
 */
function show_alert($message, $type = 'success') {
    return "<div class='alert alert-{$type}'>{$message}</div>";
}
?>
