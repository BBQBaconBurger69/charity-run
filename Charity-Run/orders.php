<?php
session_start();
header('Content-Type: application/json');
ob_clean();

$conn = new mysqli("localhost", "root", "", "charity_run");

$user_id = $_SESSION['user_id'] ?? 0;
if ($user_id <= 0) {
    echo json_encode(["error" => "Not logged in"]);
    exit();
}

$result = $conn->query("SELECT * FROM orders WHERE user_id = $user_id ORDER BY created_at DESC");

$orders = [];
while ($row = $result->fetch_assoc()) {
    $orders[] = $row;
}

echo json_encode($orders);
?>
