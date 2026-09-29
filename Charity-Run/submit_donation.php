<?php
// Database connection
$host = "localhost";
$dbname = "charity_run";
$user = "root";
$pass = "";

session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Please login first']);
    exit();
}

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $donation_amount = floatval($_POST['donation_amount']);
    
    if ($donation_amount < 1) {
        echo json_encode(['success' => false, 'message' => 'Minimum donation is RM 1.00']);
        exit();
    }
    
    // Insert donation
    $stmt = $conn->prepare("INSERT INTO donation (user_donation_id, donation_amount, payment_status) VALUES (?, ?, 'Completed')");
    $stmt->bind_param("id", $user_id, $donation_amount);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Thank you for your donation of RM ' . number_format($donation_amount, 2) . '!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error: ' . $conn->error]);
    }
    
    $stmt->close();
    $conn->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}
?>