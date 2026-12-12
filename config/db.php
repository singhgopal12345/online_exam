
<?php
session_start();

date_default_timezone_set('Asia/Kolkata');

$host = "localhost";
$user = "root";
$password = "Root@123";
$database = "online_exam";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Database connection failed");
}

$conn->set_charset("utf8mb4");

function clean($value) {
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );
}

function requireAdmin() {
    if (empty($_SESSION['admin_id'])) {
        header("Location: login.php");
        exit;
    }
}

function requireStudent() {
    if (empty($_SESSION['student_id'])) {
        header("Location: login.php");
        exit;
    }
}
?>
