<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thames Cluster</title>
    <style>


        .content {
            flex: 1;
            padding: 20px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px; 
            justify-items: center;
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

        .card {
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            padding: 20px; 
            width: 100%;
            max-width: 350px; 
            height: 400px; 
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        }

        .card img {
            max-width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 10px;
        }

        .card h3 {
            margin: 0;
            font-size: 20px; 
            color: #007bff;
            height: 50px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .card p {
            margin: 5px 0;
            font-size: 16px; 
            color: #333;
            height: 70px;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .card .meta {
            margin-top: 10px;
            font-size: 14px; 
            color: #666;
        }

        @media (max-width: 1024px) {
            .content {
                grid-template-columns: repeat(2, 1fr); 
            }
        }

        @media (max-width: 768px) {
            .content {
                grid-template-columns: repeat(1, 1fr);
            }
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>
    <div class="content">
        <?php
        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbname = "cluster";

        $conn = new mysqli($servername, $username, $password, $dbname);
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        $sql = "SELECT eventId, email, title, description, eventPict, participants FROM event ORDER BY eventId DESC";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo '<div class="card">';
                echo '<img src="uploads/eventpic/' . htmlspecialchars($row['eventPict']) . '" alt="Event Image">';
                echo '<h3><a href="detail_event.php?eventId=' . htmlspecialchars($row['eventId']) . '">' . htmlspecialchars($row['title']) . '</a></h3>';
                echo '<div class="meta">';
                echo 'Posted by: ' . htmlspecialchars($row['email']) . '<br>';
                echo 'Participants: ' . htmlspecialchars($row['participants']);
                echo '</div>';
                echo '</div>';
            }
        } else {
            echo '<p>No events available.</p>';
        }

        $conn->close();
        ?>
    </div>
    <?php include 'footer.php'; ?>
</body>
</html>
