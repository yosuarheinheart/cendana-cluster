<?php
session_start();
if ($_SESSION['user_role'] != 'Admin') {
    header('Location: user_login.php');
    exit();
}

$conn = new PDO("mysql:host=localhost;dbname=cluster", "root", "");
$message = "";

if (isset($_GET['email'])) {
    $email = $_GET['email'];

    $query = "SELECT 
                    ud.email, ud.userFirstName, ud.userLastName, 
                    ud.gender, ud.phoneNumber, ud.bankAccountNo, 
                    ud.statusOwnership, a.streetName, a.houseNumber
              FROM user_data ud
              JOIN address a ON ud.addressId = a.addressId
              WHERE ud.email = ?";
    $stmt = $conn->prepare($query);
    $stmt->execute([$email]);

    if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $firstName = $_POST['firstName'];
            $lastName = $_POST['lastName'];
            $gender = $_POST['gender'];
            $phoneNumber = $_POST['phoneNumber'];
            $streetName = $_POST['streetName'];
            $houseNumber = $_POST['houseNumber'];
            $statusOwnership = $_POST['statusOwnership'];
            $bankAccountNo = $_POST['bankAccountNo'];

            $query = "SELECT addressId FROM address WHERE streetName = ? AND houseNumber = ?";
            $result = $conn->prepare($query);
            $result->execute([$streetName, $houseNumber]);
            $rowAddress = $result->fetch(PDO::FETCH_ASSOC);

            if ($rowAddress) {
                $addressId = $rowAddress['addressId'];

                $updateQuery = "UPDATE user_data 
                                SET userFirstName = ?, userLastName = ?, gender = ?, 
                                    phoneNumber = ?, addressId = ?, statusOwnership = ?, bankAccountNo = ?
                                WHERE email = ?";
                $updateStmt = $conn->prepare($updateQuery);

                if ($updateStmt->execute([$firstName, $lastName, $gender, $phoneNumber, $addressId, $statusOwnership, $bankAccountNo, $email])) {
                    $message = "<div class='alert alert-success'>User information updated successfully!</div>";
                } else {
                    $message = "<div class='alert alert-danger'>Failed to update user information.</div>";
                }
            } else {
                $message = "<div class='alert alert-danger'>Address not found. Please check the street name and house number.</div>";
            }
        }
    } else {
        $message = "<div class='alert alert-danger'>User not found.</div>";
    }
} else {
    header('Location: crud_users.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User - Thames Cluster</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body >
<?php include 'navadmin.php'; ?>
<br><br>
    <div class="container mt-5">
        <h2>Edit User Information</h2>
        <?php if ($message) echo $message; ?>

        <form action="" method="POST">
            <div class="form-group">
                <label for="firstName">First Name</label>
                <input type="text" class="form-control" id="firstName" name="firstName" value="<?php echo $row['userFirstName']; ?>" required>
            </div>
            <div class="form-group">
                <label for="lastName">Last Name</label>
                <input type="text" class="form-control" id="lastName" name="lastName" value="<?php echo $row['userLastName']; ?>" required>
            </div>
            <div class="form-group">
                <label for="gender">Gender</label>
                <select class="form-control" id="gender" name="gender" required>
                    <option value="Laki-laki" <?php if ($row['gender'] == 'Laki-laki') echo 'selected'; ?>>Laki-laki</option>
                    <option value="Perempuan" <?php if ($row['gender'] == 'Perempuan') echo 'selected'; ?>>Perempuan</option>
                </select>
            </div>
            <div class="form-group row">
            <div class="form-group">
                <label for="phoneNumber">Phone Number</label>
                <input type="text" class="form-control" id="phoneNumber" name="phoneNumber" value="<?php echo $row['phoneNumber']; ?>" required>
            </div>
            </div>
            <div class="form-group row">
                <label for="streetName" class="col-sm-4 col-form-label">Street Name:</label>
                <div class="col-sm-8">
                    <select id="streetName" name="streetName" class="form-control" required>
                        <?php
                        $streets = ['Jalan Cendana Cove 1', 'Jalan Cendana Cove 2', 'Jalan Cendana Cove 3', 'Jalan Cendana Cove 4', 'Jalan Cendana Cove 5', 'Jalan Cendana Cove 6', 'Jalan Cendana Cove 7', 'Jalan Cendana Cove 8', 'Jalan Cendana Cove 9', 'Jalan Cendana Cove 10'];  // Example predefined list
                        foreach ($streets as $street) {
                            $selected = ($street == $row['streetName']) ? 'selected' : '';
                            echo "<option value='$street' $selected>$street</option>";
                        }
                        ?>
                    </select>
                </div>
            </div>

            <div class="form-group row">
                <label for="houseNumber" class="col-sm-4 col-form-label">House Number:</label>
                <div class="col-sm-8">
                    <select id="houseNumber" name="houseNumber" class="form-control" required>
                        <?php
                        for ($i = 1; $i <= 25; $i++) {
                            $selected = ($i == $row['houseNumber']) ? 'selected' : '';
                            echo "<option value='$i' $selected>$i</option>";
                        }
                        ?>
                    </select>
                </div>
            </div>
            <div class="form-group row">
                <label for="statusOwnership" class="col-sm-4 col-form-label">Status Ownership:</label>
                    <div class="col-sm-8">
                        <input type="radio" name="statusOwnership" value="owner" <?php echo ($row['statusOwnership'] == 'Owner') ? 'checked' : ''; ?> required> Owner
                        <input type="radio" name="statusOwnership" value="renter" <?php echo ($row['statusOwnership'] == 'Renter') ? 'checked' : ''; ?> required> Renter
                            </div>
                    </div>

            <div class="form-group">
                <label for="bankAccountNo">Bank Account Number</label>
                <input type="text" class="form-control" id="bankAccountNo" name="bankAccountNo" value="<?php echo $row['bankAccountNo']; ?>" required>
            </div>

            <div class="form-group">
            <button type="submit" name="submit" class="btn btn-primary">Update User</button>
            </div>
        </form>
    </div>
</body>
</html>
