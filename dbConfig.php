<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "wilson_db"; // Replace with the database name you created
$dsn = "mysql:host={$host};dbname={$dbname}";

try {
    $pdo = new PDO($dsn, $user, $password);
    $pdo->exec("SET time_zone = '+08:00';");
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
