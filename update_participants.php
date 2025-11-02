<?php
// ... (database connection code)
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "cluster_datwer_project";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_POST['eventId'])) {
  $eventId = intval($_POST['eventId']);


  $sql = "UPDATE events SET participants = participants + 1 WHERE eventId = ?";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("i", $eventId);
  $stmt->execute();

  if ($stmt->affected_rows > 0) {
    $newCount = $participants + 1;
    echo json_encode(['success' => true, 'newCount' => $newCount]);
  } else {
    echo json_encode(['success' => false, 'error' => 'Failed to update participants count']);
  }

  $stmt->close();
} else {
  echo json_encode(['success' => false, 'error' => 'Invalid request']);
}

$conn->close();