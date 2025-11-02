<?php
session_start();
$conn = new PDO("mysql:host=localhost;dbname=cluster", "root", "");


if (isset($_SESSION['userId'])) {
    $userId = $_SESSION['userId'];

    $query = "SELECT SUM(quantity) AS total_items FROM cart WHERE userId = :userId";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
    $stmt->execute();

    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    echo $row['total_items'] ?? 0; 
} else {
    echo "User tidak ditemukan.";
}
?>
