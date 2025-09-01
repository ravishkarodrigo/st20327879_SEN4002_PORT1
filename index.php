<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Canteen Pre-Order System</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <header>
        <div class="container">
            <div class="logo">
                <h1><i class="fas fa-utensils"></i> Campus Canteen</h1>
            </div>
            <nav>
                <ul>
                    <li><a href="index.php" class="active">Home</a></li>
                    <li><a href="menu.php">Menu</a></li>
                    <?php if (is_logged_in()): ?>
                        <li><a href="orders.php">My Orders</a></li>
                        <?php if ($_SESSION['role'] === 'admin'): ?>
                            <li><a href="admin/dashboard.php">Dashboard</a></li>
                        <?php endif; ?>
                        <li><a href="logout.php">Logout</a></li>
                    <?php else: ?>
                        <li><a href="login.php">Login</a></li>
                        <li><a href="register.php">Register</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <section class="hero">
            <div class="container">
                <div class="hero-content">
                    <h2>Order Your Food in Advance</h2>
                    <p>Skip the lines and save time with our convenient pre-order system</p>
                    <?php if (!is_logged_in()): ?>
                        <a href="register.php" class="btn">Get Started</a>
                    <?php else: ?>
                        <a href="menu.php" class="btn">Order Now</a>
                    <?php endif; ?>
                </div>
                <div class="hero-image">
                    <img src="images/food_delivery.png" alt="Food delivery">
                </div>
            </div>
        </section>

        <section class="features">
            <div class="container">
                <h2>Why Use Our System?</h2>
                <div class="features-grid">
                    <div class="feature-card">
                        <i class="fas fa-clock"></i>
                        <h3>Save Time</h3>
                        <p>No more waiting in long queues during peak hours.</p>
                    </div>
                    <div class="feature-card">
                        <i class="fas fa-mobile-alt"></i>
                        <h3>Easy Ordering</h3>
                        <p>Place orders from your phone or computer anytime.</p>
                    </div>
                    <div class="feature-card">
                        <i class="fas fa-bell"></i>
                        <h3>Get Notified</h3>
                        <p>Receive alerts when your order is ready for pickup.</p>
                    </div>
                    <div class="feature-card">
                        <i class="fas fa-check-circle"></i>
                        <h3>Accurate Orders</h3>
                        <p>Eliminate order mistakes with our digital system.</p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>About Us</h3>
                    <p>Our canteen pre-order system makes campus dining more convenient for students and staff.</p>
                </div>
                <div class="footer-section">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="menu.php">Menu</a></li>
                        <li><a href="login.php">Login</a></li>
                        <li><a href="register.php">Register</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Contact</h3>
                    <p><i class="fas fa-envelope"></i> canteen@university.edu</p>
                    <p><i class="fas fa-phone"></i> +94 610 7547</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> Campus Canteen Pre-Order System. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="js/main.js"></script>
</body>
</html>