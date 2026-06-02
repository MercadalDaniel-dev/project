<?php
session_start();

// DB connection
$pdo = new PDO("mysql:host=localhost;dbname=casuga_db", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Monthly sales data
$query = "
    SELECT 
        MONTH(booked_at) AS month,
        SUM(price) AS total 
    FROM bookings 
    WHERE status = 'Approved' AND YEAR(booked_at) = YEAR(CURDATE()) 
    GROUP BY MONTH(booked_at)
";
$stmt = $pdo->query($query);
$monthlySales = array_fill(1, 12, 0);
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $monthlySales[(int)$row['month']] = (float)$row['total'];
}

// Monthly booking count data
$bookingQuery = "
    SELECT 
        MONTH(booked_at) AS month,
        COUNT(*) AS total 
    FROM bookings 
    WHERE YEAR(booked_at) = YEAR(CURDATE())
    GROUP BY MONTH(booked_at)
";
$bookingStmt = $pdo->query($bookingQuery);
$monthlyBookings = array_fill(1, 12, 0);
while ($row = $bookingStmt->fetch(PDO::FETCH_ASSOC)) {
    $monthlyBookings[(int)$row['month']] = (int)$row['total'];
}

// Payment mode distribution data
$paymentQuery = "
    SELECT payment_mode, COUNT(*) as count 
    FROM bookings 
    WHERE payment_mode IS NOT NULL AND payment_mode != ''
    GROUP BY payment_mode
