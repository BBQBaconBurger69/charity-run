<?php
$host = "localhost";
$dbname = "charity_run";
$user = "root";
$pass = "";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
  echo json_encode(['error' => 'DB connection failed']);
  exit();
}

$query = "SELECT date FROM event ORDER BY date LIMIT 1";
$result = $conn->query($query);

if ($result && $row = $result->fetch_assoc()) {
  echo json_encode(['date' => $row['date']]);
} else {
  echo json_encode(['error' => 'No event date found']);
}
?>
