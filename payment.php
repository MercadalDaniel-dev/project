<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

/* =======================
   DATABASE CONNECTION
======================= */
$host = "localhost";
$dbname = "casuga_db";
$username = "root";
$password = "";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

/* =======================
   ROOM PRICES
======================= */
function getPrice($room, $type) {
    $prices = [
        "Prefab Room" => ["Daytour" => 1500, "Night" => 2000],
        "Cabin Room (Own CR)" => ["Daytour" => 1200, "Night" => 1800],
        "Cabin Room (w/o CR)" => ["Daytour" => 1000, "Night" => 1500],
        "Wooden Cottage" => ["Daytour" => 1100, "Night" => 1600],
        "Steel Cottage (Large)" => ["Daytour" => 1000, "Night" => 1400],
        "Steel Cottage (Small)" => ["Daytour" => 800, "Night" => 1200],
        "Overview Cottage" => ["Daytour" => 950, "Night" => 1300],
        "Round Cottage" => ["Daytour" => 400, "Night" => 500],
        "Tent (W/ mat Only)" => ["Daytour" => 250, "Night" => 250],
        "Tent (W/ Pillows and lines)" => ["Daytour" => 450, "Night" => 450],
        "Table with 4 Chairs" => ["Daytour" => 150, "Night" => 200],
        "Kalesa Table " => ["Daytour" => 300, "Night" => 400]
    ];

    return $prices[$room][$type] ?? 0;
}

/* =======================
   BOOKING CODE
======================= */
function generateBookingCode() {
    return 'CSG' . date('Ymd') . '-' . rand(1000, 9999);
}

/* =======================
   FORM HANDLER
======================= */
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $room = $_POST['room'] ?? '';
    $type = $_POST['type'] ?? '';
    $fullname = trim($_POST['fullname'] ?? '');
    $email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
    $paymentMode = $_POST['paymentMode'] ?? '';
    $checkIn = $_POST['check_in'] ?? '';
    $checkOut = $_POST['check_out'] ?? '';

    if (!$room || !$type || !$fullname || !$email || !$paymentMode || !$checkIn || !$checkOut) {
        die("All fields are required");
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Invalid email");
    }

    if (strtotime($checkOut) <= strtotime($checkIn)) {
        die("Check-out must be after check-in");
    }

    $price = getPrice($room, $type);
    if ($price <= 0) {
        die("Invalid room or type");
    }

    $bookingCode = generateBookingCode();

    /* =======================
       AVAILABILITY CHECK
    ======================= */
    $conflictStmt = $pdo->prepare("
        SELECT COUNT(*) FROM bookings
        WHERE room = ?
        AND (
            (check_in_date <= ? AND check_out_date > ?) OR
            (check_in_date < ? AND check_out_date >= ?) OR
            (check_in_date >= ? AND check_out_date <= ?)
        )
    ");
    $conflictStmt->execute([
        $room,
        $checkIn, $checkIn,
        $checkOut, $checkOut,
        $checkIn, $checkOut
    ]);

    if ($conflictStmt->fetchColumn() > 0) {
        echo "<script>
            alert('Room already booked for selected dates');
            window.history.back();
        </script>";
        exit;
    }

    /* =======================
       SAVE BOOKING
    ======================= */
    $stmt = $pdo->prepare("
        INSERT INTO bookings
        (category, room, types, fullname, email, payment_mode, price, booking_code, check_in_date, check_out_date, booked_at, booking_time)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())
    ");


    $stmt->execute([
     $category,
        $room,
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
       'category' => $category,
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
    exit;
}
?>


<!-- HTML Booking Form -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <link rel="stylesheet" href="payment.css" />
  <title>Payment - Reserva Capstone</title>
</head>
<body>
  <div class="payment-container">
    <img src="assets/reserva_logo3.png" alt="Casuga Logo" class="payment-logo" />
    <form method="POST" class="payment__form">
      <h2 style="text-align:center; margin-bottom:1rem;">Book Your Stay</h2>

      <label for="room">Select Room/Cottage:</label>
      <select name="room" required>
        <option value="">-- Select --</option>
        <option value="Prefab Room">Prefab Room</option>
        <option value="Cabin Room (Own CR)">Cabin Room (Own CR)</option>
        <option value="Cabin Room (w/o CR)">Cabin Room (w/o CR)</option>
        <option value="A-House (Own CR)">A-House (Own CR)</option>
        <option value="A-House (w/o CR)">A-House (w/o CR)</option>
        <option value="Steel Cottage (Large)">Steel Cottage (Large)</option>
        <option value="Steel Cottage (Small)">Steel Cottage (Small)</option>
        <option value="Wooden Cottage">Wooden Cottage</option>
        <option value="Overview Cottage">Overview Cottage</option>
         <option value="Round Cottage">Round Cottage</option>
        <option value="Tent (W/ mat Only)">Tent (W/ mat Only)</option>
        <option value="Tent (W/ Pillows and lines)">Tent (W/ Pillows and lines)</option>
        <option value="Table with 4 Chairs">Table with 4 Chairs</option>
        <option value="Long  cement  Table ">Long table</option>
        <option value="Kalesa Table ">Kalesa table</option>
      </select>

      <label for="type">Type:</label>
      <select name="type" required>
        <option value="">-- Select --</option>
        <option value="Daytour">Daytour</option>
        <option value="Night">Night</option>
      </select>

      <label for="check_in">Check-In Date:</label>
      <input type="date" name="check_in" required />

      <label for="check_out">Check-Out Date:</label>
      <input type="date" name="check_out" required />

      <label for="fullname">Full Name:</label>
      <input type="text" name="fullname" required />

      <label for="email">Email:</label>
      <input type="email" name="email" required />

      <label for="paymentMode">Payment Mode:</label>
      <select name="paymentMode" required>
        <option value="">-- Select --</option>
        <option value="GCash">GCash</option>
        <option value="PayPal">PayPal</option>
        <option value="Maya">Maya</option>
      </select>

      <button type="submit" class="btn">Pay Now</button>
    </form>
  </div>
</body>
</html>
