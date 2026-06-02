<?php
session_start();

$booking = $_SESSION['casugaBooking'] ?? null;
if (!$booking) {
    header("Location: payment.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link href="https://cdn.jsdelivr.net/npm/remixicon@4.0.0/fonts/remixicon.css" rel="stylesheet" />
  <link rel="stylesheet" href="styles.css" />
  <title>Booking Confirmation - Reserva Capstone</title>
</head>
<body>
  <section class="section__container payment__container">
    <div class="payment__text">
      <p class="section__subheader">BOOKING CONFIRMED</p>
      <p class="section__description">
        Thank you, <strong><?= htmlspecialchars($booking['fullname']) ?></strong>, for your reservation at Casuga Farm View Resort and Event Hall.
      </p>
      <p class="section__description">
        A confirmation email has been sent to <strong><?= htmlspecialchars($booking['email']) ?></strong>.
      </p>
      <p class="section__description">
        Booking Code: <strong><?= htmlspecialchars($booking['bookingCode'] ?? 'N/A') ?></strong><br>
        Room/Cottage: <strong><?= htmlspecialchars($booking['room']) ?></strong><br>
        Type: <strong><?= htmlspecialchars($booking['type']) ?></strong><br>
        Price: <strong>₱<?= number_format($booking['price']) ?></strong><br>
        Payment Mode: <strong><?= htmlspecialchars($booking['paymentMode']) ?></strong>
      </p>
      <p class="section__description">
        CheckIn: <strong><?= htmlspecialchars($booking['checkIn']) ?></strong>
      </p>
      <P class="section__description">
        CheckOut: <strong><?= htmlspecialchars($booking['checkOut']) ?></strong>
      </P>
      <a href="index.php"><button class="btn">Back to Home</button></a>
    </div>
  </section>

  <script src="https://unpkg.com/scrollreveal"></script>
  <script src="main.js"></script>
</body>
</html>
  