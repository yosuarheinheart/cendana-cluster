<?php
session_start();
$conn = new PDO("mysql:host=localhost;dbname=cluster", "root", "");

// Pastikan user telah login
if (!isset($_SESSION['userId'])) {
    die("Anda harus login untuk melihat riwayat transaksi.");
}

$userId = $_SESSION['userId'];

// Query untuk mengambil riwayat transaksi pengguna
$stmt = $conn->prepare("
    SELECT t.transactionId, t.transactionDate AS transactionDate, t.totalPrice, p.productName, p.productPhoto,
           u.userFirstName, u.userLastName, tp.quantity
    FROM transaction t
    JOIN transaction_item tp ON t.transactionId = tp.transactionId
    JOIN product p ON p.productId = tp.productId
    JOIN user_data u ON t.buyerId = u.userId
    WHERE t.buyerId = :userId
    ORDER BY t.transactionDate DESC
");
$stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
$stmt->execute();
$transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f9f9f9;
        }



        .history-container {
            display: flex;
            flex-wrap: wrap; 
            gap: 20px;
            justify-content: center;
            margin: 20px;
        }

        .card {
            border: 1px solid #ddd;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            width: 45%; 
            max-width: 500px;
            overflow: hidden;
            background-color: #fff;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            margin-bottom:50px;
        }

        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 8px 12px rgba(0, 0, 0, 0.2);
        }

        .card img {
            width: 100%;
            height: 200px; 
            object-fit: cover;
        }

        .card-body {
            padding: 20px;
            text-align: left;
        }

        .card-title {
            font-size: 1.5em; 
            font-weight: bold;
            margin-bottom: 15px;
            color: #333;
        }

        .card-detail {
            font-size: 1em;
            color: #555;
            margin-bottom: 10px;
        }

        .card-footer {
            font-size: 1em;
            color: #888;
        }

        .card-footer span {
            display: block;
            margin-bottom: 5px;
        }

        @media screen and (max-width: 768px) {
            .card {
                width: 100%; 
            }
        }
    </style>
</head>
<body>
<?php include 'header.php'; ?>
    <h1 style="text-align:center;">Riwayat Transaksi</h1>
    <div class="history-container">
        <?php if (!empty($transactions)): ?>
            <?php foreach ($transactions as $transaction): ?>
                <div class="card">
                    <img src="<?= htmlspecialchars($transaction['productPhoto']) ?>" alt="<?= htmlspecialchars($transaction['productName']) ?>">
                    <div class="card-body">
                        <div class="card-title"><?= htmlspecialchars($transaction['productName']) ?></div>
                        <div class="card-detail">Penjual: <?= htmlspecialchars($transaction['userFirstName']) . ' ' . htmlspecialchars($transaction['userLastName']) ?></div>
                        <div class="card-footer">
                            <span>Tanggal Transaksi: <?= htmlspecialchars(date("d M Y", strtotime($transaction['transactionDate']))) ?></span>
                            <span>Harga Total: Rp <?= number_format($transaction['totalPrice'], 0, ',', '.') ?></span>
                            <span>Jumlah: <?= htmlspecialchars($transaction['quantity']) ?></span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="text-align: center; color: #555;">Belum ada transaksi yang dilakukan.</p>
        <?php endif; ?>
    </div>
<?php include 'footer.php'; ?>
</body>
</html>
