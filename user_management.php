<?php
if (session_status() === PHP_SESSION_NONE) session_start();

$fullname = $_SESSION["fullname"] ?? "No Name";
$role = $_SESSION["role"] ?? "No Role";
$role = htmlspecialchars($role);
$fullname = htmlspecialchars($fullname);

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

$host = "localhost";
$dbname = "casuga_db";
$username = "root";
$password = "";

try {
  $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

  // Handle form submission
  if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fullname = trim($_POST["fullname"]);
    $email = trim($_POST["email"]);
    $role = $_POST["role"];
    $rawPass = $_POST["password"];
    $photoPath = null;

    if (!$fullname || !$email || !$role || !$rawPass) {
      echo "<script>alert('❌ All fields are required.'); window.history.back();</script>";
      exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      echo "<script>alert('❌ Invalid email format.'); window.history.back();</script>";
      exit;
    }

    // Handle photo upload
    if (!empty($_FILES['photo']['name'])) {
      $uploadDir = __DIR__ . "/uploads/";
      if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

      $filename = time() . "_" . basename($_FILES["photo"]["name"]);
      $targetFile = $uploadDir . $filename;

      if (move_uploaded_file($_FILES["photo"]["tmp_name"], $targetFile)) {
        $photoPath = "uploads/" . $filename;
      }
    }

    $hashedPass = password_hash($rawPass, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (fullname, email, role, password, photo) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$fullname, $email, $role, $hashedPass, $photoPath]);

    echo "<script>alert('✅ User added successfully.'); window.location.href=window.location.href;</script>";
    exit;
  }

  $users = $pdo->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
  die("DB connection failed: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>User Management</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  <style> body { font-family: 'Inter', Arial, sans-serif; } </style>
</head>
<body class="flex min-h-screen bg-gradient-to-br from-blue-200 via-white to-green-100">

<!-- Sidebar -->
<aside class="w-64 bg-white/95 shadow-2xl flex flex-col rounded-r-3xl border-r border-blue-200">
  <div class="p-8 flex flex-col items-center border-b border-blue-50">
 <div  class="w-16 h-16 rounded-full overflow-hidden shadow-lg mb-2">
    <img src="assets/reserva_logo1.png" alt="" class="w-full h-full object-cover" />
        <i class="ri-hotel-line text-white text-3xl"></i>
      </div>
    <div class="font-extrabold text-2xl text-blue-900 tracking-wide mb-1">Reserva Admin</div>
    <div class="text-xs text-gray-600 font-semibold"><?= $fullname ?></div>
    <span class="inline-block mt-2 px-3 py-1 rounded-full <?= $roleBg ?> <?= $roleText ?> text-xs font-bold uppercase tracking-wider shadow">
      <?= $role ?>
    </span>
  </div>
  <nav class="flex-1 px-4 py-6 space-y-2 text-base">
    <a href="dashboard.php" class="flex items-center px-4 py-2 rounded-lg font-semibold text-blue-700 bg-blue-100 hover:bg-blue-200 transition"><i class="ri-dashboard-line mr-2"></i> Dashboard</a>
    <a href="admin_dashboard.php" class="flex items-center px-4 py-2 rounded-lg font-semibold text-gray-700 hover:bg-blue-100 hover:text-blue-700 transition"><i class="ri-table-line mr-2"></i> Bookings Table</a>
    <a href="user_management.php" class="flex items-center px-4 py-2 rounded-lg font-semibold text-gray-700 hover:bg-blue-100 hover:text-blue-700 transition"><i class="ri-user-3-line mr-2"></i> User Management</a>
    <a href="login_logs.php" class="flex items-center px-4 py-2 rounded-lg font-semibold text-gray-700 hover:bg-blue-100 hover:text-blue-700 transition"><i class="ri-settings-3-line mr-2"></i> Login Logs</a>
    <a href="logout_logs.php" class="flex items-center px-4 py-2 rounded-lg font-semibold text-gray-700 hover:bg-blue-100 hover:text-blue-700 transition"><i class="ri-settings-3-line mr-2"></i> Logout Logs</a>
    <a href="setting.php" class="flex items-center px-4 py-2 rounded-lg font-semibold text-gray-700 hover:bg-blue-100 hover:text-blue-700 transition"><i class="ri-file-list-2-line mr-2"></i>Statistic</a>
    <a href="statistic.php" class="flex items-center px-4 py-2 rounded-lg font-semibold text-gray-700 hover:bg-blue-100 hover:text-blue-700 transition"><i class="ri-file-list-2-line mr-2"></i> Settings</a>
    <form action="log_in.php" onsubmit="return confirm('Are you sure you want to log out?')" class="px-0 py-2">
      <button type="submit" class="flex items-center w-full px-4 py-2 rounded-lg bg-red-500 text-white font-semibold hover:bg-red-600 transition">
        <i class="ri-logout-box-line mr-2"></i> Log Out
      </button>
    </form>
  </nav>
</aside>

<!-- Main Content -->
<main class="flex-1 p-8 bg-transparent">
  <h1 class="text-4xl font-extrabold text-blue-900 mb-8 tracking-tight drop-shadow">User Management</h1>

  <!-- Add User Form -->
  <div class="bg-white/95 rounded-2xl shadow-xl p-8 mb-10 max-w-xl border border-blue-100">
    <h2 class="text-lg font-semibold mb-4 text-blue-700">Add New User</h2>
    <form method="POST" enctype="multipart/form-data" class="space-y-4">
      <div>
        <label class="text-sm font-semibold text-gray-700">Full Name</label>
        <input type="text" name="fullname" class="w-full px-3 py-2 border rounded focus:ring-2 focus:ring-blue-200" required>
      </div>
      <div>
        <label class="text-sm font-semibold text-gray-700">Email</label>
        <input type="email" name="email" class="w-full px-3 py-2 border rounded focus:ring-2 focus:ring-blue-200" required>
      </div>
      <div>
        <label class="text-sm font-semibold text-gray-700">Password</label>
        <input type="password" name="password" class="w-full px-3 py-2 border rounded focus:ring-2 focus:ring-blue-200" required>
      </div>
      <div>
        <label class="text-sm font-semibold text-gray-700">Role</label>
        <select name="role" class="w-full px-3 py-2 border rounded focus:ring-2 focus:ring-blue-200" required>
          <option value="">Select Role</option>
          <option value="admin">Admin</option>
          <option value="staff">Staff</option>
          <option value="it">IT Maintenance</option>
          <option value="member">Owner/Member</option>
        </select>
      </div>
      <div>
        <label class="text-sm font-semibold text-gray-700">Photo</label>
        <input type="file" name="photo" accept="assets/" class="w-full" />
      </div>
      <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg font-semibold hover:bg-blue-700 transition">
        Add User
      </button>
    </form>
  </div>

  <!-- User Table -->
  <div class="bg-white/95 shadow-xl rounded-2xl p-8 border border-blue-100">
    <h2 class="text-lg font-semibold mb-4 text-blue-700">Existing Users</h2>
    <div class="overflow-x-auto">
      <table class="w-full table-auto border rounded-xl overflow-hidden">
        <thead class="bg-gray-100">
          <tr>
            <th class="p-2 text-left">#</th>
            <th class="p-2 text-left">Photo</th>
            <th class="p-2 text-left">Full Name</th>
            <th class="p-2 text-left">Email</th>
            <th class="p-2 text-left">Role</th>
            <th class="p-2 text-left">Created</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($users as $index => $u): ?>
            <tr class="border-t hover:bg-blue-50 transition">
              <td class="p-2"><?= $index + 1 ?></td>
              <td class="p-2">
                <?php if (!empty($u['photo'])): ?>
                  <img src="<?= htmlspecialchars($u['photo']) ?>" alt="Photo" class="w-10 h-10 rounded-full object-cover">
                <?php else: ?>
                  <span class="text-gray-400 italic">No photo</span>
                <?php endif; ?>
              </td>
              <td class="p-2"><?= htmlspecialchars($u['fullname']) ?></td>
              <td class="p-2"><?= htmlspecialchars($u['email']) ?></td>
              <td class="p-2"><?= htmlspecialchars($u['role']) ?></td>
              <td class="p-2"><?= htmlspecialchars($u['created_at']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</main>
</body>
</html>
