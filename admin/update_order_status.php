<?php
// admin/update_order_status.php
include("../db.php");
session_name("cakestore_session");
session_start();

header('Content-Type: application/json');
$response = [];

// Check if the user is logged in and is an admin
if (!isset($_SESSION["user_id"]) || $_SESSION["user_type"] !== 'admin') {
    $response = ["success" => false, "message" => "Unauthorized access."];
    echo json_encode($response);
    exit();
}

// Get and validate the order ID from the fetch request
$input = file_get_contents('php://input');
$data = json_decode($input, true);
$order_id = $data['id'] ?? null;

if (!$order_id || !is_numeric($order_id)) {
    $response = ["success" => false, "message" => "Invalid order ID."];
    echo json_encode($response);
    exit();
}

// Update the order status to 'Delivered'
$sql = "UPDATE orders SET status = 'Delivered' WHERE id = ?";
$stmt = $conn->prepare($sql);

if ($stmt === false) {
    error_log("Prepare failed: " . $conn->error);
    $response = ["success" => false, "message" => "Database error: Unable to prepare statement."];
    echo json_encode($response);
    exit();
}

$stmt->bind_param("i", $order_id);

if ($stmt->execute()) {
    $response = ["success" => true, "message" => "Order marked as delivered."];
} else {
    error_log("Execute failed: " . $stmt->error);
    $response = ["success" => false, "message" => "Error updating order status."];
}

$stmt->close();
$conn->close();

echo json_encode($response);