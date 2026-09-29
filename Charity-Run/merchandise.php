<?php
session_start();
header('Content-Type: application/json');

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "charity_run";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "Database connection failed"]);
    exit();
}

$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) {
    echo json_encode(["status" => "error", "message" => "User not logged in"]);
    $conn->close();
    exit();
}

// =========================================================================
// HANDLE POST REQUESTS (ADD, REMOVE, OR CHECKOUT)
// =========================================================================
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    
    // CHECKOUT ACTION - Check this FIRST
    if (isset($_POST['checkout']) && $_POST['checkout'] === 'true') {
        // Get cart items for this user
        $stmt = $conn->prepare("SELECT cart_id, item, item_info, quantity, price, subtotal FROM cart_items WHERE user_id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $cart_items = [];
        $total = 0;
        while ($row = $result->fetch_assoc()) {
            $cart_items[] = $row;
            $total += $row['subtotal'];
        }
        $stmt->close();
        
        if (empty($cart_items)) {
            echo json_encode(["status" => "error", "message" => "Cart is empty"]);
            $conn->close();
            exit();
        }
        
        // Insert each cart item into merchandise table with correct column names
        $success_count = 0;
        foreach ($cart_items as $item) {
            $stmt = $conn->prepare("INSERT INTO merchandise (user_id, item, item_info, quantity, price) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("issid", $user_id, $item['item'], $item['item_info'], $item['quantity'], $item['price']);
            
            if ($stmt->execute()) {
                $success_count++;
            }
            $stmt->close();
        }
        
        // Clear the cart after successful checkout
        if ($success_count > 0) {
            $stmt = $conn->prepare("DELETE FROM cart_items WHERE user_id = ?");
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $stmt->close();
            
            echo json_encode([
                "status" => "success", 
                "message" => "Checkout completed successfully. $success_count item(s) purchased.",
                "total" => $total
            ]);
        } else {
            echo json_encode(["status" => "error", "message" => "Failed to process checkout"]);
        }
        
        $conn->close();
        exit();
    }
    
    // REMOVE ITEM ACTION
    $item_id = $_POST['item_id'] ?? null;
    if ($item_id) {
        if (!is_numeric($item_id)) {
            echo json_encode(["status" => "error", "message" => "Invalid item ID."]);
            $conn->close();
            exit();
        }

        // Delete from cart_items table and check user_id for security
        $stmt = $conn->prepare("DELETE FROM cart_items WHERE cart_id = ? AND user_id = ?");
        $stmt->bind_param("ii", $item_id, $user_id);
        
        if ($stmt->execute()) {
            if ($stmt->affected_rows > 0) {
                echo json_encode(["status" => "success", "message" => "Item removed successfully"]);
            } else {
                echo json_encode(["status" => "error", "message" => "Item not found or not in your cart."]);
            }
        } else {
            error_log("Error deleting cart item: " . $stmt->error);
            echo json_encode(["status" => "error", "message" => "Failed to remove item: DB Error."]);
        }
        $stmt->close();
        $conn->close();
        exit();
    }
    
    // ADD TO CART LOGIC (If no item_id and no checkout)
    $item = $_POST['item'] ?? 'Default';
    $item_info = $_POST['item_info'] ?? 'Default';
    $quantity = (int)($_POST['quantity'] ?? 1);
    $price = (float)($_POST['price'] ?? 0);
    $subtotal = $quantity * $price;

    $stmt = $conn->prepare("INSERT INTO cart_items (user_id, item, item_info, quantity, price, subtotal) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issidd", $user_id, $item, $item_info, $quantity, $price, $subtotal);
    
    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Item added successfully"]);
    } else {
        error_log("Error adding cart item: " . $stmt->error);
        echo json_encode(["status" => "error", "message" => "Failed to add item."]);
    }
    
    $stmt->close();
    $conn->close();
    exit();
}

// =========================================================================
// LOAD CART (GET REQUESTS)
// =========================================================================
if ($_SERVER["REQUEST_METHOD"] === "GET") {
    // We select the primary key as 'id' to match the front-end JS logic
    $stmt = $conn->prepare("SELECT cart_id AS id, item, item_info, quantity, price, subtotal FROM cart_items WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $cart_items = [];
    $total = 0;
    while ($row = $result->fetch_assoc()) {
        $cart_items[] = $row;
        $total += $row['subtotal'];
    }
    $stmt->close();

    echo json_encode(["cart_items" => $cart_items, "total" => $total]);
    $conn->close();
    exit();
}

$conn->close();
?>