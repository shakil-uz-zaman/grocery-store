<?php

@include 'config.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if(!isset($admin_id)){
   header('location:login.php');
};

if(isset($_GET['delete'])){

   $delete_id = $_GET['delete'];
   $delete_users = $conn->prepare("DELETE FROM `users` WHERE id = ?");
   $delete_users->execute([$delete_id]);
   
   $filter = isset($_GET['filter']) ? $_GET['filter'] : '';
   if($filter){
      header('location:admin_users.php?filter=' . $filter);
   } else {
      header('location:admin_users.php');
   }

}

if(isset($_GET['make_admin'])){

   $make_admin_id = $_GET['make_admin'];
   $update_user = $conn->prepare("UPDATE `users` SET user_type = ? WHERE id = ?");
   $update_user->execute(['admin', $make_admin_id]);
   
   $filter = isset($_GET['filter']) ? $_GET['filter'] : '';
   if($filter){
      header('location:admin_users.php?filter=' . $filter);
   } else {
      header('location:admin_users.php');
   }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>users</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/admin_style.css">

</head>
<body>
   
<?php include 'admin_header.php'; ?>

<section class="user-accounts">

   <h1 class="title">user accounts</h1>

   <?php
      $filter_type = isset($_GET['filter']) ? $_GET['filter'] : 'all';
   ?>

   <div class="filter-tabs">
      <a href="admin_users.php" class="filter-btn <?php echo ($filter_type === 'all') ? 'active' : ''; ?>">All Users</a>
      <a href="admin_users.php?filter=user" class="filter-btn <?php echo ($filter_type === 'user') ? 'active' : ''; ?>">Customers</a>
      <a href="admin_users.php?filter=admin" class="filter-btn <?php echo ($filter_type === 'admin') ? 'active' : ''; ?>">Admins</a>
   </div>

   <div class="box-container">

      <?php
         if($filter_type === 'all'){
            $select_users = $conn->prepare("SELECT * FROM `users`");
            $select_users->execute();
         } else {
            $select_users = $conn->prepare("SELECT * FROM `users` WHERE user_type = ?");
            $select_users->execute([$filter_type]);
         }

         while($fetch_users = $select_users->fetch(PDO::FETCH_ASSOC)){
      ?>
      <div class="box">
         <img src="uploaded_img/<?= $fetch_users['image']; ?>" alt="">
         <p> user id : <span><?= $fetch_users['id']; ?></span></p>
         <p> username : <span><?= $fetch_users['name']; ?></span></p>
         <p> email : <span><?= $fetch_users['email']; ?></span></p>
         <p> user type : <span style=" color:<?php if($fetch_users['user_type'] == 'admin'){ echo 'orange'; }; ?>"><?= $fetch_users['user_type']; ?></span></p>
         
         <div class="user-actions">
            <?php if($fetch_users['user_type'] != 'admin'){ ?>
               <a href="admin_users.php?make_admin=<?= $fetch_users['id']; ?>&filter=<?php echo $filter_type; ?>" onclick="return confirm('make this user admin?');" class="make-admin-btn">Make Admin</a>
            <?php } ?>
            
            <?php if($fetch_users['id'] != $admin_id){ ?>
               <a href="admin_users.php?delete=<?= $fetch_users['id']; ?>&filter=<?php echo $filter_type; ?>" onclick="return confirm('delete this user?');" class="delete-btn">Delete</a>
            <?php } ?>
         </div>
      </div>
      <?php
      }
      ?>
   </div>

</section>













<script src="js/script.js"></script>

</body>
</html>