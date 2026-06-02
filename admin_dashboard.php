<?php
session_start();

$host = "localhost";
$dbname = "casuga_db";
$username = "root";
$password = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['update_status'])) {
        $bookingId = $_POST['booking_id'];
        $newStatus = $_POST['status'];
        $updateStmt = $pdo->prepare("UPDATE bookings SET status = ? WHERE id = ?");
        $updateStmt->execute([$newStatus, $bookingId]);
        header("Location: admin_dashboard.php");
        exit();
    }

    $stmt = $pdo->query("SELECT * FROM bookings ORDER BY booked_at ASC");
    $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $totalSalesStmt = $pdo->query("SELECT SUM(price) AS total_sales FROM bookings WHERE status = 'Approved'");
    $totalSales = $totalSalesStmt->fetch(PDO::FETCH_ASSOC)['total_sales'] ?? 0;

    $today = date('Y-m-d');
    $thisWeekStart = date('Y-m-d', strtotime('monday this week'));
    $thisMonthStart = date('Y-m-01');
    $thisYearStart = date('Y-01-01');

    $weeklySalesStmt = $pdo->prepare("SELECT SUM(price) AS weekly_sales FROM bookings WHERE status = 'Approved' AND booked_at >= ?");
    $weeklySalesStmt->execute([$thisWeekStart]);
    $weeklySales = $weeklySalesStmt->fetch(PDO::FETCH_ASSOC)['weekly_sales'] ?? 0;

    $monthlySalesStmt = $pdo->prepare("SELECT SUM(price) AS monthly_sales FROM bookings WHERE status = 'Approved' AND booked_at >= ?");
    $monthlySalesStmt->execute([$thisMonthStart]);
    $monthlySales = $monthlySalesStmt->fetch(PDO::FETCH_ASSOC)['monthly_sales'] ?? 0;

    $annualSalesStmt = $pdo->prepare("SELECT SUM(price) AS annual_sales FROM bookings WHERE status = 'Approved' AND booked_at >= ?");
    $annualSalesStmt->execute([$thisYearStart]);
    $annualSales = $annualSalesStmt->fetch(PDO::FETCH_ASSOC)['annual_sales'] ?? 0;

} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>

<!-- head content remains unchanged -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Admin Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
  <style>
    body { font-family: 'Inter', Arial, sans-serif; }
    @media print {
      aside, .no-print { display: none !important; }
      main { margin: 0; width: 100%; }
      tr { page-break-inside: avoid; }
    }
  </style>
</head>
<body class="flex min-h-screen bg-gradient-to-br from-blue-100 via-white to-green-100">

<!-- Sidebar code unchanged -->

<aside class="w-64 bg-white/95 shadow-2xl flex flex-col rounded-r-3xl border-r border-blue-200 min-h-screen">
    <div class="p-8 flex flex-col items-center border-b border-blue-50">
     <div class="w-16 h-16 rounded-full overflow-hidden shadow-lg mb-2">
    <img src="assets/reserva_logo1.png" alt="" class="w-full h-full object-cover" />
        <i class="ri-hotel-line text-white text-3xl"></i>
      </div>
      <?php
        $fullname = $_SESSION["fullname"] ?? "No Name";
        $role = $_SESSION["role"] ?? "No Role";

        switch (strtolower($role)) {
          case 'admin': $roleBg = 'bg-blue-100'; $roleText = 'text-blue-700'; break;
          case 'staff': $roleBg = 'bg-yellow-100'; $roleText = 'text-yellow-700'; break;
          case 'it': case 'it maintenance': $roleBg = 'bg-green-100'; $roleText = 'text-green-700'; break;
          case 'member': case 'owner/member': $roleBg = 'bg-purple-100'; $roleText = 'text-purple-700'; break;
          default: $roleBg = 'bg-gray-100'; $roleText = 'text-gray-700';
        }
      ?>
      <div class="font-extrabold text-2xl text-blue-900 tracking-wide mb-1">Reserva Admin</div>
      <div class="text-xs text-gray-600 font-semibold"><?= htmlspecialchars($fullname) ?></div>
      <span class="inline-block mt-2 px-3 py-1 rounded-full <?= $roleBg ?> <?= $roleText ?> text-xs font-bold uppercase tracking-wider shadow">
        <?= htmlspecialchars($role) ?>
      </span>
    </div>
     <nav class="flex-1 px-4 py-6 space-y-2 text-base">
      <a href="dashboard.php" class="flex items-center px-4 py-2 rounded-lg font-semibold text-blue-700 bg-blue-100 hover:bg-blue-200 transition">
        <i class="ri-dashboard-line mr-2"></i> Dashboard
      </a>
      <a href="admin_dashboard.php" class="flex items-center px-4 py-2 rounded-lg font-semibold text-blue-700 hover:bg-blue-100 hover:text-blue-700 transition">
        <i class="ri-table-line mr-2"></i> Bookings Table
      </a>
      <a href="user_management.php" class="flex items-center px-4 py-2 rounded-lg font-semibold text-gray-700 hover:bg-blue-100 hover:text-blue-700 transition">
        <i class="ri-user-3-line mr-2"></i> User Management
      </a>
      <a href="login_logs.php" class="flex items-center px-4 py-2 rounded-lg font-semibold text-gray-700 hover:bg-blue-100 hover:text-blue-700 transition">
        <i class="ri-settings-3-line mr-2"></i> Login Logs
      </a>
       <a href="logout_logs.php" class="flex items-center px-4 py-2 rounded-lg font-semibold text-gray-700 hover:bg-blue-100 hover:text-blue-700 transition">
        <i class="ri-settings-3-line mr-2"></i> Logout Logs
      </a>
      <a href="statistic.php" class="flex items-center px-4 py-2 rounded-lg font-semibold text-gray-700 hover:bg-blue-100 hover:text-blue-700 transition">
        <i class="ri-bar-chart-line mr-2"></i> Statistics
      </a>
      <a href="setting.php" class="flex items-center px-4 py-2 rounded-lg font-semibold text-gray-700 hover:bg-blue-100 hover:text-blue-700 transition">
        <i class="ri-file-list-2-line mr-2"></i> Settings
      </a>
      <form action="log_out.php" onsubmit="return confirm('Are you sure you want to log out?')" class="px-0 py-2">
        <button type="submit" class="flex items-center w-full px-4 py-2 rounded-lg bg-red-500 text-white font-semibold hover:bg-red-600 transition">
          <i class="ri-logout-box-line mr-2"></i> Log Out
        </button>
      </form>
    </nav>
  </aside>
