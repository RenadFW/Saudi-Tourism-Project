<?php
try {
    $pdo = new PDO("mysql:host=localhost;dbname=saudi_tourism;charset=utf8", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Create table if not exists
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS bookings (
            id INT AUTO_INCREMENT PRIMARY KEY,
            destination VARCHAR(255) NOT NULL,
            checkin DATE NOT NULL,
            checkout DATE NOT NULL,
            guests INT NOT NULL,
            name VARCHAR(255) NOT NULL,
            email VARCHAR(255) NOT NULL,
            phone VARCHAR(50) NOT NULL,
            special_requests TEXT,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );
    ");
} catch(PDOException $e) {
    die('ERROR: Could not connect to database. ' . $e->getMessage());
}
?>
