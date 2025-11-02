<?php
session_start();
if ($_SESSION['user_role'] != 'Admin') {
    header('Location: user_login.php');
    exit();
}



$conn = new PDO("mysql:host=localhost;dbname=cluster", "root", "");
$message = "";

if (isset($_POST['submit'])) {
    $title = $_POST['title'];
    $announcement_message = $_POST['content'];
    $photo = $_FILES['photo'];
    $firstname = $_SESSION['first_name'];
    $lastname = $_SESSION['last_name'];
    $date = date("Y-m-d");
    $writer = $firstname . ' ' . $lastname;

            $ext = explode(".", $_FILES["photo"]["name"]);
            $ext = end($ext);
            $ext = strtolower($ext);
            $ext_type = ['jpg', 'png', 'jpeg'];

            if(in_array($ext, $ext_type)) {
                $source = $_FILES["photo"]["tmp_name"];
                $destination = 'photos/'.$_FILES["photo"]["name"];
                move_uploaded_file($source, $destination);
                $_SESSION['errFile'] = "";
            } else {
                $_SESSION['errFile'] = "* File must be jpg, png or jpeg";
            }

    if ($_SESSION['errFile'] == "") {
        $query = "INSERT INTO announcement (announcementTitle, message, photo, writer, date) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    if ($stmt->execute([$title, $announcement_message, $destination, $writer, $date])) {
        $message = "<div class='alert alert-success'>Announcement created successfully!</div>";
    } else {
        $message = "<div class='alert alert-danger'>Failed to create announcement.</div>";
    }
    }

    
}

$query = "SELECT * FROM announcement ORDER BY date DESC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post Announcements - Thames Cluster</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style_dash.css">
    <link rel="stylesheet" type="text/css" href="https://netdna.bootstrapcdn.com/font-awesome/4.0.3/css/font-awesome.css">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>



<body>
<?php include 'navadmin.php'; ?>
    <div class="container mt-5">
        <h2 style="padding-top:50px;">Manage Announcements</h2>
        <?php if ($message) echo $message; ?>
        <form action="" method="post" class="mb-4" enctype="multipart/form-data">
            <div class="form-group">
                <label for="title">Title</label>
                <input type="text" name="title" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="content">Content</label>
                <textarea name="content" class="form-control" required></textarea>
            </div>
            <div class="form-group row">
                        <label for="photo" class="col-sm-4 col-form-label">Photo:</label>
                        <div class="col-sm-8">
                            <input type="file" class="form-control-file" id="photo" name="photo">
                        </div>
                    </div>
            <button type="submit" name="submit" class="btn btn-primary">Create Announcement</button>
        </form>

        <table class="table">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Content</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch()) { ?>
                    <tr>
                        <td><?php echo $row['announcementTitle']; ?></td>
                        <td><?php echo substr($row['message'], 0, 200) . '...'; ?></td>
                        <td>
                            <a href="edit_announcement.php?announcementId=<?php echo $row['announcementId']; ?>" class="btn btn-warning">Edit</a>
                            <a href="delete_announcement.php?announcementId=<?php echo $row['announcementId']; ?>" class="btn btn-danger">Delete</a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>


    <?php include 'footeradmin.php'; ?>
</body>
</html>
