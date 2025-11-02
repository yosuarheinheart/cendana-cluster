<?php
session_start();
$conn = new PDO("mysql:host=localhost;dbname=cluster", "root", "");


if (!isset($_SESSION['userId'])) {
    die("Anda harus login untuk menghapus dari wishlist.");
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['productId'])) {
    $userId = $_SESSION['userId'];
    $productId = $_POST['productId'];

    $stmt = $conn->prepare("DELETE FROM wishlist_product WHERE userId = :userId AND productId = :productId");
    $stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
    $stmt->bindParam(':productId', $productId, PDO::PARAM_INT);
    $stmt->execute();

    header("Location: wishlist.php");
    exit;
} else {
    die("Permintaan tidak valid.");
}
?>
