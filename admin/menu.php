<?php
include '../config.php';
check_role(['admin']);

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_item'])) {
        // Add new menu item
        $category_id = intval($_POST['category_id']);
        $name = trim($_POST['name']);
        $description = trim($_POST['description']);
        $price = floatval($_POST['price']);
        $is_available = isset($_POST['is_available']) ? 1 : 0;
        
        // Handle image upload
        $image_url = 'default.jpg';
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = '../images/menu/';
            $file_name = uniqid() . '_' . basename($_FILES['image']['name']);
            $target_file = $upload_dir . $file_name;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
                $image_url = $file_name;
            }
        }
        
        $stmt = $conn->prepare("INSERT INTO menu_items (category_id, name, description, price, image_url, is_available) 
                               VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("issdsi", $category_id, $name, $description, $price, $image_url, $is_available);
        $stmt->execute();
    } elseif (isset($_POST['update_item'])) {
        // Update menu item
        $item_id = intval($_POST['item_id']);
        $category_id = intval($_POST['category_id']);
        $name = trim($_POST['name']);
        $description = trim($_POST['description']);
        $price = floatval($_POST['price']);
        $is_available = isset($_POST['is_available']) ? 1 : 0;
        
        // Handle image upload if a new image was provided
        $image_url = $_POST['current_image'];
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = '../images/menu/';
            $file_name = uniqid() . '_' . basename($_FILES['image']['name']);
            $target_file = $upload_dir . $file_name;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
                // Delete old image if it's not the default
                if ($image_url !== 'default.jpg') {
                    @unlink($upload_dir . $image_url);
                }
                $image_url = $file_name;
            }
        }
        
        $stmt = $conn->prepare("UPDATE menu_items 
                               SET category_id = ?, name = ?, description = ?, price = ?, image_url = ?, is_available = ? 
                               WHERE item_id = ?");
        $stmt->bind_param("issdsii", $category_id, $name, $description, $price, $image_url, $is_available, $item_id);
        $stmt->execute();
    } elseif (isset($_POST['delete_item'])) {
        // Delete menu item
        $item_id = intval($_POST['item_id']);
        $image_url = $_POST['current_image'];
        
        // Delete the image file if it's not the default
        if ($image_url !== 'default.jpg') {
            @unlink('../images/menu/' . $image_url);
        }
        
        $stmt = $conn->prepare("DELETE FROM menu_items WHERE item_id = ?");
        $stmt->bind_param("i", $item_id);
        $stmt->execute();
    }
    
    // Redirect to prevent form resubmission
    redirect('menu.php');
}

// Get all categories
$categories = [];
$stmt = $conn->prepare("SELECT * FROM categories ORDER BY name");
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $categories[] = $row;
}

