<?php
include 'config.php';
check_role(['student', 'staff']);

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    redirect('orders.php');
}

$order_id = intval($_GET['id']);

// Verify this order belongs to the current user (unless admin)
if ($_SESSION['role'] !== 'admin') {
    $stmt = $conn->prepare("SELECT user_id FROM orders WHERE order_id = ?");
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0 || $result->fetch_assoc()['user_id'] !== $_SESSION['user_id']) {
        redirect('orders.php');
    }
}

// Get order details
$stmt = $conn->prepare("SELECT o.*, u.full_name 
                       FROM orders o 
                       JOIN users u ON o.user_id = u.user_id 
                       WHERE o.order_id = ?");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

// Get order items
$order_items = [];
$stmt = $conn->prepare("SELECT oi.*, mi.name, mi.image_url 
                       FROM order_items oi 
                       JOIN menu_items mi ON oi.item_id = mi.item_id 
                       WHERE oi.order_id = ?");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $order_items[] = $row;
}

// Clear cart if this is from a new order
if (isset($_SESSION['order_success'])) {
    unset($_SESSION['cart']);
    unset($_SESSION['order_success']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation - Canteen Pre-Order System</title>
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
                    <li><a href="menu.php">Menu</a></li>
                    <li><a href="orders.php">My Orders</a></li>
                    <li><a href="logout.php">Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <div class="container">
            <div class="confirmation-card fade-in">
                <div class="confirmation-header">
                    <i class="fas fa-check-circle"></i>
                    <h2>Order Confirmed!</h2>
                    <p>Thank you for your order, <?php echo htmlspecialchars($_SESSION['full_name']); ?></p>
                </div>
                
                <div class="confirmation-details">
                    <div class="detail-item">
                        <span class="detail-label">Order Number:</span>
                        <span class="detail-value">#<?php echo $order_id; ?></span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Pickup Time:</span>
                        <span class="detail-value"><?php echo date('M j, Y g:i A', strtotime($order['pickup_time'])); ?></span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Status:</span>
                        <span class="detail-value status-<?php echo $order['status']; ?>"><?php echo ucfirst($order['status']); ?></span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Total Amount:</span>
                        <span class="detail-value">Rs. <?php echo number_format($order['total_amount'], 2); ?></span>
                    </div>
                </div>
                
                <?php if (!empty($order['special_instructions'])): ?>
                    <div class="special-instructions">
                        <h4>Special Instructions:</h4>
                        <p><?php echo htmlspecialchars($order['special_instructions']); ?></p>
                    </div>
                <?php endif; ?>
                
                <div class="order-items">
                    <h4>Your Order:</h4>
                    <?php foreach ($order_items as $item): ?>
                        <div class="order-item">
                            <div class="item-image">
                                <img src="images/menu/<?php echo htmlspecialchars($item['image_url'] ?? 'default.jpg'); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                            </div>
                            <div class="item-details">
                                <h5><?php echo htmlspecialchars($item['name']); ?></h5>
                                <p>Quantity: <?php echo $item['quantity']; ?></p>
                                <p>Price: Rs. <?php echo number_format($item['price'], 2); ?></p>
                                <?php if (!empty($item['customization'])): ?>
                                    <p>Customization: <?php echo htmlspecialchars($item['customization']); ?></p>
                                <?php endif; ?>
                            </div>
                            <div class="item-total">
                                Rs. <?php echo number_format($item['price'] * $item['quantity'], 2); ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="confirmation-actions">
                    <a href="orders.php" class="btn btn-outline">View All Orders</a>
                    <a href="menu.php" class="btn">Order Again</a>
                </div>
            </div>
        </div>
    </main>

    <?php include 'footer.php'; ?>
    <script src="js/main.js"></script>
    <style>
        .confirmation-card {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 2rem;
            max-width: 800px;
            margin: 2rem auto;
        }
        
        .confirmation-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .confirmation-header i {
            font-size: 4rem;
            color: var(--success-color);
            margin-bottom: 1rem;
        }
        
        .confirmation-header h2 {
            color: var(--success-color);
            margin-bottom: 0.5rem;
        }
        
        .confirmation-details {
            background-color: var(--light-color);
            padding: 1.5rem;
            border-radius: 8px;
            margin-bottom: 2rem;
        }
        
        .detail-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.8rem;
            padding-bottom: 0.8rem;
            border-bottom: 1px solid #eee;
        }
        
        .detail-item:last-child {
            margin-bottom: 0;
            padding-bottom: 0;
            border-bottom: none;
        }
        
        .detail-label {
            font-weight: bold;
            color: var(--dark-color);
        }
        
        .detail-value {
            color: #555;
        }
        
        .status-pending {
            color: #856404;
        }
        
        .status-preparing {
            color: #004085;
        }
        
        .status-ready {
            color: #155724;
        }
        
        .status-completed {
            color: #0c5460;
        }
        
        .special-instructions {
            background-color: #f8f9fa;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 2rem;
        }
        
        .order-items {
            margin-bottom: 2rem;
        }
        
        .order-item {
            display: flex;
            align-items: center;
            padding: 1rem 0;
            border-bottom: 1px solid #eee;
        }
        
        .item-image {
            width: 80px;
            height: 80px;
            margin-right: 1rem;
            border-radius: 8px;
            overflow: hidden;
        }
        
        .item-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .item-details {
            flex: 1;
        }
        
        .item-details h5 {
            margin-bottom: 0.5rem;
            color: var(--dark-color);
        }
        
        .item-total {
            font-weight: bold;
            color: var(--primary-color);
        }
        
        .confirmation-actions {
            display: flex;
            justify-content: center;
            gap: 1rem;
        }
    </style>
</body>
</html>