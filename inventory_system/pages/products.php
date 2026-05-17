<?php
session_start();
if (!isset($_SESSION['id'])) {
    header("Location: ../index.php");
    exit();
}
include '../config/db_connect.php';

// Add/Edit Product
if (isset($_POST['save-product'])) {
    $id = $_POST['edit-id'];
    $name = mysqli_real_escape_string($conn, $_POST['product-name']);
    $category = mysqli_real_escape_string($conn, $_POST['product-category']);
    $price = mysqli_real_escape_string($conn, $_POST['product-price']);
    $stock = mysqli_real_escape_string($conn, $_POST['product-stock']);

    if ($id == "") {
        // Add new product
        $sql = "INSERT INTO products (name, category, price, stock_quantity) 
                VALUES ('$name', '$category', '$price', '$stock')";
    } else {
        // Edit existing product
        $sql = "UPDATE products SET name='$name', category='$category', price='$price', stock_quantity='$stock' WHERE id='$id'";
    }
    mysqli_query($conn, $sql);
}

// Delete Product
if (isset($_GET['delete-product'])) {
    $id = $_GET['delete-product'];
    mysqli_query($conn, "DELETE FROM products WHERE id='$id'");
}

// Fetch all products
$productsResult = mysqli_query($conn, "SELECT * FROM products ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products | Inventory System</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <nav class="navbar">
        <h1>Inventory Management</h1>
        <div class="nav-links">
            <a href="dashboard.php">Dashboard</a>
            <a href="products.php">Products</a>
            <a href="users.php">Users</a>
            <a href="../logout.php">Logout</a>
        </div>
    </nav>

    <div class="dashboard-content">
        <div class="page-header">
            <h2 style="color: white;">Home Appliances Inventory</h2>
            <button class="btn" onclick="openModal('addProductModal')">Add New Product</button>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Product Name</th>
                        <th>Category</th>
                        <th>Price (PHP)</th>
                        <th>Stock Quantity</th>
                        <th>Added On</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($product = mysqli_fetch_assoc($productsResult)): ?>
                        <tr>
                            <td><?php echo $product['id']; ?></td>
                            <td><?php echo $product['name']; ?></td>
                            <td><?php echo $product['category']; ?></td>
                            <td><?php echo number_format($product['price'], 2); ?></td>
                            <td><?php echo $product['stock_quantity']; ?></td>
                            <td><?php echo date("M j, Y H:i", strtotime($product['added_at'])); ?></td>
                            <td>
                                <button class="action-btn edit-btn" 
                                    onclick="editProduct(
                                        '<?php echo $product['id']; ?>',
                                        '<?php echo $product['name']; ?>',
                                        '<?php echo $product['category']; ?>',
                                        '<?php echo $product['price']; ?>',
                                        '<?php echo $product['stock_quantity']; ?>'
                                    )">Edit</button>
                                <button class="action-btn delete-btn" 
                                    onclick="confirmDelete('products.php?delete-product=<?php echo $product['id']; ?>')">Delete</button>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add/Edit Product Modal -->
    <div id="addProductModal" class="modal">
        <div class="modal-content">
            <span class="close-btn" onclick="closeModal()">&times;</span>
            <h3 id="modalTitle">Add New Product</h3>
            <form method="POST" action="products.php">
                <input type="hidden" id="edit-id" name="edit-id" value="">
                
                <div class="form-group">
                    <label for="product-name">Product Name:</label>
                    <input type="text" id="product-name" name="product-name" required>
                </div>
                <div class="form-group">
                    <label for="product-category">Category:</label>
                    <input type="text" id="product-category" name="product-category" required>
                </div>
                <div class="form-group">
                    <label for="product-price">Price (PHP):</label>
                    <input type="number" step="0.01" id="product-price" name="product-price" required>
                </div>
                <div class="form-group">
                    <label for="product-stock">Stock Quantity:</label>
                    <input type="number" min="0" id="product-stock" name="product-stock" required>
                </div>
                <button type="submit" name="save-product" class="btn">Save Product</button>
            </form>
        </div>
    </div>

    <div id="productModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2>Add New Appliance</h2>
            <form action="add_product.php" method="POST">
                <div class="form-group">
                    <label>Product Name:</label>
                    <input type="text" name="product_name" required>
                </div>

                <div class="form-group">
                    <label>Price:</label>
                    <input type="number" name="price" step="0.01" required>
                </div>
                <button type="submit" name="save_product" class="btn-save">Save Product</button>
            </form>
        </div>
    </div>

    <script src="../js/script.js"></script>
    <script src="../js/products.js"></script>
</body>
</html>
