<?php
include 'config.php';

// Get all active categories
$categories = [];
$stmt = $conn->prepare("SELECT * FROM categories WHERE is_active = TRUE ORDER BY name");
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $categories[$row['category_id']] = $row;
}
// Get all menu items grouped by category
$menuItems = [];
$stmt = $conn->prepare("SELECT * FROM menu_items WHERE is_available = TRUE ORDER BY name");
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $menuItems[$row['category_id']][] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu - Canteen Pre-Order System</title>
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
                    <li><a href="index.php">Home</a></li>
                    <li><a href="menu.php" class="active">Menu</a></li>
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
        <div class="container">
            <h2 class="mt-4">Our Menu</h2>
            <p>Browse our delicious offerings and place your order in advance</p>
            
            <?php foreach ($categories as $categoryId => $category): ?>
                <?php if (!empty($menuItems[$categoryId])): ?>
                    <h3 class="mt-4"><?php echo htmlspecialchars($category['name']); ?></h3>
                    <p><?php echo htmlspecialchars($category['description']); ?></p>
                    
                    <div class="menu-grid">
                        <?php foreach ($menuItems[$categoryId] as $item): ?>
                            <div class="card fade-in">
                                <img src="images/menu/<?php echo htmlspecialchars($item['image_url'] ?? 'default.jpg'); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" class="card-img">
                                <div class="card-body">
                                    <h4 class="card-title"><?php echo htmlspecialchars($item['name']); ?></h4>
                                    <p class="card-text"><?php echo htmlspecialchars($item['description']); ?></p>
                                    <div class="card-price">Rs. <?php echo number_format($item['price'], 2); ?></div>
                                    
                                    <?php if (is_logged_in()): ?>
                                        <button class="btn btn-outline mt-2 add-to-order" 
                                                data-item-id="<?php echo $item['item_id']; ?>"
                                                data-item-name="<?php echo htmlspecialchars($item['name']); ?>"
                                                data-item-price="<?php echo $item['price']; ?>">
                                            Add to Order
                                        </button>
                                    <?php else: ?>
                                        <a href="login.php" class="btn btn-outline mt-2">Login to Order</a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </main>

    <?php include 'footer.php'; ?>
    <script src="js/main.js"></script>
<script>
// Global order items array
let orderItems = [];

function updateCheckoutButton() {
    let existing = document.querySelector('.checkout-btn');
    if (existing) existing.remove();

    if (orderItems.length === 0) return;

    const checkoutBtn = document.createElement('button');
    checkoutBtn.className = 'btn checkout-btn';
    checkoutBtn.textContent = 'Proceed to Checkout (' + orderItems.length + ')';
    checkoutBtn.style.position = 'fixed';
    checkoutBtn.style.bottom = '20px';
    checkoutBtn.style.right = '20px';
    checkoutBtn.style.zIndex = '1000';

    checkoutBtn.addEventListener('click', function() {
        // Redirect to checkout page with cart items
        window.location.href = 'checkout.php?items=' + encodeURIComponent(JSON.stringify(orderItems));
    });

    document.body.appendChild(checkoutBtn);
}

function addToOrder(itemId, itemName, itemPrice) {
    const existing = orderItems.find(i => i.id === parseInt(itemId));
    if (existing) {
        existing.quantity += 1;
    } else {
        orderItems.push({
            id: parseInt(itemId),
            name: itemName,
            price: parseFloat(itemPrice),
            quantity: 1
        });
    }

    showNotification(`Added ${itemName} to your order`);
    updateCheckoutButton();
}

function showNotification(message) {
    const notification = document.createElement('div');
    notification.className = 'notification';
    notification.textContent = message;
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.classList.add('show');
    }, 10);
    
    setTimeout(() => {
        notification.classList.remove('show');
        setTimeout(() => {
            document.body.removeChild(notification);
        }, 300);
    }, 3000);
}

// Initialize event listeners
document.addEventListener('DOMContentLoaded', function() {
    // Add click event to all "Add to Order" buttons
    document.querySelectorAll('.add-to-order').forEach(button => {
        button.addEventListener('click', function() {
            const itemId = this.getAttribute('data-item-id');
            const itemName = this.getAttribute('data-item-name');
            const itemPrice = this.getAttribute('data-item-price');
            
            addToOrder(itemId, itemName, itemPrice);
        });
    });
});
</script>
</body>
</html>