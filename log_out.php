<?php
session_start();

$host = "localhost";
$dbname = "casuga_db";
$username = "root";
$password = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if (isset($_SESSION["user_id"])) {
        $email = $_SESSION["fullname"] ?? "Unknown";
        $role = $_SESSION["role"] ?? "unknown";
        $ip = $_SERVER['REMOTE_ADDR'];
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? 'N/A';

        // Record logout event
        $log = $pdo->prepare("INSERT INTO logout_logs (email, role, ip_address, user_agent, status) 
                              VALUES (?, ?, ?, ?, ?)");
        $log->execute([$email, $role, $ip, $userAgent, 'logout']);
    }

    // Destroy session
    session_unset();
    session_destroy();

    // Redirect to login page
    header("Location: log_in.php");
    exit();
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>
