<?php
session_start();

if (isset($_POST['submit'])) {
    $productName = $_POST['product_name'];
    $productPhoto = "";
    $productPrice = intval($_POST['price']);
    $productDesc = $_POST['product_description'];
    $productType = $_POST['type'];
    

    $quantity = isset($_POST['quantity']) && !empty($_POST['quantity']) ? $_POST['quantity'] : NULL;

    $status = 'active'; 

    if ($productType == 'Service') {
        $quantity = NULL;
    }


    if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['product_image']['tmp_name'];
        $fileName = $_FILES['product_image']['name'];
        $fileSize = $_FILES['product_image']['size'];
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];

        if (!in_array($fileExtension, $allowedExtensions)) {
            echo "<script>alert('Invalid file type. Only JPG, JPEG, PNG, and GIF are allowed.');</script>";
            return;
        }

        if ($fileSize > 10 * 1024 * 1024) {
            echo "<script>alert('File size exceeds 10MB limit.');</script>";
            return;
        }

        $uploadDir = 'uploads/';
        if (!is_dir($uploadDir)) {
            if (!mkdir($uploadDir, 0777, true)) {
                echo "<script>alert('Failed to create upload directory.');</script>";
                return;
            }
        }

        $newFileName = uniqid() . '.' . $fileExtension;
        $productPhoto = $uploadDir . $newFileName;

        if (!move_uploaded_file($fileTmpPath, $productPhoto)) {
            echo "<script>alert('Error moving the file. Check permissions and directory structure.');</script>";
            return;
        }
    }

    if (!isset($_SESSION['userId'])) {
        echo "<script>alert('User not logged in.');</script>";
        return;
    }

    $mysqli = new mysqli("localhost", "root", "", "cluster");

    if ($mysqli->connect_error) {
        die("Connection failed: " . $mysqli->connect_error);
    }

    $stmt = $mysqli->prepare("INSERT INTO product (productName, productPhoto, productType, productPrice, productDesc, userId, quantity, status) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?)");

    if ($quantity === NULL) {
        $stmt->bind_param("sssdsdss", $productName, $productPhoto, $productType, $productPrice, $productDesc, $_SESSION['userId'], $quantity, $status);
    } else {
        $stmt->bind_param("sssdsdss", $productName, $productPhoto, $productType, $productPrice, $productDesc, $_SESSION['userId'], $quantity, $status);
    }

    if ($stmt->execute()) {
        echo "<script>
                Swal.fire({
                    title: 'Success!',
                    text: 'Product uploaded successfully!',
                    icon: 'success',
                    confirmButtonText: 'OK'
                });
              </script>";
    } else {
        echo "<script>
                Swal.fire({
                    title: 'Error!',
                    text: 'Database error: " . $stmt->error . "',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
              </script>";
    }
    
    $stmt->close();
    $mysqli->close();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thames Cluster - Upload Product</title>
    <link rel="stylesheet" href="css/customStyle.css">
    <link rel="stylesheet" href="css/style1.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
       html, body {
            margin: 0;
            padding: 0;
            height: 100%; 
            font-family: Arial, sans-serif;
        }

        .container {
            display: flex;
            justify-content: center;
            gap: 20px;
            padding: 20px;
        }

        .section {
            flex: 1;
            max-width: 30%;
            min-width: 280px;
            background-color: #f9f9f9;
            padding: 20px;

        }

        .section h2 {
            font-size: 1.2rem;
            margin-bottom: 15px;
            color: #333;
        }

            h1 {
            text-align: center;
            margin-bottom:20px;
        }
        .section label {
            display: block;
            margin-bottom: 8px;
            font-size: 0.9rem;
            font-weight: bold;
        }

        .section input,
        .section select,
        .section textarea {
            width: 100%;
            padding: 10px;
            margin-ootsottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 0.9rem;
        }

        .section textarea {
            resize: none;
        }

        .section button {
            width: 100%;
            padding: 10px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 0.9rem;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }


        .section button:hover {
            background-color: #0056b3;
        }

        .section button:active, .section button:focus {
            outline: none;
            box-shadow: none;
        }
        .upload-section img {
            display: block;
            max-width: 100%;
            height: auto;
            margin: 10px auto;
            border-radius: 8px;
        }


        footer {
            text-align: center;
            padding: 10px 0;
            background-color: #333;
            color: white;
            margin-top: 30px;
        }
    .upload-buttons button {
        width: 48%;
        padding: 10px;
        background-color: #007bff;
        color: white;
        border: none;
        border-radius: 5px;
        font-size: 0.9rem;
        cursor: pointer;
        transition: background-color 0.3s ease;
        margin-right: 4%;
    }

.upload-buttons button:hover {
    background-color: #0056b3;
}

.upload-buttons button:last-child {
    margin-right: 0;
}


    </style>
</head>

<body>
<?php include 'header.php';?>
<?php include 'sidebar.php';?>
        
<form action="product_upload.php" method="POST" enctype="multipart/form-data" onsubmit="return confirmSubmit();">

<div class="container">

    <div class="section upload-section">
        <h1>Upload Your Product</h1>
        <label for="product_image">Product Image</label>
        <input type="file" name="product_image" id="product_image" accept="image/*" required>
        <img src="#" alt="Uploaded Product Image" id="preview" style="display: none;">
        <div class="upload-buttons">
            <button type="button" id="replace-btn">Replace</button>
            <button type="button" id="remove-btn">Remove</button>
        </div>
    </div>


    <div class="section product-info-section">
        <h1>Product Information</h1>
        <label>Product Name</label>
        <input type="text" name="product_name" placeholder="Enter your product name" required>

        <label>Price</label>
        <input type="text" name="priceFormatted" placeholder="Rp"  min="1000" required oninput="formatRupiah(this)">
        <input type="hidden" name="price" required>


        <label>Product Description</label>
        <textarea name="product_description" placeholder="Enter your product description" rows="4"></textarea>

        <label>Type</label>
        <select name="type" id="type" required>
            <option value="" disabled selected>Select product type</option>
            <option value="Service">Service</option>
            <option value="Product">Product</option>
        </select>

        <label>Stock</label>
        <input type="number" name="quantity" id="quantity" placeholder="Enter stock" min="1">

        <button type="submit" name="submit">Submit</button>
    </div>

</div>

<script>

    const typeSelect = document.getElementById('type');
    const quantityInput = document.getElementById('quantity');

    typeSelect.addEventListener('change', function () {
        if (typeSelect.value === 'Service') {
            quantityInput.value = ''; 
            quantityInput.disabled = true; 
        } else {
            quantityInput.disabled = false; 
        }
    });
    const fileInput = document.getElementById('product_image');
    const preview = document.getElementById('preview');
    const replaceBtn = document.getElementById('replace-btn');
    const removeBtn = document.getElementById('remove-btn');

    fileInput.addEventListener('change', function (event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
            };
            reader.readAsDataURL(file);
        }
    });

    replaceBtn.addEventListener('click', function () {
        fileInput.click();
    });

    removeBtn.addEventListener('click', function () {
        fileInput.value = '';
        preview.style.display = 'none';
    });
</script>

<script>
function formatRupiah(input) {
    let rawValue = input.value.replace(/[^0-9]/g, '');

    if (rawValue) {
        input.value = 'Rp ' + rawValue.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    } else {
        input.value = ''; 
    }

    const hiddenInput = document.querySelector('input[name="price"]');
    hiddenInput.value = rawValue;
}
</script>

<script>
    function confirmSubmit() {
        Swal.fire({
            title: 'Uploading...',
            text: 'Please wait while your product is being uploaded.',
            icon: 'info',
            showConfirmButton: false,
            timer: 2000
        });
        return true; 
    }
</script>

</form>

</form>
<?php include 'footer.php'; ?>
</body>
</html>
