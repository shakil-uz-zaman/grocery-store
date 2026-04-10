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
   <title>3NF Analytics Dashboard</title>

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
         <h2>3NF Analytics Dashboard (with JOINs)</h2>
         <p>Data normalized using Third Normal Form with JOIN operations</p>
      </div>

      <?php
         // Fetch profile for header
         $select_profile = $conn->prepare("SELECT * FROM `users` WHERE id = ?");
         $select_profile->execute([$admin_id]);
         $fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);

         // ========================================
         // 3NF QUERIES WITH JOINs FOR ANALYTICS
         // ========================================

         // 1. Revenue by Category (3NF with JOINs)
         // This demonstrates 3NF by joining: orders -> order_items -> products -> categories
         $category_revenue_query = "
            SELECT 
               c.id,
               c.name as category,
               COUNT(oi.id) as items_sold,
               SUM(oi.price * oi.quantity) as total_revenue,
               AVG(oi.price) as avg_price
            FROM categories c
            LEFT JOIN products p ON c.id = p.category_id
            LEFT JOIN order_items oi ON p.id = oi.product_id
            GROUP BY c.id, c.name
         ";

         $select_cat_revenue = $conn->prepare($category_revenue_query);
         $select_cat_revenue->execute();
         $category_revenue_data = $select_cat_revenue->fetchAll(PDO::FETCH_ASSOC);

         // 2. Top Products by Sales (3NF with JOINs)
         $top_products_query = "
            SELECT 
               p.id,
               p.name,
               c.name as category,
               COUNT(oi.id) as times_sold,
               SUM(oi.quantity) as total_quantity,
               SUM(oi.price * oi.quantity) as revenue
            FROM products p
            JOIN categories c ON p.category_id = c.id
            LEFT JOIN order_items oi ON p.id = oi.product_id
            GROUP BY p.id, p.name, c.name
            ORDER BY revenue DESC
            LIMIT 10
         ";

         $select_top_products = $conn->prepare($top_products_query);
         $select_top_products->execute();
         $top_products_data = $select_top_products->fetchAll(PDO::FETCH_ASSOC);

         // 3. Order Status Distribution (with user count)
         $order_stats_query = "
            SELECT 
               payment_status,
               COUNT(*) as count,
               SUM(total_price) as revenue
            FROM orders_normalized
            GROUP BY payment_status
         ";

         // Check if normalized tables exist, otherwise use old tables
         $table_check = $conn->prepare("SHOW TABLES LIKE 'orders_normalized'");
         $table_check->execute();
         if($table_check->rowCount() > 0) {
            $select_order_stats = $conn->prepare($order_stats_query);
         } else {
            // Fallback to original table
            $order_stats_query = "SELECT payment_status, COUNT(*) as count, SUM(total_price) as revenue FROM orders GROUP BY payment_status";
            $select_order_stats = $conn->prepare($order_stats_query);
         }
         
         $select_order_stats->execute();
         $order_stats_data = $select_order_stats->fetchAll(PDO::FETCH_ASSOC);

         // 4. Customer Purchase Frequency (3NF with JOINs)
         $customer_purchases_query = "
            SELECT 
               u.id,
               u.name,
               COUNT(DISTINCT CASE WHEN o.payment_status = 'completed' THEN o.id END) as completed_orders,
               COUNT(DISTINCT CASE WHEN o.payment_status = 'pending' THEN o.id END) as pending_orders,
               SUM(CASE WHEN o.payment_status = 'completed' THEN o.total_price ELSE 0 END) as total_spent
            FROM users u
            LEFT JOIN orders_normalized o ON u.id = o.user_id
            WHERE u.user_type = 'user'
            GROUP BY u.id, u.name
            ORDER BY total_spent DESC
            LIMIT 10
         ";

         $select_cust_purchases = $conn->prepare($customer_purchases_query);
         $select_cust_purchases->execute();
         $customer_purchases_data = $select_cust_purchases->fetchAll(PDO::FETCH_ASSOC);

         // Prepare data for charts
         $categories_data = array_column($category_revenue_data, 'category');
         $revenue_data = array_column($category_revenue_data, 'total_revenue');
         $items_sold_data = array_column($category_revenue_data, 'items_sold');

         $top_product_names = array_column($top_products_data, 'name');
         $top_product_revenue = array_column($top_products_data, 'revenue');

         $order_statuses = array_column($order_stats_data, 'payment_status');
         $order_counts = array_column($order_stats_data, 'count');
         $order_revenues = array_column($order_stats_data, 'revenue');

         $customer_names = array_column($customer_purchases_data, 'name');
         $customer_spent = array_column($customer_purchases_data, 'total_spent');
      ?>

      <!-- 3NF Query Information Card -->
      <div class="stats-grid">
         <div class="stat-card" style="background: #f0f9ff; border-left: 4px solid #3b82f6;">
            <div class="stat-content">
               <h3 style="color: #1f2937; margin-bottom: 0.5rem;">✅ 3NF Implementation</h3>
               <p style="margin: 0.5rem 0; color: #6b7280;">
                  <strong>Normalized Tables:</strong> products, categories, order_items, orders_normalized
               </p>
               <p style="margin: 0.5rem 0; color: #6b7280;">
                  <strong>JOIN Operations:</strong> Multiple JOINs for data consistency
               </p>
               <p style="margin: 0.5rem 0; color: #10b981;">
                  ✓ No data redundancy | ✓ Single source of truth | ✓ Referential integrity
               </p>
            </div>
         </div>
      </div>

      <!-- Charts Section with 3NF Data -->
      <div class="charts-grid">
         
         <!-- Revenue by Category (3NF JOIN: categories -> products -> order_items) -->
         <div class="chart-card">
            <h3>Revenue by Category (3NF JOIN)</h3>
            <small style="color: #6b7280;">
               <code>categories → products → order_items</code>
            </small>
            <canvas id="categoryRevenueChart"></canvas>
         </div>

         <!-- Items Sold by Category -->
         <div class="chart-card">
            <h3>Items Sold by Category</h3>
            <small style="color: #6b7280;">
               <code>categories → products → order_items</code>
            </small>
            <canvas id="itemsSoldChart"></canvas>
         </div>

         <!-- Top 10 Products -->
         <div class="chart-card">
            <h3>Top 10 Products by Revenue</h3>
            <small style="color: #6b7280;">
               <code>products → categories, order_items</code>
            </small>
            <canvas id="topProductsChart"></canvas>
         </div>

         <!-- Order Status Distribution -->
         <div class="chart-card">
            <h3>Order Status Distribution</h3>
            <small style="color: #6b7280;">
               <code>orders_normalized</code>
            </small>
            <canvas id="orderStatusChart"></canvas>
         </div>

         <!-- Top Customers -->
         <div class="chart-card">
            <h3>Top 10 Customers by Spending</h3>
            <small style="color: #6b7280;">
               <code>users → orders_normalized → order_items</code>
            </small>
            <canvas id="topCustomersChart"></canvas>
         </div>

      </div>

      <!-- 3NF Query Examples Table -->
      <div class="charts-grid" style="margin-top: 2rem;">
         <div class="chart-card" style="grid-column: 1 / -1;">
            <h3>📊 3NF JOIN Query Examples</h3>
            <table style="width: 100%; border-collapse: collapse; margin-top: 1rem;">
               <thead>
                  <tr style="background-color: #f3f4f6;">
                     <th style="padding: 1rem; text-align: left; border-bottom: 2px solid #e5e7eb;">Query Purpose</th>
                     <th style="padding: 1rem; text-align: left; border-bottom: 2px solid #e5e7eb;">Tables Involved (JOINs)</th>
                     <th style="padding: 1rem; text-align: left; border-bottom: 2px solid #e5e7eb;">Benefit</th>
                  </tr>
               </thead>
               <tbody>
                  <tr style="border-bottom: 1px solid #e5e7eb;">
                     <td style="padding: 1rem;">Revenue by Category</td>
                     <td style="padding: 1rem;"><code>categories → products → order_items</code></td>
                     <td style="padding: 1rem;">No redundant category names</td>
                  </tr>
                  <tr style="border-bottom: 1px solid #e5e7eb;">
                     <td style="padding: 1rem;">Top Products</td>
                     <td style="padding: 1rem;"><code>products → categories, order_items</code></td>
                     <td style="padding: 1rem;">Single source for product data</td>
                  </tr>
                  <tr style="border-bottom: 1px solid #e5e7eb;">
                     <td style="padding: 1rem;">Customer History</td>
                     <td style="padding: 1rem;"><code>users → orders_normalized → order_items → products</code></td>
                     <td style="padding: 1rem;">User data never duplicated in orders</td>
                  </tr>
                  <tr style="border-bottom: 1px solid #e5e7eb;">
                     <td style="padding: 1rem;">Cart Display</td>
                     <td style="padding: 1rem;"><code>cart_normalized → products → categories</code></td>
                     <td style="padding: 1rem;">Always current product prices</td>
                  </tr>
               </tbody>
            </table>
         </div>
      </div>

   </section>

