
<?php
include("db.php");
session_name("cakestore_session");
session_start();

$is_logged_in = isset($_SESSION["user_id"]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Cake Pop Shop</title>
    <link rel="icon" type="image/x-icon" href="assets/images/cake.png">
    <link rel="stylesheet" href="css/home.css"> <!-- Re-use your home.css for global styles like navbar -->
    <link rel="stylesheet" href="css/about.css"> <!-- New CSS file for About page specific styles -->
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
            <li><a href="#cart.php">Cart</a></li>
            <?php if ($is_logged_in): ?>
                <li><a href="logout.php">Logout</a></li>
            <?php else: ?>
                <li><a href="login.php">Login</a></li>
            <?php endif; ?>
        </ul>
    </nav>

    <main class="about-content">
        <section class="about-hero">
            <div class="hero-text">
                <h1 class="hero-title">Our Sweet Story 🌸</h1>
                <p class="hero-description">
                    At Cake Pop Shop, we believe every moment deserves a touch of sweetness. 
                    From humble beginnings, we've poured our hearts into creating delightful cakes 
                    that bring joy to celebrations big and small.
                </p>
            </div>
            <img src="assets/images/store.jpeg" alt="store" class="hero-image">
        </section>

        <section class="about-section">
            <h2 class="section-title">Our Philosophy</h2>
            <div class="section-body">
                <img src="assets/images/baker.jpeg" alt="baker" class="section-image">
                <div class="text-block">
                    <p>
                        We are passionate about baking with the finest ingredients and a sprinkle of magic. 
                        Each cake is crafted with precision and creativity, ensuring not just a treat for the taste buds, 
                        but a feast for the eyes. We love experimenting with new flavors and designs, 
                        always aiming to exceed your expectations.
                    </p>
                    <p>
                        Our commitment extends beyond just cakes; it's about creating memories. 
                        We pride ourselves on personalized service, working closely with you to design 
                        the perfect centerpiece for your special occasion.
                    </p>
                </div>
                
            </div>
        </section>

        <section class="about-section reverse-layout">
            <h2 class="section-title">The Journey Begins...</h2>
            <div class="section-body">
                <img src="assets/images/cakes.jpeg" alt="cakes" class="section-image">
                <div class="text-block">
                    <p>
                        It all started in a cozy home kitchen with a dream to share the love of baking. 
                        What began as a small passion project quickly grew, thanks to the wonderful support 
                        of our community. Every challenge became an opportunity to learn and grow, 
                        and every smile from a happy customer fueled our dedication.
                    </p>
                    <p>
                        Today, Cake Pop Shop continues to flourish, still holding onto the values of homemade goodness, 
                        artistic flair, and heartfelt service that inspired us from day one.
                    </p>
                </div>
            </div>
        </section>

        <section class="about-section">
            <h2 class="section-title">Meet Our Bakers! 💖</h2>
            <div class="section-body">
                <div class="text-block">
                    <p>
                        Behind every delicious creation is a team of dedicated bakers and decorators 
                        who share a deep love for pastries. We're a family of artists, each bringing unique 
                        skills and a shared commitment to perfection.
                    </p>
                    <p>
                        We believe that the best cakes are made with passion and a lot of fun! Come visit us 
                        and discover the magic firsthand.
                    </p>
                </div>
                <img src="assets/images/bakers.jpeg" alt="Our Team" class="section-image">
            </div>
        </section>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const menuToggle = document.getElementById('menu-toggle');
            const navLinks = document.getElementById('nav-links');

            menuToggle.addEventListener('click', function() {
                menuToggle.classList.toggle('active');
                navLinks.classList.toggle('active');
            });
        });
    </script>
</body>
</html>