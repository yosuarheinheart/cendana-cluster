<?php
session_start();
$conn = new PDO("mysql:host=localhost;dbname=cluster", "root", "");

if (!isset($_SESSION['userId'])) {
    die("Anda harus login untuk melihat wishlist Anda.");
}

$userId = $_SESSION['userId'];


$stmt = $conn->prepare("
    SELECT p.productId, p.productName, p.productPhoto, p.productPrice, p.productType
    FROM wishlist_product w
    JOIN product p ON w.productId = p.productId
    WHERE w.userId = :userId
");
$stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
$stmt->execute();
$wishlistProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wishlist</title>
    <style>

        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            margin: 0;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 20px;
            flex: 1;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .product-card {
            border: 1px solid #ddd;
            border-radius: 10px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .product-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .product-card .details {
            padding: 15px;
        }

        .product-card .details h3 {
            margin: 0 0 10px;
            font-size: 1.2em;
            color: #333;
        }

        .product-card .details .price {
            color: #4CAF50;
            font-weight: bold;
            margin: 10px 0;
        }

        .product-card .details .type {
            font-size: 0.9em;
            color: #555;
        }

        .product-card .details .actions {
            margin-top: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .product-card .details .actions a {
            text-decoration: none;
            color: white;
            background-color: #007BFF;
            padding: 8px 12px;
            border-radius: 5px;
        }

        .product-card .details .actions a:hover {
            background-color: #0056b3;
        }

        .remove-button {
            color: white;
            background-color: #FF0000;
            padding: 8px 12px;
            border-radius: 5px;
            cursor: pointer;
            border: none;
        }

        .remove-button:hover {
            background-color: #CC0000;
        }

        .no-wishlist {
            text-align: center;
            font-size: 1.2em;
            color: #666;
            margin-top: 50px;
        }

   
    </style>
</head>
<body>
<?php include 'header.php'; ?>

<div class="container">
    <h1>Wishlist Anda</h1>
    <?php if (count($wishlistProducts) > 0): ?>
        <div class="product-grid">
            <?php foreach ($wishlistProducts as $product): ?>
                <div class="product-card">
                    <img src="<?= htmlspecialchars($product['productPhoto']) ?>" alt="<?= htmlspecialchars($product['productName']) ?>">
                    <div class="details">
                        <h3><?= htmlspecialchars($product['productName']) ?></h3>
                        <div class="price">Rp <?= htmlspecialchars(number_format($product['productPrice'], 0, ',', '.')) ?></div>
                        <div class="type">Tipe: <?= htmlspecialchars($product['productType']) ?></div>
                        <div class="actions">
                            <a href="product.php?id=<?= urlencode($product['productId']) ?>">Lihat Detail</a>
                            <form method="POST" action="remove_wishlist.php" style="display:inline;">
                                <input type="hidden" name="productId" value="<?= htmlspecialchars($product['productId']) ?>">
                                <button type="submit" class="remove-button">Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="no-wishlist">Wishlist Anda kosong.</div>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>
</body>
</html>