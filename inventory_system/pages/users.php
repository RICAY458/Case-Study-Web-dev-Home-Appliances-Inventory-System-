<?php
session_start();
if (!isset($_SESSION['id'])) {
    header("Location: ../index.php");
    exit();
}
include '../config/db_connect.php';

// Add/Edit User
if (isset($_POST['save-user'])) {
    $id = $_POST['user-edit-id'];
    $username = mysqli_real_escape_string($conn, $_POST['user-username']);
    $fullname = mysqli_real_escape_string($conn, $_POST['user-fullname']);
    $password = $_POST['user-password']; // Only hash if new or changed

    if ($id == "") {
        // Add new user - require password
        if (empty($password)) {
            $error = "Password is required for new users";
        } else {
            $hashedPass = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO users (username, password, fullname) 
                    VALUES ('$username', '$hashedPass', '$fullname')";
            mysqli_query($conn, $sql);
        }
    } else {
        // Edit existing user - update password only if provided
        if (!empty($password)) {
            $hashedPass = password_hash($password, PASSWORD_DEFAULT);
            $sql = "UPDATE users SET username='$username', fullname='$fullname', password='$hashedPass' WHERE id='$id'";
        } else {
            $sql = "UPDATE users SET username='$username', fullname='$fullname' WHERE id='$id'";
        }
        mysqli_query($conn, $sql);
    }
}

// Delete User
if (isset($_GET['delete-user'])) {
    $id = $_GET['delete-user'];
    // Prevent deleting self
    if ($id != $_SESSION['user_id']) {
        mysqli_query($conn, "DELETE FROM users WHERE id='$id'");
    } else {
        $error = "You cannot delete your own account";
    }
}

// Fetch all users
$usersResult = mysqli_query($conn, "SELECT * FROM users ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users | Inventory System</title>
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
        <?php if (isset($error)): ?>
            <div class="error-message"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="page-header">
            <h2 style="color: white;">System Users</h2>
            <button class="btn" onclick="openModal('addUserModal')">Add New User</button>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Full Name</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                        $row_num = 1;
                        while ($user = mysqli_fetch_assoc($usersResult)): ?>
                        <tr>
                            <td><?php echo $row_num++; ?></td>          
                            <td><?php echo $user['username']; ?></td>
                            <td><?php echo $user['fullname']; ?></td>
                            <td>
                                <button class="action-btn edit-btn" onclick="editUser('<?php echo $user['id']; ?>','<?php echo $user['username']; ?>','<?php echo $user['fullname']; ?>')">Edit</button>
                                <button class="action-btn delete-btn" onclick="confirmDelete('users.php?delete-user=<?php echo $user['id']; ?>')">Delete</button>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add/Edit User Modal -->
    <div id="addUserModal" class="modal">
        <div class="modal-content">
            <span class="close-btn" onclick="closeModal()">&times;</span>
            <h3 id="userModalTitle">Add New User</h3>
            <form method="POST" action="users.php">
                <input type="hidden" id="user-edit-id" name="user-edit-id" value="">
                
                <div class="form-group">
                    <label for="user-username">Username:</label>
                    <input type="text" id="user-username" name="user-username" required>
                </div>
                <div class="form-group">
                    <label for="user-fullname">Full Name:</label>
                    <input type="text" id="user-fullname" name="user-fullname" required>
                </div>
                <div class="form-group">
                    <label for="user-password">Password (leave blank to keep current):</label>
                    <input type="password" id="user-password" name="user-password">
                </div>
                <button type="submit" name="save-user" class="btn">Save User</button>
            </form>
        </div>
    </div>

    <script src="../js/script.js"></script>
    <script src="../js/users.js"></script>
</body>
</html>