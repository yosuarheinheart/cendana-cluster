<?php
session_start();
$conn = new PDO("mysql:host=localhost;dbname=cluster", "root", "");

// Pastikan user telah login
if (!isset($_SESSION['userId'])) {
    die("Anda harus login untuk melanjutkan.");
}

// Ambil data ringkasan pesanan dari sesi
if (!isset($_SESSION['order_summary'])) {
    die("Tidak ada data pesanan ditemukan.");
}

$order = $_SESSION['order_summary'];
$userId = $_SESSION['userId'];

// Ambil sellerId dari produk
$stmt = $conn->prepare("SELECT userId AS sellerId FROM product WHERE productId = :productId");
$stmt->bindParam(':productId', $order['productId'], PDO::PARAM_INT);
$stmt->execute();
$productData = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$productData) {
    die("Data produk tidak valid.");
}

$sellerId = $productData['sellerId'];
$totalPrice = $order['totalPrice'];

try {
    $conn->beginTransaction();

    $stmt = $conn->prepare("
        INSERT INTO transaction (buyerId, sellerId, transactionDate, totalPrice, status) 
        VALUES (:buyerId, :sellerId, NOW(), :totalPrice, 'pending')
    ");
    $stmt->bindParam(':buyerId', $userId, PDO::PARAM_INT);
    $stmt->bindParam(':sellerId', $sellerId, PDO::PARAM_INT);
    $stmt->bindParam(':totalPrice', $totalPrice, PDO::PARAM_INT);
    $stmt->execute();

    $transactionId = $conn->lastInsertId();

    
    $stmt = $conn->prepare("
        INSERT INTO transaction_item (transactionId, productId, quantity, price) 
        VALUES (:transactionId, :productId, :quantity, :price)
    ");
    $stmt->bindParam(':transactionId', $transactionId, PDO::PARAM_INT);
    $stmt->bindParam(':productId', $order['productId'], PDO::PARAM_INT);
    $stmt->bindParam(':quantity', $order['quantity'], PDO::PARAM_INT);
    $stmt->bindParam(':price', $order['productPrice'], PDO::PARAM_INT);
    $stmt->execute();

    $conn->commit();

    unset($_SESSION['order_summary']);

    header("Location: post_payment.php?transactionId=" . $transactionId);
    exit;
} catch (Exception $e) {
    $conn->rollBack();
    die("Terjadi kesalahan: " . $e->getMessage());
}
?>
