<?php
session_start();

// Pastikan hanya Admin yang dapat mengakses halaman ini
if ($_SESSION['user_role'] != 'Admin') {
    header('Location: user_login.php');
    exit();
}

try {
    $conn = new PDO("mysql:host=localhost;dbname=cluster", "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
    exit;
}

$productId = isset($_GET['productId']) ? intval($_GET['productId']) : 0;

if ($productId === 0) {
    echo "<script>alert('Product ID not found.'); window.location.href = 'manage_marketplace.php';</script>";
    exit;
}

// Mengambil data produk dari database
$stmt = $conn->prepare("SELECT * FROM product WHERE productId = ?");
$stmt->execute([$productId]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    echo "<script>alert('Product not found.'); window.location.href = 'manage_marketplace.php';</script>";
    exit;
}

// Mengupdate data produk ketika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productName = $_POST['productName'];
    $productType = $_POST['productType'];
    $productPrice = floatval($_POST['productPrice']);
    $quantity = intval($_POST['quantity']);
    $productPhoto = $_FILES['productPhoto'];

    $uploadDir = 'uploads/';
    $fileName = $product['productPhoto'];

    if ($productPhoto && $productPhoto['error'] === UPLOAD_ERR_OK) {
        // Buat path lengkap untuk gambar yang diunggah
        $fileName = time() . "_" . basename($productPhoto['name']);
        $uploadFile = $uploadDir . $fileName;

        if (move_uploaded_file($productPhoto['tmp_name'], $uploadFile)) {
            echo "<script>alert('Image successfully updated.');</script>";
        } else {
            echo "<script>alert('Failed to upload image.');</script>";
        }
    }

    // Perbarui data produk di database termasuk path gambar yang benar
    $updateSql = "UPDATE product SET productName = ?, productType = ?, productPrice = ?, quantity = ?, productPhoto = ? WHERE productId = ?";
    $updateStmt = $conn->prepare($updateSql);
    $updateStmt->execute([$productName, $productType, $productPrice, $quantity, $uploadFile, $productId]);

    if ($updateStmt) {
        echo "<script>alert('Product updated successfully'); window.location.href = 'manage_marketplace.php';</script>";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        .container {
            max-width: 500px;
            margin: auto;
            padding: 50px;
        }
        img {
            max-width: 100%;
            height: auto;
        }
        .btn-back {
            background-color: #6c757d;
            color: white;
        }
        .btn-back:hover {
            background-color: #5a6268;
        }
    </style>
</head>

<body>

<?php include 'navadmin.php'; ?>

<div class="container mt-5">
    <h2>Edit Product</h2>
    <form method="POST" enctype="multipart/form-data">
        <label for="productName" class="mt-3">Product Name</label>
        <input type="text" id="productName" name="productName" class="form-control" placeholder="Enter product name" value="<?= htmlspecialchars($product['productName']) ?>" required>

        <label for="productType" class="mt-3">Product Type</label>
        <input type="text" id="productType" name="productType" class="form-control" placeholder="Enter product type" value="<?= htmlspecialchars($product['productType']) ?>" required>

        <label for="productPrice" class="mt-3">Product Price</label>
        <input type="number" id="productPrice" name="productPrice" placeholder="Enter product price" class="form-control" step="0.01" value="<?= htmlspecialchars($product['productPrice']) ?>" required>

        <label for="quantity" class="mt-3">Quantity</label>
        <input type="number" id="quantity" name="quantity" placeholder="Enter quantity" class="form-control" value="<?= htmlspecialchars($product['quantity']) ?>" required>

        <label for="productPhoto" class="mt-3">Product Image</label>
        <img src="<?= htmlspecialchars($product['productPhoto']) ?>" alt="Product Photo" class="img-thumbnail mt-2 mb-2">
        <input type="file" id="productPhoto" name="productPhoto" class="form-control mt-2">

        <button type="submit" class="btn btn-primary mt-3">Update Product</button>
        <a href="manage_marketplace.php" class="btn btn-back mt-3 ms-2">Back</a>
    </form>
</div>

</body>
</html>