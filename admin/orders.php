<?php
include '../config.php';
check_role(['admin']);

// Get status filter
$status_filter = isset($_GET['status']) ? $_GET['status'] : 'all';
$status_where = '';
if (in_array($status_filter, ['pending', 'preparing', 'ready', 'completed'])) {
    $status_where = "WHERE o.status = '$status_filter'";
}

// Get orders
$orders = [];
$query = "SELECT o.*, u.full_name 
          FROM orders o 
          JOIN users u ON o.user_id = u.user_id 
          $status_where
          ORDER BY o.order_date DESC";
$result = $conn->query($query);
while ($row = $result->fetch_assoc()) {
    $orders[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Management - Canteen Pre-Order System</title>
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
            <h2 class="mt-4">Order Management</h2>
            
            <div class="filters mt-3">
                <div class="filter-buttons">
                    <a href="orders.php" class="btn <?php echo $status_filter === 'all' ? '' : 'btn-outline'; ?>">All Orders</a>
                    <a href="orders.php?status=pending" class="btn <?php echo $status_filter === 'pending' ? '' : 'btn-outline'; ?>">Pending</a>
                    <a href="orders.php?status=preparing" class="btn <?php echo $status_filter === 'preparing' ? '' : 'btn-outline'; ?>">Preparing</a>
                    <a href="orders.php?status=ready" class="btn <?php echo $status_filter === 'ready' ? '' : 'btn-outline'; ?>">Ready</a>
                    <a href="orders.php?status=completed" class="btn <?php echo $status_filter === 'completed' ? '' : 'btn-outline'; ?>">Completed</a>
                </div>
            </div>
            
            <div class="orders-table mt-3">
                <?php if (empty($orders)): ?>
                    <div class="alert alert-info">No orders found.</div>
                <?php else: ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Order Date</th>
                                <th>Pickup Time</th>
                                <th>Status</th>
                                <th>Total</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orders as $order): ?>
                                <tr>
                                    <td>#<?php echo $order['order_id']; ?></td>
                                    <td><?php echo htmlspecialchars($order['full_name']); ?></td>
                                    <td><?php echo date('M j, g:i A', strtotime($order['order_date'])); ?></td>
                                    <td><?php echo date('M j, g:i A', strtotime($order['pickup_time'])); ?></td>
                                    <td>
                                        <span class="status-badge <?php echo $order['status']; ?>">
                                            <?php echo ucfirst($order['status']); ?>
                                        </span>
                                    </td>
                                    <td>Rs. <?php echo number_format($order['total_amount'], 2); ?></td>
                                    <td>
                                        <a href="order_details.php?id=<?php echo $order['order_id']; ?>" class="btn btn-sm">View</a>
                                        <div class="status-dropdown">
                                            <button class="btn btn-sm btn-outline dropdown-toggle">Update</button>
                                            <div class="dropdown-menu">
                                                <a href="update_order_status.php?id=<?php echo $order['order_id']; ?>&status=pending">Pending</a>
                                                <a href="update_order_status.php?id=<?php echo $order['order_id']; ?>&status=preparing">Preparing</a>
                                                <a href="update_order_status.php?id=<?php echo $order['order_id']; ?>&status=ready">Ready</a>
                                                <a href="update_order_status.php?id=<?php echo $order['order_id']; ?>&status=completed">Completed</a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <?php include '../footer.php'; ?>
    <script src="../js/main.js"></script>
    <style>
        .filters {
            background-color: white;
            padding: 1rem;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }
        
        .filter-buttons {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }
        
        .orders-table {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            overflow-x: auto;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th, td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        
        th {
            background-color: var(--light-color);
            font-weight: 600;
            color: var(--dark-color);
        }
        
        tr:hover {
            background-color: #f9f9f9;
        }
        
        .status-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        
        .status-badge.pending {
            background-color: #fff3cd;
            color: #856404;
        }
        
        .status-badge.preparing {
            background-color: #cce5ff;
            color: #004085;
        }
        
        .status-badge.ready {
            background-color: #d4edda;
            color: #155724;
        }
        
        .status-badge.completed {
            background-color: #d1ecf1;
            color: #0c5460;
        }
        
        .btn-sm {
            padding: 5px 10px;
            font-size: 0.8rem;
        }
        
        .status-dropdown {
            position: relative;
            display: inline-block;
        }
        
        .dropdown-menu {
            display: none;
            position: absolute;
            background-color: white;
            min-width: 120px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 5px;
            z-index: 1;
        }
        
        .dropdown-menu a {
            color: var(--dark-color);
            padding: 8px 12px;
            text-decoration: none;
            display: block;
            font-size: 0.9rem;
        }
        
        .dropdown-menu a:hover {
            background-color: var(--light-color);
        }
        
        .status-dropdown:hover .dropdown-menu {
            display: block;
        }
    </style>
</body>
</html>