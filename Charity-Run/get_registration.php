<?php
session_start();

$host = "localhost";
$dbname = "charity_run";
$user = "root";
$pass = "";

// Connect to DB
$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
  echo json_encode(["error" => "Connection failed."]);
  exit;
}

// Get user ID from session
if (!isset($_SESSION['user_id'])) {
  echo json_encode(["error" => "User not logged in."]);
  exit;
}
$user_id = $_SESSION['user_id'];

// Get event registration data
$stmt = $conn->prepare("SELECT district, date, time, location, race_category, tshirt_size, bib_number FROM event WHERE user_id = ?");
if (!$stmt) {
  echo json_encode(["error" => "Database error."]);
  exit;
}

$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
  echo json_encode($row);
} else {
  echo json_encode([]); // no registration found
}

$stmt->close();
$conn->close();
?>
