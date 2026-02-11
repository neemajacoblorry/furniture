<?php
require_once '../config.php';
requireLogin();

if (isAdmin()) {
    header("Location: ../admin/dashboard.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$orders = mysqli_query($conn, "SELECT o.*, f.name as furniture_name, f.price 
                               FROM orders o 
                               JOIN furniture f ON o.furniture_id = f.id 
                               WHERE o.user_id='$user_id' 
                               ORDER BY o.order_date DESC");

if (!$orders) {
    die("Database error: " . mysqli_error($conn));
}
?>

<?php include '../header.php'; ?>

<h2>My Orders</h2>

<?php if (mysqli_num_rows($orders) > 0): ?>
    <table>
        <tr>
            <th>Order ID</th>
            <th>Furniture</th>
            <th>Quantity</th>
            <th>Unit Price</th>
            <th>Total Price</th>
            <th>Status</th>
            <th>Order Date</th>
        </tr>
        
        <?php while ($order = mysqli_fetch_assoc($orders)): 
            $status_color = $order['status'] == 'approved' ? 'green' : 
                           ($order['status'] == 'rejected' ? 'red' : 'orange');
        ?>
        <tr>
            <td><?php echo $order['id']; ?></td>
            <td><?php echo $order['furniture_name']; ?></td>
            <td><?php echo $order['quantity']; ?></td>
            <td>TZS <?php echo $order['price']; ?></td>
            <td>TZS <?php echo $order['total_price']; ?></td>
            <td style="color: <?php echo $status_color; ?>; font-weight: bold;">
                <?php echo ucfirst($order['status']); ?>
            </td>
            <td><?php echo date('Y-m-d H:i', strtotime($order['order_date'])); ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
<?php else: ?>
    <div style="text-align: center; padding: 50px; background: white; border-radius: 5px;">
        <h3>No Orders Yet</h3>
        <p>You haven't placed any orders yet.</p>
        <a href="/furniture/user/browse_furniture.php" class="btn">Browse Furniture</a>
    </div>
<?php endif; ?>

<?php include '../footer.php'; ?>