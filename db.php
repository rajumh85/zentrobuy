<?php
// db.php - ZentroBuy database connection (MySQL / XAMPP)

$DB_HOST = 'localhost';
$DB_NAME = 'zentrobuy';
$DB_USER = 'root';   // default XAMPP user
$DB_PASS = '';       // empty password on default XAMPP

try {
    $pdo = new PDO(
        "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    // while testing, show full error. Later you can hide $e->getMessage()
    die("Database connection failed: " . $e->getMessage());
}
