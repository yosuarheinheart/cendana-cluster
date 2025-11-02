<?php
$conn = new PDO("mysql:host=localhost;dbname=cluster", "root", "");
$sql = "SELECT productId, productName, productPhoto, productType, productPrice, quantity, date 
        FROM product WHERE status = 'active'";
$stmt = $conn->prepare($sql);
$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<style>
body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    background-color: #f5f5f5;
}


.container {
    width: 90%;
    max-width: 1200px;
    margin: 20px auto;
}

.product-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    justify-content: center;
}

.card {
    background: #fff;
    border: 1px solid #ddd;
    border-radius: 8px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    overflow: hidden;
    width: 300px;
    transition: transform 0.3s ease;
}

.card:hover {
    transform: translateY(-5px);
}

.product-image {
    width: 100%;
    height: 200px;
    object-fit: cover;
}

.card-content {
    padding: 15px;
    text-align: left;
}

.card-content h2 {
    margin: 0 0 10px;
    font-size: 1.5em;
    color: #444;
}

.card-content p {
    margin: 5px 0;
    color: #666;
    font-size: 0.9em;
}
        .content {
            margin-left: 0;
            padding: 20px;
            transition: margin-left 0.3s ease;
        }

        .content.active {
            margin-left: 250px;
        }


</style>
<!DOCTYPE html>
<html lang="en">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" type="text/css" href="https://netdna.bootstrapcdn.com/font-awesome/4.0.3/css/font-awesome.css">
<link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Lists</title>
    
</head>
<body>
<?php include 'navadmin.php'; ?>
    
    <div class="container" style="padding-top:100px;">
        <div class="product-grid">
            <?php if (!empty($products)): ?>
                <?php foreach ($products as $product): ?>
                    <div class="card">
                        <img src="<?= htmlspecialchars($product['productPhoto']) ?>" alt="<?= htmlspecialchars($product['productName']) ?>" class="product-image">
                        <div class="card-content">
                            <h2><?= htmlspecialchars($product['productName']) ?></h2>
                            <p>Type: <?= htmlspecialchars($product['productType']) ?></p>
                            <p>Price: Rp <?= htmlspecialchars(number_format($product['productPrice'], 2, ',', '.')) ?></p>
                            <p>Quantity: <?= htmlspecialchars($product['quantity']) ?></p>
                            <p>Date Added: <?= htmlspecialchars($product['date']) ?></p>
                            <a href="edit_product.php?productId=<?= $product['productId'] ?>" class="btn-edit">Edit</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No products available.</p>
            <?php endif; ?>
        </div>
    </div>

    <script>
        const hamburger = document.getElementById('hamburger');
        const sidebar = document.querySelector('.main-menu');
        const content = document.querySelector('.content');

        hamburger.addEventListener('click', () => {
            sidebar.classList.toggle('active'); 
            content.classList.toggle('active'); 
        });
    </script>
    <?php include 'footeradmin.php'; ?>
</body>
</html>
