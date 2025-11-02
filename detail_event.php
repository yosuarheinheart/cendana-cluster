<?php
session_start();
// Ambil parameter eventId dari URL
if (isset($_GET['eventId'])) {
    $eventId = intval($_GET['eventId']);

    // Koneksi ke database
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "cluster";

    $conn = new mysqli($servername, $username, $password, $dbname);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

        // Query untuk mengambil data event berdasarkan eventId
        $sql = "SELECT title, description, eventPict, participants, max_participants FROM event WHERE eventId = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $eventId);
        $stmt->execute();
        $result = $stmt->get_result();
    
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $title = htmlspecialchars($row['title']);
            $description = htmlspecialchars($row['description']);
            $eventPict = htmlspecialchars($row['eventPict']);
            $participants = $row['participants'];
            $max_participants = $row['max_participants'];
            $joined = isset($_SESSION['userId']) && userAlreadyJoined($conn, $eventId, $_SESSION['userId']);
        } else {
            echo "Event not found.";
            exit;
        }
    
        // Proses pendaftaran join event
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['confirmJoin'])) {
            // Validasi apakah jumlah peserta sudah penuh
            if (userAlreadyJoined($conn, $eventId, $_SESSION['userId'])) {
                echo "Already in event"; // Respon untuk AJAX
                exit;
            }
        
            // Validasi apakah jumlah peserta sudah penuh
            if ($participants >= $max_participants) {
                echo "Event is full"; // Respon untuk AJAX
                exit;
            }
            
            if ($participants < $max_participants) {
                $conn->begin_transaction(); // Mulai transaksi

                try {
                    // Update jumlah peserta di tabel event
                    $updateEventSql = "UPDATE event SET participants = participants + 1 WHERE eventId = ?";
                    $updateEventStmt = $conn->prepare($updateEventSql);
                    $updateEventStmt->bind_param("i", $eventId);
                    $updateEventStmt->execute();

                    // Masukkan user ID dan event ID ke tabel participants
                    $insertParticipantSql = "INSERT INTO participants (eventId, userId) VALUES (?, ?)";
                    $insertParticipantStmt = $conn->prepare($insertParticipantSql);
                    $insertParticipantStmt->bind_param("ii", $eventId, $_SESSION['userId']);
                    $insertParticipantStmt->execute();

                    $conn->commit(); // Commit transaksi
                    echo "success"; // Respon sukses untuk AJAX
                } catch (Exception $e) {
                    $conn->rollback(); // Rollback transaksi jika terjadi error
                    echo "error"; // Respon error untuk AJAX
                }
            } else {
                echo "Event is full"; // Jika jumlah peserta sudah penuh
            }
            exit;
        }
    
        $conn->close();
    } else {
        echo "Invalid event.";
        exit;
    }
    
    function userAlreadyJoined($conn, $eventId, $userId) {
        // Logika untuk mengecek apakah user sudah bergabung dengan event
        $checkSql = "SELECT 1 FROM participants WHERE eventId = ? AND userId = ?";
        $checkStmt = $conn->prepare($checkSql);
        $checkStmt->bind_param("ii", $eventId, $userId);
        $checkStmt->execute();
        return $checkStmt->get_result()->num_rows > 0;

        if (!$result) {
            die("Error in query: " . $conn->error);
        }
    
        return $result->num_rows > 0;
    }
    ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?></title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        /* Global Styling */
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #f9f9f9;
            color: #333;
        }

        .content {
            padding: 40px 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            background-color: #fff;
            margin: 20px auto;
            max-width: 600px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .content h2 {
            font-size: 22px;
            margin-bottom: 20px;
        }

        .content img {
            width: 100%;
            max-width: 300px;
            height: auto;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .content p {
            font-size: 16px;
            text-align: center;
            margin-bottom: 20px;
        }

        .content .join-btn {
            background-color: #28a745;
            color: #fff;
            padding: 10px 20px;
            font-size: 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .content .join-btn:hover {
            background-color: #218838;
        }

        .content .joined-btn {
            background-color: blue;
            color: #fff;
            padding: 10px 20px;
            font-size: 16px;
            border: none;
            border-radius: 5px;
            cursor: not-allowed;
        }
    </style>
    <script>
        // Tangani pengiriman form dengan AJAX
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('joinForm');
            form.addEventListener('submit', function (event) {
                event.preventDefault(); // Mencegah reload halaman
                
                const formData = new FormData(form);

                fetch('', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.text()) // Membaca respon server
                .then(data => {
                    if (data === 'success') {
                        updateButtonOnJoin(); // Ubah tampilan tombol
                        Swal.fire({
                            icon: 'success',
                            title: 'Joined Successfully!',
                            text: 'You have successfully joined the event!',
                            confirmButtonText: 'OK',
                            willClose: () => {
                        location.reload(); 
                    }
                        });
                    } else if (data === 'Event is full') {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Event is Full',
                            text: 'Sorry, this event has reached its maximum participants.',
                            confirmButtonText: 'OK'
                        });
                    } else if (data === 'Already in event') {
                        Swal.fire({
                            icon: 'info',
                            title: 'Already Joined',
                            text: 'You have already joined this event.',
                            confirmButtonText: 'OK'
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Failed to Join',
                            text: 'An error occurred while joining the event.',
                            confirmButtonText: 'OK'
                        });
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'An unexpected error occurred.',
                        confirmButtonText: 'OK'
                    });
                });
            });
        });

        function updateButtonOnJoin() {
            const joinBtn = document.getElementById('joinBtn');
            joinBtn.textContent = 'Joined'; // Ubah teks tombol
            joinBtn.classList.add('joined-btn'); // Tambah kelas CSS
            joinBtn.classList.remove('join-btn'); // Hapus kelas sebelumnya
            joinBtn.disabled = true; // Nonaktifkan tombol
        }
    </script>
</head>
<body>
<?php include 'header.php'; ?>

<div class="content">
    <h2><?php echo $title; ?></h2>
    <img src="uploads/eventpic/<?php echo $eventPict; ?>" alt="Event Image">
    <p><?php echo $description; ?></p>
    <p><strong>Participants:</strong> <?php echo $participants; ?> / <?php echo $max_participants; ?></p>
    <?php if ($joined): ?>
        <button id="joinBtn" class="joined-btn" disabled>Joined</button>
    <?php else: ?>
        <form method="POST" id="joinForm">
            <input type="hidden" name="confirmJoin" value="1">
            <button type="submit" id="joinBtn" class="join-btn">Join</button>
        </form>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>
</body>
</html>