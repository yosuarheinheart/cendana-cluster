<?php
session_start();


if (!isset($_SESSION['userId'])) {
    echo "<script>alert('You must be logged in to access this page.'); window.location.href = 'user_login.php';</script>";
    exit;
}


$host = "localhost"; 
$username = "root";  
$password = "";      
$dbname = "cluster";

$conn = new mysqli($host, $username, $password, $dbname);


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


$user_id = $_SESSION['userId'];


$sql = "SELECT 
            tp.transactionPaymentId,
            tp.transactionId,
            tp.transferPhoto,
            CONCAT(u.userFirstName, ' ', u.userLastName) AS full_name,
            t.status AS transaction_status,
            p.productName,
            ti.price AS productPrice, 
            ti.quantity,
            (ti.quantity * ti.price) AS total_payment 
        FROM transaction_payment tp
        JOIN `transaction` t ON tp.transactionId = t.transactionId
        JOIN user_data u ON t.buyerId = u.userId
        JOIN transaction_item ti ON t.transactionId = ti.transactionId
        JOIN product p ON ti.productId = p.productId
        WHERE t.sellerId = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id); 
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales Report</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .container-main { margin-left: 220px; padding: 20px; }
        .table th, .table td { text-align: center; }
        .table img { max-width: 100px; height: auto; border-radius: 5px; }
        .btn-approve { background-color: #28a745; color: white; border: none; border-radius: 5px; padding: 5px 10px; }
        .btn-approve:hover { background-color: #218838; }
        .btn-completed { background-color: #007bff; color: white; border: none; border-radius: 5px; padding: 5px 10px; }



        html, body {
            margin: 0;
            padding: 0;
            height: 100%; 
            font-family: Arial, sans-serif;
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

    </style>
</head>
<body>
<?php include 'header.php'; ?>
<?php include 'sidebar.php'; ?>
<div class="container-main">
    <h2 class="mb-4">Sales Report</h2>
    <?php if ($result->num_rows > 0): ?>
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>Transaction No</th>
                    <th>Transfer Photo</th>
                    <th>Buyer Name</th>
                    <th>Product Name</th>
                    <th>Quantity</th>
                    <th>Price</th>
                    <th>Total Payment</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            <thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['transactionId']) ?></td>
                        <td><img src="<?= htmlspecialchars($row['transferPhoto']) ?>" alt="Transfer Photo"></td>
                        <td><?= htmlspecialchars($row['full_name']) ?></td>
                        <td><?= htmlspecialchars($row['productName']) ?></td>
                        <td><?= htmlspecialchars($row['quantity']) ?></td>
                        <td><?= number_format($row['productPrice'], 2) ?></td>
                        <td><?= number_format($row['total_payment'], 2) ?></td>
                        <td class="transaction-status"><?= htmlspecialchars($row['transaction_status']) ?></td>
                        <td>
                            <?php if ($row['transaction_status'] == 'processed'): ?>
                                <a href="#" 
                                   class="btn btn-approve" 
                                   data-id="<?= htmlspecialchars($row['transactionPaymentId']) ?>"
                                   onclick="approvePayment(this)">
                                   Approve
                                </a>
                            <?php elseif ($row['transaction_status'] == 'completed'): ?>
                                <button class="btn btn-completed" disabled>Completed</button>
                            <?php else: ?>  
                                <button class="btn btn-status" disabled>Cancelled</button>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p class="text-center">No payment transactions found.</p>
    <?php endif; ?>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function approvePayment(button) {
    const paymentId = button.getAttribute('data-id');

    fetch(`approved_payment.php?transactionPaymentId=${paymentId}`, { method: 'GET' })
        .then(response => response.text())
        .then(data => {
            alert('Transaction approved!');


            button.textContent = 'Completed';
            button.className = 'btn btn-completed';
            button.disabled = true;

            const row = button.closest('tr');
            row.querySelector('.transaction-status').textContent = 'completed';

            row.querySelector('.transaction-status').classList.remove('btn-approve');
        })
        .catch(error => alert('Failed to approve payment.'));
}

</script>

<?php include 'footer.php'; ?>
</body>
</html>

<?php
$stmt->close();
?>