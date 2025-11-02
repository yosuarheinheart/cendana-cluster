<?php
session_start();
$conn = new PDO("mysql:host=localhost;dbname=cluster", "root", ""); // Gunakan PDO

if (!isset($_SESSION['userId'])) {
    die("Anda harus login untuk melanjutkan.");
}

$userId = $_SESSION['userId'];

try {
    $conn->beginTransaction();

    $query = "SELECT cart.productId, cart.quantity, product.productName, product.productPrice, 
                     (cart.quantity * product.productPrice) AS totalPrice, product.quantity AS stock, 
                     product.userId
              FROM cart
              JOIN product ON cart.productId = product.productId
              WHERE cart.userId = :userId";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
    $stmt->execute();
    $cartItems = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (empty($cartItems)) {
        die("Keranjang Anda kosong. Tidak ada transaksi yang diproses.");
    }

    $totalPrice = 0;
    foreach ($cartItems as $item) {
        $totalPrice += $item['totalPrice'];
        if ($item['quantity'] > $item['stock']) {
            throw new Exception("Stok produk '{$item['productName']}' tidak mencukupi.");
        }
    }

    $query = "INSERT INTO transaction (buyerId, sellerId, transactionDate, totalPrice) 
              VALUES (:buyerId, :sellerId, NOW(), :totalPrice)";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':buyerId', $userId, PDO::PARAM_INT);
    $stmt->bindParam(':sellerId', $cartItems[0]['userId'], PDO::PARAM_INT); 
    $stmt->bindParam(':totalPrice', $totalPrice, PDO::PARAM_STR);
    $stmt->execute();

    
    $transactionId = $conn->lastInsertId();

    
    $query = "INSERT INTO transaction_item (transactionId, productId, quantity, price)
              VALUES (:transactionId, :productId, :quantity, :price)";
    $stmt = $conn->prepare($query);

    foreach ($cartItems as $item) {
        $stmt->bindParam(':transactionId', $transactionId, PDO::PARAM_INT);
        $stmt->bindParam(':productId', $item['productId'], PDO::PARAM_INT);
        $stmt->bindParam(':quantity', $item['quantity'], PDO::PARAM_INT);
        $stmt->bindParam(':price', $item['productPrice'], PDO::PARAM_STR);

        if (!$stmt->execute()) {
            throw new Exception("Gagal memasukkan item transaksi.");
        }

        
        $updateStockQuery = "UPDATE product SET quantity = quantity - :quantity WHERE productId = :productId";
        $updateStockStmt = $conn->prepare($updateStockQuery);
        $updateStockStmt->bindParam(':quantity', $item['quantity'], PDO::PARAM_INT);
        $updateStockStmt->bindParam(':productId', $item['productId'], PDO::PARAM_INT);

        if (!$updateStockStmt->execute()) {
            throw new Exception("Gagal memperbarui stok produk '{$item['productName']}'.");
        }
    }

    
    $query = "DELETE FROM cart WHERE userId = :userId";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
    if (!$stmt->execute()) {
        throw new Exception("Gagal mengosongkan keranjang.");
    }

    $conn->commit();

    echo "<h2>Transaksi berhasil diproses. Terima kasih atas pembelian Anda!</h2>";
} catch (Exception $e) {
    $conn->rollBack();
    echo "<h2>Terjadi kesalahan: {$e->getMessage()}</h2>";
}
?>

<a href="marketplace.php" style="
    display: block;
    width: 200px;
    margin: 20px auto;
    text-align: center;
    padding: 10px;
    background-color: #2196F3;
    color: white;
    text-decoration: none;
    border-radius: 5px;
">Kembali ke Marketplace</a>