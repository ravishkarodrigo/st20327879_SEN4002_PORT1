<?php
include 'config.php';
check_role(['student', 'staff', 'admin']);

// Get user's orders with proper error handling
try {
    $stmt = $conn->prepare("SELECT o.*, 
                           (SELECT COUNT(*) FROM order_items oi WHERE oi.order_id = o.order_id) as item_count
                           FROM orders o 
                           WHERE o.user_id = ? 
                           ORDER BY o.order_date DESC");
    $stmt->bind_param("i", $_SESSION['user_id']);
    
    if (!$stmt->execute()) {
        throw new Exception("Failed to fetch orders");
    }
    
    $result = $stmt->get_result();
    $orders = [];
    while ($row = $result->fetch_assoc()) {
        $orders[] = $row;
    }
} catch (Exception $e) {
    $error = "Error: " . $e->getMessage();
    $orders = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - Canteen Pre-Order System</title>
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
                    <li><a href="orders.php" class="active">My Orders</a></li>
                    <?php if ($_SESSION['role'] === 'admin'): ?>
                        <li><a href="admin/dashboard.php">Dashboard</a></li>
                    <?php endif; ?>
                    <li><a href="logout.php">Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <main>
        <div class="container">
            <h2 class="mt-4">My Orders</h2>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if (empty($orders)): ?>
                <div class="alert alert-info mt-3">You haven't placed any orders yet. <a href="menu.php">Browse our menu</a> to get started.</div>
            <?php else: ?>
                <div class="orders-list mt-3">
                    <?php foreach ($orders as $order): ?>
                        <div class="card fade-in mb-3">
                            <div class="card-body">
                                <div class="order-header">
                                    <h4>Order #<?php echo $order['order_id']; ?></h4>
                                    <div class="order-status <?php echo $order['status']; ?>">
                                        <?php echo ucfirst($order['status']); ?>
                                    </div>
                                </div>
                                
                                <div class="order-details">
                                    <p><strong>Order Date:</strong> <?php echo date('M j, Y g:i A', strtotime($order['order_date'])); ?></p>
                                    <p><strong>Pickup Time:</strong> <?php echo date('M j, Y g:i A', strtotime($order['pickup_time'])); ?></p>
                                    <p><strong>Items:</strong> <?php echo $order['item_count']; ?></p>
                                    <p><strong>Total:</strong> Rs.<?php echo number_format($order['total_amount'], 2); ?></p>
                                </div>
                                
                                
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </main>
    <?php include 'footer.php'; ?>
    <script src="js/main.js"></script>
    <style>
        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }
        .order-status {
            padding: 5px 10px;
            border-radius: 5px;
            font-weight: bold;
            font-size: 0.9rem;
        }
        .order-status.pending {
            background-color: #fff3cd;
            color: #856404;
        }
        .order-status.preparing {
            background-color: #cce5ff;
            color: #004085;
        }
        .order-status.ready {
            background-color: #d4edda;
            color: #155724;
        }
        .order-status.completed {
            background-color: #d1ecf1;
            color: #0c5460;
        }
        .order-details {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 1rem;
        }
    </style>
</body>
</html>