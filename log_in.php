 <?php
session_start();

$host = "localhost";
$dbname = "casuga_db";
$username = "root";
$password = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Create default admin if not exists
    $check = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $check->execute(["admin@casuga.com"]);  
    if ($check->rowCount() === 0) {
        $hashedPassword = password_hash("admin", PASSWORD_DEFAULT);
        $create = $pdo->prepare("INSERT INTO users (fullname, email, password, role) VALUES (?, ?, ?, ?)");
        $create->execute(["Casuga User", "admin@casuga.com", $hashedPassword, "admin"]);
    }
        $check = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $check->execute(["admin@reserva.com"]);
    if ($check->rowCount() === 0) {
        $hashedPassword = password_hash("admin", PASSWORD_DEFAULT);
        $create = $pdo->prepare("INSERT INTO users (fullname, email, password, role) VALUES (?, ?, ?, ?)");
        $create->execute(["Rereva Admin", "admin@reserva.com", $hashedPassword, "admin"]);
    }

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $email = trim($_POST["email"]);
        $inputPassword = $_POST["password"];
        $ip = $_SERVER['REMOTE_ADDR'];
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? 'N/A';

        if (!$email || !$inputPassword) {
            $error = "Email and password are required.";
        } else {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($inputPassword, $user["password"])) {
    // Log success with role
    $log = $pdo->prepare("INSERT INTO login_logs (email, role, ip_address, user_agent, status) VALUES (?, ?, ?, ?, ?)");
    $log->execute([$email, $user["role"], $ip, $userAgent, 'success']);

    // Session and redirect
    $_SESSION["user_id"] = $user["id"];
    $_SESSION["fullname"] = $user["fullname"];
    $_SESSION["role"] = $user["role"];

    $roleDisplay = [
        "admin" => "Admin",
        "staff" => "Staff",
        "member" => "Member",
        "it" => "IT Maintenance",
        "maintenance" => "Maintenance"
    ];
    $_SESSION["flash_message"] = "Welcome " . ($roleDisplay[$user["role"]] ?? ucfirst($user["role"])) . "!";

    header("Location: dashboard.php");
    exit();
} else {
    // Log failed login attempt with unknown role
    $log = $pdo->prepare("INSERT INTO login_logs (email, role, ip_address, user_agent, status) VALUES (?, ?, ?, ?, ?)");
    $log->execute([$email, 'unknown', $ip, $userAgent, 'failed']);

    $error = "Invalid email or password.";
}

        }
    }
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>

  <!DOCTYPE html>
  <html lang="en">
  <head>
    <meta charset="UTF-8">
    <title>Login - Reserva admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
  </head>
  <body class="min-h-screen flex items-center justify-center bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1500&q=80');">
    <div class="bg-white/80 backdrop-blur-md p-8 rounded-2xl shadow-2xl w-full max-w-md border border-blue-100">
      <div class="flex flex-col items-center mb-6">
        <!-- Logo Placeholder -->
       <div class="w-16 h-16 rounded-full overflow-hidden shadow-lg mb-2">
          <img src="assets/reserva_logo1.png" alt="" class="w-full h-full object-cover" />
          <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M12 2l4 7h-8l4-7zm0 0v20" />
          </svg>
        </div>
        <h2 class="text-3xl font-bold text-blue-900 tracking-wide">Casuga Resort Admin</h2>
        <p class="text-gray-700 text-sm mt-1 font-semibold">Login in to  dashboard</p>
      </div>

      <?php if (!empty($error)): ?>
        <p class="mb-4 text-red-500 text-sm text-center"><?= htmlspecialchars($error) ?></p>
      <?php endif; ?>

      <form method="POST" class="space-y-5">
        <div>
          <label class="block text-sm text-gray-700 mb-1 font-medium">Email</label>
          <input type="email" name="email" class="w-full px-4 py-2 border border-blue-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400 transition" required />
        </div>
        <div>
          <label class="block text-sm text-gray-700 mb-1 font-medium">Password</label>
          <input type="password" name="password" class="w-full px-4 py-2 border border-blue-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400 transition" required />
        </div>
        <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-blue-400 text-white py-2.5 rounded-lg font-semibold shadow hover:from-blue-700 hover:to-blue-500 transition">
          Log In
        </button>
      </form>
      <div class="mt-6 text-center text-xs text-gray-700 font-semibold">
        &copy; <?= date('Y') ?> Casuga Resort. All rights reserved.
      </div>
    </div>
  </body>
  </html>
