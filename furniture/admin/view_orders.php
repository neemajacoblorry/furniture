<?php
require_once '../config.php';
requireAdmin();

if (isset($_GET['action']) && isset($_GET['order_id'])) {
    $order_id = mysqli_real_escape_string($conn, $_GET['order_id']);
    $action = mysqli_real_escape_string($conn, $_GET['action']);
    
    if ($action !== 'approved' && $action !== 'rejected') {
        $_SESSION['message'] = "Invalid action";
        $_SESSION['message_type'] = "error";
        header("Location: /furniture/admin/view_orders.php");
        exit();
    }
    
    $sql = "UPDATE orders SET status='$action' WHERE id='$order_id'";
    
    if (mysqli_query($conn, $sql)) {
        $status_text = $action == 'approved' ? 'approved' : 'rejected';
        $_SESSION['message'] = "Order $status_text successfully";
        $_SESSION['message_type'] = "success";
        header("Location: /furniture/admin/view_orders.php");
        exit();
    } else {
        $_SESSION['message'] = "Error updating order: " . mysqli_error($conn);
        $_SESSION['message_type'] = "error";
        header("Location: /furniture/admin/view_orders.php");
        exit();
    }
}

$orders = mysqli_query($conn, "SELECT o.*, u.username, f.name as furniture_name, f.price 
                               FROM orders o 
                               JOIN users u ON o.user_id = u.id 
                               JOIN furniture f ON o.furniture_id = f.id 
                               ORDER BY o.order_date DESC");

if (!$orders) {
    die("Database error: " . mysqli_error($conn));
}
?>

<?php include '../header.php'; ?>

<h2>View Orders</h2>

<table>
    <tr>
        <th>Order ID</th>
        <th>User</th>
        <th>Furniture</th>
        <th>Quantity</th>
        <th>Total Price</th>
        <th>Status</th>
        <th>Order Date</th>
        <th>Actions</th>
    </tr>
    
    <?php while ($order = mysqli_fetch_assoc($orders)): 
        $status_color = $order['status'] == 'approved' ? 'green' : 
                       ($order['status'] == 'rejected' ? 'red' : 'orange');
    ?>
    <tr>
        <td><?php echo $order['id']; ?></td>
        <td><?php echo $order['username']; ?></td>
        <td><?php echo $order['furniture_name']; ?> (TZS <?php echo $order['price']; ?>)</td>
        <td><?php echo $order['quantity']; ?></td>
        <td>TZS <?php echo $order['total_price']; ?></td>
        <td style="color: <?php echo $status_color; ?>; font-weight: bold;">
            <?php echo ucfirst($order['status']); ?>
        </td>
        <td><?php echo date('Y-m-d H:i', strtotime($order['order_date'])); ?></td>
        <td>
            <?php if ($order['status'] == 'pending'): ?>
                <a href="?action=approved&order_id=<?php echo $order['id']; ?>" class="btn" 
                   onclick="return confirm('Approve this order?')">Approve</a>
                <a href="?action=rejected&order_id=<?php echo $order['id']; ?>" class="btn btn-danger" 
                   onclick="return confirm('Reject this order?')">Reject</a>
            <?php else: ?>
                <span style="color: #666;">Completed</span>
            <?php endif; ?>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<?php include '../footer.php'; ?>