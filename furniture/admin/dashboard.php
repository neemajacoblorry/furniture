<?php
require_once '../config.php';
requireAdmin();
?>

<?php include '../header.php'; ?>

<h2>Admin Dashboard</h2>

<div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin: 30px 0;">
    <div style="background: white; padding: 20px; border-radius: 5px; text-align: center;">
        <h3>Total Users</h3>
        <?php
        $result = mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE user_type='user'");
        if (!$result) {
            die("Database error: " . mysqli_error($conn));
        }
        $row = mysqli_fetch_assoc($result);
        echo "<p style='font-size: 24px;'>{$row['total']}</p>";
        ?>
    </div>
    
    <div style="background: white; padding: 20px; border-radius: 5px; text-align: center;">
        <h3>Total Furniture</h3>
        <?php
        $result = mysqli_query($conn, "SELECT COUNT(*) as total FROM furniture");
        if (!$result) {
            die("Database error: " . mysqli_error($conn));
        }
        $row = mysqli_fetch_assoc($result);
        echo "<p style='font-size: 24px;'>{$row['total']}</p>";
        ?>
    </div>
    
    <div style="background: white; padding: 20px; border-radius: 5px; text-align: center;">
        <h3>Pending Orders</h3>
        <?php
        $result = mysqli_query($conn, "SELECT COUNT(*) as total FROM orders WHERE status='pending'");
        if (!$result) {
            die("Database error: " . mysqli_error($conn));
        }
        $row = mysqli_fetch_assoc($result);
        echo "<p style='font-size: 24px;'>{$row['total']}</p>";
        ?>
    </div>
    
    <div style="background: white; padding: 20px; border-radius: 5px; text-align: center;">
        <h3>Total Orders</h3>
        <?php
        $result = mysqli_query($conn, "SELECT COUNT(*) as total FROM orders");
        if (!$result) {
            die("Database error: " . mysqli_error($conn));
        }
        $row = mysqli_fetch_assoc($result);
        echo "<p style='font-size: 24px;'>{$row['total']}</p>";
        ?>
    </div>
</div>

<div style="margin-top: 30px;">
    <h3>Quick Links</h3>
    <div style="display: flex; gap: 10px; margin-top: 15px;">
        <a href="manage_users.php" class="btn">Manage Users</a>
        <a href="manage_furniture.php" class="btn">Manage Furniture</a>
        <a href="view_orders.php" class="btn">View Orders</a>
    </div>
</div>

<?php include '../footer.php'; ?>