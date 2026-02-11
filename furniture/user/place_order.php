<?php
require_once '../config.php';
requireLogin();

if (isAdmin()) {
    header("Location: ../admin/dashboard.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['furniture_id'])) {
    $user_id = $_SESSION['user_id'];
    $furniture_id = mysqli_real_escape_string($conn, $_POST['furniture_id']);
    $quantity = mysqli_real_escape_string($conn, $_POST['quantity']);
    
    $result = mysqli_query($conn, "SELECT price, quantity as available_qty FROM furniture WHERE id='$furniture_id'");
    if (!$result) {
        die("Database error: " . mysqli_error($conn));
    }
    
    $furniture = mysqli_fetch_assoc($result);
    if (!$furniture) {
        $_SESSION['message'] = "Furniture not found";
        $_SESSION['message_type'] = "error";
        header("Location: /furniture/user/browse_furniture.php");
        exit();
    }
    
    if ($quantity > $furniture['available_qty']) {
        $_SESSION['message'] = "Not enough quantity available";
        $_SESSION['message_type'] = "error";
        header("Location: /furniture/user/browse_furniture.php");
        exit();
    }
    
    $total_price = $furniture['price'] * $quantity;
    
    $sql = "INSERT INTO orders (user_id, furniture_id, quantity, total_price, status, order_date) 
            VALUES ('$user_id', '$furniture_id', '$quantity', '$total_price', 'pending', NOW())";
    
    if (mysqli_query($conn, $sql)) {
        $_SESSION['message'] = "Order placed successfully! Waiting for admin approval.";
        $_SESSION['message_type'] = "success";
        header("Location: /furniture/user/my_orders.php");
        exit();
    } else {
        $_SESSION['message'] = "Error placing order: " . mysqli_error($conn);
        $_SESSION['message_type'] = "error";
        header("Location: /furniture/user/browse_furniture.php");
        exit();
    }
}

header("Location: /furniture/user/browse_furniture.php");
?>