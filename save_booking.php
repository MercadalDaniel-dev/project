<?php
session_start();
require_once "db.php";

$room = $_POST['room'];
$category = $_POST['category'];
$type = $_POST['type'];
$fullname = $_POST['fullname'];
$email = $_POST['email'];
$paymentMode = $_POST['payment_mode'];
$price = $_POST['price'];
$bookingCode = strtoupper(uniqid("CASUGA-"));
$checkIn = $_POST['check_in'];
$checkOut = $_POST['check_out'];

try {
    $stmt = $pdo->prepare("
        INSERT INTO bookings 
        (room, category, types, fullname, email, payment_mode, price, booking_code, check_in_date, check_out_date, booked_at, booking_time)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())
    ");

    $stmt->execute([
        $room,
        $category,
        $type,
        $fullname,
        $email,
        $paymentMode,
        $price,
        $bookingCode,
        $checkIn,
        $checkOut
    ]);

    $_SESSION['casugaBooking'] = [
        'fullname' => $fullname,
        'email' => $email,
        'room' => $room,
        'type' => $type,
        'price' => $price,
        'paymentMode' => $paymentMode,
        'bookingCode' => $bookingCode,
        'checkIn' => $checkIn,
        'checkOut' => $checkOut,
        'bookingId' => $pdo->lastInsertId()
    ];

    header("Location: confirmation.php");
    exit();

} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
