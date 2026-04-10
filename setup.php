<?php

$db_host = "localhost";
$username = "root";
$password = "";

try {
    // Connect to MySQL without selecting a database first
    $conn = new PDO("mysql:host=$db_host", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Read the SQL file
    $sql_file = file_get_contents('shop_db.sql');
    
    // Split by semicolon and execute each statement
    $statements = array_filter(array_map('trim', explode(';', $sql_file)));
    
    foreach ($statements as $statement) {
        if (!empty($statement)) {
            try {
                $conn->exec($statement);
                echo "✓ Executed statement<br>";
            } catch (Exception $e) {
                // Some statements might fail (like CREATE DATABASE if it exists), that's okay
                echo "⚠ " . $e->getMessage() . "<br>";
            }
        }
    }
    
    echo "<h2 style='color:green;'>✓ Database setup completed successfully!</h2>";
    echo "<p>You can now <a href='http://localhost:8000'>visit the application</a></p>";
    
} catch (PDOException $e) {
    echo "<h2 style='color:red;'>✗ Error: " . $e->getMessage() . "</h2>";
    echo "<p>Make sure MySQL/MariaDB server is running.</p>";
}

?>
