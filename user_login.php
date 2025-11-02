<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Login - Thames Cluster</title>
   

   <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
   <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">

</head>
<body>

<?php
session_start();
$message = "";


if (isset($_POST['submit'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $conn = new PDO("mysql:host=localhost;dbname=cluster", "root", "");

    $query = "SELECT 
    ud.userId, ud.email, ul.password, ud.userFirstName, ud.userLastName, ud.phoneNumber, a.streetName, a.houseNumber, ud.bankAccountNo, ul.role, ud.status
    FROM user_data ud 
    JOIN user_login ul ON ud.email = ul.email 
    JOIN address a ON ud.addressId = a.addressId
    WHERE ud.email = ?";

    $result = $conn->prepare($query);
    $result->execute([$email]);

    if ($row = $result->fetch()) {
        if (md5($password) == $row['password']) {
            if($row['status'] == 'Approved') {
               $_SESSION['userId'] = $row['userId'];
                $_SESSION['email'] = $row['email'];
                $_SESSION['first_name'] = $row['userFirstName'];
                $_SESSION['last_name'] = $row['userLastName'];
                $_SESSION['phone'] = $row['phoneNumber'];
                $_SESSION['streetName'] = $row['streetName'];
                $_SESSION['houseNumber'] = $row['houseNumber'];
                $_SESSION['bankNo'] = $row['bankAccountNo'];
                $_SESSION['user_role'] = $row['role'];

                if ($row['role'] == "Resident") {
                    header('Location: homepage_resident.php');
                    exit();
                } else if ($row['role'] == "Admin") {
                    header('Location: admin_dashboard.php');
                    exit();
                }
            } elseif ($row['status'] == 'Pending') {
                $message = "<div class='alert alert-warning'>Your account is pending approval.</div>";
            } elseif ($row['status'] == 'Rejected') {
                $message = "<div class='alert alert-danger'>Your account has been rejected.</div>";
            }
            
        } else {
            $message = "<div class='alert alert-danger'>Invalid email or password.</div>";
        }
    } else {
        $message = "<div class='alert alert-danger'>Account not found.</div>";
    }
}
?>

<style>
   .background-blur {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url('img/backgroundregis.jpg');
            background-size: cover;
            background-position: center;
            filter: blur(8px);
            z-index: -1;
        }
</style>
<header class="bg-white py-3 shadow-sm">
   <div class="container d-flex align-items-center justify-content-center">
      <a href="user_register.php" class="navbar-brand">
         <i class="fas fa-house"></i> Thames Cluster
      </a>
   </div>
</header>


<section class="d-flex align-items-center" style="flex-grow: 1; min-height: 80vh;"><div class="background-blur" style="background-image: url('img/backgroundregis.jpg');"></div>
   <div class="container">
      <div class="form-container bg-white p-4 shadow rounded" style="max-width: 400px; margin: auto;">
         <h3 class="mb-4 text-center" style="color: #333;">Log In</h3>
         
         <?php if ($message): ?>
            <?php echo $message; ?>
         <?php endif; ?>

         <form action="" method="post">
            <div class="form-group">
               <label for="email">Email</label>
               <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
            </div>
            <div class="form-group">
               <label for="password">Password</label>
               <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
            </div>
            <p class="mb-3 text-center">Don't have an account? <a href="user_register.php">Sign up</a></p>
            <button type="submit" name="submit" class="btn btn-primary btn-block">Log In</button>
         </form>
      </div>
   </div>
</section>

<footer class="footer bg-light py-4" style="max-height:50vh;">
   <div class="container">
      <div class="row text-center">
         <div class="col-md-4 mb-4">
            <h5>Thames Cluster</h5>
         </div>
         <div class="col-md-4 mb-4">
            <h5>Our Address</h5>
            <p>Jalan Scientia Boulevard Gading, Curug Sangereng, Serpong,<br>Kabupaten Tangerang, Banten 15810</p>
         </div>
         <div class="col-md-4 mb-4">
            <h5>Contact Us</h5>
            <p><i class="fas fa-phone"></i> (0411) 3652910</p>
            <p><i class="fas fa-envelope"></i> cs@cluster.ac.id</p>
            <p><i class="fas fa-phone"></i> 088888888888</p>
         </div>
      </div>
      <div class="text-center mt-3">
         <small>&copy; 2024 | @thamescluster</small>
      </div>
   </div>
</footer>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>
</html>