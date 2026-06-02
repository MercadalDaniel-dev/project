<?php
session_start();

$host = "localhost";
$dbname = "casuga_db";
$username = "root";
$password = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $logs = $pdo->query("SELECT * FROM login_logs ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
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
  <meta charset="UTF-8">
  <title>Login Logs</title>
  <title>Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Inter', Arial, sans-serif; }
  </style>
</head>
<body class="flex min-h-screen bg-gradient-to-br from-blue-200 via-white to-green-100">
  <!-- Sidebar -->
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


  <!-- Main Content -->
  <main class="flex-1 p-8">
    <div class="max-w-6xl mx-auto bg-white/95 shadow-2xl rounded-2xl p-8 border border-blue-100">
      <h1 class="text-3xl font-extrabold text-blue-900 mb-6 tracking-tight">Login Logs</h1>
      <div class="overflow-x-auto">
        <table class="min-w-full text-sm text-left border-separate border-spacing-y-2">
          <thead class="bg-blue-600 text-white rounded-xl">
            <tr>
              <th class="px-4 py-2 rounded-l-xl">Email</th>
              <th class="px-4 py-2">Role</th>
              <th class="px-4 py-2">Status</th>
              <th class="px-4 py-2">IP Address</th>
              <th class="px-4 py-2">User Agent</th>
              <th class="px-4 py-2 rounded-r-xl">Time</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($logs)): ?>
              <?php foreach ($logs as $log): ?>
                <tr class="bg-white shadow hover:bg-blue-50 rounded-xl">
                  <td class="px-4 py-2 flex items-center space-x-3">
                    <img src="uploads/<?= htmlspecialchars($log['photo'] ?? 'default.png') ?>" alt="User Photo" class="w-10 h-10 rounded-full object-cover border">
                    <span class="font-semibold"><?= htmlspecialchars($log['email']) ?></span>
                  </td>
                  <td class="px-4 py-2 font-semibold"><?= htmlspecialchars($log['role'] ?? '-') ?></td>
                  <td class="px-4 py-2 font-semibold <?= $log['status'] === 'success' ? 'text-green-600' : 'text-red-600' ?>">
                    <?= ucfirst($log['status']) ?>
                  </td>
                  <td class="px-4 py-2"><?= htmlspecialchars($log['ip_address']) ?></td>
                  <td class="px-4 py-2"><?= htmlspecialchars($log['user_agent']) ?></td>
                  <td class="px-4 py-2">
                    <?= date("F j, Y g:i A", strtotime($log['created_at'])) ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="6" class="text-center px-4 py-4 text-gray-500">No login logs found.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </main>
</body>
</html>
