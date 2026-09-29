<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "charity_run";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$adminID = $_POST['adminID'] ?? '';
$password = $_POST['password'] ?? '';

if ($adminID && $password) {
    $stmt = $conn->prepare("SELECT * FROM admin WHERE adminID = ? AND password = ?");
    $stmt->bind_param("ss", $adminID, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo "success";
    } else {
        echo "Invalid Admin ID or Password!";
    }
    $stmt->close();
} else {
    echo "Please fill all fields!";
}

$conn->close();
?>
