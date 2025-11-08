<?php
// Database configuration for InfinityFree
$host = 'sql311.infinityfree.com';
$dbname = 'if0_40333895_jteckai_academy';
$username = 'if0_40333895';
$password = 'JteckAi1122';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
} catch(PDOException $e) {
    error_log("Database connection failed: " . $e->getMessage());
    die("System is currently under maintenance. Please try again in a few minutes.");
}
?>