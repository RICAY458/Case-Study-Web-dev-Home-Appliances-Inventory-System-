<?php
ini_set('display_errors', 1);
ini_set('display_sartup_errors', 1);
error_reporting(E_ALL);
// Database configuration
$host = 'localhost';
$dbname = 'inventory_db';
$username = 'root'; // Default XAMPP username
$password = ''; // Default XAMPP password

// Connect using mysqli
$conn = mysqli_connect($host, $username, $password, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>