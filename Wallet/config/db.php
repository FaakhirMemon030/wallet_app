<?php
// === DATABASE CONFIG (HOSTINGER) ===
$DB_HOST = "localhost"; // usually localhost
$DB_NAME = "u287057858_w_db"; // e.g. u123456789_superchat
$DB_USER = "u287057858_w_db"; // e.g. u123456789_user
$DB_PASS = "u287057858@B"; // strong password


try {
$pdo = new PDO(
"mysql:host={$DB_HOST};dbname={$DB_NAME};charset=utf8mb4",
$DB_USER,
$DB_PASS,
[
PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
PDO::ATTR_EMULATE_PREPARES => false
]
);
} catch (PDOException $e) {
// never expose real error on production
die('Database connection failed');
}
?>