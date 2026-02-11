<?php
require_once '../config.php';
requireAdmin();

if (isset($_GET['delete'])) {
    $id = mysqli_real_escape_string($conn, $_GET['delete']);
    if (mysqli_query($conn, "DELETE FROM furniture WHERE id='$id'")) {
        $_SESSION['message'] = "Furniture deleted successfully";
        $_SESSION['message_type'] = "success";
    } else {
        $_SESSION['message'] = "Error deleting furniture: " . mysqli_error($conn);
        $_SESSION['message_type'] = "error";
    }
    header("Location: /furniture/admin/manage_furniture.php");
    exit();
}

$form_errors = [];
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name'] ?? '');
    $description = mysqli_real_escape_string($conn, $_POST['description'] ?? '');
    $price = mysqli_real_escape_string($conn, $_POST['price'] ?? '');
    $category_id = mysqli_real_escape_string($conn, $_POST['category_id'] ?? '');
    $quantity = mysqli_real_escape_string($conn, $_POST['quantity'] ?? '1');
    
    if (empty($name)) {
        $form_errors[] = "Furniture name is required";
    }
    if (empty($price) || $price <= 0) {
        $form_errors[] = "Price must be greater than 0";
    }
    if (empty($quantity) || $quantity <= 0) {
        $form_errors[] = "Quantity must be greater than 0";
    }
    if (empty($category_id)) {
        $form_errors[] = "Category is required";
    } else {
        $cat_check = mysqli_query($conn, "SELECT id FROM categories WHERE id='$category_id'");
        if (mysqli_num_rows($cat_check) == 0) {
            $form_errors[] = "Selected category does not exist";
        }
    }
    
    if (empty($form_errors)) {
        if (isset($_POST['edit_id'])) {
            $id = mysqli_real_escape_string($conn, $_POST['edit_id']);
            $sql = "UPDATE furniture SET name='$name', description='$description', price='$price', 
                    category_id='$category_id', quantity='$quantity' WHERE id='$id'";
        } else {
            $sql = "INSERT INTO furniture (name, description, price, category_id, quantity) 
                    VALUES ('$name', '$description', '$price', '$category_id', '$quantity')";
        }
        
        if (mysqli_query($conn, $sql)) {
            $_SESSION['message'] = isset($_POST['edit_id']) ? "Furniture updated successfully" : "Furniture added successfully";
            $_SESSION['message_type'] = "success";
            header("Location: /furniture/admin/manage_furniture.php");
            exit();
        } else {
            $form_errors[] = "Database error: " . mysqli_error($conn);
        }
    }
}

$edit_item = null;
if (isset($_GET['edit'])) {
    $edit_id = mysqli_real_escape_string($conn, $_GET['edit']);
    $edit_result = mysqli_query($conn, "SELECT * FROM furniture WHERE id='$edit_id'");
    if (!$edit_result) {
        die("Database error: " . mysqli_error($conn));
    }
    $edit_item = mysqli_fetch_assoc($edit_result);
}

