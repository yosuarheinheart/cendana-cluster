<?php
session_start();
$conn = new PDO("mysql:host=localhost;dbname=cluster", "root", ""); // Gunakan PDO

if (!$conn) {
    die("Koneksi gagal: " . $conn->errorInfo()[2]);
}

// Pastikan ada data yang dikirim dan session userId tersedia
if (isset($_POST['productId']) && isset($_SESSION['userId'])) {
    $product_id = $_POST['productId'];
    $user_id = $_SESSION['userId'];

    // Cek apakah produk sudah ada di keranjang
    $checkQuery = "SELECT * FROM cart WHERE userId = :userId AND productId = :productId";
    $stmt = $conn->prepare($checkQuery);
    $stmt->bindParam(':userId', $user_id, PDO::PARAM_INT);
    $stmt->bindParam(':productId', $product_id, PDO::PARAM_INT);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        // Produk sudah ada di keranjang, update quantity
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $currentQuantity = $row['quantity'];
        $newQuantity = $currentQuantity + 1;

        $updateQuery = "UPDATE cart SET quantity = :quantity WHERE userId = :userId AND productId = :productId";
        $updateStmt = $conn->prepare($updateQuery);
        $updateStmt->bindParam(':quantity', $newQuantity, PDO::PARAM_INT);
        $updateStmt->bindParam(':userId', $user_id, PDO::PARAM_INT);
        $updateStmt->bindParam(':productId', $product_id, PDO::PARAM_INT);

        if ($updateStmt->execute()) {
            echo "Produk berhasil ditambahkan ke keranjang. Jumlah sekarang: " . $newQuantity;
        } else {
            echo "Error: " . $updateStmt->errorInfo()[2];
        }
    } else {
        // Tambahkan produk ke keranjang jika belum ada
        $query = "INSERT INTO cart (userId, productId, quantity) VALUES (:userId, :productId, 1)";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':userId', $user_id, PDO::PARAM_INT);
        $stmt->bindParam(':productId', $product_id, PDO::PARAM_INT);
        if ($stmt->execute()) {
            echo "Produk berhasil ditambahkan ke keranjang.";
        } else {
            echo "Error: " . $stmt->errorInfo()[2];
        }
    }
} else {
    echo "Data yang dikirim tidak valid.";
}

$conn = null; // Tutup koneksi PDO
?>
