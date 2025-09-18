<?php
include("../db.php");
session_name("cakestore_session");
session_start();


//this is used so that if we type the url of the dashboard in the serc bar can not reach it unless we log it
 if ($_SESSION["user_id"]) {
                    if ($_SESSION["user_type"] === 'admin') {
                       
                    } else if ($_SESSION["user_type"] === 'user') {
                        header("Location: ../home.php");
                        exit();
                    }
                }
                else{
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


</body>
</html>