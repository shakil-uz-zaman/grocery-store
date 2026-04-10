<?php

@include 'config.php';

// Create admin account
$name = 'cardinals';
$email = 'cardinals@admin.com';
$password = md5('cardinals123');
$user_type = 'admin';
$image = 'default.jpg';

$sql = "INSERT INTO `users` (name, email, password, user_type, image) VALUES (?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->execute([$name, $email, $password, $user_type, $image]);

echo "Admin account created successfully!<br>";
echo "Email: cardinals@admin.com<br>";
echo "Password: cardinals123<br>";
echo "<a href='login.php'>Go to Login</a>";

?>
