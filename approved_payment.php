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

$transactionPaymentId = filter_input(INPUT_GET, 'transactionPaymentId', FILTER_VALIDATE_INT);
if (!$transactionPaymentId) {
    echo "<script>alert('Invalid request.'); window.location.href = 'sales_report.php';</script>";
    exit;
}

$sql = "
    SELECT ti.productId, ti.quantity, p.quantity AS stock
    FROM transaction_item ti
    JOIN product p ON ti.productId = p.productId
    JOIN transaction_payment tp ON ti.transactionId = tp.transactionId
    WHERE tp.transactionPaymentId = ?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $transactionPaymentId);
$stmt->execute();
$result = $stmt->get_result();

$insufficientStock = false;

while ($row = $result->fetch_assoc()) {
    $productId = $row['productId'];
    $quantityBought = $row['quantity'];
    $stockAvailable = $row['stock'];

    if ($stockAvailable < $quantityBought) {
        $insufficientStock = true;
        break;
    }
}

$stmt->close();

if ($insufficientStock) {
    echo "<script>alert('Insufficient stock to complete the transaction.'); window.location.href = 'sales_report.php';</script>";
    exit;
}

$conn->begin_transaction();

try {
    $sqlUpdateStock = "
        UPDATE product p
        JOIN transaction_item ti ON p.productId = ti.productId
        JOIN transaction_payment tp ON ti.transactionId = tp.transactionId
        SET p.quantity = p.quantity - ti.quantity
        WHERE tp.transactionPaymentId = ?
    ";
    $stmtUpdateStock = $conn->prepare($sqlUpdateStock);
    $stmtUpdateStock->bind_param("i", $transactionPaymentId);
    $stmtUpdateStock->execute();

    $sqlUpdateStatus = "
        UPDATE `transaction` t
        JOIN transaction_payment tp ON t.transactionId = tp.transactionId
        SET t.status = 'completed'
        WHERE tp.transactionPaymentId = ?
    ";
    $stmtUpdateStatus = $conn->prepare($sqlUpdateStatus);
    $stmtUpdateStatus->bind_param("i", $transactionPaymentId);
    $stmtUpdateStatus->execute();

    $conn->commit();
    echo "<script>alert('Transaction status updated to completed and product stock updated.'); window.location.href = 'sales_report.php';</script>";
} catch (Exception $e) {
    $conn->rollback();
    echo "<script>alert('Failed to update transaction: " . $e->getMessage() . "'); window.location.href = 'sales_report.php';</script>";
}

$conn->close();
?>
