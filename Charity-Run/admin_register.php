<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "charity_run";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$adminID = $_POST['adminID'] ?? '';
$fullname = $_POST['fullname'] ?? '';
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if ($adminID && $fullname && $email && $password) {
    $stmt = $conn->prepare("INSERT INTO admin (adminID, fullname, email, password) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $adminID, $fullname, $email, $password);

    if ($stmt->execute()) {
        echo "success";
    } else {
        echo "Error: " . $conn->error;
    }
    $stmt->close();
} else {
    echo "Please fill all fields!";
}

$conn->close();
?>
