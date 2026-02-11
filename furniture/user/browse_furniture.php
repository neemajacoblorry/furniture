<?php
require_once '../config.php';
requireLogin();

if (isAdmin()) {
    header("Location: ../admin/dashboard.php");
    exit();
}

$search = '';
if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $where = "WHERE f.name LIKE '%$search%' OR f.description LIKE '%$search%'";
} else {
    $where = '';
}

$category_filter = '';
if (isset($_GET['category']) && $_GET['category'] != 'all') {
    $category = mysqli_real_escape_string($conn, $_GET['category']);
    $category_filter = $where ? " AND f.category_id='$category'" : "WHERE f.category_id='$category'";
}

$sql = "SELECT f.*, c.name as category_name 
        FROM furniture f 
        LEFT JOIN categories c ON f.category_id = c.id 
        $where $category_filter 
        ORDER BY f.created_at DESC";
        
$furniture = mysqli_query($conn, $sql);

if (!$furniture) {
    die("Database error: " . mysqli_error($conn));
}

$categories = mysqli_query($conn, "SELECT * FROM categories");
if (!$categories) {
    die("Database error: " . mysqli_error($conn));
}
?>

<?php include '../header.php'; ?>

<h2>Browse Furniture</h2>

<form method="GET" action="" style="display: flex; gap: 10px; margin: 20px 0; align-items: center;">
    <div class="form-group" style="flex: 2;">
        <input type="text" name="search" placeholder="Search furniture..." value="<?php echo htmlspecialchars($search); ?>">
    </div>
    
    <div class="form-group" style="flex: 1;">
        <select name="category">
            <option value="all">All Categories</option>
            <?php while ($cat = mysqli_fetch_assoc($categories)): 
                $selected = (isset($_GET['category']) && $_GET['category'] == $cat['id']) ? 'selected' : '';
            ?>
                <option value="<?php echo $cat['id']; ?>" <?php echo $selected; ?>>
                    <?php echo $cat['name']; ?>
                </option>
            <?php 
                endwhile; 
                mysqli_data_seek($categories, 0);
            ?>
        </select>
    </div>
    
    <button type="submit" class="btn">Search</button>
    <a href="/furniture/user/browse_furniture.php" class="btn">Clear</a>
</form>

<div class="furniture-grid">
    <?php if (mysqli_num_rows($furniture) > 0): ?>
        <?php while ($item = mysqli_fetch_assoc($furniture)): ?>
        <div class="furniture-card">
            <h3><?php echo $item['name']; ?></h3>
            <p><strong>Category:</strong> <?php echo $item['category_name']; ?></p>
            <p><?php echo substr($item['description'], 0, 100); ?>...</p>
            <p><strong>Price:</strong> TZS <?php echo $item['price']; ?></p>
            <p><strong>Available:</strong> <?php echo $item['quantity']; ?> units</p>
            
            <!-- Order Form -->
            <form method="POST" action="place_order.php" style="margin-top: 15px;">
                <input type="hidden" name="furniture_id" value="<?php echo $item['id']; ?>">
                
                <div class="form-group">
                    <label>Quantity:</label>
                    <input type="number" name="quantity" value="1" min="1" max="<?php echo $item['quantity']; ?>" 
                           style="width: 80px;">
                </div>
                
                <button type="submit" class="btn">Place Order</button>
            </form>
        </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p style="grid-column: 1 / -1; text-align: center; padding: 40px;">
            No furniture found. <?php echo $search ? "Try a different search." : ""; ?>
        </p>
    <?php endif; ?>
</div>

<?php include '../footer.php'; ?>