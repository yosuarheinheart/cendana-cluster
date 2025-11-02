<?php
session_start();

$conn = new PDO("mysql:host=localhost;dbname=cluster", "root", "");

if (isset($_SESSION['error_message'])) {
    $errorMessage = $_SESSION['error_message'];
    
    unset($_SESSION['error_message']);
    echo "<script>
        window.onload = function() {
            var errorMessage = '$errorMessage';
            var errorBox = document.createElement('div');
            errorBox.style.position = 'fixed';
            errorBox.style.top = '20px'; /* Pastikan jaraknya cukup dari atas */
            errorBox.style.left = '50%';
            errorBox.style.transform = 'translateX(-50%)';
            errorBox.style.padding = '10px 20px';
            errorBox.style.backgroundColor = '#f8d7da';
            errorBox.style.color = '#721c24';
            errorBox.style.border = '1px solid #f5c6cb';
            errorBox.style.borderRadius = '5px';
            errorBox.style.fontWeight = 'bold';
            errorBox.style.zIndex = '9999'; /* Pastikan berada di atas konten lain */
            errorBox.innerText = errorMessage;
            document.body.appendChild(errorBox);

            // Menambahkan kelas CSS untuk animasi fade-out
            setTimeout(function() {
                errorBox.classList.add('fade-out');
            }, 4000); // Waktu 4 detik sebelum fade out dimulai

            // Menghilangkan pesan setelah animasi selesai
            setTimeout(function() {
                errorBox.style.display = 'none';
            }, 5000); // Waktu total 5 detik
        }
    </script>";
}


if (!isset($_SESSION['userId'])) {
    die("Anda harus login untuk melihat detail produk.");
}


if (!isset($_GET['id'])) {
    die("Produk tidak ditemukan.");
}

$productId = $_GET['id'];
$userId = $_SESSION['userId'];


