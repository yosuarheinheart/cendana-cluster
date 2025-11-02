<?php
session_start();
$conn = new PDO("mysql:host=localhost;dbname=cluster", "root", "");

// Pastikan user telah login
if (!isset($_SESSION['userId'])) {
    die("Anda harus login untuk melihat ringkasan pesanan.");
}

// Pastikan ada data ringkasan pesanan
if (!isset($_SESSION['order_summary'])) {
    die("Tidak ada pesanan yang dipilih.");
}

$order = $_SESSION['order_summary'];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ringkasan Pesanan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        .container {
            max-width: 700px;
            margin: 0 auto;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 10px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
        }

        .product-image {
            width: 100%;
            max-height: 300px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .details {
            padding: 10px;
        }

        .details h1 {
            margin: 0;
            font-size: 1.5em;
            color: #333;
        }

        .details .price {
            color: #4CAF50;
            font-weight: bold;
            font-size: 1.2em;
            margin: 10px 0;
        }

        .details .quantity {
            margin: 10px 0;
            color: #555;
        }

        .details .total-price {
            color: #f44336;
            font-weight: bold;
            font-size: 1.5em;
            margin-top: 20px;
        }

        .btn-container {
            text-align: center;
            margin-top: 20px;
        }

        .btn-container button {
            padding: 10px 15px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .btn-container button:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
<div class="container">
    <img class="product-image" src="<?= htmlspecialchars($order['productPhoto']) ?>" alt="<?= htmlspecialchars($order['productName']) ?>">
    <div class="details">
        <h1><?= htmlspecialchars($order['productName']) ?></h1>
        <div class="price">Harga Satuan: Rp <?= htmlspecialchars(number_format($order['productPrice'], 0, ',', '.')) ?></div>
        <div class="quantity">Jumlah: <?= htmlspecialchars($order['quantity']) ?></div>
        <div class="total-price">Total: Rp <?= htmlspecialchars(number_format($order['totalPrice'], 0, ',', '.')) ?></div>
    </div>
    <div class="btn-container">
        <form id="checkoutForm" method="POST" action="checkout.php">
            <button type="button" onclick="confirmCheckout()">Lanjutkan ke Pembayaran</button>
        </form>
    </div>

    <script>
        function confirmCheckout() {
            const confirmation = confirm("Apakah Anda yakin ingin melanjutkan ke pembayaran?");
            if (confirmation) {
                document.getElementById('checkoutForm').submit();
            }
        }
    </script>
</div>
</body>
</html>
