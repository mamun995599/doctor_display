<?php
$host = 'localhost';
$db   = 'display';
$user = 'root';
$pass = '1234';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Throw exceptions on error
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Fetch associative arrays
    PDO::ATTR_EMULATE_PREPARES   => false,                  // Use real prepared statements
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
    echo "✅ Database connection successful.<br>";

    // SQL for creating the doctors table if it doesn’t exist
    $sql = "
    CREATE TABLE IF NOT EXISTS `doctors` (
      `id` int NOT NULL AUTO_INCREMENT,
      `name` varchar(100) NOT NULL,
      `specialty` text NOT NULL,
      `degrees` text NOT NULL,
      `position` varchar(100) DEFAULT NULL,
      `hospital` text,
      `visiting_time` text,
      `photo_url` text,
      `online_status` tinyint(1) NOT NULL DEFAULT '0',
      `status_message` text,
      `last_status_message` text,
      `start_time` timestamp NULL DEFAULT NULL,
      `end_time` timestamp NULL DEFAULT NULL,
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ";

    $pdo->exec($sql);
    echo "✅ Table `doctors` created or already exists.<br>";

} catch (PDOException $e) {
    die("❌ Database error: " . $e->getMessage());
}
