<?php
session_start();

// Periksa apakah pengguna sudah login
if (!isset($_SESSION['user_email'])) {
    // Jika belum login, redirect ke halaman login
    header("Location: user_login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Information</title>
    <link rel="stylesheet" href="css/style_manage.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 1000px;
            margin: 20px auto;
            padding: 20px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        h2 {
            text-align: center;
            color: #333;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        .table th, .table td {
            padding: 12px 15px;
            border: 1px solid #ddd;
            text-align: left;
        }
        .table th {
            background-color: #007bff;
            color: #fff;
        }
        .table tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .action-buttons {
            display: flex;
            gap: 10px;
        }
        .action-buttons a {
            text-decoration: none;
            color: #fff;
            padding: 8px 12px;
            border-radius: 5px;
            font-size: 14px;
        }
        .edit-button {
            background-color: #28a745;
        }
        .delete-button {
            background-color: #dc3545;
        }
        .empty {
            text-align: center;
            margin: 20px 0;
            font-size: 16px;
            color: #666;
        }
    </style>
</head>
<body>
<?php include 'header.php'; ?>
    <div class="container">
        <h2>Manage Your Information</h2>
        <?php
        // Database connection
        $host = "localhost";
        $username = "root"; // Replace with your database username
        $password = ""; // Replace with your database password
        $database = "cluster"; // Replace with your database name

        $conn = new mysqli($host, $username, $password, $database);

        // Check connection
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Ambil email pengguna dari sesi
        $userEmail = $_SESSION['user_email'];

        // Fetch user's uploaded information
        $sql = "SELECT id, subject, aspirationMessage, photo, created_at 
                FROM information_center 
                WHERE email = ? 
                ORDER BY created_at DESC";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $userEmail);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            echo '<table class="table">';
            echo '<thead>';
            echo '<tr>';
            echo '<th>Subject</th>';
            echo '<th>Message</th>';
            echo '<th>Photo</th>';
            echo '<th>Date</th>';
            echo '<th>Actions</th>';
            echo '</tr>';
            echo '</thead>';
            echo '<tbody>';
            while ($row = $result->fetch_assoc()) {
                echo '<tr>';
                echo '<td>' . htmlspecialchars($row['subject']) . '</td>';
                echo '<td>' . htmlspecialchars(substr($row['aspirationMessage'], 0, 50)) . '...</td>';
                echo '<td>';
                if (!empty($row['photo'])) {
                    echo '<img src="' . htmlspecialchars($row['photo']) . '" alt="Photo" style="max-height: 50px;">';
                } else {
                    echo 'No Photo';
                }
                echo '</td>';
                echo '<td>' . htmlspecialchars($row['created_at']) . '</td>';
                echo '<td class="action-buttons">';
                echo '<a href="edit_information.php?id=' . $row['id'] . '" class="edit-button">Edit</a>';
                echo '<a href="delete_information.php?id=' . $row['id'] . '" class="delete-button" onclick="return confirm(\'Are you sure you want to delete this?\');">Delete</a>';
                echo '</td>';
                echo '</tr>';
            }
            echo '</tbody>';
            echo '</table>';
        } else {
            echo '<p class="empty">You have not uploaded any information yet.</p>';
        }

        $stmt->close();
        $conn->close();
        ?>
    </div>
</body>
</html>
