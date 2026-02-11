<?php
require_once 'config.php';
?>

<?php include 'header.php'; ?>

<div style="text-align: center; padding: 50px 0;">
    <h1 style="font-size: 48px; color: #2c3e50;">Welcome to Furniture Store</h1>
    <p style="font-size: 20px; color: #7f8c8d; margin: 20px 0;">
        Find the perfect furniture for your home or office
    </p>
    
    <?php if (!isset($_SESSION['user_id'])): ?>
        <div style="margin: 30px 0;">
            <a href="auth/register.php" class="btn" style="font-size: 18px; padding: 12px 24px;">Get Started</a>
            <a href="auth/login.php" class="btn" style="font-size: 18px; padding: 12px 24px; margin-left: 10px;">Login</a>
        </div>
    <?php endif; ?>
</div>

<div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; margin: 50px 0;">
    <div style="text-align: center; padding: 30px; background: white; border-radius: 8px; box-shadow: 0 3px 10px rgba(0,0,0,0.1);">
        <h3>🛋️ Quality Furniture</h3>
        <p>Browse our collection of high-quality furniture pieces for every room in your house.</p>
    </div>
    
    <div style="text-align: center; padding: 30px; background: white; border-radius: 8px; box-shadow: 0 3px 10px rgba(0,0,0,0.1);">
        <h3>🚚 Easy Ordering</h3>
        <p>Simple and secure ordering process. Place your order in just a few clicks.</p>
    </div>
    
    <div style="text-align: center; padding: 30px; background: white; border-radius: 8px; box-shadow: 0 3px 10px rgba(0,0,0,0.1);">
        <h3>👨‍💼 Admin Management</h3>
        <p>Admin panel for managing furniture, users, and orders efficiently.</p>
    </div>
</div>

<?php if (isset($_SESSION['user_id'])): ?>
<div style="background: #ecf0f1; padding: 40px; border-radius: 8px; margin: 40px 0;">
    <h2 style="text-align: center;">Quick Links</h2>
    <div style="display: flex; justify-content: center; gap: 20px; margin-top: 20px;">
        <?php if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'admin'): ?>
            <a href="admin/dashboard.php" class="btn">Admin Dashboard</a>
            <a href="admin/manage_furniture.php" class="btn">Manage Furniture</a>
            <a href="admin/view_orders.php" class="btn">View Orders</a>
        <?php else: ?>
            <a href="user/dashboard.php" class="btn">My Dashboard</a>
            <a href="user/browse_furniture.php" class="btn">Browse Furniture</a>
            <a href="user/my_orders.php" class="btn">My Orders</a>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>

<?php include 'footer.php'; ?>