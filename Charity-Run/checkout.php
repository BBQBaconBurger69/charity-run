<?php
session_start();
header('Content-Type: application/json');
include 'db_connect.php'; // Assumes this file defines and connects $conn

$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) {
    echo json_encode(['status' => 'error', 'message' => 'User not logged in.']);
    exit;
}

// 1. Get all cart items from database using a prepared statement (Updated for security)
$stmt_cart = $conn->prepare("SELECT * FROM cart_items WHERE user_id = ?");
$stmt_cart->bind_param("i", $user_id);

if (!$stmt_cart->execute()) {
    error_log("Error retrieving cart: " . $stmt_cart->error);
    $conn->close();
    echo json_encode(['status' => 'error', 'message' => 'Failed to retrieve cart data.']);
    exit;
}

$result = $stmt_cart->get_result();
$cart_items = [];
$total = 0;

while ($row = $result->fetch_assoc()) {
    $cart_items[] = $row;
    $total += $row['subtotal'];
}
$stmt_cart->close();

if (empty($cart_items)) {
    $conn->close();
    echo json_encode(['status' => 'error', 'message' => 'Your cart is empty.']);
    exit;
}

// 2. Insert order
$stmt = $conn->prepare("INSERT INTO orders (user_id, total_amount, order_date) VALUES (?, ?, NOW())");
$stmt->bind_param("id", $user_id, $total);

// Add error checking for order insertion
if (!$stmt->execute()) {
    error_log("Order insertion failed: " . $stmt->error);
    $stmt->close();
    $conn->close();
    echo json_encode(['status' => 'error', 'message' => 'Failed to finalize order details.']);
    exit;
}

$order_id = $stmt->insert_id;
$stmt->close();

// 3. Insert order items
$success = true;
foreach ($cart_items as $item) {
    $stmt2 = $conn->prepare("INSERT INTO order_items (order_id, item_name, color, size, quantity, price)
                             VALUES (?, 'T-Shirt', ?, ?, ?, ?)");
    $stmt2->bind_param("issid", $order_id, $item['tshirt_color'], $item['tshirt_size'], $item['quantity'], $item['price']);
    
    if (!$stmt2->execute()) {
        // Log error but continue to try inserting other items, then flag failure
        error_log("Order item insertion failed for item ID {$item['cart_id']}: " . $stmt2->error);
        $success = false;
    }
    $stmt2->close();
}

// 4. Clear cart only if main order was successfully placed
$stmt_clear = $conn->prepare("DELETE FROM cart_items WHERE user_id = ?");
$stmt_clear->bind_param("i", $user_id);
$stmt_clear->execute();
$stmt_clear->close();

$conn->close();

// Respond based on overall success
if ($success) {
    echo json_encode(['status' => 'success', 'total' => $total]);
} else {
    // If some order items failed, it's still technically checked out, but warn of a partial failure
    echo json_encode(['status' => 'success', 'total' => $total, 'message' => 'Order placed, but some item details may be missing.']);
}

?>