// Get all menu items
$menu_items = [];
$stmt = $conn->prepare("SELECT mi.*, c.name as category_name 
                       FROM menu_items mi 
                       JOIN categories c ON mi.category_id = c.category_id 
                       ORDER BY c.name, mi.name");
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $menu_items[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Management - Canteen Pre-Order System</title>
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
            <h2 class="mt-4">Menu Management</h2>
            
            <div class="admin-tabs mt-3">
                <button class="tab-btn active" data-tab="menu-items">Menu Items</button>
                <button class="tab-btn" data-tab="add-item">Add New Item</button>
                <button class="tab-btn" data-tab="categories">Categories</button>
            </div>
            
            <div class="tab-content active" id="menu-items">
                <div class="menu-items-table mt-3">
                    <?php if (empty($menu_items)): ?>
                        <div class="alert alert-info">No menu items found.</div>
                    <?php else: ?>
                        <table>
                            <thead>
                                <tr>
                                    <th>Image</th>
                                    <th>Name</th>
                                    <th>Category</th>
                                    <th>Description</th>
                                    <th>Price</th>
                                    <th>Available</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($menu_items as $item): ?>
                                    <tr>
                                        <td>
                                            <div class="item-image">
                                                <img src="../images/menu/<?php echo htmlspecialchars($item['image_url']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                                            </div>
                                        </td>
                                        <td><?php echo htmlspecialchars($item['name']); ?></td>
                                        <td><?php echo htmlspecialchars($item['category_name']); ?></td>
                                        <td><?php echo htmlspecialchars($item['description']); ?></td>
                                        <td>Rs. <?php echo number_format($item['price'], 2); ?></td>
                                        <td>
                                            <?php if ($item['is_available']): ?>
                                                <span class="badge available">Yes</span>
                                            <?php else: ?>
                                                <span class="badge unavailable">No</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <button class="btn btn-sm edit-item" data-item-id="<?php echo $item['item_id']; ?>">Edit</button>
                                            <button class="btn btn-sm btn-outline delete-item" data-item-id="<?php echo $item['item_id']; ?>">Delete</button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="tab-content" id="add-item">
                <div class="add-item-form mt-3">
                    <h3>Add New Menu Item</h3>
                    <form action="menu.php" method="POST" enctype="multipart/form-data">
                        <div class="form-group">
                            <label for="category_id">Category</label>
                            <select id="category_id" name="category_id" class="form-control" required>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?php echo $category['category_id']; ?>"><?php echo htmlspecialchars($category['name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="name">Item Name</label>
                            <input type="text" id="name" name="name" class="form-control" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea id="description" name="description" class="form-control" rows="3"></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label for="price">Price</label>
                            <input type="number" id="price" name="price" class="form-control" step="0.01" min="0" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="image">Image</label>
                            <input type="file" id="image" name="image" class="form-control" accept="image/*">
                        </div>
                        
                        <div class="form-group">
                            <label>
                                <input type="checkbox" name="is_available" checked> Available
                            </label>
                        </div>
                        
                        <button type="submit" name="add_item" class="btn">Add Item</button>
                    </form>
                </div>
            </div>
            
            <div class="tab-content" id="categories">
                <div class="categories-management mt-3">
                    <h3>Manage Categories</h3>
                    <p>Category management functionality would go here.</p>
                </div>
            </div>
        </div>
    </main>

    <!-- Edit Item Modal -->
    <div class="modal" id="editItemModal">
        <div class="modal-content">
            <span class="close-modal">&times;</span>
            <h3>Edit Menu Item</h3>
            <form id="editItemForm" action="menu.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="item_id" id="edit_item_id">
                <input type="hidden" name="current_image" id="edit_current_image">
                
                <div class="form-group">
                    <label for="edit_category_id">Category</label>
                    <select id="edit_category_id" name="category_id" class="form-control" required>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?php echo $category['category_id']; ?>"><?php echo htmlspecialchars($category['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="edit_name">Item Name</label>
                    <input type="text" id="edit_name" name="name" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="edit_description">Description</label>
                    <textarea id="edit_description" name="description" class="form-control" rows="3"></textarea>
                </div>
                
                <div class="form-group">
                    <label for="edit_price">Price</label>
                    <input type="number" id="edit_price" name="price" class="form-control" step="0.01" min="0" required>
                </div>
                
                <div class="form-group">
                    <label for="edit_image">Image</label>
                    <input type="file" id="edit_image" name="image" class="form-control" accept="image/*">
                    <div class="current-image mt-2">
                        <img id="edit_image_preview" src="" alt="Current Image">
                        <p>Current Image</p>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>
                        <input type="checkbox" name="is_available" id="edit_is_available"> Available
                    </label>
                </div>
                
                <div class="form-actions">
                    <button type="submit" name="update_item" class="btn">Update Item</button>
                    <button type="button" class="btn btn-outline close-modal">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Delete Item Modal -->
    <div class="modal" id="deleteItemModal">
        <div class="modal-content">
            <span class="close-modal">&times;</span>
            <h3>Delete Menu Item</h3>
            <p>Are you sure you want to delete this menu item?</p>
            <form id="deleteItemForm" action="menu.php" method="POST">
                <input type="hidden" name="item_id" id="delete_item_id">
                <input type="hidden" name="current_image" id="delete_current_image">
                
                <div class="form-actions">
                    <button type="submit" name="delete_item" class="btn btn-danger">Delete</button>
                    <button type="button" class="btn btn-outline close-modal">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <?php include '../footer.php'; ?>
    <script src="../js/main.js"></script>
    <script>
        // Tab functionality
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const tabId = this.getAttribute('data-tab');
                
                // Hide all tab contents and deactivate all buttons
                document.querySelectorAll('.tab-content').forEach(content => {
                    content.classList.remove('active');
                });
                document.querySelectorAll('.tab-btn').forEach(btn => {
                    btn.classList.remove('active');
                });
                
                // Show selected tab content and activate button
                document.getElementById(tabId).classList.add('active');
                this.classList.add('active');
            });
        });
        
        // Edit item modal
        document.querySelectorAll('.edit-item').forEach(btn => {
            btn.addEventListener('click', function() {
                const itemId = this.getAttribute('data-item-id');
                
                // Fetch item data (in a real app, you would make an AJAX request)
                // For demo purposes, we'll use the data from the table row
                const row = this.closest('tr');
                const itemData = {
                    id: itemId,
                    name: row.cells[1].textContent,
                    category: row.cells[2].textContent,
                    description: row.cells[3].textContent,
                    price: row.cells[4].textContent.replace('$', ''),
                    available: row.cells[5].querySelector('.badge').textContent.trim() === 'Yes',
                    image: row.cells[0].querySelector('img').src.split('/').pop()
                };
                
                // Populate the edit form
                document.getElementById('edit_item_id').value = itemData.id;
                document.getElementById('edit_name').value = itemData.name;
                document.getElementById('edit_description').value = itemData.description;
                document.getElementById('edit_price').value = itemData.price;
                document.getElementById('edit_current_image').value = itemData.image;
                document.getElementById('edit_is_available').checked = itemData.available;
                
                // Set the category
                const categorySelect = document.getElementById('edit_category_id');
                for (let i = 0; i < categorySelect.options.length; i++) {
                    if (categorySelect.options[i].text === itemData.category) {
                        categorySelect.selectedIndex = i;
                        break;
                    }
                }
                
                // Set the image preview
                document.getElementById('edit_image_preview').src = '../images/menu/' + itemData.image;
                
                // Show the modal
                document.getElementById('editItemModal').style.display = 'block';
            });
        });
        
        // Delete item modal
        document.querySelectorAll('.delete-item').forEach(btn => {
            btn.addEventListener('click', function() {
                const itemId = this.getAttribute('data-item-id');
                const row = this.closest('tr');
                const image = row.cells[0].querySelector('img').src.split('/').pop();
                
                document.getElementById('delete_item_id').value = itemId;
                document.getElementById('delete_current_image').value = image;
                document.getElementById('deleteItemModal').style.display = 'block';
            });
        });
        
        // Close modal
        document.querySelectorAll('.close-modal').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.modal').forEach(modal => {
                    modal.style.display = 'none';
                });
            });
        });
        
        // Close modal when clicking outside
        window.addEventListener('click', function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.style.display = 'none';
            }
        });
    </script>
    <style>
        .admin-tabs {
            display: flex;
            border-bottom: 1px solid #ddd;
        }
        
        .tab-btn {
            padding: 10px 20px;
            background-color: transparent;
            border: none;
            border-bottom: 3px solid transparent;
            font-weight: 600;
            color: var(--dark-color);
            cursor: pointer;
        }
        
        .tab-btn.active {
            border-bottom-color: var(--primary-color);
            color: var(--primary-color);
        }
        
        .tab-content {
            display: none;
        }
        
        .tab-content.active {
            display: block;
        }
        
        .menu-items-table {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            overflow-x: auto;
        }
        
        .menu-items-table table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .menu-items-table th, .menu-items-table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        
        .menu-items-table th {
            background-color: var(--light-color);
            font-weight: 600;
            color: var(--dark-color);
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
        
        .badge {
            padding: 3px 8px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        
        .badge.available {
            background-color: #d4edda;
            color: #155724;
        }
        
        .badge.unavailable {
            background-color: #f8d7da;
            color: #721c24;
        }
        
        .add-item-form {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            padding: 1.5rem;
        }
        
        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            overflow: auto;
        }
        
        .modal-content {
            background-color: white;
            margin: 5% auto;
            padding: 2rem;
            border-radius: 8px;
            width: 90%;
            max-width: 600px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            position: relative;
        }
        
        .close-modal {
            position: absolute;
            top: 15px;
            right: 15px;
            font-size: 1.5rem;
            cursor: pointer;
            color: #999;
        }
        
        .close-modal:hover {
            color: var(--dark-color);
        }
        
        .current-image {
            text-align: center;
        }
        
        .current-image img {
            max-width: 150px;
            max-height: 150px;
            border-radius: 8px;
        }
        
        .current-image p {
            margin-top: 5px;
            font-size: 0.9rem;
            color: #666;
        }
        
        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 1rem;
            margin-top: 1.5rem;
        }
        
        .btn-danger {
            background-color: var(--danger-color);
        }
        
        .btn-danger:hover {
            background-color: #c82333;
        }
    </style>
</body>
</html>