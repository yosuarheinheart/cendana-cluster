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

$eventId = isset($_GET['eventId']) ? intval($_GET['eventId']) : 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $max_participants = intval($_POST['max_participants']);
    $status = $_POST['status'];
    $eventPict = $_FILES['eventPict'];

    $allowedExtensions = ['jpg', 'jpeg', 'png'];
    $uploadDir = 'uploads/eventpic/';
    $fileName = '';

    if ($eventPict['error'] === UPLOAD_ERR_OK) {
        $fileTmpName = $eventPict['tmp_name'];
        $originalName = basename($eventPict['name']);
        $fileExtension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
    
        if (in_array($fileExtension, $allowedExtensions)) {
            $fileName = time() . "_" . uniqid() . "." . $fileExtension;
            $filePath = $uploadDir . $fileName;
    
            if (move_uploaded_file($fileTmpName, $filePath)) {
                $sql_update = "UPDATE event SET title = ?, description = ?, max_participants = ?, status = ?, eventPict = ? WHERE eventId = ?";
                $stmt = $conn->prepare($sql_update);
                $stmt->bind_param("ssissi", $title, $description, $max_participants, $status, $filePath, $eventId);
            } else {
                echo "<script>alert('Failed to upload image. Please try again.');</script>";
            }
        } else {
            echo "<script>alert('Invalid image format. Only JPG, JPEG, and PNG are allowed.');</script>";
        }
   
    } else {
        $sql_update = "UPDATE event SET title = ?, description = ?, max_participants = ?, status = ? WHERE eventId = ?";
        $stmt = $conn->prepare($sql_update);
        $stmt->bind_param("ssisi", $title, $description, $max_participants, $status, $eventId);
    }

    if ($stmt->execute()) {
        echo "<script>alert('Event updated successfully.'); window.location.href = 'event_report.php';</script>";
    } else {
        echo "<script>alert('Failed to update event.');</script>";
    }

    $stmt->close();
}




$sql_event = "SELECT eventId, title, description, eventPict, max_participants, status FROM event WHERE eventId = ?";
$stmt = $conn->prepare($sql_event);
$stmt->bind_param("i", $eventId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<script>alert('Event not found.'); window.location.href = 'event_report.php';</script>";
    exit;
}

$event = $result->fetch_assoc();
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Event</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f7f9fc;
            color: #333;
        }
        .container {
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }
        form {
            display: flex;
            flex-direction: column;
        }
        label {
            font-weight: bold;
            margin-bottom: 5px;
        }
        input, textarea, select {
            margin-bottom: 15px;
            padding: 10px;
            font-size: 1rem;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button {
            padding: 10px;
            font-size: 1rem;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.2s;
        }
        button:hover {
            background-color: #0056b3;
        }
        img {
            max-width: 100%;
            margin-bottom: 15px;
            border-radius: 10px;
        }
    </style>
</head>
<body>
<?php include 'header.php'; ?>
<div class="container">
    <h1>Edit Event</h1>
    <form method="POST" enctype="multipart/form-data">
        <label for="title">Title</label>
        <input type="text" id="title" name="title" value="<?= htmlspecialchars($event['title']) ?>" required>

        <label for="description">Description</label>
        <textarea id="description" name="description" rows="4" required><?= htmlspecialchars($event['description']) ?></textarea>

        <label for="max_participants">Max Participants</label>
        <input type="number" id="max_participants" name="max_participants" value="<?= htmlspecialchars($event['max_participants']) ?>" required>

        <label for="status">Status</label>
        <select id="status" name="status" required>
            <option value="On Going" <?= $event['status'] === 'On Going' ? 'selected' : '' ?>>On going</option>
            <option value="Completed" <?= $event['status'] === 'Completed' ? 'selected' : '' ?>>Completed</option>
        </select>

        <label for="eventPict">Event Picture</label>
        <img id="previewImage" src="uploads/eventpic/<?= htmlspecialchars($event['eventPict']) ?>?t=<?= time() ?>" alt="Event Image">
        <input type="file" id="eventPict" name="eventPict" accept="image/jpg,image/jpeg, image/png" onchange="previewFile()">

        <button type="submit">Update Event</button>
    </form>
</div>

<script>
    function previewFile() {
        const preview = document.getElementById('previewImage');
        const file = document.getElementById('eventPict').files[0];
        const reader = new FileReader();

        reader.onloadend = function () {
            preview.src = reader.result;
        };

        if (file) {
            reader.readAsDataURL(file);
        } else {
            preview.src = "uploads/eventpic/<?= htmlspecialchars($event['eventPict']) ?>?t=<?= time() ?>";
        }
    }
</script>
<?php include 'footer.php'; ?>
</body>
</html>
