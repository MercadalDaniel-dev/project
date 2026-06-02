<?php
session_start();

$host = "localhost";
$dbname = "casuga_db";
$username = "root";
$password = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $totalBookings = $pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
    $pendingBookings = $pdo->query("SELECT COUNT(*) FROM bookings WHERE status = 'Pending'")->fetchColumn();
    $approvedBookings = $pdo->query("SELECT COUNT(*) FROM bookings WHERE status = 'Approved'")->fetchColumn();
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

if (!empty($_SESSION["flash_message"])) {
    $alertMessage = $_SESSION["flash_message"];
    unset($_SESSION["flash_message"]);
}

$fullname = isset($_SESSION["fullname"]) && $_SESSION["fullname"] !== "" ? htmlspecialchars($_SESSION["fullname"]) : "No Name";
$role = isset($_SESSION["role"]) && $_SESSION["role"] !== "" ? htmlspecialchars($_SESSION["role"]) : "No Role";
switch (strtolower($role)) {
    case 'admin':
        $roleBg = 'bg-blue-100';
        $roleText = 'text-blue-700';
        break;
    case 'staff':
        $roleBg = 'bg-yellow-100';
        $roleText = 'text-yellow-700';
        break;
    case 'it':
    case 'it maintenance':
        $roleBg = 'bg-green-100';
        $roleText = 'text-green-700';
        break;
    case 'member':
    case 'owner/member':
        $roleBg = 'bg-purple-100';
        $roleText = 'text-purple-700';
        break;
    default:
        $roleBg = 'bg-gray-100';
        $roleText = 'text-gray-700';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Inter', Arial, sans-serif;
    }
  </style>
</head>
<body class="flex min-h-screen bg-gradient-to-br from-blue-200 via-white to-green-100">

<?php if (!empty($alertMessage)): ?>
<script>
  alert("<?= htmlspecialchars($alertMessage) ?>");
</script>
<?php endif; ?>

<!-- Sidebar -->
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
          case 'admin':
            $roleBg = 'bg-blue-100';
            $roleText = 'text-blue-700';
            break;
          case 'staff':
            $roleBg = 'bg-yellow-100';
            $roleText = 'text-yellow-700';
            break;
          case 'it':
          case 'it maintenance':
            $roleBg = 'bg-green-100';
            $roleText = 'text-green-700';
            break;
          case 'member':
          case 'owner/member':
            $roleBg = 'bg-purple-100';
            $roleText = 'text-purple-700';
            break;
          default:
            $roleBg = 'bg-gray-100';
            $roleText = 'text-gray-700';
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

<!-- Main -->
<main class="flex-1 p-8 bg-transparent">
  <h1 class="text-4xl font-extrabold text-blue-900 mb-8 tracking-tight drop-shadow">Dashboard Overview</h1>

  <!-- Clock and Countdown Side-by-Side -->
  <div class="bg-white/95 rounded-2xl shadow-xl p-8 mb-10 text-center border border-blue-100">
    <div class="flex flex-col md:flex-row justify-center gap-12 items-center">
      <div>
        <p class="text-sm text-gray-500 font-semibold">Philippine Time</p>
        <p id="ph-time" class="text-3xl font-bold text-blue-700 mt-1">--:--:--</p>
      </div>
      <div>
        <p class="text-sm text-gray-500 font-semibold">Countdown to Midnight</p>
        <p id="countdown" class="text-3xl font-bold text-red-600 mt-1">--:--:--</p>
      </div>
    </div>
    <div class="mt-4">
      <p class="text-sm text-gray-500 font-semibold">Current Period</p>
      <p id="time-label" class="text-xl font-semibold text-gray-700 mt-1">--</p>
    </div>
  </div>

  <!-- Stats -->
  <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
    <div class="bg-gradient-to-br from-blue-100 via-white to-blue-50 rounded-2xl shadow p-6 border border-blue-100 flex flex-col items-center">
      <div class="w-12 h-12 bg-blue-600 rounded-full flex items-center justify-center mb-2 shadow">
        <i class="ri-calendar-check-line text-white text-2xl"></i>
      </div>
      <p class="text-sm text-gray-600 font-semibold">Total Bookings</p>
      <p class="text-4xl font-extrabold text-blue-700 mt-2"><?= $totalBookings ?></p>
    </div>
    <div class="bg-gradient-to-br from-yellow-100 via-white to-yellow-50 rounded-2xl shadow p-6 border border-yellow-100 flex flex-col items-center">
      <div class="w-12 h-12 bg-yellow-400 rounded-full flex items-center justify-center mb-2 shadow">
        <i class="ri-time-line text-white text-2xl"></i>
      </div>
      <p class="text-sm text-gray-600 font-semibold">Pending Bookings</p>
      <p class="text-4xl font-extrabold text-yellow-500 mt-2"><?= $pendingBookings ?></p>
    </div>
    <div class="bg-gradient-to-br from-green-100 via-white to-green-50 rounded-2xl shadow p-6 border border-green-100 flex flex-col items-center">
      <div class="w-12 h-12 bg-green-500 rounded-full flex items-center justify-center mb-2 shadow">
        <i class="ri-checkbox-circle-line text-white text-2xl"></i>
      </div>
      <p class="text-sm text-gray-600 font-semibold">Approved Bookings</p>
      <p class="text-4xl font-extrabold text-green-600 mt-2"><?= $approvedBookings ?></p>
    </div>
  </div>
</main>

<!-- Clock Script -->
<!-- inside the same script tag near the bottom of your HTML -->

<script>
function updateClock() {
  const now = new Date();
  const manilaNow = new Date(now.toLocaleString("en-US", { timeZone: "Asia/Manila" }));

  // Format time as HH:MM:SS AM/PM
  const options = {
    hour: 'numeric',
    minute: 'numeric',
    second: 'numeric',
    hour12: true,
    timeZone: 'Asia/Manila'
  };
  const formattedTime = manilaNow.toLocaleTimeString('en-US', options);
  document.getElementById("ph-time").textContent = formattedTime;

  // Countdown to midnight
  const midnight = new Date(manilaNow);
  midnight.setHours(24, 0, 0, 0);
  const diff = midnight - manilaNow;
  const h = String(Math.floor(diff / (1000 * 60 * 60))).padStart(2, '0');
  const m = String(Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60))).padStart(2, '0');
  const s = String(Math.floor((diff % (1000 * 60)) / 1000)).padStart(2, '0');
  document.getElementById("countdown").textContent = `${h}:${m}:${s}`;

  // Time Period Label (Philippine format)
  const hour = manilaNow.getHours();
  let label = "";

  if (hour >= 6 && hour < 9) {
    label = "Early Morning";
  } else if (hour >= 9 && hour < 12) {
    label = "Late Morning";
  } else if (hour >= 12 && hour < 15) {
    label = "Early Afternoon";
  } else if (hour >= 15 && hour < 16) {
    label = "Mid-Afternoon";
  } else if (hour >= 16 && hour < 18) {
    label = "Late Afternoon";
  } else if (hour >= 18 && hour < 21) {
    label = "Evening";
  } else if (hour >= 21 && hour < 24) {
    label = "Late Evening / Night";
  } else {
    label = "Midnight";
  }

  document.getElementById("time-label").textContent = label;
}

setInterval(updateClock, 1000);
updateClock();
</script>


</body>
</html>
