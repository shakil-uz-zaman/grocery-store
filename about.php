<?php

@include 'config.php';

session_start();

$user_id = $_SESSION['user_id'];

if(!isset($user_id)){
   header('location:login.php');
}

$message = [];

// Handle review deletion
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_review'])){
   $review_id = $_POST['review_id'];
   
   // Check if review exists and belongs to current user
   $check_review = $conn->prepare("SELECT `user_id` FROM `reviews` WHERE `id` = ?");
   $check_review->execute([$review_id]);
   $review_data = $check_review->fetch(PDO::FETCH_ASSOC);
   
   if($review_data && $review_data['user_id'] == $user_id){
      $delete_review = $conn->prepare("DELETE FROM `reviews` WHERE `id` = ?");
      if($delete_review->execute([$review_id])){
         header('Location: about.php?deleted=1');
         exit();
      }
   } else {
      $message[] = "You can only delete your own reviews!";
   }
}

// Check for deleted parameter from redirect
if(isset($_GET['deleted'])){
   $message[] = "✓ Review deleted successfully!";
}

// Handle review submission
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_review'])){
   $rating = $_POST['rating'] ?? '';
   $review_text = $_POST['review_text'] ?? '';
   
   if(empty($rating) || empty($review_text)){
      $message[] = "Please fill in all fields!";
   } else {
      // Get user name and existing image
      $stmt = $conn->prepare("SELECT `name`, `image` FROM `users` WHERE `id` = ?");
      $stmt->execute([$user_id]);
      $user_data = $stmt->fetch(PDO::FETCH_ASSOC);
      
      if($user_data){
         $user_name = $user_data['name'];
         $user_image = $user_data['image'];
         
         // Insert review into database
         $insert_review = $conn->prepare("INSERT INTO `reviews`(`user_id`, `name`, `rating`, `review_text`, `image`) VALUES(?, ?, ?, ?, ?)");
         
         if($insert_review->execute([$user_id, $user_name, $rating, $review_text, $user_image])){
            header('Location: about.php?success=1');
            exit();
         } else {
            $message[] = "Error adding review. Please try again.";
         }
      }
   }
}

