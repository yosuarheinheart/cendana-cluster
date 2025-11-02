<?php
session_start();
if ($_SESSION['user_role'] != 'Admin') {
    header('Location: user_login.php');
    exit();
}

$conn = new PDO("mysql:host=localhost;dbname=cluster", "root", "");
$message = "";

if (!isset($_SESSION['errFile'])) {
    $_SESSION['errFile'] = "";
}

// Ambil data pengumuman berdasarkan ID
if (isset($_GET['announcementId'])) {
    $id = $_GET['announcementId'];
    $query = "SELECT * FROM announcement WHERE announcementId = ?";
    $stmt = $conn->prepare($query);
    $stmt->execute([$id]);
    $announcement = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$announcement) {
        header("Location: manage_announcements.php");
        exit();
    }
}

if (isset($_POST['update'])) {
    $title = $_POST['title'];
    $announcement_message = $_POST['content'];
    $date = date("Y-m-d");
    $photo = $announcement['photo']; 

    if (!empty($_FILES['photo']['name'])) {
        $ext = explode(".", $_FILES["photo"]["name"]);
        $ext = end($ext);
        $ext = strtolower($ext);
        $ext_type = ['jpg', 'png', 'jpeg'];

        if (in_array($ext, $ext_type)) {
            $source = $_FILES["photo"]["tmp_name"];
            $photo = 'photos/' . $_FILES["photo"]["name"];
            move_uploaded_file($source, $photo);
        } else {
            $_SESSION['errFile'] = "* File must be jpg, png or jpeg";
        }
    }

    if ($_SESSION['errFile'] == "") {
        $query = "UPDATE announcement SET announcementTitle = ?, message = ?, photo = ?, date = ? WHERE announcementId = ?";
        $stmt = $conn->prepare($query);
        if ($stmt->execute([$title, $announcement_message, $photo, $date, $id])) {
            $message = "<div class='alert alert-success'>Announcement updated successfully!</div>";
            $query = "SELECT * FROM announcement WHERE announcementId = ?";
            $stmt = $conn->prepare($query);
            $stmt->execute([$id]);
            $announcement = $stmt->fetch(PDO::FETCH_ASSOC);
        } else {
            $message = "<div class='alert alert-danger'>Failed to update announcement.</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Announcement</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'navadmin.php'; ?>
    <div class="container mt-5" style="padding-top:50px;">
        <h2>Edit Announcement</h2>
        <?php if ($message) echo $message; ?>
        <form action="" method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label for="title">Title</label>
                <input type="text" name="title" class="form-control" value="<?php echo $announcement['announcementTitle']; ?>" required>
            </div>
            <div class="form-group">
                <label for="content">Content</label>
                <textarea name="content" class="form-control" required><?php echo $announcement['message']; ?></textarea>
            </div>
            <div class="form-group row">
                <label for="photo" class="col-sm-4 col-form-label">Photo:</label>
                <div class="col-sm-8">
                    <input type="file" class="form-control-file" id="photo" name="photo">
                    <span class="error"> <?php echo $_SESSION['errFile'] ?? ''; ?></span>
                    <p>Current photo: <a href="<?php echo $announcement['photo']; ?>" target="_blank">View</a></p>
                </div>
            </div>
            <button type="submit" name="update" class="btn btn-primary">Update Announcement</button>
            <a href="post_announcement.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
    <?php include 'footeradmin.php'; ?>
</body>
</html>