</main>

<script>
   // 1. Category Revenue Chart (3NF with JOINs)
   const categoryRevenueCtx = document.getElementById('categoryRevenueChart').getContext('2d');
   const categoryRevenueChart = new Chart(categoryRevenueCtx, {
      type: 'bar',
      data: {
         labels: [<?php foreach($categories_data as $cat) echo "'" . ucfirst($cat) . "', "; ?>],
         datasets: [{
            label: 'Total Revenue (৳)',
            data: [<?php foreach($revenue_data as $rev) echo ($rev ?? 0) . ", "; ?>],
            backgroundColor: '#10b981',
            borderColor: '#059669',
            borderWidth: 2
         }]
      },
      options: {
         responsive: true,
         plugins: {
            legend: { display: true }
         },
         scales: {
            y: { beginAtZero: true, title: { display: true, text: 'Revenue (৳)' } }
         }
      }
   });

   // 2. Items Sold by Category
   const itemsSoldCtx = document.getElementById('itemsSoldChart').getContext('2d');
   const itemsSoldChart = new Chart(itemsSoldCtx, {
      type: 'doughnut',
      data: {
         labels: [<?php foreach($categories_data as $cat) echo "'" . ucfirst($cat) . "', "; ?>],
         datasets: [{
            data: [<?php foreach($items_sold_data as $items) echo ($items ?? 0) . ", "; ?>],
            backgroundColor: ['#10b981', '#3b82f6', '#f97316', '#8b5cf6', '#ec4899'],
            borderColor: '#fff',
            borderWidth: 2
         }]
      },
      options: {
         responsive: true,
         plugins: {
            legend: { position: 'bottom' }
         }
      }
   });

   // 3. Top Products Chart
   const topProductsCtx = document.getElementById('topProductsChart').getContext('2d');
   const topProductsChart = new Chart(topProductsCtx, {
      type: 'horizontalBar',
      type: 'bar',
      data: {
         labels: [<?php foreach($top_product_names as $name) echo "'" . substr($name, 0, 15) . "', "; ?>],
         datasets: [{
            label: 'Revenue (৳)',
            data: [<?php foreach($top_product_revenue as $rev) echo ($rev ?? 0) . ", "; ?>],
            backgroundColor: '#f97316',
            borderColor: '#ea580c',
            borderWidth: 1
         }]
      },
      options: {
         indexAxis: 'y',
         responsive: true,
         plugins: { legend: { display: true } },
         scales: { x: { beginAtZero: true } }
      }
   });

   // 4. Order Status Distribution
   const orderStatusCtx = document.getElementById('orderStatusChart').getContext('2d');
   const orderStatusChart = new Chart(orderStatusCtx, {
      type: 'pie',
      data: {
         labels: [<?php foreach($order_statuses as $status) echo "'" . ucfirst($status) . "', "; ?>],
         datasets: [{
            data: [<?php foreach($order_counts as $count) echo $count . ", "; ?>],
            backgroundColor: ['#ef4444', '#10b981'],
            borderColor: '#fff',
            borderWidth: 2
         }]
      },
      options: {
         responsive: true,
         plugins: { legend: { position: 'bottom' } }
      }
   });

   // 5. Top Customers Chart
   const topCustomersCtx = document.getElementById('topCustomersChart').getContext('2d');
   const topCustomersChart = new Chart(topCustomersCtx, {
      type: 'bar',
      data: {
         labels: [<?php foreach($customer_names as $name) echo "'" . substr($name, 0, 12) . "', "; ?>],
         datasets: [{
            label: 'Total Spent (৳)',
            data: [<?php foreach($customer_spent as $spent) echo ($spent ?? 0) . ", "; ?>],
            backgroundColor: '#8b5cf6',
            borderColor: '#7c3aed',
            borderWidth: 2
         }]
      },
      options: {
         responsive: true,
         plugins: { legend: { display: true } },
         scales: { y: { beginAtZero: true } }
      }
   });

   // Sidebar toggle
   document.getElementById('toggle-sidebar')?.addEventListener('click', function() {
      document.querySelector('.admin-sidebar').classList.add('active');
      document.getElementById('sidebar-overlay').classList.add('active');
   });

   document.getElementById('close-sidebar')?.addEventListener('click', function() {
      document.querySelector('.admin-sidebar').classList.remove('active');
      document.getElementById('sidebar-overlay').classList.remove('active');
   });

   document.getElementById('sidebar-overlay')?.addEventListener('click', function() {
      document.querySelector('.admin-sidebar').classList.remove('active');
      this.classList.remove('active');
   });
</script>

<script src="js/script.js"></script>

</body>
</html>
