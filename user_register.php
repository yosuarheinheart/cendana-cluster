<?php
        $conn = new PDO("mysql:host=localhost;dbname=cluster", "root", "");

        if (isset($_POST['submit'])) {
            try {
            $first_name = $_POST['first_name'];
            $last_name = $_POST['last_name'];
            $email = $_POST['email'];
            $phone = $_POST['phone'];
            $gender = $_POST['gender'];
            $password = md5($_POST['password']);
            $status = $_POST['status'];
            $bankno = $_POST['bankno'];
            $streetName = $_POST['streetName'];
            $houseNumber = $_POST['houseNumber'];
            $profilepic = $gender == 'Laki-laki' ? 'img/boy.jpeg' : 'img/girl.jpeg';

            $query = "SELECT addressId FROM address WHERE streetName = ? AND houseNumber = ?";
            $stmt = $conn->prepare($query);
            $stmt->execute([$streetName, $houseNumber]);
            $address = $stmt->fetch(PDO::FETCH_ASSOC);
            $addressId = $address['addressId'];

            $query = "INSERT INTO user_data (email, userFirstName, userLastName, gender, phoneNumber, addressId, statusOwnership, bankAccountNo, status, profilePicture) 
                      VALUES(?,?,?,?,?,?,?,?,?,?)";
            $result = $conn->prepare($query);
            $result->execute([$email, $first_name, $last_name, $gender, $phone, $addressId, $status, $bankno, 'Pending', $profilepic]);

            $query = "INSERT INTO user_login (email, password, role) VALUES (?, ?, ?)";
            $result = $conn->prepare($query);
            $result->execute([$email, $password, 'Resident']);

            echo "<script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        title: 'Registration Successful!',
                        text: 'Your account is pending admin review.',
                        icon: 'success',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        window.location = 'user_login.php';
                    });
                });
            </script>";
        } catch (Exception $e) {
            if ($e->getCode() == 23000) {
                echo "<script>
                    document.addEventListener('DOMContentLoaded', function() {
                        Swal.fire({
                            title: 'Error!',
                            text: 'The email \"{$email}\" is already registered.',
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    });
                </script>";
            }
        }
    }
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            margin: 0;
        }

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

        
        .container {
            width: 100%;
            position: relative;
            z-index: 1;
            max-width: 1500px;
        }

        .card {
            width: 100%;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            max-height: 80vh;
            overflow-y: auto;
        }

        .card-header {
            background: linear-gradient(to right, #2575fc, #6a11cb);
            color: white;
            border-radius: 20px 20px 0 0;
            text-align: center;
        }

        .form-control {
            border-radius: 10px;
        }

        .btn-primary {
            background: #2575fc;
            border: none;
            border-radius: 10px;
            padding: 10px 20px;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: red;
            transform: translateY(-2px);
        }

        footer {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            background:#2575fc; 
            color: white;
            text-align: center;
            padding: 10px 0;
            font-size: 14px;
        }

   

        @media (max-width: 768px) {
        .container {
            padding: 10px;
        }

        .card {
            border-radius: 5px;
        }

        .btn-primary {
            font-size: 14px;
            padding: 8px 15px;
        }
    }
    </style>
</head>
<body>
    <div class="background-blur"></div>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card">
                    <div class="card-header">
                        Register New Account
                    </div>
                    <div class="card-body">
                        <h5 class="text-center mb-4">Fill in your details below</h5>
                        <form action="user_register.php" method="post">
                            <div class="mb-3">
                                <label for="first_name" class="form-label">First Name</label>
                                <input type="text" id="first_name" name="first_name" class="form-control" placeholder="Enter your first name" required>
                            </div>
                            <div class="mb-3">
                                <label for="last_name" class="form-label">Last Name</label>
                                <input type="text" id="last_name" name="last_name" class="form-control" placeholder="Enter your last name" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">E-mail</label>
                                <input type="email" id="email" name="email" class="form-control" placeholder="example@gmail.com" required>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" id="password" name="password" class="form-control" placeholder="Enter a strong password" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Gender</label>
                                <div class="form-check">
                                    <input type="radio" id="male" name="gender" value="Laki-laki" class="form-check-input" required>
                                    <label for="male" class="form-check-label">Male</label>
                                </div>
                                <div class="form-check">
                                    <input type="radio" id="female" name="gender" value="Perempuan" class="form-check-input" required>
                                    <label for="female" class="form-check-label">Female</label>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input type="tel" id="phone" name="phone" class="form-control" placeholder="e.g., 08123456789" pattern="[0-9]+" required>
                            </div>
                            <div class="mb-3">
                                <label for="streetName" class="form-label">Street Name</label>
                                <select id="streetName" name="streetName" class="form-select" required>
                                    <option selected disabled>Choose a street</option>
                                    <option>Jalan Cendana Cove 1</option>
                                    <option>Jalan Cendana Cove 2</option>
                                    <option>Jalan Cendana Cove 3</option>
                                    <option>Jalan Cendana Cove 4</option>
                                    <option>Jalan Cendana Cove 5</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="houseNumber" class="form-label">House Number</label>
                                <select id="houseNumber" name="houseNumber" class="form-select" required>
                                    <option selected disabled>Choose a house number</option>
                                    <option>1</option>
                                    <option>2</option>
                                    <option>3</option>
                                    <option>4</option>
                                    <option>5</option>
                                    <option>6</option>
                                    <option>7</option>
                                    <option>8</option>
                                    <option>9</option>
                                    <option>10</option>
                                    <option>11</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Status Ownership</label>
                                <div class="form-check">
                                    <input type="radio" id="owner" name="status" value="Owner" class="form-check-input" required>
                                    <label for="owner" class="form-check-label">Owner</label>
                                </div>
                                <div class="form-check">
                                    <input type="radio" id="renter" name="status" value="Renter" class="form-check-input" required>
                                    <label for="renter" class="form-check-label">Renter</label>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="bankno" class="form-label">Bank Account</label>
                                <input type="text" id="bankno" name="bankno" class="form-control" placeholder="Enter your bank account number" required>
                            </div>
                            <div class="text-center">
                                <button type="submit" name="submit" class="btn btn-primary">Register Now</button>
                            </div>
                            <div class="text-center mt-3">
                                <p><a href="user_login.php">Already have an account? Login</a></p>
                            </div>
                        </form>
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
    <footer>
        <p>&copy; 2024 Thames Cluster. All rights reserved.</p>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>