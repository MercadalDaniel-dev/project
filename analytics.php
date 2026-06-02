<?php
require 'db.php'; // Your database connection file
date_default_timezone_set('Asia/Manila');

// Initialize variables
$totalBookings = 0;
$totalUsers = 0;
$totalRooms = 0;
$todayBookings = 0;

try {
    // Total bookings
    $stmt = $pdo->query("SELECT COUNT(*) FROM bookings");
    $totalBookings = $stmt->fetchColumn();

    // Total users
    $stmt = $pdo->query("SELECT COUNT(*) FROM users");
    $totalUsers = $stmt->fetchColumn();

    // Total rooms
    $stmt = $pdo->query("SELECT COUNT(*) FROM rooms");
    $totalRooms = $stmt->fetchColumn();

    // Today's bookings
    $today = date('Y-m-d');
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE DATE(created_at) = ?");
    $stmt->execute([$today]);
    $todayBookings = $stmt->fetchColumn();

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Analytics Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            padding: 2rem;
        }
        .card {
            background: white;
            padding: 1.5rem;
            margin: 1rem 0;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            border-left: 5px solid #4CAF50;
        }
        h1 {
            margin-bottom: 2rem;
        }
    </style>
</head>
<body>

<h1>Analytics Overview</h1>

<div class="card">
    <h2>Total Bookings: <?php echo $totalBookings; ?></h2>
</div>

<div class="card">
    <h2>Total Users: <?php echo $totalUsers; ?></h2>
</div>

<div class="card">
    <h2>Total Rooms: <?php echo $totalRooms; ?></h2>
</div>

<div class="card">
    <h2>Today's Bookings: <?php echo $todayBookings; ?></h2>
</div>

</body>
</html>
