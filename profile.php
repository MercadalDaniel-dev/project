<?php
session_start();
include "db.php"; // your database connection file

// Redirect if not logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user_id"];

// Initialize $tableExists to false
$tableExists = false;

// Check if the users table exists
$checkTableStmt = $conn->prepare("SHOW TABLES LIKE 'users'");
if ($checkTableStmt) {
    $checkTableStmt->execute();
    $tableExists = $checkTableStmt->num_rows > 0;
    $checkTableStmt->close();
} else {
    // Handle the case where the prepare statement fails
    echo "Error preparing table check statement.";
    exit();
}

if ($tableExists) {
    // Fetch user data
    $stmt = $conn->prepare("SELECT username FROM users WHERE id = ?");
    if ($stmt) {
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
        } else {
            echo "User not found.";
            exit();
        }
        $stmt->close();
    } else {
        echo "Error preparing statement.";
        exit();
    }
} else {
    echo "Table 'users' does not exist.";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profile</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">

  <div class="bg-white p-8 rounded-lg shadow-lg w-96">
    <div class="flex flex-col items-center">
      <!-- Profile Image Placeholder -->
      <?php if($tableExists): ?>
      <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($user['username']); ?>&background=random" 
           alt="Profile Picture" 
           class="w-24 h-24 rounded-full mb-4">
      
      <h2 class="text-2xl font-bold mb-2"><?php echo htmlspecialchars($user['username']); ?></h2>
      <?php else: ?>
        <p>Unable to display profile information as the 'users' table does not exist.</p>
      <?php endif; ?>
    </div>

    <div class="mt-6 flex justify-between">
      <a href="home.php" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Home</a>
      <a href="logout.php" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">Logout</a>
      <a href="change_password.php" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">Change Password</a>
    </div>
  </div>

</body>
</html>
