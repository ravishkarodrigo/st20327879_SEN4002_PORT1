<?php
include '../config.php';
check_role(['admin']);

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    redirect('orders.php');
}

$order_id = intval($_GET['id']);

// Get order details
$stmt = $conn->prepare("SELECT o.*, u.full_name, u.email 
                       FROM orders o 
                       JOIN users u ON o.user_id = u.user_id 
                       WHERE o.order_id = ?");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if (!$order) {
    redirect('orders.php');
}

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

// Update status if form submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['status'])) {
    $new_status = $_POST['status'];
    $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE order_id = ?");
    $stmt->bind_param("si", $new_status, $order_id);
    $stmt->execute();
    
    // Redirect to prevent form resubmission
    redirect("order_details.php?id=$order_id");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Details - Canteen Pre-Order System</title>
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
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="../logout.php">Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <div class="container">
            <div class="order-details-container mt-4">
                <div class="order-header">
                    <h2>Order #<?php echo $order_id; ?></h2>
                    <div class="order-status <?php echo $order['status']; ?>">
                        <?php echo ucfirst($order['status']); ?>
                    </div>
                </div>
                
                <div class="order-info-grid">
                    <div class="customer-info">
                        <h3>Customer Information</h3>
                        <div class="info-item">
                            <span class="info-label">Name:</span>
                            <span class="info-value"><?php echo htmlspecialchars($order['full_name']); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Email:</span>
                            <span class="info-value"><?php echo htmlspecialchars($order['email']); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Order Date:</span>
                            <span class="info-value"><?php echo date('M j, Y g:i A', strtotime($order['order_date'])); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Pickup Time:</span>
                            <span class="info-value"><?php echo date('M j, Y g:i A', strtotime($order['pickup_time'])); ?></span>
                        </div>
                    </div>
                    
                    <div class="order-summary">
                        <h3>Order Summary</h3>
                        <form action="order_details.php?id=<?php echo $order_id; ?>" method="POST">
                            <div class="form-group">
                                <label for="status">Update Status</label>
                                <select id="status" name="status" class="form-control">
                                    <option value="pending" <?php echo $order['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="preparing" <?php echo $order['status'] === 'preparing' ? 'selected' : ''; ?>>Preparing</option>
                                    <option value="ready" <?php echo $order['status'] === 'ready' ? 'selected' : ''; ?>>Ready</option>
                                    <option value="completed" <?php echo $order['status'] === 'completed' ? 'selected' : ''; ?>>Completed</option>
                                </select>
                            </div>
                            <button type="submit" class="btn">Update Status</button>
                        </form>
                        
                        <?php if (!empty($order['special_instructions'])): ?>
                            <div class="special-instructions">
                                <h4>Special Instructions:</h4>
                                <p><?php echo htmlspecialchars($order['special_instructions']); ?></p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="order-items-list">
                    <h3>Order Items</h3>
                    <table>
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($order_items as $item): ?>
                                <tr>
                                    <td>
                                        <div class="item-info">
                                            <div class="item-image">
                                                <img src="../images/menu/<?php echo htmlspecialchars($item['image_url'] ?? 'default.jpg'); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                                            </div>
                                            <div class="item-details">
                                                <h4><?php echo htmlspecialchars($item['name']); ?></h4>
                                                <?php if (!empty($item['customization'])): ?>
                                                    <p class="customization"><?php echo htmlspecialchars($item['customization']); ?></p>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td>Rs. <?php echo number_format($item['price'], 2); ?></td>
                                    <td><?php echo $item['quantity']; ?></td>
                                    <td>Rs. <?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" class="text-right">Subtotal:</td>
                                <td>Rs. <?php echo number_format($order['total_amount'], 2); ?></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                
                <div class="order-actions">
                    <a href="orders.php" class="btn btn-outline">Back to Orders</a>
                    <button class="btn" onclick="window.print()">Print Order</button>
                </div>
            </div>
        </div>
    </main>

    <?php include '../footer.php'; ?>
    <script src="../js/main.js"></script>
    <style>
        .order-details-container {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 2rem;
        }
        
        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #eee;
        }
        
        .order-status {
            padding: 8px 15px;
            border-radius: 20px;
            font-weight: bold;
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
        
        .order-info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-bottom: 2rem;
        }
        
        .customer-info, .order-summary {
            background-color: var(--light-color);
            padding: 1.5rem;
            border-radius: 8px;
        }
        
        .info-item {
            display: flex;
            margin-bottom: 1rem;
        }
        
        .info-label {
            font-weight: bold;
            width: 120px;
            color: var(--dark-color);
        }
        
        .special-instructions {
            margin-top: 1.5rem;
            padding-top: 1rem;
            border-top: 1px solid #eee;
        }
        
        .order-items-list {
            margin-top: 2rem;
        }
        
        .order-items-list table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .order-items-list th, .order-items-list td {
            padding: 1rem;
            border-bottom: 1px solid #eee;
            text-align: left;
        }
        
        .order-items-list th {
            background-color: var(--light-color);
            font-weight: 600;
        }
        
        .item-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .item-image {
            width: 60px;
            height: 60px;
            border-radius: 8px;
            overflow: hidden;
        }
        
        .item-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .customization {
            font-size: 0.9rem;
            color: #666;
            margin-top: 0.3rem;
        }
        
        .order-items-list tfoot td {
            font-weight: bold;
            text-align: right;
        }
        
        .text-right {
            text-align: right;
        }
        
        .order-actions {
            display: flex;
            justify-content: flex-end;
            gap: 1rem;
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid #eee;
        }
        
        @media (max-width: 768px) {
            .order-info-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</body>
</html>