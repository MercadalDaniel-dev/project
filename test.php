<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    $pdo = new PDO("mysql:host=localhost;dbname=casuga_db", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $pdo->prepare("INSERT INTO bookings (room, types, fullname, email, payment_mode, price, booked_at, booking_time)
                           VALUES ('TEST', 'Daytour', 'Test User', 'test@example.com', 'GCash', 1234, NOW(), NOW())");
    $stmt->execute();

    echo "✅ TEST INSERT SUCCESSFUL";
} catch (Exception $e) {
    echo "❌ ERROR: " . $e->getMessage();
}
?>
