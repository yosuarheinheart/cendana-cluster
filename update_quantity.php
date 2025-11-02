<?php
session_start();
$conn = new PDO("mysql:host=localhost;dbname=cluster", "root", "");

if (!isset($_SESSION['userId'])) {
    die("Anda harus login untuk mengubah keranjang.");
}

$userId = $_SESSION['userId'];
$productId = $_POST['productId'];
$action = $_POST['action'];


if (!isset($productId) || !isset($action)) {
    die("Data tidak lengkap.");
}


$stmt = $conn->prepare("SELECT * FROM product WHERE productId = :productId");
$stmt->bindParam(':productId', $productId, PDO::PARAM_INT);
$stmt->execute();
$product = $stmt->fetch(PDO::FETCH_ASSOC);


if (!$product) {
    die("Produk tidak ditemukan.");
}


if ($product['productType'] == 'product') {
    
    if ($action == 'increase') {
        $stmt = $conn->prepare("UPDATE cart SET quantity = quantity + 1 WHERE userId = :userId AND productId = :productId");
        $stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
        $stmt->bindParam(':productId', $productId, PDO::PARAM_INT);
        $stmt->execute();
    } elseif ($action == 'decrease') {
        $stmt = $conn->prepare("UPDATE cart SET quantity = quantity - 1 WHERE userId = :userId AND productId = :productId AND quantity > 1");
        $stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
        $stmt->bindParam(':productId', $productId, PDO::PARAM_INT);
        $stmt->execute();
    }
}

elseif ($product['productType'] == 'service') {
    if ($action == 'decrease') {
        $stmt = $conn->prepare("DELETE FROM cart WHERE userId = :userId AND productId = :productId");
        $stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
        $stmt->bindParam(':productId', $productId, PDO::PARAM_INT);
        $stmt->execute();
    }
}

header('Location: cart.php'); 
exit;
