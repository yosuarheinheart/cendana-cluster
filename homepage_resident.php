<?php
session_start();

if (!isset($_SESSION['userId'])) {
    header("Location: user_login.php");
    exit();
}

$conn = new PDO("mysql:host=localhost;dbname=cluster", "root", "");

$query = $conn->prepare("SELECT gender FROM user_data WHERE userId = ?");
$query->execute([$_SESSION['userId']]);
$user = $query->fetch();

if ($user && $user['gender'] == 'Laki-laki') {
    $profileIcon = 'img/man.png';
} elseif ($user && $user['gender'] == 'Perempuan') {
    $profileIcon = 'img/woman(1).png';
} else {
    $profileIcon = 'img/user.png';
}

$query = $conn->prepare("SELECT announcementTitle, message, photo, writer, date FROM announcement ORDER BY date DESC");
$query->execute();
$announcement = $query->fetchAll(PDO::FETCH_ASSOC);

if ($announcement === false) {
    $announcement = [];
}

$filteredProducts = [];
if (isset($_GET['type']) || isset($_GET['cove'])) {
    $type = $_GET['type'] ?? '';
    $cove = $_GET['cove'] ?? '';
    
    $sql = "SELECT p.*, a.addressId FROM product p
            JOIN user_data u ON p.userId = u.userId
            LEFT JOIN address a ON u.addressId = a.addressId
            WHERE 1=1";
    if ($type) {
        $sql .= " AND p.productType = :type";
    }
    if ($cove) {
        $sql .= " AND a.streetName LIKE :cove";
    }
    
    $query = $conn->prepare($sql);
    if ($type) {
        $query->bindParam(':type', $type);
    }
    if ($cove) {
        $covePattern = "%" . $cove . "%";
        $query->bindParam(':cove', $covePattern);
    }
    $query->execute();
    $filteredProducts = $query->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Thames Cluster</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
    <link href="css/style1.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    
.announcement-slider .swiper-slide {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
            text-align: center;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 15px;
            background-color: #f9f9f9;
            height: 300px; 
            width: 250px; 
            height: 350px; 
            box-sizing: border-box;
            overflow: hidden; 
        }

        .announcement-slider .swiper-slide img {
            width: 150px;
            height: 10px;
            margin: 0 auto;
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            object-fit: cover;
            flex-shrink: 0;
        }

        .announcement-slider .swiper-slide h3 {
            font-size: 1.2rem;
            font-weight: bold;
            margin: 10px 0;
            height: 50px;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .announcement-slider .swiper-slide p {
            flex-grow: 1; 
            font-size: 0.95rem;
            color: #555;
            height: 80px; 
    overflow: auto; 
    text-overflow: ellipsis;
        }

.announcement-slider .swiper-slide p::-webkit-scrollbar {
    width: 5px;
}
.announcement-slider .swiper-slide p::-webkit-scrollbar-thumb {
    background-color: #bbb;
    border-radius: 10px;
}
.announcement-slider .swiper-slide p::-webkit-scrollbar-track {
    background-color: #f1f1f1;
}


.announcement-slider .swiper-wrapper {
    display: flex;
    align-items: stretch; 
}

.announcement-slider .swiper-slide small {
    display: block;
    margin-top: 10px;
    color: #777;
    font-size: 0.85rem;
    height: 20px;
    overflow: hidden;
    text-overflow: ellipsis;
}



</style>
</head>
<body>

<?php include 'header.php'; ?>

    <form method="GET" action="#" id="searchForm">
        <section class="main-banner">
            <div class="search-container">
                <label>Type</label>
                <select name="type" id="type">
                    <option value="">-- Select Type --</option>
                    <option value="Service" <?= isset($_GET['type']) && $_GET['type'] == 'Service' ? 'selected' : '' ?>>Service</option>
                    <option value="Product" <?= isset($_GET['type']) && $_GET['type'] == 'Product' ? 'selected' : '' ?>>Product</option>
                </select>
                <label>Cove</label>
                <select name="cove" id="cove">
                    <option value="">-- Select Cove --</option>
                    <option value="Cove 1" <?= isset($_GET['cove']) && $_GET['cove'] == 'Cove 1' ? 'selected' : '' ?>>Cove 1</option>
                    <option value="Cove 2" <?= isset($_GET['cove']) && $_GET['cove'] == 'Cove 2' ? 'selected' : '' ?>>Cove 2</option>
                    <option value="Cove 3" <?= isset($_GET['cove']) && $_GET['cove'] == 'Cove 3' ? 'selected' : '' ?>>Cove 3</option>
                    <option value="Cove 4" <?= isset($_GET['cove']) && $_GET['cove'] == 'Cove 3' ? 'selected' : '' ?>>Cove 4</option>
                    <option value="Cove 5" <?= isset($_GET['cove']) && $_GET['cove'] == 'Cove 3' ? 'selected' : '' ?>>Cove 5</option>
                    <option value="Cove 6" <?= isset($_GET['cove']) && $_GET['cove'] == 'Cove 3' ? 'selected' : '' ?>>Cove 6</option>
                    <option value="Cove 7" <?= isset($_GET['cove']) && $_GET['cove'] == 'Cove 3' ? 'selected' : '' ?>>Cove 7</option>
                    <option value="Cove 8" <?= isset($_GET['cove']) && $_GET['cove'] == 'Cove 3' ? 'selected' : '' ?>>Cove 8</option>
                    <option value="Cove 9" <?= isset($_GET['cove']) && $_GET['cove'] == 'Cove 3' ? 'selected' : '' ?>>Cove 9</option>
                    <option value="Cove 10" <?= isset($_GET['cove']) && $_GET['cove'] == 'Cove 3' ? 'selected' : '' ?>>Cove 10</option>
                </select>
                <button type="submit">Search</button>
            </div>
        </section>
    </form>

<div id="productModal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h2>Filtered Products</h2>
        <div id="filteredProducts">
    <?php if (!empty($filteredProducts)): ?>
        <?php foreach ($filteredProducts as $product): ?>
            <div class="product-card">
                <img src="<?= $product['productPhoto'] ?>" alt="<?= $product['productName'] ?>">
                <div class="product-info">
                    <h3><?= $product['productName'] ?></h3>
                    <p class="product-type"><?= $product['productType'] ?></p>
                    <p class="product-price">Rp<?= number_format($product['productPrice'], 0, ',', '.') ?></p>
                    <button class="btn-buy">
                        <?php if ($product['productType'] == 'service'): ?>
                            <a href="service.php?id=<?= urlencode($product['productId']) ?>">Buy Now</a>
                        <?php else: ?>
                            <a href="product.php?id=<?= urlencode($product['productId']) ?>">Buy Now</a>
                        <?php endif; ?>
                    </button>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

    </div>
</div>

<script>
    <?php if (!empty($filteredProducts)): ?>
        document.getElementById("productModal").style.display = "block";
    <?php endif; ?>

    document.querySelector(".close").addEventListener("click", function() {
        document.getElementById("productModal").style.display = "none";
    });

    window.addEventListener("click", function(event) {
        if (event.target === document.getElementById("productModal")) {
            document.getElementById("productModal").style.display = "none";
        }
    });
</script>

<section class="announcement-slider">
    <h2 style="text-align:center;">Pengumuman</h2>
    <div class="swiper-container pengumuman-swiper">
        <div class="swiper-wrapper">
            <?php foreach ($announcement as $ann): ?>
                <div class="swiper-slide">
                    <img src="<?= $ann['photo'] ?>" alt="<?= $ann['announcementTitle'] ?>">
                    <h3><?= $ann['announcementTitle'] ?></h3>
                    <p><?= $ann['message'] ?></p>
                    <p><small><?= $ann['date'] ?> - <?= $ann['writer'] ?></small></p>
                </div>
            <?php endforeach; ?>
        </div>
        
    </div>
</section>


<section class="resident-section">
    <h2>What you're looking for?</h2>
    <div id="productSwiper" class="swiper-container">
        <div class="swiper-wrapper">
            <?php
            $conn = new mysqli('localhost', 'root', '', 'cluster');

            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }

            $sql = "SELECT productPhoto, productType, productName, productPrice FROM product";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    ?>
                    <div class="swiper-slide product-card">
                        <div class="card-content">
                            <img src="<?= $row['productPhoto'] ?>" alt="<?= $row['productName'] ?>">
                            <div class="product-info">
                                <h3><?= $row['productName'] ?></h3>
                                <p class="product-type"><?= $row['productType'] ?></p>
                                <p class="product-price">Rp<?= number_format($row['productPrice'], 0, ',', '.') ?></p>
                                <button class="btn-buy"><a href="marketplace.php" style="color:white;">Buy Now</a></button>
                            </div>
                        </div>
                    </div>
                    <?php
                }
            } else {
                echo "<p>No products available</p>";
            }
            $conn->close();
            ?>
        </div>
    </div>
</section>


<script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
<script>
    var swiper = new Swiper('.swiper-container', {
    loop: false,
    spaceBetween: 20,
    slidesPerView: 4,
    navigation: {
        nextEl: '.swiper-button-next',
        prevEl: '.swiper-button-prev',
    },
    breakpoints: {
        640: { slidesPerView: 1 },
        768: { slidesPerView: 2 },
        1024: { slidesPerView: 3 },
        1200: { slidesPerView: 4 },
    },
});


</script>

<?php include 'footer.php'; ?>

</body>
</html>
