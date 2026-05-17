<?php
session_start();

// 1. Secure the page - redirect to root if not logged in
if (!isset($_SESSION['id'])) {
    header("Location: ../index.php");
    exit();
}

// 2. Correct path to db_connect (moving up one folder)
include '../config/db_connect.php';

// 3. Get counts for dashboard (using the correct connection variable $conn)
$productResult = mysqli_query($conn, "SELECT COUNT(*) AS count FROM products");
$productCount = mysqli_fetch_assoc($productResult)['count'];

$userResult = mysqli_query($conn, "SELECT COUNT(*) AS count FROM users");
$userCount = mysqli_fetch_assoc($userResult)['count'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Inventory System</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <nav class="navbar">
        <h1>Home Appliances Inventory System</h1>
        <div class="nav-links">
            <a href="../pages/dashboard.php">Dashboard</a>
            <a href="../pages/products.php">Products</a>
            <a href="../pages/users.php">Users</a>
            <a href="../logout.php">Logout</a>
        </div>
    </nav>

    <div class="dashboard-content">
        <h2 style="color: white; font-size: 50px; text-align: center;">Welcome, <?php echo $_SESSION['username']; ?>!</h2>
        <p style="color: white; font-size: 50px; text-align: center;">Manage your home appliances inventory and system users here.</p>

        <div class="card-container">
            <div class="card">
                <h3>Total Products</h3>
                <p style="font-size: 2rem; margin: 1rem 0; color: #3498db;"><?php echo $productCount; ?></p>
                <a href="products.php" class="btn">View Products</a>
            </div>
            <div class="card">
                <h3>Total Users</h3>
                <p style="font-size: 2rem; margin: 1rem 0; color: #2ecc71;"><?php echo $userCount; ?></p>
                <a href="users.php" class="btn">View Users</a>
            </div>
        </div>
    </div>

    <script src="../js/script.js"></script>
</body>
</html>