";
$paymentStmt = $pdo->query($paymentQuery);
$paymentModes = [];
$paymentCounts = [];
while ($row = $paymentStmt->fetch(PDO::FETCH_ASSOC)) {
    $paymentModes[] = $row['payment_mode'];
    $paymentCounts[] = (int)$row['count'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Statistics Dashboard</title>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css" rel="stylesheet">
</head>
<body class="bg-gray-100 flex">

<!-- Sidebar -->
<aside class="w-64 bg-white/95 shadow-2xl flex flex-col rounded-r-3xl border-r border-blue-200 min-h-screen">
    <div class="p-8 flex flex-col items-center border-b border-blue-50">
      <div class="w-16 h-16 rounded-full overflow-hidden shadow-lg mb-2">
        <img src="assets/reserva_logo1.png" alt="" class="w-full h-full object-cover" />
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
      <form action="log_in.php" onsubmit="return confirm('Are you sure you want to log out?')" class="px-0 py-2">
        <button type="submit" class="flex items-center w-full px-4 py-2 rounded-lg bg-red-500 text-white font-semibold hover:bg-red-600 transition">
          <i class="ri-logout-box-line mr-2"></i> Log Out
        </button>
      </form>
    </nav>
</aside>

<!-- Main Content -->
<main class="flex-1 p-10">
  <div class="flex gap-6 flex-wrap">
    <!-- Monthly Sales Chart -->
    <div class="bg-white shadow-xl rounded-xl p-6 w-full md:w-1/3 min-w-0">
      <div class="flex justify-between items-center mb-4">
        <h2 class="text-xl font-bold text-gray-800">Monthly Sales (₱0 - ₱100,000)</h2>
      </div>
      <canvas id="salesChart" class="w-full" height="300"></canvas>
    </div>

    <!-- Monthly Bookings Chart -->
    <div class="bg-white shadow-xl rounded-xl p-6 w-full md:w-1/3 min-w-0">
      <div class="flex justify-between items-center mb-4">
        <h2 class="text-xl font-bold text-gray-800">Monthly Bookings (0 - 100)</h2>
      </div>
      <canvas id="bookingChart" class="w-full" height="300"></canvas>
    </div>

    <!-- Payment Method Pie Chart -->
    <div class="bg-white shadow-xl rounded-xl p-6 w-full md:w-1/3 min-w-0">
      <div class="flex justify-between items-center mb-4">
        <h2 class="text-xl font-bold text-gray-800">Payment Methods</h2>
      </div>
      <canvas id="paymentChart" class="w-full" height="300"></canvas>
    </div>
  </div>

  <!-- Print All Button -->
  <div class="mt-6">
    <button onclick="printAllCharts()" 
            class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
      Print All Charts
    </button>
  </div>
</main>

<!-- Chart.js Scripts -->
<script>
  Chart.register(ChartDataLabels);

  const salesCtx = document.getElementById('salesChart').getContext('2d');
  const bookingCtx = document.getElementById('bookingChart').getContext('2d');
  const paymentCtx = document.getElementById('paymentChart').getContext('2d');

  new Chart(salesCtx, {
    type: 'line',
    data: {
      labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
      datasets: [{
        label: 'Total Sales (₱)',
        data: <?= json_encode(array_values($monthlySales)) ?>,
        borderColor: 'rgb(37, 99, 235)',
        backgroundColor: 'rgba(37, 99, 235, 0.1)',
        fill: true,
        tension: 0.3,
        pointRadius: 5,
        pointBackgroundColor: 'rgb(37, 99, 235)',
      }]
    },
    options: {
      scales: {
        y: {
          beginAtZero: true,
          max: 100000,
          ticks: {
            callback: value => '₱' + value.toLocaleString()
          }
        }
      },
      plugins: {
        legend: {
          labels: {
            color: '#1f2937',
            font: {
              size: 14,
              weight: 'bold'
            }
          }
        }
      }
    }
  });

  new Chart(bookingCtx, {
    type: 'bar',
    data: {
      labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
      datasets: [{
        label: 'Bookings',
        data: <?= json_encode(array_values($monthlyBookings)) ?>,
        backgroundColor: 'rgba(16, 185, 129, 0.7)',
        borderColor: 'rgba(16, 185, 129, 1)',
        borderWidth: 1
      }]
    },
    options: {
      scales: {
        y: {
          beginAtZero: true,
          max: 100,
          ticks: {
            stepSize: 10
          }
        }
      },
      plugins: {
        legend: {
          labels: {
            color: '#1f2937',
            font: {
              size: 14,
              weight: 'bold'
            }
          }
        }
      }
    }
  });

  new Chart(paymentCtx, {
    type: 'pie',
    data: {
      labels: <?= json_encode($paymentModes) ?>,
      datasets: [{
        data: <?= json_encode($paymentCounts) ?>,
        backgroundColor: ['#3B82F6', '#10B981', '#F59E0B', '#EF4444', '#8B5CF6', '#EC4899'],
        borderWidth: 1
      }]
    },
    options: {
      plugins: {
        legend: {
          position: 'bottom',
          labels: {
            color: '#1f2937',
            font: {
              size: 14,
              weight: 'bold'
            }
          }
        },
        datalabels: {
          color: '#fff',
          font: {
            weight: 'bold'
          },
          formatter: (value, context) => {
            const data = context.chart.data.datasets[0].data;
            const total = data.reduce((a, b) => a + b, 0);
            const percentage = ((value / total) * 100).toFixed(1) + '%';
            return percentage;
          }
        }
      }
    }
  });

  // === PRINT FUNCTIONS ===
  function printChart(chartId) {
    const canvas = document.getElementById(chartId);
    const dataUrl = canvas.toDataURL("image/png");

    const windowContent = `
      <html>
        <head><title>Print Chart</title></head>
        <body style="text-align:center;">
          <img src="${dataUrl}" style="max-width:100%;"/>
        </body>
      </html>`;

    const printWin = window.open("", "", "width=900,height=700");
    printWin.document.open();
    printWin.document.write(windowContent);
    printWin.document.close();
    printWin.print();
  }

  function printAllCharts() {
    const chartIds = ['salesChart', 'bookingChart', 'paymentChart'];
    let content = "<html><head><title>All Charts</title></head><body style='text-align:center;'>";

    chartIds.forEach(id => {
      const canvas = document.getElementById(id);
      const dataUrl = canvas.toDataURL("image/png");
      content += `<div style='margin-bottom:20px;'><img src="${dataUrl}" style="max-width:90%;"/></div>`;
    });

    content += "</body></html>";

    const printWin = window.open("", "", "width=900,height=700");
    printWin.document.open();
    printWin.document.write(content);
    printWin.document.close();
    printWin.print();
  }
</script>
</body>
</html>
