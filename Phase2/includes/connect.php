<?php
$host = "172.31.22.43";
$db = "Ishpreet200647569";
$user = "Ishpreet200647569";
$pass = "C_1JcQSfkJ";

try {
    $pdo = new PDO("mysql:host=$host;port=3306;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>