$furniture = mysqli_query($conn, "SELECT f.*, c.name as category_name 
                                   FROM furniture f 
                                   LEFT JOIN categories c ON f.category_id = c.id 
                                   ORDER BY f.created_at DESC");

if (!$furniture) {
    die("Database error: " . mysqli_error($conn));
}
?>

<?php include '../header.php'; ?>

<h2>Manage Furniture</h2>

<?php

$cat_check = mysqli_query($conn, "SELECT COUNT(*) as count FROM categories");
$cat_result = mysqli_fetch_assoc($cat_check);

if ($cat_result['count'] == 0) {
    echo "<div class='message error' style='margin-bottom: 20px;'>";
    echo "<h3>❌ No Categories Found!</h3>";
    echo "<p>You must create at least one furniture category before adding items.</p>";
    echo "<p><a href='/furniture/furniture_init.php' class='btn' style='background: #e74c3c;'>Click here to create default categories</a></p>";
    echo "</div>";
}
?>

<!-- Add/Edit Furniture Form -->
<h3><?php echo isset($edit_item) ? 'Edit Furniture' : 'Add New Furniture'; ?></h3>

<?php if (!empty($form_errors)): ?>
    <div class="message error" style="margin-bottom: 20px;">
        <h4>❌ Please fix the following errors:</h4>
        <ul style="margin: 10px 0; padding-left: 20px;">
            <?php foreach ($form_errors as $error): ?>
                <li><?php echo htmlspecialchars($error); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="POST" action="" style="max-width: 500px; margin: 20px 0;">
    <?php if (isset($edit_item)): ?>
        <input type="hidden" name="edit_id" value="<?php echo $edit_item['id']; ?>">
    <?php endif; ?>
    
    <div class="form-group">
        <label>Name: <span style="color: red;">*</span></label>
        <input type="text" name="name" value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : (isset($edit_item) ? htmlspecialchars($edit_item['name']) : ''); ?>" required>
    </div>
    
    <div class="form-group">
        <label>Description:</label>
        <textarea name="description" rows="3"><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : (isset($edit_item) ? htmlspecialchars($edit_item['description']) : ''); ?></textarea>
    </div>
    
    <div class="form-group">
        <label>Price: <span style="color: red;">*</span></label>
        <input type="number" name="price" step="0.01" min="0.01" value="<?php echo isset($_POST['price']) ? htmlspecialchars($_POST['price']) : (isset($edit_item) ? htmlspecialchars($edit_item['price']) : ''); ?>" required>
    </div>
    
    <div class="form-group">
        <label>Category: <span style="color: red;">*</span></label>
        <select name="category_id" required <?php echo ($cat_result['count'] == 0) ? 'disabled' : ''; ?>>
            <option value="">-- Select a Category --</option>
            <?php
            $categories = mysqli_query($conn, "SELECT * FROM categories ORDER BY name");
            if (!$categories) {
                echo "<option value=''>Error loading categories</option>";
            } else {
                if (mysqli_num_rows($categories) == 0) {
                    echo "<option value='' disabled>No categories available - create one first</option>";
                } else {
                    while ($cat = mysqli_fetch_assoc($categories)) {
                        $selected = '';
                        if (isset($_POST['category_id']) && $_POST['category_id'] == $cat['id']) {
                            $selected = 'selected';
                        } elseif (isset($edit_item) && $edit_item['category_id'] == $cat['id']) {
                            $selected = 'selected';
                        }
                        echo "<option value='{$cat['id']}' $selected>" . htmlspecialchars($cat['name']) . "</option>";
                    }
                }
            }
            ?>
        </select>
        <?php if ($cat_result['count'] == 0): ?>
            <p style="color: red; font-size: 12px; margin-top: 5px;">⚠️ No categories available yet. <a href="/furniture/furniture_init.php">Create categories</a></p>
        <?php endif; ?>
    </div>
    
    <div class="form-group">
        <label>Quantity: <span style="color: red;">*</span></label>
        <input type="number" name="quantity" min="1" value="<?php echo isset($_POST['quantity']) ? htmlspecialchars($_POST['quantity']) : (isset($edit_item) ? htmlspecialchars($edit_item['quantity']) : '1'); ?>" required>
    </div>
    
    <button type="submit" class="btn" <?php echo ($cat_result['count'] == 0) ? 'disabled style="background: #ccc; cursor: not-allowed;"' : ''; ?>><?php echo isset($edit_item) ? 'Update Furniture' : 'Add Furniture'; ?></button>
    <?php if (isset($edit_item)): ?>
        <a href="/furniture/admin/manage_furniture.php" class="btn btn-danger" style="margin-left: 10px;">Cancel Edit</a>
    <?php endif; ?>
</form>

<!-- Furniture List -->
<h3>Existing Furniture</h3>

<?php

if (mysqli_num_rows($furniture) > 0) {
?>
<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Description</th>
        <th>Price</th>
        <th>Category</th>
        <th>Quantity</th>
        <th>Actions</th>
    </tr>
    
    <?php while ($item = mysqli_fetch_assoc($furniture)): ?>
    <tr>
        <td><?php echo $item['id']; ?></td>
        <td><?php echo htmlspecialchars($item['name']); ?></td>
        <td><?php echo htmlspecialchars(substr($item['description'] ?? '', 0, 50)) . (strlen($item['description'] ?? '') > 50 ? '...' : ''); ?></td>
        <td>TZS <?php echo number_format($item['price'], 2); ?></td>
        <td><?php echo htmlspecialchars($item['category_name'] ?? 'N/A'); ?></td>
        <td><?php echo $item['quantity']; ?></td>
        <td>
            <a href="?edit=<?php echo $item['id']; ?>" class="btn">Edit</a>
            <a href="?delete=<?php echo $item['id']; ?>" class="btn btn-danger" 
               onclick="return confirm('Are you sure you want to delete this furniture?')">Delete</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
<?php 
} else {
    echo "<p style='background: #f0f0f0; padding: 20px; border-radius: 5px; text-align: center;'>";
    echo "<strong>No furniture added yet.</strong><br>";
    echo "Fill the form above to add your first furniture item!";
    echo "</p>";
}
?>

<?php include '../footer.php'; ?>