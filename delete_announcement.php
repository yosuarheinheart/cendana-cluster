<?php
session_start();
if ($_SESSION['user_role'] != 'Admin') {
    header('Location: user_login.php');
    exit();
}

include 'header.php';

$conn = new PDO("mysql:host=localhost;dbname=cluster", "root", "");

// Hapus pengumuman berdasarkan ID
if (isset($_GET['announcementId'])) {
    $id = $_GET['announcementId'];

    $query = "SELECT photo FROM announcement WHERE announcementId = ?";
    $stmt = $conn->prepare($query);
    $stmt->execute([$id]);
    $announcement = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($announcement) {
        if (file_exists($announcement['photo'])) {
            unlink($announcement['photo']);
        }


        $query = "DELETE FROM announcement WHERE announcementId = ?";
        $stmt = $conn->prepare($query);
        if ($stmt->execute([$id])) {
            $_SESSION['message'] = "<div class='alert alert-success'>Announcement deleted successfully!</div>";
        } else {
            $_SESSION['message'] = "<div class='alert alert-danger'>Failed to delete announcement.</div>";
        }
    }
}
header("Location: post_announcement.php");
exit();

include 'footer.php';
?>