// Check for success parameter from redirect
if(isset($_GET['success'])){
   $message[] = "✓ Review added successfully!";
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>about</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">

   <style>
      .add-review {
         padding: 2rem 0;
         background: #f9f9f9;
      }

      .form-container {
         max-width: 600px;
         margin: 2rem auto;
         background: white;
         padding: 2rem;
         border-radius: 8px;
         box-shadow: 0 0 15px rgba(0,0,0,0.1);
      }

      .input-field {
         margin: 1.5rem 0;
      }

      .input-field label {
         display: block;
         margin-bottom: 0.8rem;
         font-weight: bold;
         color: #333;
         font-size: 1rem;
      }

      .input-field textarea {
         width: 100%;
         padding: 0.8rem;
         border: 1px solid #ddd;
         border-radius: 4px;
         font-family: Arial, sans-serif;
         font-size: 1rem;
         box-sizing: border-box;
         resize: vertical;
         min-height: 120px;
      }

      .star-rating {
         display: flex;
         gap: 1rem;
         font-size: 3rem;
      }

      .star-rating input {
         display: none;
      }

      .star-rating .star-label {
         cursor: pointer;
         color: #ddd;
         transition: color 0.1s ease, transform 0.1s ease;
         display: inline-block;
      }

      .star-rating .star-label:hover {
         color: #ffd700;
         transform: scale(1.1);
      }

      .star-rating input:checked + .star-label,
      .star-rating input:checked + .star-label ~ .star-label {
         color: #ffd700;
      }

      .form-container .btn {
         width: 100%;
         margin-top: 1.5rem;
      }

      .success-message {
         background: #4caf50;
         color: white;
         padding: 1rem;
         border-radius: 4px;
         margin: 1rem auto;
         text-align: center;
         max-width: 600px;
      }

      .error-message {
         background: #f44336;
         color: white;
         padding: 1rem;
         border-radius: 4px;
         margin: 1rem auto;
         text-align: center;
         max-width: 600px;
      }

      .review-box {
         position: relative;
         transition: box-shadow 0.3s ease;
      }

      .review-box:hover {
         box-shadow: 0 4px 12px rgba(0,0,0,0.15);
      }

      .delete-btn {
         position: absolute;
         top: 8px;
         right: 8px;
         background: #ff6b6b;
         color: white;
         border: none;
         padding: 0.4rem 0.8rem;
         border-radius: 3px;
         cursor: pointer;
         font-size: 0.75rem;
         transition: all 0.3s ease;
         font-weight: bold;
         box-shadow: 0 2px 6px rgba(255, 107, 107, 0.3);
         opacity: 0;
         transform: scale(0.8);
         pointer-events: none;
      }

      .review-box:hover .delete-btn {
         opacity: 1;
         transform: scale(1);
         pointer-events: auto;
      }

      .delete-btn:hover {
         background: #d32f2f;
         box-shadow: 0 3px 10px rgba(211, 47, 47, 0.4);
      }
   </style>

</head>
<body>
   
<?php include 'header.php'; ?>

<section class="about">

   <div class="row">

      <div class="box">
         <img src="images/about-img-1.png" alt="">
         <h3>why choose us?</h3>
         <p>আমরা সতেজ, উচ্চমানের এবং অর্গানিক পণ্য সরাসরি নির্ভরযোগ্য খামার থেকে সরবরাহ করি। আপনার স্বাস্থ্য ও সন্তুষ্টি আমাদের প্রধান অগ্রাধিকার।</p>
         <a href="contact.php" class="btn">contact us</a>
      </div>

      <div class="box">
         <img src="images/about-img-2.png" alt="">
         <h3>what we provide?</h3>
         <p>তাজা ফল, সবজি, মাংস, দুধজাত পণ্য এবং অন্যান্য স্বাস্থ্যসম্মত খাদ্যসামগ্রী, যা আপনার দৈনন্দিন খাবারকে পুষ্টিকর ও সুস্বাদু করে তোলে।</p>
         <a href="shop.php" class="btn">our shop</a>
      </div>

   </div>

</section>

<!-- Add Review Form Section -->
<section class="add-review">
   <h1 class="title">Add Your Review</h1>
   
   <?php
   if(!empty($message) && is_array($message)){
      foreach($message as $msg){
         if(strpos($msg, '✓') !== false){
            echo '<div class="success-message">'.$msg.'</div>';
         } else {
            echo '<div class="error-message">'.$msg.'</div>';
         }
      }
   }
   ?>
   
   <div class="form-container">
      <form action="" method="POST">
         <div class="input-field">
            <label>Star Rating (Click to select):</label>
            <div class="star-rating" id="starRating">
               <input type="radio" name="rating" value="1" id="star1">
               <label for="star1" class="star-label"><i class="fas fa-star"></i></label>
               
               <input type="radio" name="rating" value="2" id="star2">
               <label for="star2" class="star-label"><i class="fas fa-star"></i></label>
               
               <input type="radio" name="rating" value="3" id="star3">
               <label for="star3" class="star-label"><i class="fas fa-star"></i></label>
               
               <input type="radio" name="rating" value="4" id="star4">
               <label for="star4" class="star-label"><i class="fas fa-star"></i></label>
               
               <input type="radio" name="rating" value="5" id="star5">
               <label for="star5" class="star-label"><i class="fas fa-star"></i></label>
            </div>
         </div>

         <div class="input-field">
            <label for="review">Your Review:</label>
            <textarea name="review_text" id="review" placeholder="Write your review here..." required></textarea>
         </div>

         <input type="submit" name="submit_review" value="Submit Review" class="btn">
      </form>
   </div>
</section>

<section class="reviews">

   <h1 class="title">clients reviews</h1>

   <div class="box-container">
      
   <?php
   try {
      $select_reviews = $conn->prepare("SELECT * FROM `reviews` ORDER BY `created_at` DESC");
      $select_reviews->execute();
      
      if($select_reviews->rowCount() > 0){
         while($review = $select_reviews->fetch(PDO::FETCH_ASSOC)){
            $stars = intval($review['rating']);
            
            $star_html = '';
            for($i = 0; $i < $stars; $i++){
               $star_html .= '<i class="fas fa-star"></i>';
            }
            
            $image_path = 'uploaded_img/' . $review['image'];
            if(!file_exists($image_path)){
               $image_path = 'images/default-avatar.png';
            }
            
            $can_delete = ($review['user_id'] == $user_id) ? true : false;
      ?>
         <div class="box review-box">
            <?php if($can_delete): ?>
               <form method="POST" style="display:inline;">
                  <input type="hidden" name="review_id" value="<?php echo $review['id']; ?>">
                  <button type="submit" name="delete_review" class="delete-btn" onclick="return confirm('Delete this review?');">Delete</button>
               </form>
            <?php endif; ?>
            
            <img src="<?php echo $image_path; ?>" alt="<?php echo htmlspecialchars($review['name']); ?>" onerror="this.src='images/default-avatar.png'">
            <p><?php echo htmlspecialchars($review['review_text']); ?></p>
            <div class="stars">
               <?php echo $star_html; ?>
            </div>
            <h3><?php echo htmlspecialchars($review['name']); ?></h3>
         </div>
      <?php
         }
      } else {
         echo '<p style="text-align:center; padding:40px 20px; color:#999;">No reviews yet. Be the first to add a review!</p>';
      }
   } catch(Exception $e) {
      echo '<p style="text-align:center; padding:40px 20px; color:#999;">Reviews table not found.</p>';
   }
   ?>

   </div>

</section>

<?php include 'footer.php'; ?>

<script src="js/script.js"></script>

<script>
   // Star rating functionality
   const starRating = document.getElementById('starRating');
   const inputs = starRating.querySelectorAll('input[type="radio"]');
   const labels = starRating.querySelectorAll('.star-label');

   labels.forEach((label, index) => {
      label.addEventListener('click', () => {
         inputs[index].checked = true;
         highlightStars(index);
      });

      label.addEventListener('mouseenter', () => {
         highlightStars(index);
      });
   });

   starRating.addEventListener('mouseleave', () => {
      const checkedIndex = Array.from(inputs).findIndex(input => input.checked);
      if(checkedIndex !== -1) {
         highlightStars(checkedIndex);
      } else {
         resetStars();
      }
   });

   function highlightStars(index) {
      labels.forEach((label, i) => {
         label.style.color = (i <= index) ? '#ffd700' : '#ddd';
      });
   }

   function resetStars() {
      labels.forEach(label => {
         label.style.color = '#ddd';
      });
   }

   // Initialize on page load
   window.addEventListener('load', () => {
      const checkedIndex = Array.from(inputs).findIndex(input => input.checked);
      if(checkedIndex !== -1) {
         highlightStars(checkedIndex);
      }
   });
</script>

