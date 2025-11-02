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

// Ambil email dari sesi
$user_email = $_SESSION['email'];

// Query semua event yang dibuat oleh user
$sql_events = "SELECT eventId, title, description, eventPict, max_participants, status FROM event WHERE email = ?";
$stmt = $conn->prepare($sql_events);
$stmt->bind_param("s", $user_email);
$stmt->execute();
$result_events = $stmt->get_result();

$events = [];
while ($row = $result_events->fetch_assoc()) {
    $events[] = $row;
}

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Events</title>
    <style>
        html, body {
            margin: 0;
            padding: 0;
            height: 100%; 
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
            box-shadow: 0 -2px 6px rgba(0, 0, 0, 0.1);
        }

         body {
            font-family: Arial, sans-serif;
            background-color: #f9f9f9;
            margin: 0;
            padding: 0;
        }

        .container {
            padding: 20px;
            max-width: 1200px;
            margin: auto;
        }
        
        .event-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }
        .event-card {
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .event-card:hover {
            transform: translateY(-5px);
            box-shadow: 0px 6px 15px rgba(0, 0, 0, 0.2);
        }
        .event-card img {
            width: 100%;
            max-height: 200px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 10px;
        }
        .event-card h2 {
            font-size: 1.5rem;
            color: #222;
            margin-bottom: 10px;
        }
        .event-card p {
            font-size: 0.9rem;
            color: #555;
            margin-bottom: 10px;
        }
        .event-card .status {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 0.9rem;
            text-transform: capitalize;
        }
        .event-card .status.ongoing {
            background-color: #ffc107;
            color: #212529;
        }
        .event-card .status.completed {
            background-color: #28a745;
            color: #fff;
        }
        .event-card .btn-edit {
            display: inline-block;
            padding: 10px 20px;
            font-size: 1rem;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            transition: background-color 0.2s;
        }
        .event-card .btn-edit:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
<?php include 'header.php'; ?>
<?php include 'sidebar.php'; ?>

<div class="container">
    <h1 style="margin-bottom:20px;">My Events</h1>
    <div class="event-list">
        <?php if (count($events) > 0): ?>
            <?php foreach ($events as $event): ?>
                <div class="event-card">
                    <img src="uploads/eventpic/<?php echo htmlspecialchars($event['eventPict']); ?>?t=<?= time(); ?>" alt="Event Image">
                    <h2><?= htmlspecialchars($event['title']) ?></h2>
                    <p><?= htmlspecialchars($event['description']) ?></p>
                    <p><strong>Max Participants:</strong> <?= htmlspecialchars($event['max_participants']) ?></p>
                    <p><strong>Status:</strong> <span class="status <?= strtolower(htmlspecialchars($event['status'])) ?>">
                        <?= htmlspecialchars($event['status']) ?></span></p>
                    <a href="edit_event.php?eventId=<?= htmlspecialchars($event['eventId']) ?>" class="btn-edit">Edit Event</a>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No events found. <a href="create_event.php">Create an event</a>.</p>
        <?php endif; ?>
    </div>
</div>


<?php include 'footer.php'; ?>
</body>
</html>
