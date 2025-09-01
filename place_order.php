<?php
include 'config.php';

if (!is_logged_in()) {
    redirect('login.php');
}

// Read JSON from JS
$data = json_decode(file_get_contents('php://input'), true);

if (!$data || !isset($data['items']) || empty($data['items'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid order data']);
    exit;
}

$user_id = $_SESSION['user_id'];
$total_amount = 0;
foreach ($data['items'] as $item) {
    $total_amount += $item['price'] * $item['quantity'];
}

// Default pickup time: 30 mins from now
$pickup_time = date('Y-m-d H:i:s', strtotime('+30 minutes'));

// Insert into orders table
$stmt = $conn->prepare("INSERT INTO orders (user_id, order_date, pickup_time, total_amount, status) VALUES (?, NOW(), ?, ?, 'pending')");
$stmt->bind_param("isd", $user_id, $pickup_time, $total_amount);
$stmt->execute();
$order_id = $stmt->insert_id;

// Insert into order_items
$stmt_item = $conn->prepare("INSERT INTO order_items (order_id, item_id, quantity) VALUES (?, ?, ?)");
foreach ($data['items'] as $item) {
    $stmt_item->bind_param("iii", $order_id, $item['id'], $item['quantity']);
    $stmt_item->execute();
}

echo json_encode(['success' => true, 'message' => 'Order placed successfully']);
?>
