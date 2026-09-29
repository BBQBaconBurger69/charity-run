<?php
// ✅ Always start session before any output
session_start();

// ✅ Database connection details
$host = "localhost";
$dbname = "charity_run";
$user = "root";
$pass = "";

// ✅ Proper JSON response header
header('Content-Type: application/json');

// ✅ CORS & credential headers (needed for fetch() + sessions)
header('Access-Control-Allow-Origin: http://localhost'); // or your domain
header('Access-Control-Allow-Credentials: true');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// ✅ Handle preflight (OPTIONS) request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = trim($_POST["password"] ?? "");

    if (empty($username) || empty($password)) {
        echo json_encode([
            "status" => "error",
            "message" => "Please enter both username and password."
        ]);
        exit();
    }

    // ✅ Connect to database safely
    $conn = new mysqli($host, $user, $pass, $dbname);
    if ($conn->connect_error) {
        echo json_encode([
            "status" => "error",
            "message" => "Database connection failed: " . $conn->connect_error
        ]);
        exit();
    }

    // ✅ Prepare and execute query
    $stmt = $conn->prepare("SELECT id, password FROM user WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 0) {
        echo json_encode([
            "status" => "error",
            "message" => "❌ Account not found or not registered yet."
        ]);
    } else {
        $stmt->bind_result($user_id_from_database, $hashedPassword);
        $stmt->fetch();

        // ✅ Password verification
        if (password_verify($password, $hashedPassword)) {
            $_SESSION['user_id'] = $user_id_from_database; // Store user ID in session
            session_write_close(); // ✅ Ensures session is saved immediately

            echo json_encode([
                "status" => "success",
                "user_id" => $user_id_from_database
            ]);
        } else {
            echo json_encode([
                "status" => "error",
                "message" => "❌ Incorrect password."
            ]);
        }
    }

    $stmt->close();
    $conn->close();
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid request method."
    ]);
}
?>
