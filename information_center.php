<?php
// Start the session at the top of the script
session_start();

// Konfigurasi koneksi database
$host = "localhost";
$username = "root"; 
$password = ""; 
$database = "cluster";

// Membuat koneksi ke database
$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$title = $message = $photo = "";
$uploadDir = "uploads/";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $message = $_POST['message'];

    if (isset($_SESSION['email'])) {
        $email = $_SESSION['email'];
    } else {
        die("Error: User not logged in.");
    }

    if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['product_image']['tmp_name'];
        $fileName = uniqid() . '-' . $_FILES['product_image']['name'];
        $fileDestination = $uploadDir . $fileName;

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        if (move_uploaded_file($fileTmpPath, $fileDestination)) {
            $photo = $fileDestination;
        }
    }

    $stmt = $conn->prepare("INSERT INTO information_center (subject, aspirationMessage, photo, email) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $title, $message, $photo, $email);

    if ($stmt->execute()) {
        echo "
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Information Posted!',
                    text: 'Your post has been successfully added.',
                    confirmButtonText: 'OK'
                }).then(() => {
                    window.location.href = '" . $_SERVER['PHP_SELF'] . "';
                });
            });
        </script>";
    } else {
        echo "<p style='color: red;'>Error: " . $stmt->error . "</p>";
    }

    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <title>Thames Cluster - Post Information</title>
    <link rel="stylesheet" href="css/style_infocenter.css">
    <style>
        #preview {
            display: none; 
            max-width: 100%; 
            max-height: 300px; 
            object-fit: contain; 
            border-radius: 15px; 
            margin-top: 10px;
        }
    </style>
</head>
<body>
<?php include 'header.php'; ?>
    <main>
        <div class="container">
            <h2>Post Information</h2>
            <form class="post-form" action="" method="post" enctype="multipart/form-data">
                <label for="photo">Photo</label>
                <div class="file-upload">
                    <label class="file-upload-label" for="product_image"></label>
                    <input type="file" name="product_image" id="product_image" accept="image/*">
                </div>

                <img src="#" alt="Uploaded Product Image" id="preview">
                <div class="upload-buttons">
                    <button type="button" class="replace">Replace</button>
                    <button type="button" class="remove">Remove</button>
                </div>

                <label for="title">Title</label>
                <input type="text" id="title" name="title" placeholder="Enter the title here" required>

                <label for="message">Message</label>
                <textarea id="message" name="message" rows="4" placeholder="Enter the message here" required></textarea>

                <button type="submit" class = "btn btn-success">Post</button>
            </form>
        </div>
    </main>
    
    <script>
        // JavaScript untuk pratinjau gambar
        document.getElementById('product_image').addEventListener('change', function(event) {
            const preview = document.getElementById('preview');
            const fileInput = document.getElementById('product_image');
            const fileUploadDiv = document.querySelector('.file-upload');
            const file = event.target.files[0];

            if (file) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                    fileUploadDiv.style.display = 'none'; 
                }

                reader.readAsDataURL(file);
            } else {
                preview.src = '#';
                preview.style.display = 'none';
            }
        });

        document.querySelector('.remove').addEventListener('click', function() {
            const preview = document.getElementById('preview');
            const fileInput = document.getElementById('product_image');
            const fileUploadDiv = document.querySelector('.file-upload');

            fileInput.value = '';
            preview.src = '#';
            preview.style.display = 'none';
            fileUploadDiv.style.display = 'block'; // Tampilkan file input kembali
        });

        document.querySelector('.replace').addEventListener('click', function() {
            document.getElementById('product_image').click();
        });

        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            const status = urlParams.get('status');

            if (status === 'success') {
                Swal.fire({
                    icon: 'success',
                    title: 'Information Posted!',
                    text: 'Your post has been successfully added.',
                    confirmButtonText: 'OK'
                }).then(() => {
                    // Bersihkan query string setelah sukses
                    window.history.replaceState(null, null, window.location.pathname);
                });
            } else if (status === 'error') {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'There was an issue posting your information. Please try again.',
                    confirmButtonText: 'OK'
                });
            }
        });
    </script>
    <?php include 'footer.php'; ?>
</body>
</html>