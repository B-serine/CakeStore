<?php
include("db.php");
session_name("cakestore_session");
session_start();

$is_logged_in = isset($_SESSION["user_id"]);
$cakes_by_category = [
    'wedding' => [],
    'kids' => [],
    'one-layer' => []
];
$sql = "SELECT `cake_id`, `cake_name`, `flavor`, `category`, `image`, `price`, `description` FROM `cake` ORDER BY `category`, `cake_name`";
$result = mysqli_query($conn, $sql);

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $category = strtolower($row['category']);
        if (array_key_exists($category, $cakes_by_category)) {
            $cakes_by_category[$category][] = $row;
        }
    }
} else {
    error_log("Error fetching cakes: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cake Pop Shop</title>
    <link rel="icon" type="image/x-icon" href="assets/images/cake.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/home.css">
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
        <?php foreach ($cakes_by_category as $category_name => $cakes): ?>
            <section class="cake-category-section">
                <h2 class="category-title"><?php echo htmlspecialchars(ucwords($category_name)); ?> Cakes</h2>
                <div class="cake-cards-container">
                    <?php if (!empty($cakes)): ?>
                        <?php foreach ($cakes as $cake): ?>
                            <div class="cake-card">
                                <img src="uploads/<?php echo htmlspecialchars($cake['image']); ?>"
    alt="<?php echo htmlspecialchars($cake['cake_name']); ?>" 
    class="cake-image"
    data-cake-id="<?php echo htmlspecialchars($cake['cake_id']); ?>"
    data-cake-name="<?php echo htmlspecialchars($cake['cake_name']); ?>" 
    data-cake-flavor="<?php echo htmlspecialchars($cake['flavor']); ?>"
    data-cake-category="<?php echo htmlspecialchars($cake['category']); ?>"
    data-cake-image="uploads/<?php echo htmlspecialchars($cake['image']); ?>"
    data-cake-price="<?php echo htmlspecialchars(number_format($cake['price'], 2)); ?>"
    data-cake-description="<?php echo htmlspecialchars($cake['description']); ?>">
                                <div class="card-details">
                                    <h3 class="cake-name"><?php echo htmlspecialchars($cake['cake_name']); ?></h3>
                                    <div class="card-bottom">
                                        <p class="cake-price">$<?php echo htmlspecialchars(number_format($cake['price'], 2)); ?></p>

                                        <button class="add-to-cart-btn" aria-label="Add to cart"><i
                                                class="fas fa-shopping-cart"></i></button>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="no-cakes-message">No <?php echo htmlspecialchars($category_name); ?> cakes available yet.</p>
                    <?php endif; ?>
                </div>
            </section>
        <?php endforeach; ?>
    </main>

    <div id="cake-modal" class="modal">
        <div class="modal-content">
            <span class="close-btn">&times;</span>
            <div class="modal-body">
                <img id="modal-image" src="" alt="Cake Image">
                <div class="modal-text">
                    <h3 id="modal-name"></h3>
                    <p><strong>Flavor:</strong> <span id="modal-flavor"></span></p>
                    <p><strong>Category:</strong> <span id="modal-category"></span></p>
                    <p><strong>Price:</strong> <span id="modal-price"></span></p>
                    <p><strong>Description:</strong> <span id="modal-description"></span></p>
                </div>
            </div>
        </div>
    </div>


    <!-- ========JAVA SCRIPT======= -->

    <script>
        document.addEventListener('DOMContentLoaded', function () {
    // Define the isLoggedIn variable inside the DOMContentLoaded scope
    const isLoggedIn = <?php echo json_encode($is_logged_in); ?>;

    // Navbar toggle script
    const menuToggle = document.getElementById('menu-toggle');
    const navLinks = document.getElementById('nav-links');

    menuToggle.addEventListener('click', function () {
        menuToggle.classList.toggle('active');
        navLinks.classList.toggle('active');
    });

    // Modal functionality script
    const cakeImages = document.querySelectorAll('.cake-image');
    const modal = document.getElementById('cake-modal');
    const closeModalBtn = document.querySelector('.close-btn');

    cakeImages.forEach(image => {
        image.addEventListener('click', function () {
            const cakeName = this.getAttribute('data-cake-name');
            const cakeFlavor = this.getAttribute('data-cake-flavor');
            const cakeCategory = this.getAttribute('data-cake-category');
            const cakeImage = this.getAttribute('data-cake-image');
            const cakePrice = this.getAttribute('data-cake-price');
            const cakeDescription = this.getAttribute('data-cake-description');

            document.getElementById('modal-name').textContent = cakeName;
            document.getElementById('modal-flavor').textContent = cakeFlavor;
            document.getElementById('modal-category').textContent = cakeCategory;
            document.getElementById('modal-image').src = cakeImage;
            document.getElementById('modal-price').textContent = `$${cakePrice}`;
            document.getElementById('modal-description').textContent = cakeDescription;

            modal.style.display = 'block';
            document.body.style.overflow = 'hidden'; // Prevent scrolling
        });
    });

    closeModalBtn.addEventListener('click', function () {
        modal.style.display = 'none';
        document.body.style.overflow = 'auto'; // Re-enable scrolling
    });

    window.addEventListener('click', function (event) {
        if (event.target === modal) {
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }
    });

    // Add-to-cart button functionality
    const addToCartButtons = document.querySelectorAll('.add-to-cart-btn');

    addToCartButtons.forEach(button => {
        button.addEventListener('click', function(event) {
            event.preventDefault();
            
            if (isLoggedIn) {
                const cakeCard = button.closest('.cake-card');
                const cakeImage = cakeCard.querySelector('.cake-image');

                const cakeId = cakeImage.getAttribute('data-cake-id');
                const cakeName = cakeImage.getAttribute('data-cake-name');
                
                fetch('add_to_cart.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ 
                        cake_id: cakeId,
                        cake_name: cakeName
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Cake added to cart!');
                    } else {
                        alert('Error adding to cart: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred. Please try again.');
                });
            } else {
                window.location.href = 'login.php';
            }
        });
    });
});
    </script>
</body>

</html>