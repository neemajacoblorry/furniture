<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

$host = "localhost";
$username = "root";
$password = "";
$database = "furniture_management";

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("❌ Database Connection Failed: " . mysqli_connect_error() . 
        "<br><br>Please make sure:<br>" .
        "1. MySQL/MariaDB server is running<br>" .
        "2. Database 'furniture_management' exists<br>" .
        "3. Tables are created (import furniture_management.sql)<br>" .
        "4. Check your database credentials in config.php");
}

mysqli_set_charset($conn, "utf8mb4");

$tables_check = mysqli_query($conn, "SHOW TABLES FROM $database");
$table_count = mysqli_num_rows($tables_check);

if ($table_count == 0) {
    die("❌ Database tables not found!<br><br>" .
        "Please import the furniture_management.sql file:<br>" .
        "1. Open phpMyAdmin<br>" .
        "2. Select 'furniture_management' database<br>" .
        "3. Go to 'Import' tab<br>" .
        "4. Select furniture_management.sql file<br>" .
        "5. Click 'Go' to execute<br><br>" .
        "Or run via command line:<br>" .
        "mysql -u root furniture_management < furniture_management.sql");
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'admin';
}

function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: /furniture/auth/login.php");
        exit();
    }
}

function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        header("Location: /furniture/index.php");
        exit();
    }
}
?>