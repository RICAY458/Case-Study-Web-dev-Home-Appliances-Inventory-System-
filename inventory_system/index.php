<?php
session_start();
include 'config/db_connect.php';

if (isset($_POST['login'])) {
    // 1. Capture and Trim input
    $un = trim($_POST['username']);
    $pass = trim($_POST['password']);

    // 2. Prepared statement for security
    $stmt = $conn->prepare("SELECT id, username, password, fullname FROM users WHERE username = ?");
    $stmt->bind_param("s", $un);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        // 3. Verify the hashed password
        if (password_verify($pass, $row['password'])) {
            // SUCCESS: Set session variables correctly
            $_SESSION['id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['fullname'] = $row['fullname'];
            
            // Redirect to the dashboard folder
            header("Location: pages/dashboard.php");
            exit();
        } else {
            // Wrong password
            header("Location: index.php?error=Incorrect Password");
            exit();
        }
    } else {
        // User not found in database
        header("Location: index.php?error=User not found");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Inventory System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="login-body">
    <div class="login-container">
        <h2>HOME APPLIANCES INVENTORY</h2>
        <h3>Login</h3>
        
        <?php if (isset($_GET['error'])): ?>
            <div class="error-message"><?php echo $_GET['error']; ?></div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="form-group">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" placeholder="" autocomplete="off" required>
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" placeholder="" autocomplete="new-password" required>
            </div>
            <button type="submit" name="login" class="btn">Login</button>
        </form>
    </div>
    <script src="js/script.js"></script>
</body>
</html>