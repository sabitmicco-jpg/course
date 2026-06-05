<?php

// Database configuration - from .env
$db_host = '127.0.0.1';
$db_name = 'course';
$db_user = 'root';
$db_pass = '';

try {
    // Connect to MySQL
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create courses table
    $sql = "
        CREATE TABLE IF NOT EXISTS courses (
            id INT AUTO_INCREMENT PRIMARY KEY,
            course_code VARCHAR(255) NOT NULL UNIQUE,
            course_title VARCHAR(255) NOT NULL,
            instructor VARCHAR(255) NOT NULL,
            description LONGTEXT NOT NULL,
            image VARCHAR(255) NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )
    ";
    
    $pdo->exec($sql);
    echo "✓ Courses table created successfully!\n";
    
} catch (PDOException $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
    exit(1);
}
