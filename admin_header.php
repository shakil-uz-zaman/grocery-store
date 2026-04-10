<?php

if(isset($message)){
   foreach($message as $message){
      echo '
      <div class="message">
         <span>'.$message.'</span>
         <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
      </div>
      ';
   }
}

?>

<!-- Sidebar -->
<aside class="admin-sidebar">
   <div class="sidebar-header">
      <a href="admin_page.php" class="logo">
         <i class="fas fa-cube"></i>
         <span>Admin</span>
      </a>
      <button class="close-sidebar" id="close-sidebar">
         <i class="fas fa-times"></i>
      </button>
   </div>

   <nav class="sidebar-nav">
      <a href="admin_page.php" class="nav-item <?php echo (basename($_SERVER['PHP_SELF']) === 'admin_page.php') ? 'active' : ''; ?>">
         <i class="fas fa-chart-line"></i>
         <span>Dashboard</span>
      </a>
      <a href="admin_products.php" class="nav-item <?php echo (basename($_SERVER['PHP_SELF']) === 'admin_products.php' || basename($_SERVER['PHP_SELF']) === 'admin_update_product.php') ? 'active' : ''; ?>">
         <i class="fas fa-box"></i>
         <span>Products</span>
      </a>
      <a href="admin_orders.php" class="nav-item <?php echo (basename($_SERVER['PHP_SELF']) === 'admin_orders.php') ? 'active' : ''; ?>">
         <i class="fas fa-shopping-bag"></i>
         <span>Orders</span>
      </a>
      <a href="admin_users.php" class="nav-item <?php echo (basename($_SERVER['PHP_SELF']) === 'admin_users.php') ? 'active' : ''; ?>">
         <i class="fas fa-users"></i>
         <span>Users</span>
      </a>
      <a href="admin_contacts.php" class="nav-item <?php echo (basename($_SERVER['PHP_SELF']) === 'admin_contacts.php') ? 'active' : ''; ?>">
         <i class="fas fa-envelope"></i>
         <span>Messages</span>
      </a>
   </nav>

   <div class="sidebar-footer">
      <a href="admin_update_profile.php" class="footer-item">
         <i class="fas fa-user-circle"></i>
         <span>Profile</span>
      </a>
      <a href="logout.php" class="footer-item logout">
         <i class="fas fa-sign-out-alt"></i>
         <span>Logout</span>
      </a>
   </div>
</aside>

<!-- Top Header -->
<header class="admin-header">
   <div class="header-left">
      <button class="toggle-sidebar" id="toggle-sidebar">
         <i class="fas fa-bars"></i>
      </button>
      <h1 class="page-title">
         <?php
            $page = basename($_SERVER['PHP_SELF']);
            if($page === 'admin_page.php') echo 'Dashboard';
            elseif($page === 'admin_products.php') echo 'Products';
            elseif($page === 'admin_orders.php') echo 'Orders';
            elseif($page === 'admin_users.php') echo 'Users';
            elseif($page === 'admin_contacts.php') echo 'Messages';
            else echo 'Admin Panel';
         ?>
      </h1>
   </div>

   <div class="header-right">
      <div class="admin-profile">
         <?php
            $select_profile = $conn->prepare("SELECT * FROM `users` WHERE id = ?");
            $select_profile->execute([$admin_id]);
            $fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);
         ?>
         <div class="profile-info">
            <p class="admin-name"><?= $fetch_profile['name']; ?></p>
            <p class="admin-role">Administrator</p>
         </div>
         <img src="uploaded_img/<?= $fetch_profile['image']; ?>" alt="admin" class="profile-pic">
      </div>
      <a href="logout.php" class="logout-btn-header">
         <i class="fas fa-sign-out-alt"></i>
         <span>Logout</span>
      </a>
   </div>
</header>

<!-- Sidebar overlay -->
<div class="sidebar-overlay" id="sidebar-overlay"></div>

<style>
   * {
      user-select: none;
   }
</style>