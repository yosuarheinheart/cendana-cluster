<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forum - Resident Information</title>
    <link rel="stylesheet" href="css/style_forum.css">
    <style>
        html, body {
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column; 
        }

        body {
            font-family: 'Roboto', Arial, sans-serif;
            background-color: #f0f2f5;
        }

        h2 {
            color: #333;
            text-align: center;
            padding: 20px 0;
            font-size: 28px;
            margin-bottom: 15px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
            flex: 1; /* Agar container tumbuh untuk mendorong footer ke bawah */
        }

        /* Tata letak card */
        .cards-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr); /* 3 card per baris */
            gap: 50px;
        }

        /* Desain card */
        .card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            text-align: left;
            margin--right:200px;
            transition: transform 0.2s ease-in-out;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .card-content {
            padding: 15px 20px;
        }

        .card h3 {
            font-size: 20px;
            color: #007bff;
            margin: 0 0 10px;
        }

        .card p {
            font-size: 14px;
            color: #555;
            margin: 5px 0;
        }

        .card .email, .card .date {
            font-size: 12px;
            color: #777;
        }

        .card .email {
            margin-top: 15px;
        }

        .card .date {
            font-style: italic;
        }

        /* Footer */
        footer {
            background-color: #333;
            color: white;
            text-align: center;
            padding: 10px;
            margin-top: auto; 
            width: 100%;
            box-shadow: 0 -2px 6px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>
    <div class="container">
        <h2>Resident Information</h2>
        <div class="cards-container">
            <?php
                $host = "localhost";
                $username = "root"; 
                $password = "";
                $database = "cluster"; 

                $conn = new mysqli($host, $username, $password, $database);

                if ($conn->connect_error) {
                    die("Connection failed: " . $conn->connect_error);
                }

                $sql = "SELECT subject, aspirationMessage, photo, email, created_at FROM information_center ORDER BY created_at DESC";
                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo '<div class="card">';
                        if (!empty($row['photo'])) {
                            echo '<img src="' . htmlspecialchars($row['photo']) . '" alt="Uploaded Image">';
                        } else {
                            echo '<img src="default-placeholder.png" alt="Default Image">';
                        }
                        echo '<div class="card-content">';
                        echo '<h3>' . htmlspecialchars($row['subject']) . '</h3>';
                        echo '<p>' . htmlspecialchars($row['aspirationMessage']) . '</p>';
                        echo '<p class="email">Posted by: ' . htmlspecialchars($row['email']) . '</p>';
                        echo '<p class="date">Date: ' . htmlspecialchars($row['created_at']) . '</p>';
                        echo '</div>';
                        echo '</div>';
                    }
                } else {
                    echo '<p>No information has been posted yet.</p>';
                }

                $conn->close();
            ?>
        </div>
    </div>
    <?php include 'footer.php'; ?>
</body>
</html>
