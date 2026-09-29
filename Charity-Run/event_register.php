<?php
session_start();

$host = "localhost";
$dbname = "charity_run";
$user = "root";
$pass = "";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

if (!isset($_SESSION['user_id'])) {
  die("User not logged in.");
}
$user_id = $_SESSION['user_id'];

$checkUser = $conn->prepare("SELECT event_id FROM event WHERE user_id = ?");
if (!$checkUser) {
  die("Prepare failed: " . $conn->error);
}
$checkUser->bind_param("i", $user_id);
$checkUser->execute();
$checkUser->store_result();

if ($checkUser->num_rows > 0) {
  echo "already_registered=1";
  exit();
}
$checkUser->close();

$district = $_POST['district'] ?? '';
$date = $_POST['date'] ?? '';
$time = $_POST['time'] ?? '';
$race_category = $_POST['race_category'] ?? '';
$tshirt_size = $_POST['tshirt_size'] ?? '';
$bib_number = $_POST['bib_number'] ?? '';
$location = $_POST['location'] ?? '';
$registration_fee_status = $_POST['registration_fee_status'] ?? ''; // 🟩 Fixed name
$registration_fee_amount = $_POST['registration_fee_amount'] ?? '';

if (!$district || !$date || !$time || !$race_category || !$tshirt_size || !$bib_number || !$location || !$registration_fee_status) {
  die("❌ Missing required fields.");
}

$checkBib = $conn->prepare("SELECT event_id FROM event WHERE bib_number = ?");
$checkBib->bind_param("s", $bib_number);
$checkBib->execute();
$checkBib->store_result();

if ($checkBib->num_rows > 0) {
  echo "duplicate_bib=1";
  exit();
}
$checkBib->close();

$stmt = $conn->prepare("INSERT INTO event 
  (user_id, district, date, time, race_category, tshirt_size, bib_number, registration_fee_amount, registration_fee_status, location) 
  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
if (!$stmt) {
  die("Prepare failed: " . $conn->error);
}  
$stmt->bind_param("isssssssss", $user_id, $district, $date, $time, $race_category, $tshirt_size, $bib_number, $registration_fee_amount, $registration_fee_status, $location);

if ($stmt->execute()) {
  echo "success=1";
} else {
  echo "Database error: " . $stmt->error;
}

$stmt->close();
$conn->close();
exit;
?>
