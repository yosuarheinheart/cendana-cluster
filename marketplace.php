<?php
session_start();
$conn = new PDO("mysql:host=localhost;dbname=cluster", "root", "");

// Pastikan user telah login
if (!isset($_SESSION['userId'])) {
    die("Anda harus login untuk mengakses marketplace.");
}

$userId = $_SESSION['userId'];

// Query untuk menghitung jumlah total item di keranjang
$stmt = $conn->prepare("SELECT SUM(quantity) AS total_items FROM cart WHERE userId = :userId");
$stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
$stmt->execute();
$row = $stmt->fetch(PDO::FETCH_ASSOC);
$totalItems = $row['total_items'] ?? 0; // Jika keranjang kosong, gunakan 0
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marketplace</title>
    <style>

        h1 {
            text-align: center;
        }

        .category {
            margin-bottom: 40px;
        }

        .category h2 {
            margin-bottom: 20px;
            text-align: center;
        }

        .card-container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
        }

        .card {
    border: 1px solid #ddd;
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    width: 270px;
    overflow: hidden;
    text-align: left;
    position: relative;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    background-color: #fff;
}

.card:hover {
    transform: translateY(-10px);
    box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
}

/* Card Image */
.card img {
    width: 100%;
    height: 150px;
    object-fit: cover;
    border-bottom: 1px solid #ddd;
}

/* Card Body */
.card-body {
    padding: 15px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    height: 150px;
}

.card-title {
    font-size: 1.2em;
    font-weight: bold;
    color: #333;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.card-price {
    color: #4CAF50;
    font-weight: bold;
    font-size: 1em;
    margin-bottom: 8px;
}

/* Tanggal dan Pengunggah */
.card-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 0.85em;
    color: #888;
    margin-top: 10px;
}

.card-footer .card-date {
    font-style: italic;
}

.card-footer .card-seller {
    font-weight: bold;
    color: #555;
}


.card a button {
    background-color: #4CAF50;
    color: white;
    border: none;
    padding: 8px 12px;
    border-radius: 5px;
    cursor: pointer;
    font-size: 0.9em;
    margin-top: 10px;
}

.card a button:hover {
    background-color: #45a049;
}

.card.disabled {
    background-color: #f9f9f9;
    opacity: 0.6;
}

.card.disabled a button {
    background-color: #ccc;
    cursor: not-allowed;
}
    </style>
</head>
<body>
<?php include 'header.php'; ?>
    <h1 style= "margin-bottom:20px;">Marketplace</h1>
    <div class="category">
        <h2>Products</h2>
        <div class="card-container">
            <?php
            $stmt = $conn->prepare("
                SELECT p.*, u.userFirstName, u.userLastName, p.date AS product_date
                FROM product p
                JOIN user_data u ON p.userId = u.userId
                WHERE p.status = 'Active' AND p.productType = 'Product'
                ORDER BY p.date DESC
            ");
            $stmt->execute();
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $sellerName = htmlspecialchars($row['userFirstName']) . ' ' . htmlspecialchars($row['userLastName']);
                $quantity = $row['quantity'];
                $disabledClass = $quantity == 0 ? 'disabled' : '';

                echo "<div class='card $disabledClass'>";
                echo "<img src='" . htmlspecialchars($row['productPhoto']) . "' alt='Product Service'>";
                echo "<div class='card-body'>";
                echo "<div class='card-title'>" . htmlspecialchars($row['productName']) . "</div>";
                echo "<div class='card-price'>Rp " . htmlspecialchars(number_format($row['productPrice'], 0, ',', '.')) . "</div>";
                
                if ($quantity > 0) {
                    echo "<a href='product.php?id=" . htmlspecialchars($row['productId']) . "'>";
                    echo "<button>Lihat Detail</button>";
                    echo "</a>";
                } else {
                    echo "<button disabled>Out of Stock</button>";
                }

                echo "<div class='card-seller'>" . $sellerName . "</div>";
                echo "<div class='card-date'>" . htmlspecialchars(date("d M Y", strtotime($row['product_date']))) . "</div>";
                echo "</div>";
                echo "</div>";
            }
            ?>
        </div>
    </div>

    <!-- Services -->
    <div class="category">
        <h2>Services</h2>
        <div class="card-container">
            <?php
            $stmt = $conn->prepare("
                SELECT p.*, u.userFirstName, u.userLastName, p.date AS product_date
                FROM product p
                JOIN user_data u ON p.userId = u.userId
                WHERE p.status = 'Active' AND p.productType = 'Service'
                ORDER BY p.date DESC
            ");
            $stmt->execute();
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $sellerName = htmlspecialchars($row['userFirstName']) . ' ' . htmlspecialchars($row['userLastName']);
                echo "<div class='card'>";
                echo "<img src='" . htmlspecialchars($row['productPhoto']) . "' alt='Product Service'>";
                echo "<div class='card-body'>";
                echo "<div class='card-title'>" . htmlspecialchars($row['productName']) . "</div>";
                echo "<div class='card-price'>Rp " . htmlspecialchars(number_format($row['productPrice'], 0, ',', '.')) . "</div>";
                echo "<a href='service.php?id=" . htmlspecialchars($row['productId']) . "'>";
                echo "<button>Lihat Detail</button>";
                echo "</a>";
                echo "<div class='card-seller'>" . $sellerName . "</div>";
                echo "<div class='card-date'>" . htmlspecialchars(date("d M Y", strtotime($row['product_date']))) . "</div>";
                echo "</div>";
                echo "</div>";
            }
            ?>
        </div>
    </div>
    

<?php include 'footer.php'; ?>
</body>
</html>