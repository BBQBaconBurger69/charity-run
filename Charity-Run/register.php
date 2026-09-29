<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $host = "localhost";
    $dbname = "charity_run";
    $user = "root";
    $pass = "";

    $name = $_POST['name'] ?? '';
    $username = $_POST['username'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($name) || empty($username) || empty($email) || empty($password)) {
        echo "❌ Please fill in all fields.";
        exit();
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $conn = new mysqli($host, $user, $pass, $dbname);
    if ($conn->connect_error) {
        echo "❌ Database connection failed.";
        exit();
    }

    $sql = "INSERT INTO user (name, username, email, password) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
        echo "❌ SQL Error: " . $conn->error;
        exit();
    }

    $stmt->bind_param("ssss", $name, $username, $email, $hashedPassword);

    if ($stmt->execute()) {
        echo "success"; // ✅ Only return plain success
    } else {
        echo "❌ Registration failed: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    echo "❌ Invalid request.";
}
?>
