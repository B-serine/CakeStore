<?php
include("../db.php");
session_name("cakestore_session");
session_start();

header('Content-Type: application/json');

// Check if user is an admin
if (!isset($_SESSION["user_id"]) || $_SESSION["user_type"] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access.']);
    exit();
}

$input = file_get_contents('php://input');
$data = json_decode($input, true);
$order_id = $data['id'] ?? null;

if (empty($order_id)) {
    echo json_encode(['success' => false, 'message' => 'Missing order ID.']);
    exit();
}

$new_status = 'Ordered';

// Update the order status in the database
$sql = "UPDATE `orders` SET `status` = ? WHERE `id` = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("si", $new_status, $order_id);

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    error_log("Error updating order: " . $stmt->error);
    echo json_encode(['success' => false, 'message' => 'Database error.']);
}

$stmt->close();
$conn->close();
?>