<?php
session_start();

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'Admin') {
    header("Location: user_login.php");
    exit();
}

try {
    $conn = new PDO("mysql:host=localhost;dbname=cluster", "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if (isset($_POST['action'])) {
        $email = $_POST['email'];
        $status = $_POST['action'] === 'approve' ? 'Approved' : 'Rejected';

        $query = "UPDATE user_data SET status = ? WHERE email = ?";
        $stmt = $conn->prepare($query);
        $stmt->execute([$status, $email]);

        $message = "Status for user with email $email has been updated to $status.";
    }

    $query = "SELECT ud.email, ud.userFirstName, ud.userLastName, a.streetName, a.houseNumber, ud.status
              FROM user_data ud
              JOIN address a ON ud.addressId = a.addressId
              WHERE ud.status = 'Pending'";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    $error = "Connection failed: " . $e->getMessage();
}


$conn = null;
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Thames Cluster</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style_dash.css">
    <link rel="stylesheet" type="text/css" href="https://netdna.bootstrapcdn.com/font-awesome/4.0.3/css/font-awesome.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<style>

        /* Content Area */
        .content {
            margin-left: 0;
            padding: 20px;
            transition: margin-left 0.3s ease;
        }

        .content.active {
            margin-left: 250px;
        }

</style>
<body>
<?php include 'navadmin.php'; ?>
        <br><br>
    <div class="container mt-4">
        <?php if (isset($message)): ?>
            <div class="alert alert-success"><?php echo $message; ?></div>
        <?php endif; ?>
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <h3 class="mb-4" style="padding-top:50px;">Pending Users</h3>
        <?php if (!empty($users)): ?>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Email</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Address</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td><?php echo htmlspecialchars($user['userFirstName']); ?></td>
                            <td><?php echo htmlspecialchars($user['userLastName']); ?></td>
                            <td><?php echo htmlspecialchars($user['streetName'] . ', ' . $user['houseNumber']); ?></td>
                            <td><?php echo htmlspecialchars($user['status']); ?></td>
                            <td>    
                                <form method="post" style="display: inline;">
                                    <input type="hidden" name="email" value="<?php echo htmlspecialchars($user['email']); ?>">
                                    <button type="submit" name="action" value="approve" class="btn btn-success btn-sm">Approve</button>
                                </form>
                                <form method="post" style="display: inline;">
                                    <input type="hidden" name="email" value="<?php echo htmlspecialchars($user['email']); ?>">
                                    <button type="submit" name="action" value="reject" class="btn btn-danger btn-sm">Reject</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="text-muted">No pending users at the moment.</p>
        <?php endif; ?>
    </div>
    <?php include 'footeradmin.php'; ?>
</body>
</html>
