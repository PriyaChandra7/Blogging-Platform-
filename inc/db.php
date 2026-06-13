<?php
// inc/db.php  — PDO connection for development

$host = '127.0.0.1';
$db   = 'blog';
$user = 'root';
$pass = 'root';   // XAMPP default is empty password
$dsn  = "mysql:host=$host;dbname=$db;charset=utf8mb4";

$options = [
  PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  PDO::ATTR_EMULATE_PREPARES => false,
];

try {
  $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
  // For development show error. Remove in production.
  exit('DB connection failed: ' . $e->getMessage());
}
