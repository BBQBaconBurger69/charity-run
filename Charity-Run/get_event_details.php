<?php
session_start();
header('Content-Type: application/json');

$host = "localhost";
$dbname = "charity_run";
$user = "root";
$pass = "";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
  echo json_encode(["success" => false, "error" => "DB connection failed"]);
  exit();
}

if (!isset($_SESSION['user_id'])) {
  echo json_encode(["success" => false, "error" => "User not logged in"]);
  exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT date, time, tshirt_size, bib_number, registration_fee_status, registration_date, location
        FROM event
        WHERE user_id = ? LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
  echo json_encode(["success" => true, "event" => $row]);
} else {
  echo json_encode(["success" => true, "event" => null]);
}

$conn->close();
?>
