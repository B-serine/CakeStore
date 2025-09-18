<?php
include("../db.php");
session_name("cakestore_session");
session_start();

$orders = [];

// Check if the user is logged in and is an admin
if (isset($_SESSION["user_id"]) && $_SESSION["user_type"] === 'admin') {
    $sql = "
        SELECT
            o.id,
            o.status,
            u.name AS customer_name,
            c.cake_name AS item_name,
            c.image AS item_image
        FROM orders o
        JOIN users u ON o.customer_id = u.id
        JOIN cake c ON o.item_id = c.cake_id
        ORDER BY o.status DESC, o.id ASC";

    $result = mysqli_query($conn, $sql);
    if (!$result) {
        error_log("Error fetching orders: " . mysqli_error($conn));
        echo "Error: Could not fetch orders.";
    } else {
        while ($row = mysqli_fetch_assoc($result)) {
            $orders[] = $row;
        }
    }
} else {
    // Redirect non-admins or not-logged-in users
    header("Location: ../login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Orders | Admin</title>
    <link rel="icon" type="image/x-icon" href="../assets/images/cake.png">
    <link rel="stylesheet" href="../css/dashboard.css">
    <link rel="stylesheet" href="../css/view_orders.css">
</head>

<body>
    <a href="../logout.php" class="sidebar-link logout-btn">Logout</a>
    <div class="sidebar">
        <h2 class="sidebar-title">Dashboard</h2>
        <ul class="sidebar-list">
            <li class="sidebar-item"><a class="sidebar-link" href="add_item.php">Add Item</a></li>
            <li class="sidebar-item"><a class="sidebar-link" href="view_items.php">View Items</a></li>
            <li class="sidebar-item"><a class="sidebar-link" href="view_orders.php">View Orders</a></li>
        </ul>
        <img src="../assets/images/dash_cake.jpeg" alt="cake" class="dash_img">
    </div>

    <div class="table-container">
        <h2>All Orders</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Customer Name</th>
                    <th>Item</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($orders)): ?>
                    <?php foreach ($orders as $order): ?>
                        <tr class="<?php echo ($order['status'] === 'Ordered') ? 'order-done' : 'order-pending'; ?>">
                            <td data-label="ID"><?php echo htmlspecialchars($order['id']); ?></td>
                            <td data-label="Customer Name"><?php echo htmlspecialchars($order['customer_name']); ?></td>
                            <td data-label="Item" class="item-cell">
                                <img src="../uploads/<?php echo htmlspecialchars($order['item_image']); ?>" alt="<?php echo htmlspecialchars($order['item_name']); ?>">
                                <span><?php echo htmlspecialchars($order['item_name']); ?></span>
                            </td>
                            <td data-label="Status" class="status-cell"><?php echo htmlspecialchars($order['status']); ?></td>
                            <td data-label="Actions">
                                <?php if ($order['status'] === 'pending'): ?>
                                    <button class="action-btn" data-order-id="<?php echo htmlspecialchars($order['id']); ?>">Done</button>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5">No orders found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const actionButtons = document.querySelectorAll('.action-btn');
            actionButtons.forEach(button => {
                button.addEventListener('click', () => {
                    const orderId = button.dataset.orderId;
                    
                    fetch('update_order_status.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({ id: orderId })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert('Order status updated successfully.');
                            window.location.reload(); // Reload the page to show the update
                        } else {
                            alert('Failed to update order status: ' + data.message);
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('An error occurred. Please try again.');
                    });
                });
            });
        });
    </script>
</body>
</html>