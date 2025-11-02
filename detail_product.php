<?php
try {
    $conn = new PDO("mysql:host=localhost;dbname=cluster", "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}
$productId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($productId <= 0) {
    die("Produk tidak ditemukan.");
}

// Query untuk mendapatkan detail produk
$stmt = $conn->prepare("
    SELECT * FROM product WHERE productId = :productId  
");
$stmt->bindParam(':productId', $productId, PDO::PARAM_INT);
$stmt->execute();
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    die("Produk tidak ditemukan.");
}
?>