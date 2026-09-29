<?php
session_start();

$host = "localhost";
$dbname = "charity_run";
$user = "root";
$pass = "";

// Connect to DB
$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
  http_response_code(500);
  echo json_encode(["error" => "Database connection failed."]);
  exit();
}

// Check login
if (!isset($_SESSION['user_id'])) {
  http_response_code(401);
  echo json_encode(["error" => "User not logged in."]);
  exit();
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $donation_amount = $_POST['donation_amount'] ?? '';

  if ($donation_amount === '' || !is_numeric($donation_amount)) {
    echo json_encode(["success" => false, "error" => "Invalid donation amount."]);
    exit();
  }

  // Check if user already donated
  $stmt = $conn->prepare("SELECT donation_amount FROM donation WHERE user_donation_id = ?");
  if (!$stmt) {
    echo json_encode(["success" => false, "error" => "Failed to prepare select statement."]);
    exit();
  }

  $stmt->bind_param("i", $user_id);
  $stmt->execute();
  $result = $stmt->get_result();
  $existing = $result->fetch_assoc();
  $stmt->close();

  if ($existing) {
    // User already has a donation, update it
    $new_amount = $existing['donation_amount'] + $donation_amount;
    $update = $conn->prepare("UPDATE donation SET donation_amount = ? WHERE user_donation_id = ?");
    if (!$update) {
      echo json_encode(["success" => false, "error" => "Failed to prepare update statement."]);
      exit();
    }
    $update->bind_param("di", $new_amount, $user_id);
    $success = $update->execute();
    $update->close();
  } else {
    // No previous donation, insert new row
    $insert = $conn->prepare("INSERT INTO donation (user_donation_id, donation_amount, payment_status) VALUES (?, ?, 'Completed')");
    if (!$insert) {
      echo json_encode(["success" => false, "error" => "Failed to prepare insert statement."]);
      exit();
    }
    $insert->bind_param("id", $user_id, $donation_amount);
    $success = $insert->execute();
    $insert->close();
  }

  echo json_encode(["success" => $success]);
  $conn->close();
  exit();
}

// If GET: show donation info
$stmt = $conn->prepare("SELECT donation_amount, payment_status FROM donation WHERE user_donation_id = ?");
if (!$stmt) {
  echo json_encode(["error" => "Failed to prepare select statement."]);
  exit();
}

$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

echo json_encode($data ?: []);
$stmt->close();
$conn->close();
?>
