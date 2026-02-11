<?php
require_once '../config.php';
requireLogin();

if (isAdmin()) {
    header("Location: ../admin/dashboard.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$pending_orders = mysqli_query($conn, "SELECT COUNT(*) as count FROM orders WHERE user_id='$user_id' AND status='pending'");
$approved_orders = mysqli_query($conn, "SELECT COUNT(*) as count FROM orders WHERE user_id='$user_id' AND status='approved'");
$total_orders = mysqli_query($conn, "SELECT COUNT(*) as count FROM orders WHERE user_id='$user_id'");

if (!$pending_orders || !$approved_orders || !$total_orders) {
    die("Database error: " . mysqli_error($conn));
}

$pending = mysqli_fetch_assoc($pending_orders)['count'];
$approved = mysqli_fetch_assoc($approved_orders)['count'];
$total = mysqli_fetch_assoc($total_orders)['count'];
?>

<?php include '../header.php'; ?>

<h2>Welcome, <?php echo $_SESSION['username']; ?>!</h2>
<p>This is your user dashboard.</p>

<div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin: 30px 0;">
    <div style="background: white; padding: 20px; border-radius: 5px; text-align: center;">
        <h3>Pending Orders</h3>
        <p style="font-size: 24px; color: orange;"><?php echo $pending; ?></p>
    </div>
    
    <div style="background: white; padding: 20px; border-radius: 5px; text-align: center;">
        <h3>Approved Orders</h3>
        <p style="font-size: 24px; color: green;"><?php echo $approved; ?></p>
    </div>
    
    <div style="background: white; padding: 20px; border-radius: 5px; text-align: center;">
        <h3>Total Orders</h3>
        <p style="font-size: 24px; color: blue;"><?php echo $total; ?></p>
    </div>
</div>

<div style="margin-top: 30px;">
    <h3>Quick Actions</h3>
    <div style="display: flex; gap: 10px; margin-top: 15px;">
            <a href="/furniture/user/browse_furniture.php" class="btn">Browse Furniture</a>
            <a href="/furniture/user/my_orders.php" class="btn">View My Orders</a>
<div style="margin-top: 40px; background: white; padding: 20px; border-radius: 5px;">
    <h3>Recent Orders</h3>
    <?php
    $recent_orders = mysqli_query($conn, "SELECT o.*, f.name as furniture_name 
                                         FROM orders o 
                                         JOIN furniture f ON o.furniture_id = f.id 
                                         WHERE o.user_id='$user_id' 
                                         ORDER BY o.order_date DESC LIMIT 5");
    
    if (!$recent_orders) {
        die("Database error: " . mysqli_error($conn));
    }
    
    if (mysqli_num_rows($recent_orders) > 0): ?>
        <table>
            <tr>
                <th>Furniture</th>
                <th>Quantity</th>
                <th>Total Price</th>
                <th>Status</th>
                <th>Date</th>
            </tr>
            
            <?php while ($order = mysqli_fetch_assoc($recent_orders)): 
                $status_color = $order['status'] == 'approved' ? 'green' : 
                               ($order['status'] == 'rejected' ? 'red' : 'orange');
            ?>
            <tr>
                <td><?php echo $order['furniture_name']; ?></td>
                <td><?php echo $order['quantity']; ?></td>
                <td>TZS <?php echo $order['total_price']; ?></td>
                <td style="color: <?php echo $status_color; ?>; font-weight: bold;">
                    <?php echo ucfirst($order['status']); ?>
                </td>
                <td><?php echo date('Y-m-d', strtotime($order['order_date'])); ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>You have no orders yet. <a href="/furniture/user/browse_furniture.php">Browse furniture</a> to place your first order!</p>
    <?php endif; ?>
</div>

<?php include '../footer.php'; ?>