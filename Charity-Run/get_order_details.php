<?php
session_start();
header('Content-Type: application/json');

$host = "localhost";
$dbname = "charity_run";
$user = "root";
$pass = "";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
  echo json_encode(["success" => false, "message" => "DB connection failed"]);
  exit();
}

if (!isset($_SESSION['user_id'])) {
  echo json_encode(["success" => false, "message" => "User not logged in"]);
  exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT item, item_info, quantity, price
        FROM merchandise
        WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$orders = [];
while ($row = $result->fetch_assoc()) {
  $orders[] = $row;
}

if (count($orders) > 0) {
  echo json_encode([
    "success" => true, 
    "orders" => $orders,
    "message" => "Orders found"
  ]);
} else {
  echo json_encode([
    "success" => false, 
    "orders" => [],
    "message" => "No orders found"
  ]);
}

$conn->close();
?>