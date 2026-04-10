<?php

@include 'config.php';

try {
    $sql = "CREATE TABLE IF NOT EXISTS `reviews` (
        `id` INT(100) NOT NULL AUTO_INCREMENT PRIMARY KEY,
        `user_id` INT(100) NOT NULL,
        `name` VARCHAR(100) NOT NULL,
        `rating` INT(1) NOT NULL,
        `review_text` VARCHAR(500) NOT NULL,
        `image` VARCHAR(100) NOT NULL,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    $conn->exec($sql);
    echo "✓ Reviews table created successfully!";
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}

?>
