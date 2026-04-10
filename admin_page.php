<?php

@include 'config.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if(!isset($admin_id)){
   header('location:login.php');
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Admin Dashboard</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/admin_style.css">

   <!-- Chart.js library -->
   <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>
<body>
   
<?php include 'admin_header.php'; ?>

<main>
   <section class="dashboard">

      <div class="dashboard-header">
         <h2>Dashboard Overview</h2>
         <p>Welcome back, <?= $fetch_profile['name']; ?>!</p>
      </div>

      <?php
         // Fetch profile for header
         $select_profile = $conn->prepare("SELECT * FROM `users` WHERE id = ?");
         $select_profile->execute([$admin_id]);
         $fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);

         // Normalization Functions
         function normalizePercentage($values) {
            $total = array_sum($values);
            if ($total == 0) return $values;
            return array_map(fn($val) => round(($val / $total) * 100, 2), $values);
         }

         function normalizeMinMax($values) {
            $min = min($values);
            $max = max($values);
            $range = $max - $min;
            if ($range == 0) return array_fill(0, count($values), 0.5);
            return array_map(fn($val) => round(($val - $min) / $range, 2), $values);
         }

         function formatCurrency($value) {
            return number_format($value, 0);
         }

         // Prepare chart data
         
         // Order Status Data
         $select_pending_count = $conn->prepare("SELECT COUNT(*) as count FROM `orders` WHERE payment_status = ?");
         $select_pending_count->execute(['pending']);
         $pending_count = $select_pending_count->fetch(PDO::FETCH_ASSOC)['count'];
         
         $select_completed_count = $conn->prepare("SELECT COUNT(*) as count FROM `orders` WHERE payment_status = ?");
         $select_completed_count->execute(['completed']);
         $completed_count = $select_completed_count->fetch(PDO::FETCH_ASSOC)['count'];
         
         // Category Distribution
         $select_categories = $conn->prepare("SELECT category, COUNT(*) as count FROM `products` GROUP BY category");
         $select_categories->execute();
         $categories_data = $select_categories->fetchAll(PDO::FETCH_ASSOC);
         
         // User Statistics
         $select_user_count = $conn->prepare("SELECT COUNT(*) as count FROM `users` WHERE user_type = ?");
         $select_user_count->execute(['user']);
         $users_count = $select_user_count->fetch(PDO::FETCH_ASSOC)['count'];
         
         $select_admin_count = $conn->prepare("SELECT COUNT(*) as count FROM `users` WHERE user_type = ?");
         $select_admin_count->execute(['admin']);
         $admins_count = $select_admin_count->fetch(PDO::FETCH_ASSOC)['count'];

         // Monthly revenue data
         $select_monthly = $conn->prepare("SELECT DATE_FORMAT(placed_on, '%Y-%m') as month, SUM(total_price) as revenue FROM `orders` WHERE payment_status = 'completed' GROUP BY month ORDER BY month DESC LIMIT 12");
         $select_monthly->execute();
         $monthly_data = array_reverse($select_monthly->fetchAll(PDO::FETCH_ASSOC));

         // Apply Normalization Techniques
         
         // 1. Order Status - Percentage Normalization
         $order_status_raw = [$pending_count, $completed_count];
         $order_status_normalized = normalizePercentage($order_status_raw);
         
         // 2. User Stats - Percentage Normalization
         $user_stats_raw = [$users_count, $admins_count];
         $user_stats_normalized = normalizePercentage($user_stats_raw);
      ?>

      <div class="stats-grid">

      <!-- Pending Revenue -->
      <div class="stat-card pending">
         <div class="stat-icon">
            <i class="fas fa-hourglass-half"></i>
         </div>
         <div class="stat-content">
            <div class="stat-value">
               <?php
                  $total_pendings = 0;
                  $select_pendings = $conn->prepare("SELECT * FROM `orders` WHERE payment_status = ?");
                  $select_pendings->execute(['pending']);
                  while($fetch_pendings = $select_pendings->fetch(PDO::FETCH_ASSOC)){
                     $total_pendings += $fetch_pendings['total_price'];
                  };
               ?>
               ৳<?= $total_pendings; ?>
            </div>
            <div class="stat-label">Pending Revenue</div>
            <div class="stat-badge">Awaiting Payment</div>
         </div>
         <a href="admin_orders.php" class="stat-link">View Orders →</a>
      </div>

      <!-- Completed Revenue -->
      <div class="stat-card completed">
         <div class="stat-icon">
            <i class="fas fa-check-circle"></i>
         </div>
         <div class="stat-content">
            <div class="stat-value">
               <?php
                  $total_completed = 0;
                  $select_completed = $conn->prepare("SELECT * FROM `orders` WHERE payment_status = ?");
                  $select_completed->execute(['completed']);
                  while($fetch_completed = $select_completed->fetch(PDO::FETCH_ASSOC)){
                     $total_completed += $fetch_completed['total_price'];
                  };
               ?>
               ৳<?= $total_completed; ?>
            </div>
            <div class="stat-label">Completed Sales</div>
            <div class="stat-badge">Confirmed</div>
         </div>
         <a href="admin_orders.php" class="stat-link">View Orders →</a>
      </div>

      <!-- Total Orders -->
      <div class="stat-card orders">
         <div class="stat-icon">
            <i class="fas fa-shopping-bag"></i>
         </div>
         <div class="stat-content">
            <div class="stat-value">
               <?php
                  $select_orders = $conn->prepare("SELECT * FROM `orders`");
                  $select_orders->execute();
                  $number_of_orders = $select_orders->rowCount();
               ?>
               <?= $number_of_orders; ?>
            </div>
            <div class="stat-label">Total Orders</div>
            <div class="stat-badge">All Time</div>
         </div>
         <a href="admin_orders.php" class="stat-link">View Orders →</a>
      </div>

      <!-- Products -->
      <div class="stat-card products">
         <div class="stat-icon">
            <i class="fas fa-box"></i>
         </div>
         <div class="stat-content">
            <div class="stat-value">
               <?php
                  $select_products = $conn->prepare("SELECT * FROM `products`");
                  $select_products->execute();
                  $number_of_products = $select_products->rowCount();
               ?>
               <?= $number_of_products; ?>
            </div>
            <div class="stat-label">Products</div>
            <div class="stat-badge">In Catalog</div>
         </div>
         <a href="admin_products.php" class="stat-link">View Products →</a>
      </div>

      <!-- Regular Users -->
      <div class="stat-card users">
         <div class="stat-icon">
            <i class="fas fa-users"></i>
         </div>
         <div class="stat-content">
            <div class="stat-value">
               <?php
                  $select_users = $conn->prepare("SELECT * FROM `users` WHERE user_type = ?");
                  $select_users->execute(['user']);
                  $number_of_users = $select_users->rowCount();
               ?>
               <?= $number_of_users; ?>
            </div>
            <div class="stat-label">Customers</div>
            <div class="stat-badge">Active</div>
         </div>
         <a href="admin_users.php?filter=user" class="stat-link">View Users →</a>
      </div>

      <!-- Admin Users -->
      <div class="stat-card admins">
         <div class="stat-icon">
            <i class="fas fa-user-shield"></i>
         </div>
         <div class="stat-content">
            <div class="stat-value">
               <?php
                  $select_admins = $conn->prepare("SELECT * FROM `users` WHERE user_type = ?");
                  $select_admins->execute(['admin']);
                  $number_of_admins = $select_admins->rowCount();
               ?>
               <?= $number_of_admins; ?>
            </div>
            <div class="stat-label">Admins</div>
            <div class="stat-badge">Staff</div>
         </div>
         <a href="admin_users.php?filter=admin" class="stat-link">View Users →</a>
      </div>

      <!-- Total Accounts -->
      <div class="stat-card accounts">
         <div class="stat-icon">
            <i class="fas fa-id-badge"></i>
         </div>
         <div class="stat-content">
            <div class="stat-value">
               <?php
                  $select_accounts = $conn->prepare("SELECT * FROM `users`");
                  $select_accounts->execute();
                  $number_of_accounts = $select_accounts->rowCount();
               ?>
               <?= $number_of_accounts; ?>
            </div>
            <div class="stat-label">Total Accounts</div>
            <div class="stat-badge">System</div>
         </div>
         <a href="admin_users.php" class="stat-link">View Accounts →</a>
      </div>

      <!-- Messages -->
      <div class="stat-card messages">
         <div class="stat-icon">
            <i class="fas fa-envelope"></i>
         </div>
         <div class="stat-content">
            <div class="stat-value">
               <?php
                  $select_messages = $conn->prepare("SELECT * FROM `message`");
                  $select_messages->execute();
                  $number_of_messages = $select_messages->rowCount();
               ?>
               <?= $number_of_messages; ?>
            </div>
            <div class="stat-label">Messages</div>
            <div class="stat-badge">Inbox</div>
         </div>
         <a href="admin_contacts.php" class="stat-link">View Messages →</a>
      </div>

   </div>

      <!-- Charts Section -->
      <div class="charts-grid">
         
         <!-- Order Status Pie Chart -->
         <div class="chart-card">
            <h3>Order Status Distribution</h3>
            <canvas id="orderStatusChart"></canvas>
         </div>

         <!-- Revenue by Category -->
         <div class="chart-card">
            <h3>Products by Category</h3>
            <canvas id="categoryChart"></canvas>
         </div>

         <!-- User Statistics -->
         <div class="chart-card">
            <h3>User Statistics</h3>
            <canvas id="userStatsChart"></canvas>
         </div>

         <!-- Monthly Revenue -->
         <div class="chart-card">
            <h3>Monthly Sales Trend</h3>
            <canvas id="revenueChart"></canvas>
         </div>

      </div>

