<?php
include("db.php");
session_name("cakestore_session");
session_start();

// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json');

$response = [];

// Step 1: Check if the user is logged in and has a valid user ID
if (!isset($_SESSION['user_id']) || !is_numeric($_SESSION['user_id'])) {
    $response = ["success" => false, "message" => "Please log in with a valid account."];
    echo json_encode($response);
    exit();
}

$user_id = $_SESSION['user_id'];

// Step 2: Get and validate data from the fetch request
$input = file_get_contents('php://input');
$data = json_decode($input, true);

$cake_id = $data['cake_id'] ?? null;

if (!$cake_id || !is_numeric($cake_id)) {
    $response = ["success" => false, "message" => "Invalid cake ID received."];
    echo json_encode($response);
    exit();
}

// Step 3: Check for an existing pending order to prevent duplicates
$check_sql = "SELECT id FROM orders WHERE customer_id = ? AND item_id = ? AND status = 'Pending'";
$check_stmt = $conn->prepare($check_sql);

if ($check_stmt === false) {
    error_log("Prepare failed: " . $conn->error);
    $response = ["success" => false, "message" => "Database error during check."];
    echo json_encode($response);
    exit();
}

$check_stmt->bind_param("ii", $user_id, $cake_id);
$check_stmt->execute();
$check_result = $check_stmt->get_result();

if ($check_result->num_rows > 0) {
    $response = ["success" => false, "message" => "This item is already in your cart."];
    echo json_encode($response);
    $check_stmt->close();
    exit();
}
$check_stmt->close();

// Step 4: Insert the new order into the database
$sql = "INSERT INTO `orders` (`customer_id`, `item_id`, `status`) VALUES (?, ?, 'Pending')";
$stmt = $conn->prepare($sql);

if ($stmt === false) {
    error_log("Prepare failed: " . $conn->error);
    $response = ["success" => false, "message" => "Database error: Unable to prepare statement."];
    echo json_encode($response);
    exit();
}

$stmt->bind_param("ii", $user_id, $cake_id);

if ($stmt->execute()) {
    $response = ["success" => true, "message" => "Item added to cart successfully."];
} else {
    error_log("Execute failed: " . $stmt->error);
    $response = ["success" => false, "message" => "Error adding item to cart. Please try again."];
}

$stmt->close();
$conn->close();

echo json_encode($response);
?>