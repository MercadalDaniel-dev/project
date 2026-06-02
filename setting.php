<?php
session_start();
$pdo = new PDO("mysql:host=localhost;dbname=casuga_db", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Update settings
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $site_name = $_POST['site_name'];
    $admin_email = $_POST['admin_email'];
    $website_email = $_POST['website_email'];
    $dark_mode = isset($_POST['dark_mode']) ? 1 : 0;
    $maintenance_mode = isset($_POST['maintenance_mode']) ? 1 : 0;
    $maintenance_reason = $_POST['maintenance_reason'];
    $maintenance_note = $_POST['maintenance_note'];

    $stmt = $pdo->prepare("UPDATE settings SET site_name=?, admin_email=?, website_email=?, dark_mode=?, maintenance_mode=?, maintenance_reason=?, maintenance_note=? WHERE id=1");
    $stmt->execute([$site_name, $admin_email, $website_email, $dark_mode, $maintenance_mode, $maintenance_reason, $maintenance_note]);
}

// Fetch settings
$stmt = $pdo->query("SELECT * FROM settings WHERE id=1");
$settings = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en" class="<?= $settings['dark_mode'] ? 'dark' : '' ?>">
<head>
  <meta charset="UTF-8">
  <title>Settings</title>
  <title>Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body class="bg-gray-100 dark:bg-gray-900 text-gray-900 dark:text-white transition-colors duration-300">

<div class="flex min-h-screen">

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
      <form action="log_in.php" onsubmit="return confirm('Are you sure you want to log out?')" class="px-0 py-2">
        <button type="submit" class="flex items-center w-full px-4 py-2 rounded-lg bg-red-500 text-white font-semibold hover:bg-red-600 transition">
          <i class="ri-logout-box-line mr-2"></i> Log Out
        </button>
      </form>
    </nav>
  </aside>


  <!-- Main Content -->
  <main class="flex-1 p-8">
    <h1 class="text-3xl font-bold mb-6">Website Settings</h1>

    <form method="POST" class="space-y-6 bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md">
      
      <div>
        <label class="block text-sm font-medium mb-1">Site Name</label>
        <input type="text" name="site_name" value="<?= htmlspecialchars($settings['site_name']) ?>"
               class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring focus:ring-blue-400 dark:bg-gray-700 dark:border-gray-600 dark:text-white" required>
      </div>

      <div>
        <label class="block text-sm font-medium mb-1">Admin Email</label>
        <input type="email" name="admin_email" value="<?= htmlspecialchars($settings['admin_email']) ?>"
               class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring focus:ring-blue-400 dark:bg-gray-700 dark:border-gray-600 dark:text-white" required>
      </div>

      <div>
        <label class="block text-sm font-medium mb-1">Website Contact Email</label>
        <input type="email" name="website_email" value="<?= htmlspecialchars($settings['website_email']) ?>"
               class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring focus:ring-blue-400 dark:bg-gray-700 dark:border-gray-600 dark:text-white" required>
      </div>

      <div class="flex items-center">
        <input type="checkbox" name="dark_mode" id="dark_mode" <?= $settings['dark_mode'] ? 'checked' : '' ?>
               class="mr-2 rounded border-gray-300 focus:ring-blue-400">
        <label for="dark_mode">Enable Dark Mode</label>
      </div>

      <div class="flex items-center">
        <input type="checkbox" name="maintenance_mode" id="maintenance_mode" <?= $settings['maintenance_mode'] ? 'checked' : '' ?>
               class="mr-2 rounded border-gray-300 focus:ring-blue-400">
        <label for="maintenance_mode">Enable Maintenance Mode</label>
      </div>

      <div>
        <label class="block text-sm font-medium mb-1">Maintenance Reason</label>
        <select name="maintenance_reason"
                class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
          <option value="">Select Reason</option>
          <option value="Bug and crash fix" <?= $settings['maintenance_reason'] == 'Bug and crash fix' ? 'selected' : '' ?>>Bug and crash fix</option>
          <option value="Payment error" <?= $settings['maintenance_reason'] == 'Payment error' ? 'selected' : '' ?>>Payment error</option>
          <option value="Database error" <?= $settings['maintenance_reason'] == 'Database error' ? 'selected' : '' ?>>Database error</option>
          <option value="System upgrade" <?= $settings['maintenance_reason'] == 'System upgrade' ? 'selected' : '' ?>>System upgrade</option>
          <option value="Other" <?= $settings['maintenance_reason'] == 'Other' ? 'selected' : '' ?>>Other</option>
        </select>
      </div>

      <div>
        <label class="block text-sm font-medium mb-1">Maintenance Note</label>
        <textarea name="maintenance_note" rows="3"
                  class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-blue-400 dark:bg-gray-700 dark:border-gray-600 dark:text-white"><?= htmlspecialchars($settings['maintenance_note']) ?></textarea>
      </div>

      <div class="pt-4">
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2 rounded-lg shadow">
          Save Changes
        </button>
      </div>

    </form>
  </main>
</div>

</body>
</html>
