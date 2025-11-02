<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "cluster";


$conn = new mysqli($servername, $username, $password, $dbname);


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


$message = "";


session_start();


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_SESSION['email'])) {
        $email = $_SESSION['email'];
    } else {
        die("Error: User not logged in.");
    }

    $title = $conn->real_escape_string($_POST["title"]);
    $description = $conn->real_escape_string($_POST["description"]);
    $maxParticipants = intval($_POST["max_participants"]);
    $eventPict = "";

    if (isset($_FILES["photo"]) && $_FILES["photo"]["error"] == 0) {
        $targetDir = "uploads/eventpic/";
        $fileName = basename($_FILES["photo"]["name"]);
        $targetFilePath = $targetDir . $fileName;

        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        if (move_uploaded_file($_FILES["photo"]["tmp_name"], $targetFilePath)) {
            $eventPict = $fileName;
        } else {
            $message = "Error uploading file.";
        }
    }

    $sql = "INSERT INTO event (email, title, description, eventPict, participants, max_participants) 
            VALUES ('$email', '$title', '$description', '$eventPict', 0, '$maxParticipants')";

    if ($conn->query($sql) === TRUE) {
        $message = "Event successfully posted!";
    } else {
        $message = "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post Event | Thames Cluster</title>
    <style>
        body {
    font-family: Arial, sans-serif;
    background-color: #f5f5f5;

}
.container {
    max-width: 600px;
    margin: 50px auto;
    background: #fff;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}
.container h2 {
    text-align: center;
    margin-bottom: 20px;
}
.notification {
    margin-bottom: 20px;
    padding: 10px;
    background-color: #d9edf7;
    color: #31708f;
    border: 1px solid #bce8f1;
    border-radius: 4px;
    text-align: center;
}
form {
    display: flex;
    flex-direction: column;
}
form label {
    margin: 10px 0 5px;
}
form input[type="text"],
form textarea {
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 16px;
    width: 100%;
}
form textarea {
    resize: none;
    height: 100px;
}
.photo-preview {
    margin: 20px 0;
    text-align: center;
}
.photo-preview img {
    max-width: 100%;
    height: auto;
    display: block;
    margin: 0 auto 10px;
}
button[type="submit"] {
    background-color: #4CAF50;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 4px;
    font-size: 16px;
    cursor: pointer;
    margin: 5px 0;
}
button.replace {
    background-color: blue;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 4px;
    font-size: 16px;
    cursor: pointer;
    margin: 5px 0;
}
button.remove {
    background-color: red;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 4px;
    font-size: 16px;
    cursor: pointer;
    margin: 5px 0;
}
</style>
</head>
<body>
<?php include 'header.php'; ?>
    <div class="container">
        <h2>Post Event</h2>
        
        <!-- Notifikasi -->
        <?php if ($message): ?>
            <div class="notification"><?php echo $message; ?></div>
        <?php endif; ?>

        <form action="" method="post" enctype="multipart/form-data" id="eventForm">
    <div class="photo-preview">
        <img id="previewImage" src="#" alt="Preview Image" style="display:none;">
        <input type="file" name="photo" id="photoInput" accept="image/*" required>
        <button type="button" class="replace" onclick="replacePhoto()">Replace</button>
        <button type="button" class="remove" onclick="removePhoto()">Remove</button>
    </div>
    <label for="title">Title</label>
    <input type="text" id="title" name="title" placeholder="Enter the title here" required>
    <label for="description">Description</label>
    <textarea id="description" name="description" placeholder="Enter the message here" required></textarea>
    <label for="max_participants">Max Participants</label>
    <input type="number" id="max_participants" name="max_participants" placeholder="Enter max participants" min="1" required>
    <button type="submit">Post</button>
</form>

    </div>

    <script>
    const photoInput = document.getElementById("photoInput");
    const previewImage = document.getElementById("previewImage");


    photoInput.addEventListener("change", function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                previewImage.src = event.target.result;
                previewImage.style.display = "block";
                photoInput.style.display = "none"; 
            };
            reader.readAsDataURL(file);
        }
    });


    function replacePhoto() {
        photoInput.style.display = "none";
        photoInput.click();
    }

    function removePhoto() {
        photoInput.value = "";
        previewImage.src = "#";
        previewImage.style.display = "none";
        photoInput.style.display = "block"; 
    }
</script>

<?php include 'footer.php'; ?>
</body>
</html>