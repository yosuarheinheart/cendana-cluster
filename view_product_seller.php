<?php
session_start();


if (!isset($_SESSION['userId'])) {
    header("Location: user_login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "cluster");


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['productId'])) {
    $productId = $_GET['productId'];

    $query = "SELECT productPhoto FROM product WHERE productId = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $productId);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();
    $productImage = $product['productPhoto'];


    if (!empty($productImage) && file_exists($productImage)) {
        unlink($productImage);
    }

    $query = "DELETE FROM product WHERE productId = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $productId);
    $stmt->execute();
    $stmt->close();

    echo "<script>alert('Product deleted successfully.'); window.location.href='view_product_seller.php';</script>";
    exit();
}


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $productId = $_POST['productId'];
    $productName = $_POST['productName'];
    $productPrice = intval($_POST['productPrice']);
    $quantity = $_POST['quantity'];

    if (isset($_FILES['productPhoto']) && $_FILES['productPhoto']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = "uploads/";
        $fileName = basename($_FILES['productPhoto']['name']);
        $uploadFile = $uploadDir . time() . "_" . $fileName;

        if (move_uploaded_file($_FILES['productPhoto']['tmp_name'], $uploadFile)) {

            $query = "SELECT productPhoto FROM product WHERE productId = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("i", $productId);
            $stmt->execute();
            $result = $stmt->get_result();
            $product = $result->fetch_assoc();
            if (!empty($product['productPhoto']) && file_exists($product['productPhoto'])) {
                unlink($product['productPhoto']);
            }


            $query = "UPDATE product SET productName = ?, productPrice = ?, quantity = ?, productPhoto = ? WHERE productId = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("sdisi", $productName, $productPrice, $quantity, $uploadFile, $productId);
        }
    } else {
        $query = "UPDATE product SET productName = ?, productPrice = ?, quantity = ? WHERE productId = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("siii", $productName, $productPrice, $quantity, $productId);
    }

    if ($stmt->execute()) {
        echo "<script>alert('Product updated successfully.'); window.location.href='view_product_seller.php';</script>";
    } else {
        echo "<script>alert('Error updating product.');</script>";
    }

    $stmt->close();
}


$userId = $_SESSION['userId'];
$query = "SELECT * FROM product WHERE userId = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View and Edit Products</title>
    <link rel="stylesheet" href="css/style1.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>

        html, body {
            margin: 0;
            padding: 0;
            height: 100%; 
        }


        .content {
            flex: 1; 
        }


        footer {
            background-color: #333;
            color: white;
            text-align: center;
            padding: 10px;
            margin-top: auto; 
            width: 100%;
            box-shadow: 0 -2px 6px rgba(0, 0, 0, 0.1);
        }

         body {
            font-family: Arial, sans-serif;
            background-color: #f9f9f9;
            margin: 0;
            padding: 0;
        }

        .container {
            padding: 20px;
            max-width: 1200px;
            margin: auto;
            background-color: #ffffff;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }



        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            background-color: #fff;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
        }

        table th, table td {
            padding: 15px;
            text-align: center;
            border: 1px solid #ddd;
            color: #555;
        }

        table th {
            background-color: #007bff;
            color: white;
        }

        img {
            max-width: 100px;
            border-radius: 5px;
        }

        .btn {
            padding: 8px 15px;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-size: 14px;
            display: inline-block;
            transition: background-color 0.3s ease;
        }

        .action-btn a {
            margin: 0 5px;
        }

        .action-btn a.delete-btn {
            background-color: #dc3545;
        }

        .action-btn a.delete-btn:hover {
            background-color: #a71d2a;
        }

        footer {
            text-align: center;
            padding: 10px 0;
            background-color: #333;
            color: white;
        }

        .content {
            margin-left: 220px;
            padding: 20px;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .content {
                margin-left: 0;
            }
        }

        table img {
            max-width: 100px;
            border-radius: 5px;
        }

        .delete-btn {
            padding: 8px 15px;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-size: 14px;
            display: inline-block;
        }


    </style>
<?php include 'header.php';?>
<?php include 'sidebar.php';?>
</head>
<body>
    <div class="container">
        <h1 class="mb-4" style="text-align: center;">Your Products</h1>
        <table>
            <thead>
                <tr>
                    <th>Product Photo</th>
                    <th>Product Name</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <form action="view_product_seller.php" method="POST" enctype="multipart/form-data">
                            <td>
                                <?php if (!empty($row['productPhoto'])): ?>
                                    <img src="<?= htmlspecialchars($row['productPhoto']); ?>" alt="Product Photo">
                                <?php endif; ?>
                                <input type="file" name="productPhoto">
                            </td>
                            <td><input type="text" name="productName" value="<?= htmlspecialchars($row['productName']); ?>"></td>
                            <td>
                                <input 
                                    type="text" 
                                    name="productPriceFormatted" 
                                    value="Rp <?= htmlspecialchars(number_format($row['productPrice'], 0, ',', '.')); ?>" 
                                    oninput="formatRupiah(this)" 
                                    data-raw="<?= htmlspecialchars($row['productPrice']); ?>"
                                >
                                <input 
                                    type="hidden" 
                                    name="productPrice" 
                                    value="<?= htmlspecialchars($row['productPrice']); ?>"
                                >
                            </td>
                            <td><input type="number" name="quantity" value="<?= htmlspecialchars($row['quantity']); ?>"></td>
                            <td>
                                <input type="hidden" name="productId" value="<?= $row['productId']; ?>">
                                <button type="submit" class="btn btn-success">Update</button>
                                <a href="view_product_seller.php?action=delete&productId=<?= $row['productId']; ?>" class="btn delete-btn btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                            </td>
                        </form>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <script>
        function formatRupiah(input) {
            let rawValue = input.value.replace(/[^0-9]/g, '');

            if (rawValue) {
                input.value = 'Rp ' + rawValue.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
            } else {
                input.value = '';
            }
            let hiddenInput = input.nextElementSibling;
            hiddenInput.value = rawValue;
        }
        </script>
    <?php include 'footer.php'; ?>
</body>
</html>
