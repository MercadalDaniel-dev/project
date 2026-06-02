<?php
session_start();

// Database connection
$host = "localhost";
$dbname = "casuga_db";
$username = "root";
$password = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("DB connection failed: " . $e->getMessage());
}

// Handle payment form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $package_id = $_POST['package_id'];
    $payment_mode = $_POST['payment_mode'];
    $reference_number = $_POST['reference_number'];

    // Get package details
    $stmt = $pdo->prepare("SELECT price FROM packages WHERE id = ?");
    $stmt->execute([$package_id]);
    $package = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$package) {
        echo "Invalid package selected.";
        exit;
    }

    $price = $package['price'];
    $booking_code = "PKG" . date("Ymd-His") . "-" . rand(1000, 9999);
    $booked_at = date("Y-m-d H:i:s");

    $insert = $pdo->prepare("INSERT INTO package_payments 
        (full_name, email, package_id, amount, payment_mode, reference_number, booking_code, booked_at) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $insert->execute([$full_name, $email, $package_id, $price, $payment_mode, $reference_number, $booking_code, $booked_at]);

    echo "Payment received. Booking Code: <strong>$booking_code</strong>";
}
?>
