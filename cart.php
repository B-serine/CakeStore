<?php
include("db.php");
session_name("cakestore_session");
session_start();

$is_logged_in = isset($_SESSION["user_id"]);
$user_id = $_SESSION["user_id"] ?? null;

if (!$is_logged_in) {
    header("Location: login.php");
    exit();
}

$cart_items = [];
$total_price = 0;

// Fetch pending orders for the logged-in user using foreign keys
$sql = "
    SELECT 
        o.id,
        c.image, 
        c.price, 
        c.flavor, 
        c.category, 
        c.cake_name AS item_name
    FROM orders o
    JOIN cake c ON o.item_id = c.cake_id
    WHERE o.customer_id = ? AND o.status = 'Pending'
";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $cart_items[] = $row;
        $total_price += $row['price'];
    }
} else {
    error_log("Error fetching cart items: " . $stmt->error);
}
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Cart | Cake Pop Shop</title>
    <link rel="icon" type="image/x-icon" href="assets/images/cake.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/home.css">
    <link rel="stylesheet" href="css/cart.css">
</head>

<body>
     <nav class="navbar">
        <a href="home.php" class="nav-logo">Cake Pop Shop</a>
        <button class="menu-toggle" id="menu-toggle" aria-label="Toggle navigation menu">
            <span class="bar"></span>
            <span class="bar"></span>
            <span class="bar"></span>
        </button>
        <ul class="nav-links" id="nav-links">
            <li><a href="home.php">Home</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="cart.php">Cart</a></li>
            <?php if ($is_logged_in): ?>
                <li><a href="logout.php">Logout</a></li>
            <?php else: ?>
                <li><a href="login.php">Login</a></li>
            <?php endif; ?>
        </ul>
    </nav>

    <main class="main-content">
        <section class="cart-section">
            <h2 class="cart_title">My Cart</h2>
            <div class="cart-items-container">
                <?php if (!empty($cart_items)): ?>
                    <?php foreach ($cart_items as $item): ?>
                        <div class="cart-item-card" data-order-id="<?php echo htmlspecialchars($item['id']); ?>">
                            <img src="uploads/<?php echo htmlspecialchars($item['image']); ?>"
                                alt="<?php echo htmlspecialchars($item['item_name']); ?>" class="cart-item-image">
                            <div class="item-details">
                                <h3 class="item-name"><?php echo htmlspecialchars($item['item_name']); ?></h3>
                                <p class="item-flavor"><strong>Flavor:</strong> <?php echo htmlspecialchars($item['flavor']); ?></p>
                                <p class="item-price"><strong>Price:</strong> $<?php echo htmlspecialchars(number_format($item['price'], 2)); ?></p>
                                <button class="remove-item-btn">Remove</button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    <div class="cart-summary-card">
                        <h3 class="cart-total">Cart Total: $<?php echo htmlspecialchars(number_format($total_price, 2)); ?></h3>
                    </div>
                <?php else: ?>
                    <p class="empty-cart-message">Your cart is empty.</p>
                <?php endif; ?>
            </div>
        </section>
    </main>
</body>
</html>