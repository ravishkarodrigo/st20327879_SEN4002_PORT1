<?php
include '../config.php';
check_role(['admin']);

// Get order statistics
$order_stats = [
    'today' => 0,
    'pending' => 0,
    'preparing' => 0,
    'ready' => 0
];

// Today's orders
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM orders WHERE DATE(order_date) = CURDATE()");
$stmt->execute();
$result = $stmt->get_result();
$order_stats['today'] = $result->fetch_assoc()['count'];

// Pending orders
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM orders WHERE status = 'pending'");
$stmt->execute();
$result = $stmt->get_result();
$order_stats['pending'] = $result->fetch_assoc()['count'];

// Preparing orders
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM orders WHERE status = 'preparing'");
$stmt->execute();
$result = $stmt->get_result();
$order_stats['preparing'] = $result->fetch_assoc()['count'];

// Ready orders
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM orders WHERE status = 'ready'");
$stmt->execute();
$result = $stmt->get_result();
$order_stats['ready'] = $result->fetch_assoc()['count'];

// Recent orders
$recent_orders = [];
$stmt = $conn->prepare("SELECT o.*, u.full_name 
                       FROM orders o 
                       JOIN users u ON o.user_id = u.user_id 
                       ORDER BY o.order_date DESC 
                       LIMIT 5");
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $recent_orders[] = $row;
}

// Popular items
$popular_items = [];
$stmt = $conn->prepare("SELECT mi.name, COUNT(oi.item_id) as order_count 
                       FROM order_items oi 
                       JOIN menu_items mi ON oi.item_id = mi.item_id 
                       GROUP BY oi.item_id 
                       ORDER BY order_count DESC 
                       LIMIT 5");
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $popular_items[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Canteen Pre-Order System</title>
    <link rel="stylesheet" href="../css/style.css">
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
                    <li><a href="../index.php">Home</a></li>
                    <li><a href="../menu.php">Menu</a></li>
                    <li><a href="../orders.php">My Orders</a></li>
                    <li><a href="dashboard.php" class="active">Dashboard</a></li>
                    <li><a href="../logout.php">Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <div class="container">
            <h2 class="mt-4">Admin Dashboard</h2>
            
            <div class="stats-grid mt-3">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-calendar-day"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $order_stats['today']; ?></h3>
                        <p>Today's Orders</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $order_stats['pending']; ?></h3>
                        <p>Pending Orders</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-utensils"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $order_stats['preparing']; ?></h3>
                        <p>Preparing Orders</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $order_stats['ready']; ?></h3>
                        <p>Ready Orders</p>
                    </div>
                </div>
            </div>
            
            <div class="dashboard-grid mt-4">
                <div class="dashboard-card">
                    <h3>Recent Orders</h3>
                    <div class="orders-list">
                        <?php if (empty($recent_orders)): ?>
                            <p>No recent orders found.</p>
                        <?php else: ?>
                            <?php foreach ($recent_orders as $order): ?>
                                <div class="order-item">
                                    <div class="order-info">
                                        <h4>Order #<?php echo $order['order_id']; ?></h4>
                                        <p><?php echo htmlspecialchars($order['full_name']); ?></p>
                                        <p><?php echo date('M j, g:i A', strtotime($order['order_date'])); ?></p>
                                    </div>
                                    <div class="order-status <?php echo $order['status']; ?>">
                                        <?php echo ucfirst($order['status']); ?>
                                    </div>
                                    <a href="order_details.php?id=<?php echo $order['order_id']; ?>" class="btn btn-outline">View</a>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                    <div class="card-footer">
                        <a href="orders.php" class="btn btn-outline">View All Orders</a>
                    </div>
                </div>
                
                <div class="dashboard-card">
                    <h3>Popular Items</h3>
                    <div class="popular-items">
                        <?php if (empty($popular_items)): ?>
                            <p>No popular items data available.</p>
                        <?php else: ?>
                            <ul>
                                <?php foreach ($popular_items as $item): ?>
                                    <li>
                                        <span class="item-name"><?php echo htmlspecialchars($item['name']); ?></span>
                                        <span class="item-count"><?php echo $item['order_count']; ?> orders</span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                    <div class="card-footer">
                        <a href="menu.php" class="btn btn-outline">Manage Menu</a>
                    </div>
                </div>
            </div>
            
            <div class="quick-actions mt-4">
                <h3>Quick Actions</h3>
                <div class="actions-grid">
                    <a href="orders.php?status=pending" class="action-card">
                        <i class="fas fa-clock"></i>
                        <span>Manage Pending Orders</span>
                    </a>
                    <a href="menu.php" class="action-card">
                        <i class="fas fa-utensils"></i>
                        <span>Update Menu</span>
                    </a>

                </div>
            </div>
        </div>
    </main>

    <?php include '../footer.php'; ?>
    <script src="../js/main.js"></script>
    <style>
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
        }
        
        .stat-card {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 1.5rem;
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }
        
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background-color: var(--light-color);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .stat-icon i {
            font-size: 1.5rem;
            color: var(--primary-color);
        }
        
        .stat-info h3 {
            font-size: 1.8rem;
            color: var(--primary-color);
            margin-bottom: 0.3rem;
        }
        
        .stat-info p {
            color: #666;
            font-size: 0.9rem;
        }
        
        .dashboard-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
        }
        
        .dashboard-card {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 1.5rem;
        }
        
        .dashboard-card h3 {
            margin-bottom: 1.5rem;
            color: var(--primary-color);
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }
        
        .orders-list {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }
        
        .order-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem;
            border-radius: 8px;
            background-color: var(--light-color);
        }
        
        .order-info h4 {
            margin-bottom: 0.3rem;
            color: var(--dark-color);
        }
        
        .order-info p {
            font-size: 0.9rem;
            color: #666;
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
        
        .popular-items ul {
            list-style: none;
        }
        
        .popular-items li {
            display: flex;
            justify-content: space-between;
            padding: 0.8rem 0;
            border-bottom: 1px solid #eee;
        }
        
        .item-name {
            font-weight: 500;
        }
        
        .item-count {
            color: var(--primary-color);
            font-weight: bold;
        }
        
        .card-footer {
            margin-top: 1.5rem;
            padding-top: 1rem;
            border-top: 1px solid #eee;
            text-align: center;
        }
        
        .quick-actions {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 1.5rem;
            margin-top: 2rem;
        }
        
        .quick-actions h3 {
            margin-bottom: 1.5rem;
            color: var(--primary-color);
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }
        
        .actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
        }
        
        .action-card {
            background-color: var(--light-color);
            border-radius: 8px;
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            transition: all 0.3s ease;
            color: var(--dark-color);
        }
        
        .action-card:hover {
            background-color: var(--primary-color);
            color: white;
            transform: translateY(-5px);
        }
        
        .action-card i {
            font-size: 2rem;
            margin-bottom: 1rem;
        }
        
        @media (max-width: 768px) {
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</body>
</html>