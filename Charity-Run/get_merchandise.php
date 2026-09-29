<?php
session_start();
header('Content-Type: application/json');

$host = "localhost";
$dbname = "charity_run";
$user = "root";
$pass = "";

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['registered' => false]);
    exit();
}

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    echo json_encode(['registered' => false, 'error' => 'Connection failed']);
    exit();
}

$user_id = $_SESSION['user_id'];

// Get t-shirt info from event registration
$query = "SELECT tshirt_size, location FROM event WHERE user_id = ? LIMIT 1";
$stmt = $conn->prepare($query);

if (!$stmt) {
    echo json_encode(['registered' => false, 'error' => 'Query failed']);
    exit();
}

$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    echo json_encode([
        'registered' => true,
        'tshirt_size' => $row['tshirt_size'],
        'shirt_photo' => 'tshirt.jpg', // Make sure this file exists
        'color' => 'Official Event Color'
    ]);
} else {
    echo json_encode(['registered' => false]);
}

$stmt->close();
$conn->close();
?>