<!-- Main Content -->
<main class="flex-1 p-8 overflow-x-auto">
  <h1 class="text-3xl font-extrabold text-blue-900 mb-6 tracking-tight drop-shadow">Booking Overview</h1>

  <div class="flex gap-3 mb-4 no-print">
    <button onclick="window.print()" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 font-semibold">
      <i class="ri-printer-line mr-1"></i> Print
    </button>
    <button onclick="downloadPDF()" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 font-semibold">
      <i class="ri-file-pdf-line mr-1"></i> Export PDF
    </button>
    <button onclick="downloadWord()" class="px-4 py-2 bg-purple-600 text-white rounded hover:bg-purple-700 font-semibold">
      <i class="ri-file-word-line mr-1"></i> Export Word
    </button>
  </div>

  <div id="printableArea">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
      <div class="p-4 bg-green-100 border border-green-300 rounded-xl shadow text-green-800 font-semibold text-lg w-full text-center">
        Weekly Sales<br>
        <span class="text-2xl font-bold">₱<?= number_format($weeklySales, 2) ?></span>
      </div>
      <div class="p-4 bg-blue-100 border border-blue-300 rounded-xl shadow text-blue-800 font-semibold text-lg w-full text-center">
        Monthly Sales<br>
        <span class="text-2xl font-bold">₱<?= number_format($monthlySales, 2) ?></span>
      </div>
      <div class="p-4 bg-yellow-100 border border-yellow-300 rounded-xl shadow text-yellow-800 font-semibold text-lg w-full text-center">
        Annual Sales<br>
        <span class="text-2xl font-bold">₱<?= number_format($annualSales, 2) ?></span>
      </div>
      <div class="p-4 bg-gray-100 border border-gray-300 rounded-xl shadow text-gray-800 font-semibold text-lg w-full text-center">
        Total Sales<br>
        <span class="text-2xl font-bold">₱<?= number_format($totalSales, 2) ?></span>
      </div>
    </div>

    <?php if (empty($bookings)): ?>
      <p class="text-gray-500 text-lg">No bookings found.</p>
    <?php else: ?>
      <div class="bg-white/95 rounded-2xl shadow-xl p-6 border border-blue-100">
        <div class="overflow-x-auto rounded-xl">
          <table class="min-w-full text-sm text-left border-separate border-spacing-y-2">
            <thead class="bg-blue-600 text-white rounded-xl">
              <tr>
                <th class="px-4 py-2 rounded-l-xl">#</th>
                <th class="px-4 py-2">Full Name</th>
                <th class="px-4 py-2">Email</th>
                <th class="px-4 py-2">Room</th>
                <th class="px-4 py-2">Type</th>
                <th class="px-4 py-2">Price</th>
                <th class="px-4 py-2">Payment</th>
                <th class="px-4 py-2">Booking Code</th>
                <th class="px-4 py-2">Check-In</th>
                <th class="px-4 py-2">Check-Out</th>
                <th class="px-4 py-2">Booked At</th>
                <th class="px-4 py-2 rounded-r-xl">Status</th>
              </tr>
            </thead>
            <tbody class="text-gray-700">
              <?php
              $counter = 1;
              foreach ($bookings as $booking):
                $datetime = new DateTime($booking['booked_at'], new DateTimeZone('Asia/Manila'));
              ?>
              <tr class="bg-white shadow hover:bg-blue-50 rounded-xl">
                <td class="px-4 py-2 font-semibold"><?= $counter ?></td>
                <td class="px-4 py-2"><?= htmlspecialchars($booking['fullname']) ?></td>
                <td class="px-4 py-2"><?= htmlspecialchars($booking['email']) ?></td>
                <td class="px-4 py-2"><?= htmlspecialchars($booking['room']) ?></td>
                <td class="px-4 py-2"><?= htmlspecialchars($booking['types']) ?></td>
                <td class="px-4 py-2">₱<?= number_format($booking['price']) ?></td>
                <td class="px-4 py-2"><?= htmlspecialchars($booking['payment_mode']) ?></td>
                <td class="px-4 py-2"><?= htmlspecialchars($booking['booking_code']) ?></td>
                <td class="px-4 py-2"><?= htmlspecialchars($booking['check_in_date']) ?></td>
                <td class="px-4 py-2"><?= htmlspecialchars($booking['check_out_date']) ?></td>
                <td class="px-4 py-2"><?= $datetime->format('M d, Y g:i A') ?></td>
                <td class="px-4 py-2">
                  <form method="POST">
                    <input type="hidden" name="booking_id" value="<?= $booking['id'] ?>">
                    <select name="status" onchange="this.form.submit()" class="border rounded px-2 py-1 font-semibold
                      <?= $booking['status'] === 'Approved' ? 'bg-green-100 text-green-700 border-green-300' : ($booking['status'] === 'Cancel' ? 'bg-red-100 text-red-700 border-red-300' : 'bg-yellow-100 text-yellow-700 border-yellow-300') ?>">
                      <option value="Pending" <?= $booking['status'] === 'Pending' ? 'selected' : '' ?>>Pending</option>
                      <option value="Approved" <?= $booking['status'] === 'Approved' ? 'selected' : '' ?>>Approved</option>
                      <option value="Cancel" <?= $booking['status'] === 'Cancel' ? 'selected' : '' ?>>Cancel</option>
                    </select>
                    <input type="hidden" name="update_status" value="1">
                  </form>
                </td>
              </tr>
              <?php $counter++; endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    <?php endif; ?>
  </div>
