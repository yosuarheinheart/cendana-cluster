<?php
session_start();
$conn = new PDO("mysql:host=localhost;dbname=cluster", "root", "");

if (!isset($_SESSION['userId'])) {
    die("Anda harus login untuk melanjutkan.");
}

if (!isset($_GET['transactionId'])) {
    die("Transaction tidak ditemukan.");
}

$transactionId = $_GET['transactionId'];
$userId = $_SESSION['userId'];

$stmt = $conn->prepare("SELECT * FROM transaction WHERE transactionId = :transactionId AND buyerId = :userId");
$stmt->bindParam(':transactionId', $transactionId, PDO::PARAM_INT);
$stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
$stmt->execute();
$transaction = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$transaction) {
    die("Transaksi tidak ditemukan atau tidak valid.");
}
$success = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['transferPhoto'])) {
    $photo = $_FILES['transferPhoto'];
    
    if ($photo['error'] != 0) {
        $message = "Terjadi kesalahan saat meng-upload file.";
    } else {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        if (!in_array($photo['type'], $allowedTypes)) {
            $message = "Tipe file tidak valid. Harus berupa gambar (JPEG, PNG, GIF).";
        } else {
            $uploadDir = 'uploads/payment/';
            $uploadFile = $uploadDir . basename($photo['name']);
            if (move_uploaded_file($photo['tmp_name'], $uploadFile)) {
                $stmt = $conn->prepare("
                    INSERT INTO transaction_payment (transactionId, transferPhoto) 
                    VALUES (:transactionId, :transferPhoto)
                ");
                $stmt->bindParam(':transactionId', $transactionId, PDO::PARAM_INT);
                $stmt->bindParam(':transferPhoto', $uploadFile, PDO::PARAM_STR);
                $stmt->execute();

                $stmt = $conn->prepare("UPDATE transaction SET status = 'processed' WHERE transactionId = :transactionId");
                $stmt->bindParam(':transactionId', $transactionId, PDO::PARAM_INT);
                $stmt->execute();

                $message = "Bukti pembayaran berhasil di-upload!";
                $success = true;
            } else {
                $message = "Terjadi kesalahan saat meng-upload file.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Bukti Pembayaran</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 80%;
            max-width: 600px;
            margin: 50px auto;
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        label {
            font-size: 1.1em;
            color: #333;
        }

        input[type="file"] {
            padding: 10px;
            font-size: 1em;
            border: 1px solid #ddd;
            border-radius: 5px;
            margin: 5px 0;
            background-color: #f9f9f9;
        }

        button {
            padding: 12px 20px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 1.1em;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: #45a049;
        }

        .info {
            margin-top: 20px;
            font-size: 1em;
            color: #666;
            text-align: center;
        }

        .info a {
            color: #4CAF50;
            text-decoration: none;
        }

        .info a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <div class="container">
        <h1>Upload Bukti Pembayaran</h1>
        <form action="post_payment.php?transactionId=<?= $transactionId ?>" method="POST" enctype="multipart/form-data">
            <label for="transferPhoto">Upload Bukti Pembayaran:</label>
            <input type="file" name="transferPhoto" id="transferPhoto" required>
            <button type="submit">Upload</button>
        </form>
        <div class="info">
            <p>Pastikan Anda meng-upload bukti pembayaran yang jelas dan valid.</p>
        </div>
    </div>

    <?php if (isset($message)): ?>
    <script>
        Swal.fire({
            icon: '<?= $success ? "success" : "error" ?>',
            title: '<?= $success ? "Berhasil" : "Gagal" ?>',
            text: '<?= $message ?>',
            confirmButtonText: 'OK'
        }).then(() => {
            <?php if ($success): ?>
            window.location.href = 'history.php';
            <?php endif; ?>
        });
    </script>
    <?php endif; ?>
</body>
</html>
