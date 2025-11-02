<?php
session_start();
if ($_SESSION['user_role'] != 'Admin') {
    header('Location: user_login.php');
    exit();
}


$conn = new PDO("mysql:host=localhost;dbname=cluster", "root", "");
$message = "";

// Delete user
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['email'])) {
    $email = $_GET['email'];
    $query = "DELETE FROM user_data WHERE email = ?";
    $stmt = $conn->prepare($query);
    if ($stmt->execute([$email])) {
        $message = "<div class='alert alert-success'>User deleted successfully!</div>";
    } else {
        $message = "<div class='alert alert-danger'>Failed to delete user.</div>";
    }
}

// Fetch users with 'Resident' role, including gender, phoneNumber, and bankAccountNo
$query = "SELECT 
                ud.email, ud.userFirstName, ud.userLastName, 
                ud.gender, ud.phoneNumber, ud.bankAccountNo, 
                ul.role, a.streetName, a.houseNumber 
          FROM user_data ud 
          JOIN user_login ul ON ud.email = ul.email 
          JOIN address a ON ud.addressId = a.addressId
          WHERE ul.role = 'Resident'";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - Thames Cluster</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style_dash.css">
    <link rel="stylesheet" type="text/css" href="https://netdna.bootstrapcdn.com/font-awesome/4.0.3/css/font-awesome.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>


<body>
<?php include 'navadmin.php'; ?>

    <div class="container mt-5">
        <h2 style="padding-top:50px;">Manage Residents</h2>
        <?php if ($message) echo $message; ?>
        <table class="table">
            <thead>
                <tr>
                    <th>Email</th>
                    <th>Name</th>
                    <th>Gender</th>
                    <th>Phone Number</th>
                    <th>Street Address</th>
                    <th>House Number</th>
                    <th>Bank Account No</th>
                    <th>Role</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch()) { ?>
                    <tr>
                        <td><?php echo $row['email']; ?></td>
                        <td><?php echo $row['userFirstName'] . ' ' . $row['userLastName']; ?></td>
                        <td><?php echo $row['gender']; ?></td>
                        <td><?php echo $row['phoneNumber']; ?></td>
                        <td><?php echo $row['streetName']; ?></td>
                        <td><?php echo $row['houseNumber']; ?></td>
                        <td><?php echo $row['bankAccountNo']; ?></td>
                        <td><?php echo $row['role']; ?></td>
                        <td>
                            <a href="edit_user.php?email=<?php echo $row['email']; ?>" class="btn btn-warning">Edit</a>
                            <a href="?action=delete&email=<?php echo $row['email']; ?>" class="btn btn-danger">Delete</a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
    <?php include 'footeradmin.php'; ?> 
</body>
</html>