</main>

<!-- Export Functions -->
<script>
function downloadPDF() {
  const element = document.getElementById("printableArea");

  const style = document.createElement('style');
  style.innerHTML = `
    table, tr, td, th {
      page-break-inside: avoid !important;
    }
  `;
  element.appendChild(style);

  html2pdf().set({
    margin: [22.86, 22.86, 25, 22.86],
    filename: 'booking_overview.pdf',
    image: { type: 'jpeg', quality: 1 },
    html2canvas: { scale: 2.7, scrollX: 0, scrollY: -window.scrollY },
    jsPDF: { unit: 'mm', format: 'a3', orientation: 'landscape' }
  }).from(element).save();
}

function downloadWord() {
  const header = `
    <html xmlns:o='urn:schemas-microsoft-com:office:office'
          xmlns:w='urn:schemas-microsoft-com:office:word'
          xmlns='http://www.w3.org/TR/REC-html40'>
    <head>
      <meta charset='utf-8'>
      <title>Booking Overview</title>
      <style>
        @page {
          size: 420mm 297mm;
          margin-top: 0.9in;
          margin-bottom: 0.9in;
          margin-left: 0.9in;
          margin-right: 0.9in;
        }
        body {
          font-family: Arial, sans-serif;
        }
        table {
          width: 100%;
          border-collapse: collapse;
        }
        table, th, td {
          border: 1px solid black;
        }
        th, td {
          padding: 8px;
          text-align: left;
        }
      </style>
    </head><body>`;
  const footer = "</body></html>";
  const content = document.getElementById("printableArea").innerHTML;
  const sourceHTML = header + content + footer;

  const source = 'data:application/msword;charset=utf-8,' + encodeURIComponent(sourceHTML);
  const fileDownload = document.createElement("a");
  document.body.appendChild(fileDownload);
  fileDownload.href = source;
  fileDownload.download = 'booking_overview.doc';
  fileDownload.click();
  document.body.removeChild(fileDownload);
}
</script>
</body>
</html>
