<?php
include("../db.php");
session_name("cakestore_session");
session_start();

$cakes = [];
//this is used so that if we type the url of the dashboard in the serc bar can not reach it unless we log it
if ($_SESSION["user_id"]) {
    if ($_SESSION["user_type"] === 'admin') {
        $sql = "SELECT `cake_id`, `cake_name`, `flavor`, `category`, `image`, `price`, `description` FROM `cake`";
        $result = mysqli_query($conn, $sql);
        if (!$result) {
            echo "Error ! : {$conn->error}";
        } else {
            while ($row = mysqli_fetch_assoc($result)) {
                $cakes[] = $row;
            }

        }
    } else if ($_SESSION["user_type"] === 'user') {
        header("Location: ../home.php");
        exit();
    }
} else {
    header("Location: ../login.php");

}

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cake Pop Shop</title>
    <link rel="icon" type="image/x-icon" href="../assets/images/cake.png">
    <link rel="stylesheet" href="../css/dashboard.css">
    <link rel="stylesheet" href="../css/view_items.css">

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
        <h2>All Cakes</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Flavor</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Description</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (!empty($cakes)) {
                    foreach ($cakes as $cake) {
                        echo "<tr>";
                        echo "<td data-label='ID'>" . htmlspecialchars($cake['cake_id']) . "</td>";
                        echo "<td data-label='Image'><img src='../uploads/" . htmlspecialchars($cake['image']) . "' alt='" . htmlspecialchars($cake['cake_name']) . "'></td>";
                        echo "<td data-label='Name'>" . htmlspecialchars($cake['cake_name']) . "</td>";
                        echo "<td data-label='Flavor'>" . htmlspecialchars($cake['flavor']) . "</td>";
                        echo "<td data-label='Category'>" . htmlspecialchars($cake['category']) . "</td>";
                        echo "<td data-label='Price'>$" . htmlspecialchars(number_format($cake['price'], 2)) . "</td>";
                        echo "<td data-label='Description'>" . htmlspecialchars($cake['description']) . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='7'>No cakes found in the database.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

</html>