</main>













<script>
   // Chart data from PHP with Normalization Applied
   
   // Order Status Data (Percentage Normalized)
   const orderStatusData = {
      pending: <?= $pending_count; ?>,
      completed: <?= $completed_count; ?>,
      pending_pct: <?= $order_status_normalized[0]; ?>,
      completed_pct: <?= $order_status_normalized[1]; ?>
   };

   // Category Data with Raw Counts
   const categoriesData = {
      labels: [<?php foreach($categories_data as $cat) echo "'" . ucfirst($cat['category']) . "', "; ?>],
      counts: [<?php foreach($categories_data as $cat) echo $cat['count'] . ", "; ?>]
   };

   // User Stats with Percentage Normalization
   const userStatsData = {
      users: <?= $users_count; ?>,
      admins: <?= $admins_count; ?>,
      users_pct: <?= $user_stats_normalized[0]; ?>,
      admins_pct: <?= $user_stats_normalized[1]; ?>
   };

   // Monthly Revenue Data with Min-Max Normalization
   const monthlyRevenueData = {
      months: [<?php foreach($monthly_data as $m) echo "'" . $m['month'] . "', "; ?>],
      revenue: [<?php foreach($monthly_data as $m) echo ($m['revenue'] ?? 0) . ", "; ?>]
   };

   // Order Status Pie Chart with Percentage Labels
   const orderStatusCtx = document.getElementById('orderStatusChart').getContext('2d');
   new Chart(orderStatusCtx, {
      type: 'doughnut',
      data: {
         labels: [`Pending (${orderStatusData.pending_pct}%)`, `Completed (${orderStatusData.completed_pct}%)`],
         datasets: [{
            data: [orderStatusData.pending, orderStatusData.completed],
            backgroundColor: ['#ef4444', '#10b981'],
            borderColor: ['#fff', '#fff'],
            borderWidth: 2
         }]
      },
      options: {
         responsive: true,
         plugins: {
            legend: {
               position: 'bottom',
               labels: {
                  font: { size: 12, weight: 'bold' }
               }
            },
            tooltip: {
               callbacks: {
                  label: function(context) {
                     const total = context.dataset.data.reduce((a, b) => a + b, 0);
                     const value = context.raw;
                     const percentage = ((value / total) * 100).toFixed(1);
                     return `${context.label.split('(')[0]}: ${value} (${percentage}%)`;
                  }
               }
            }
         }
      }
   });

   // Category Bar Chart - Raw Product Counts
   const categoryCtx = document.getElementById('categoryChart').getContext('2d');
   new Chart(categoryCtx, {
      type: 'bar',
      data: {
         labels: categoriesData.labels,
         datasets: [{
            label: 'Number of Products',
            data: categoriesData.counts,
            backgroundColor: ['#10b981', '#3b82f6', '#f97316', '#8b5cf6'],
            borderColor: '#059669',
            borderWidth: 1
         }]
      },
      options: {
         responsive: true,
         plugins: {
            legend: {
               display: true
            }
         },
         scales: {
            y: {
               beginAtZero: true,
               title: {
                  display: true,
                  text: 'Number of Products'
               }
            }
         }
      }
   });

   // User Statistics Pie Chart with Percentage Labels
   const userStatsCtx = document.getElementById('userStatsChart').getContext('2d');
   new Chart(userStatsCtx, {
      type: 'pie',
      data: {
         labels: [`Customers (${userStatsData.users_pct}%)`, `Admins (${userStatsData.admins_pct}%)`],
         datasets: [{
            data: [userStatsData.users, userStatsData.admins],
            backgroundColor: ['#3b82f6', '#f97316'],
            borderColor: ['#fff', '#fff'],
            borderWidth: 2
         }]
      },
      options: {
         responsive: true,
         plugins: {
            legend: {
               position: 'bottom',
               labels: {
                  font: { size: 12, weight: 'bold' }
               }
            },
            tooltip: {
               callbacks: {
                  label: function(context) {
                     const total = context.dataset.data.reduce((a, b) => a + b, 0);
                     const value = context.raw;
                     const percentage = ((value / total) * 100).toFixed(1);
                     return `${context.label.split('(')[0]}: ${value} (${percentage}%)`;
                  }
               }
            }
         }
      }
   });

   // Monthly Revenue Line Chart with Min-Max Normalized Secondary Axis
   const revenueCtx = document.getElementById('revenueChart').getContext('2d');
   new Chart(revenueCtx, {
      type: 'line',
      data: {
         labels: monthlyRevenueData.months,
         datasets: [{
            label: 'Completed Sales (৳)',
            data: monthlyRevenueData.revenue,
            borderColor: '#10b981',
            backgroundColor: 'rgba(16, 185, 129, 0.1)',
            borderWidth: 3,
            fill: true,
            tension: 0.4,
            pointBackgroundColor: '#10b981',
            pointBorderColor: '#fff',
            pointBorderWidth: 2,
            pointRadius: 5,
            pointHoverRadius: 7,
            yAxisID: 'y'
         }]
      },
      options: {
         responsive: true,
         interaction: {
            mode: 'index',
            intersect: false
         },
         plugins: {
            legend: {
               display: true,
               labels: {
                  font: { size: 12, weight: 'bold' }
               }
            },
            tooltip: {
               callbacks: {
                  label: function(context) {
                     const value = context.raw;
                     return `Revenue: ৳${value.toLocaleString()}`;
                  }
               }
            }
         },
         scales: {
            y: {
               type: 'linear',
               display: true,
               position: 'left',
               beginAtZero: true,
               title: {
                  display: true,
                  text: 'Amount (৳)'
               }
            }
         }
      }
   });

   // Sidebar toggle
   document.getElementById('toggle-sidebar').addEventListener('click', function() {
      document.querySelector('.admin-sidebar').classList.add('active');
      document.getElementById('sidebar-overlay').classList.add('active');
   });

   document.getElementById('close-sidebar').addEventListener('click', function() {
      document.querySelector('.admin-sidebar').classList.remove('active');
      document.getElementById('sidebar-overlay').classList.remove('active');
   });

   document.getElementById('sidebar-overlay').addEventListener('click', function() {
      document.querySelector('.admin-sidebar').classList.remove('active');
      this.classList.remove('active');
   });
</script>

<script src="js/script.js"></script>

</body>
</html>