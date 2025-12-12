<?php
// This script is for one-time setup of the database.
// Run it from the command line: php setup.php

$config = parse_ini_file(__DIR__ . '/.env');

$db_host = $config['DB_HOST'];
$db_name = $config['DB_NAME'];
$db_user = $config['DB_USER'];
$db_pass = $config['DB_PASS'];

try {
    // Connect to MySQL server
    $db = new PDO("mysql:host=$db_host", $db_user, $db_pass);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Create database if it doesn't exist
    $db->exec("CREATE DATABASE IF NOT EXISTS `$db_name`;");
    echo "Database '$db_name' created or already exists.\n";

    // Use the new database
    $db->exec("USE `$db_name`;");

    // Create users table
    $sql_users = "
    CREATE TABLE IF NOT EXISTS `users` (
      `id` INT AUTO_INCREMENT PRIMARY KEY,
      `name` VARCHAR(255) NOT NULL,
      `email` VARCHAR(255) NOT NULL UNIQUE,
      `password` VARCHAR(255) NOT NULL,
      `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    );";
    $db->exec($sql_users);
    echo "Table 'users' created or already exists.\n";

    // Create appointments table
    $sql_appointments = "
    CREATE TABLE IF NOT EXISTS `appointments` (
      `id` INT AUTO_INCREMENT PRIMARY KEY,
      `user_id` INT NOT NULL,
      `appointment_date` DATE NOT NULL,
      `appointment_time` TIME NOT NULL,
      `status` ENUM('upcoming', 'attended', 'canceled') NOT NULL DEFAULT 'upcoming',
      `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
      FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
    );";
    $db->exec($sql_appointments);
    echo "Table 'appointments' created or already exists.\n";

    echo "Database setup complete.\n";

} catch (PDOException $e) {
    die("DB ERROR: " . $e->getMessage());
}
?>
