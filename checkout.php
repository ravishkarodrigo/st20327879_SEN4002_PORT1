<?php
include 'config.php';
check_role(['student', 'staff']);

// Get cart items from URL parameter
$cart_items = [];
if (isset($_GET['items'])) {
    $cart_items = json_decode(urldecode($_GET['items']), true);
}

if (empty($cart_items)) {
    redirect('menu.php');
}

// Calculate total
$total_amount = 0;
foreach ($cart_items as $item) {
    $total_amount += $item['price'] * $item['quantity'];
}

// Get available time slots
$time_slots = [];
$stmt = $conn->prepare("SELECT * FROM time_slots WHERE is_available = TRUE ORDER BY start_time");
if ($stmt) {
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $time_slots[] = $row;
    }
}

// Process checkout
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pickup_time = $_POST['pickup_time'];
    $special_instructions = trim($_POST['special_instructions'] ?? '');
    
    // Start transaction
    $conn->begin_transaction();
    
    try {
        // Insert order
        $stmt = $conn->prepare("INSERT INTO orders (user_id, order_date, pickup_time, total_amount, special_instructions, status) 
                              VALUES (?, NOW(), ?, ?, ?, 'pending')");
        $stmt->bind_param("isds", $_SESSION['user_id'], $pickup_time, $total_amount, $special_instructions);
        
        if (!$stmt->execute()) {
            throw new Exception("Failed to create order: " . $conn->error);
        }
        
        $order_id = $conn->insert_id;
        
        // Insert order items
        $stmt_item = $conn->prepare("INSERT INTO order_items (order_id, item_id, quantity, price) 
                                   VALUES (?, ?, ?, ?)");
        
        foreach ($cart_items as $item) {
            $stmt_item->bind_param("iiid", $order_id, $item['id'], $item['quantity'], $item['price']);
            if (!$stmt_item->execute()) {
                throw new Exception("Failed to add order items: " . $conn->error);
            }
        }
        
        // Commit transaction
        $conn->commit();
        
        // Redirect to confirmation page
        $_SESSION['order_success'] = true;
        redirect("order_confirmation.php?id=$order_id");
        
    } catch (Exception $e) {
        // Rollback transaction on error
        $conn->rollback();
        $error = "Order failed: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Canteen Pre-Order System</title>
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
            <h2 class="mt-4">Checkout</h2>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <div class="checkout-container mt-3">
                <div class="order-summary">
                    <h3>Order Summary</h3>
                    
                    <?php foreach ($cart_items as $item): ?>
                        <div class="order-item">
                            <div>
                                <h4><?php echo htmlspecialchars($item['name']); ?></h4>
                                <p>Quantity: <?php echo $item['quantity']; ?></p>
                                <p>Price: Rs. <?php echo number_format($item['price'], 2); ?> each</p>
                            </div>
                            <div class="item-price">
                                Rs. <?php echo number_format($item['price'] * $item['quantity'], 2); ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    
                    <div class="order-total">
                        <span>Total Amount:</span>
                        <span>Rs. <?php echo number_format($total_amount, 2); ?></span>
                    </div>
                </div>
                
                <div class="checkout-form">
                    <h3>Select Pickup Time</h3>
                    
                    <form action="checkout.php?items=<?php echo urlencode(json_encode($cart_items)); ?>" method="POST">
                        <div class="form-group">
                            <label for="pickup_time">Pickup Time</label>
                            <select id="pickup_time" name="pickup_time" class="form-control" required>
                                <option value="">Select a time slot</option>
                                <?php foreach ($time_slots as $slot): ?>
                                    <?php
                                    $start_time = date('g:i A', strtotime($slot['start_time']));
                                    $end_time = date('g:i A', strtotime($slot['end_time']));
                                    $slot_value = date('Y-m-d H:i:s', strtotime($slot['start_time']));
                                    ?>
                                    <option value="<?php echo $slot_value; ?>">
                                        <?php echo $start_time; ?> - <?php echo $end_time; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="special_instructions">Special Instructions (Optional)</label>
                            <textarea id="special_instructions" name="special_instructions" class="form-control" rows="3"></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-block mt-3">Place Order</button>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <?php include 'footer.php'; ?>
</body>
</html>