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
$mode = isset($_POST['edit_mode']) ? 'edit' : 'view'; 
$message = "";
$sql_pp = "SELECT profilePicture FROM user_data WHERE userId = ?";
$stmt = $conn->prepare($sql_pp);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result_pp = $stmt->get_result();
$user = $result_pp->fetch_assoc();

if ($mode == 'edit' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $first_name = isset($_POST['userFirstName']) ? $_POST['userFirstName'] : '';
    $last_name = isset($_POST['userLastName']) ? $_POST['userLastName'] : '';
    $email = isset($_POST['email']) ? $_POST['email'] : '';
    $phone_number = isset($_POST['phoneNumber']) ? $_POST['phoneNumber'] : '';
    $profile_picture = isset($_FILES['profilePicture']) ? $_FILES['profilePicture'] : null;

    if (!empty($first_name) && !empty($email)) {
        if (!empty($profile_picture) && $profile_picture['error'] == UPLOAD_ERR_OK) {
            $target_dir = "img/";
            $target_file = $target_dir . basename($profile_picture["name"]);
            
          
            $image_file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
            if (in_array($image_file_type, ['jpg', 'jpeg', 'png', 'gif'])) {
                if (move_uploaded_file($profile_picture["tmp_name"], $target_file)) {
                } else {
                    $message = "Sorry, there was an error uploading your profile picture.";
                    $target_file = $user['profilePicture']; 
                }
            } else {
                $message = "Invalid file type for profile picture.";
                $target_file = $user['profilePicture']; 
            }
        } else {
            $target_file = $user['profilePicture'];
        }
        
        // Prepare the update query
        $stmt = $conn->prepare("UPDATE user_data SET email = ?, userFirstName = ?, userLastName = ?, phoneNumber = ?, profilePicture = ? WHERE userId = ?");
        $stmt->bind_param("sssssi", $email, $first_name, $last_name, $phone_number, $target_file, $user_id);
        
        // Execute the query
        if ($stmt->execute()) {
            $message = "Profile updated successfully!";
            $mode = 'view'; 
        } else {
            $message = "Error updating profile: " . $stmt->error;
        }

        $stmt->close();
    } else {
        $message = "Silahkan Edit Profil Anda!";
    }
}

$sql = "SELECT 
            userFirstName, 
            userLastName, 
            email, 
            phoneNumber, 
            gender, 
            profilePicture 
        FROM user_data 
        WHERE userId = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    $user['userFirstName'] = $user['userFirstName'] ?? '';
    $user['userLastName'] = $user['userLastName'] ?? '';
    $user['email'] = $user['email'] ?? '';
    $user['phoneNumber'] = $user['phoneNumber'] ?? '';
    $user['gender'] = $user['gender'] ?? '';
    $user['profilePicture'] = $user['profilePicture'] ?? 'default.png';
} else {
    echo "Data not found!";
    exit;
}

$stmt->close();
$conn->close();
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <style>

            html, body {
                margin: 0;
                padding: 0;
                height: 100%;
                display: flex;
                flex-direction: column;
            }

            body {
                font-family: Arial, sans-serif;
                justify-content: center; 
                background-color: #f4f4f9;
                align-items: center; 
                height: 100vh; 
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
                box-shadow: 0 -2px 6px rgba(0, 0, 0, 0.1);
            }

        

        .container {
            background-color: #fff;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
            border-radius: 8px;
            width: 400px;
            padding: 20px;
            text-align: center;
        }
        .profile-card img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            margin-bottom: 15px;
            border: 2px solid #ddd;
        }
        .profile-card p {
            margin: 10px 0;
            color: #333;
        }
        .profile-card strong {
            color: #555;
        }
        .message {
            background-color: #d4edda;
            color: #155724;
            padding: 10px;
            border: 1px solid #c3e6cb;
            border-radius: 5px;
            margin-bottom: 15px;
        }
        button {
            background-color: #007bff;
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            margin-top: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
        }
        button:hover, a:hover {
            background-color: #0056b3;
        }
        form input, form select {
            width: calc(100% - 20px);
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box;
        }
        form label {
            display: block;
            text-align: left;
            margin-bottom: 5px;
            color: #555;
        }
    </style>
</head>

<body>
    <?php include 'header.php'; ?>

    <div class="container content">
        <?php if ($message): ?>
            <p class="message"><?= htmlspecialchars($message) ?></p>
        <?php endif; ?>

        <?php if ($mode == 'view'): ?>
            <h1>Profile</h1>
            <div class="profile-card">
                <?php
                $profilePicture = !empty($user['profilePicture']) ? "img/" . htmlspecialchars($user['profilePicture']) : "img/default.png";
                ?>
                <img src="<?= htmlspecialchars($user['profilePicture']) ?>" alt="Profile Picture">
                <p><strong>First Name:</strong> <?= htmlspecialchars($user['userFirstName'] ?? 'N/A') ?></p>
                <p><strong>Last Name:</strong> <?= htmlspecialchars($user['userLastName'] ?? 'N/A') ?></p>
                <p><strong>Email:</strong> <?= htmlspecialchars($user['email'] ?? 'N/A') ?></p>
                <p><strong>Phone Number:</strong> <?= htmlspecialchars($user['phoneNumber'] ?? 'N/A') ?></p>
                <p><strong>Gender:</strong> <?= htmlspecialchars($user['gender'] ?? 'N/A') ?></p>
            </div>
            <form method="post">
                <input type="hidden" name="edit_mode" value="1">
                <button type="submit">Edit Profile</button>
            </form>
        <?php else: ?>
            <h1>Edit Profile</h1>
            <form method="post" enctype="multipart/form-data">
                <input type="hidden" name="edit_mode" value="1">
                <label for="userFirstName">First Name:</label>
                <input type="text" id="userFirstName" name="userFirstName" value="<?= htmlspecialchars($user['userFirstName'] ?? '') ?>" required>

                <label for="userLastName">Last Name:</label>
                <input type="text" id="userLastName" name="userLastName" value="<?= htmlspecialchars($user['userLastName'] ?? '') ?>" required>

                <label for="email">Email:</label>
                <input type="email" id="email" name="email" value="<?= htmlspecialchars($user['email'] ?? '') ?>" required>

                <label for="phoneNumber">Phone Number:</label>
                <input type="text" id="phoneNumber" name="phoneNumber" value="<?= htmlspecialchars($user['phoneNumber'] ?? '') ?>" required>

                <label for="profilePicture">Profile Picture:</label>
                <input type="file" id="profilePicture" name="profilePicture">

                <button type="submit">Save Changes</button>
                <a href="detail_profile.php">Cancel</a>
            </form>
        <?php endif; ?>
    </div>

    <?php include 'footer.php'; ?>
</body>
</html>