$stmt = $conn->prepare("
    SELECT p.*, u.userFirstName, u.userLastName, p.date AS product_date,
           EXISTS (SELECT 1 FROM wishlist_product w WHERE w.productId = p.productId AND w.userId = :userId) AS is_wishlisted
    FROM product p
    JOIN user_data u ON p.userId = u.userId
    WHERE p.productId = :productId
");
$stmt->bindParam(':productId', $productId, PDO::PARAM_INT);
$stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
$stmt->execute();
$product = $stmt->fetch(PDO::FETCH_ASSOC);


$stmt = $conn->prepare("
    SELECT COALESCE(SUM(quantity), 0) AS sold_quantity
    FROM transaction_item
    WHERE productId = :productId
");
$stmt->bindParam(':productId', $productId, PDO::PARAM_INT);
$stmt->execute();
$soldQuantity = $stmt->fetch(PDO::FETCH_COLUMN);
if (!$product) {
    die("Produk tidak ditemukan.");
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['wishlist_action'])) {
    if ($_POST['wishlist_action'] === 'add') {
        $stmt = $conn->prepare("INSERT IGNORE INTO wishlist_product (userId, productId) VALUES (:userId, :productId)");
        $stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
        $stmt->bindParam(':productId', $productId, PDO::PARAM_INT);
        $stmt->execute();
        echo json_encode(['success' => true, 'message' => 'Produk ditambahkan ke wishlist.']);
    } elseif ($_POST['wishlist_action'] === 'remove') {
        $stmt = $conn->prepare("DELETE FROM wishlist_product WHERE userId = :userId AND productId = :productId");
        $stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
        $stmt->bindParam(':productId', $productId, PDO::PARAM_INT);
        $stmt->execute();
        echo json_encode(['success' => true, 'message' => 'Produk dihapus dari wishlist.']);
    }
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'checkout') {
    $buyerId = $_SESSION['userId'];
    $sellerId = $product['userId'];
    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;

    if ($quantity < 1) {
        die("Kuantitas tidak valid.");
    }

    if ($quantity > $product['quantity']) {
        $_SESSION['error_message'] = "Stok tidak cukup. Jumlah yang tersedia: " . ($product['quantity']);
        header("Location: product.php?id=" . $productId);
        exit();
    }

    $totalPrice = $product['productPrice'] * $quantity;

    try {
        $conn->beginTransaction();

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
            VALUES (:transactionId, :productId, :quantity, :price)
        ");
        $stmt->bindParam(':transactionId', $transactionId, PDO::PARAM_INT);
        $stmt->bindParam(':productId', $productId, PDO::PARAM_INT);
        $stmt->bindParam(':quantity', $quantity, PDO::PARAM_INT); // Pastikan kuantitas benar
        $stmt->bindParam(':price', $totalPrice, PDO::PARAM_INT);
        $stmt->execute();

        
        $conn->commit();

    
        header("Location: post_payment.php?transactionId=$transactionId");
        exit();
    } catch (Exception $e) {
        $conn->rollBack();
        die("Terjadi kesalahan: " . $e->getMessage());
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Produk</title>
    <style>


        body {
            font-family: Arial, sans-serif;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
            border: 1px solid #ddd;
            border-radius: 10px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .product-image {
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

        .quantity-form {
            display: flex;
            align-items: center;
            margin-top: 20px;
        }

        .quantity-form button {
            padding: 10px;
            background-color: #007BFF;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            width: 40px;
            text-align: center;
        }

        .quantity-form input {
            width: 60px;
            text-align: center;
            padding: 5px;
            margin: 0 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        .wishlist-section {
            display: flex;
            align-items: center;
            margin-top: 15px;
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

        .sold-info {
            font-size: 14px;
            color: #555;
        }

        .sold-info span {
            font-weight: bold;
            color: #333;
        }

        .add-to-cart-button {
            margin-top: 15px;
            padding: 10px 15px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .add-to-cart-button:hover {
            background-color: #45a049;
        }

        .cart-action {
            margin-top: 20px;
            text-align: center;
        }
    </style>
</head>
<body>

<?php include 'header.php'; ?>

<div class="container">
    <img class="product-image" src="<?= htmlspecialchars($product['productPhoto']) ?>" alt="<?= htmlspecialchars($product['productName']) ?>">
    <div class="details">
        <h1><?= htmlspecialchars($product['productName']) ?></h1>
        <div class="price">Rp <?= htmlspecialchars(number_format($product['productPrice'], 2, ',', '.')) ?></div>
        <div class="info">
            <p><span>Tipe:</span> <?= htmlspecialchars($product['productType']) ?></p>
            <p><span>Penjual:</span> <?= htmlspecialchars($product['userFirstName'] . ' ' . $product['userLastName']) ?></p>
            <p><span>Tanggal Diposting:</span> <?= htmlspecialchars(date("d M Y", strtotime($product['product_date']))) ?></p>
            <p><span>Stock:</span> <?= htmlspecialchars($product['quantity']) ?></p>
        </div>
        <div class="description">
            <p><?= nl2br(htmlspecialchars($product['productDesc'])) ?></p>
        </div>
        <form class="quantity-form">
            <button type="button" id="decrease-quantity">-</button>
            <input type="number" id="quantity" name="quantity" value="1" min="1" max="<?= $product['quantity'] ?>" step="1"/>
            <button type="button" id="increase-quantity">+</button>
        </form>
        <div class="cart-action">
            <form method="POST" action="">
                <input type="hidden" name="action" value="checkout">
                <input type="hidden" name="quantity" id="quantity-input" value="1">
                <button class="add-to-cart-button" type="submit">Lanjutkan ke Pembayaran</button>
            </form>
        </div>
        <div class="wishlist-section">
            <button type="button" 
                    class="wishlist-button <?= $product['is_wishlisted'] ? 'remove' : 'add' ?>" 
                    data-action="<?= $product['is_wishlisted'] ? 'remove' : 'add' ?>">
                <?= $product['is_wishlisted'] ? 'Hapus dari Wishlist' : 'Tambah ke Wishlist' ?>
            </button>
            <div class="sold-info">
                <p>Jumlah Terjual: <span><?= htmlspecialchars($soldQuantity) ?></span></p>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
    const wishlistButton = document.querySelector(".wishlist-button");
    const quantityInput = document.getElementById("quantity"); 
    const quantityHiddenInput = document.getElementById("quantity-input"); 
    const decreaseButton = document.getElementById("decrease-quantity");
    const increaseButton = document.getElementById("increase-quantity");
    

    wishlistButton?.addEventListener("click", function () {
        const action = wishlistButton.getAttribute("data-action");
        fetch("", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: new URLSearchParams({ wishlist_action: action })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const newAction = action === "add" ? "remove" : "add";
                wishlistButton.textContent = newAction === "add" ? "Tambah ke Wishlist" : "Hapus dari Wishlist";
                wishlistButton.classList.toggle("add", newAction === "add");
                wishlistButton.classList.toggle("remove", newAction === "remove");
                wishlistButton.setAttribute("data-action", newAction);
            }
        });
    });

    
    decreaseButton.addEventListener("click", function () {
        let currentValue = parseInt(quantityInput.value, 10);
        if (currentValue > 1) {
            quantityInput.value = currentValue - 1;
            quantityHiddenInput.value = quantityInput.value; 
        }
    });

    increaseButton.addEventListener("click", function () {
        let currentValue = parseInt(quantityInput.value, 10);
        quantityInput.value = currentValue + 1;
        quantityHiddenInput.value = quantityInput.value; 
    });


    const form = document.querySelector("form");
    form.addEventListener("submit", function (event) {
        const quantityValue = parseInt(quantityHiddenInput.value, 10); 
        if (quantityValue < 1 || isNaN(quantityValue)) {
            alert("Kuantitas tidak valid");
            event.preventDefault(); 
        }
    });
});

</script>

<?php include 'footer.php'; ?>
</body>
</html>
