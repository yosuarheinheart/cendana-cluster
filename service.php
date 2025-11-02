<?php
session_start();
$conn = new PDO("mysql:host=localhost;dbname=cluster", "root", "");

if (!isset($_SESSION['userId'])) {
    die("Anda harus login untuk melihat detail layanan.");
}


if (!isset($_GET['id'])) {
    die("Layanan tidak ditemukan.");
}

$serviceId = $_GET['id'];


$stmt = $conn->prepare("
    SELECT p.*, u.userFirstName, u.userLastName, p.date AS service_date 
    FROM product p
    JOIN user_data u ON p.userId = u.userId 
    WHERE p.productId = :productId
");
$stmt->bindParam(':productId', $serviceId, PDO::PARAM_INT);
$stmt->execute();
$service = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$service) {
    die("Layanan tidak ditemukan.");
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $buyerId = $_SESSION['userId'];
    $sellerId = $service['userId'];
    $totalPrice = $service['productPrice'];
    
    $stmt = $conn->prepare("
        INSERT INTO transaction (buyerId, sellerId, transactionDate, totalPrice, status)
        VALUES (:buyerId, :sellerId, NOW(), :totalPrice, 'processed')
    ");
    $stmt->bindParam(':buyerId', $buyerId, PDO::PARAM_INT);
    $stmt->bindParam(':sellerId', $sellerId, PDO::PARAM_INT);
    $stmt->bindParam(':totalPrice', $totalPrice, PDO::PARAM_INT);
    $stmt->execute();
    
    $transactionId = $conn->lastInsertId();

    $stmt = $conn->prepare("
        INSERT INTO transaction_item (transactionId, productId, quantity, price)
        VALUES (:transactionId, :productId, 1, :price)
    ");
    $stmt->bindParam(':transactionId', $transactionId, PDO::PARAM_INT);
    $stmt->bindParam(':productId', $serviceId, PDO::PARAM_INT);
    $stmt->bindParam(':price', $totalPrice, PDO::PARAM_INT);
    $stmt->execute();
    
    echo "<script>
            alert('Layanan berhasil dibeli! Silakan lanjutkan ke pembayaran.');
            window.location.href = 'post_payment.php?transactionId=$transactionId';
          </script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Layanan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
            border: 1px solid #ddd;
            border-radius: 10px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .service-image {
            width: 100%;
            height: 400px;
            object-fit: cover;
        }

        .details {
            padding: 20px;
        }

        .details h1 {
            margin: 0;
            font-size: 1.8em;
            color: #333;
        }

        .details .price {
            color: #4CAF50;
            font-weight: bold;
            font-size: 1.5em;
            margin: 10px 0;
        }

        .details .info {
            margin: 10px 0;
            color: #555;
        }

        .details .info span {
            font-weight: bold;
            color: #333;
        }

        .details .description {
            margin: 20px 0;
            line-height: 1.6;
            color: #666;
        }

        .buy-form {
            margin-top: 20px;
        }

        .buy-form button {
            padding: 10px 15px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1em;
        }

        .buy-form button:hover {
            background-color: #45a049;
        }

        .wishlist-button {
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            font-size: 14px;
            cursor: pointer;
            margin-right: 15px;
        }

        .wishlist-button.add {
            background-color: #007BFF;
            color: white;
        }

        .wishlist-button.remove {
            background-color: #FF0000;
            color: white;
        }
    </style>
</head>
<body>
<?php include 'header.php'; ?>

<div class="container">
    <img class="service-image" src="<?= htmlspecialchars($service['productPhoto']) ?>" alt="<?= htmlspecialchars($service['productName']) ?>">
    <div class="details">
        <h1><?= htmlspecialchars($service['productName']) ?></h1>
        <div class="price">Rp <?= htmlspecialchars(number_format($service['productPrice'], 0, ',', '.')) ?></div>
        <div class="info">
            <p><span>Kategori:</span> <?= htmlspecialchars($service['productType']) ?></p>
            <p><span>Penyedia:</span> <?= htmlspecialchars($service['userFirstName'] . ' ' . $service['userLastName']) ?></p>
            <p><span>Tanggal Diposting:</span> <?= htmlspecialchars(date("d M Y", strtotime($service['service_date']))) ?></p>
        </div>
        <div class="description">
            <p><?= nl2br(htmlspecialchars($service['productDesc'])) ?></p>
        </div>
        <form class="buy-form" method="POST">
            <button type="submit">Beli Layanan</button>
        </form>
        
    </div>
</div>

<?php include 'footer.php'; ?>
</body>
</html>
