<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config.php';

$status = "✅ PASS";
$issues = [];

echo "<h1>🛋️ Furniture System - Diagnostic Check</h1>";

echo "<h3>Database Connection</h3>";
if ($conn) {
    echo "<p style='color: green;'>✅ Connected to MySQL</p>";
} else {
    echo "<p style='color: red;'>❌ Cannot connect to MySQL</p>";
    die();
}

echo "<h3>Database Tables</h3>";
$tables = ['users', 'categories', 'furniture', 'orders'];
foreach ($tables as $table) {
    $check = mysqli_query($conn, "SHOW TABLES FROM furniture_management LIKE '$table'");
    if (mysqli_num_rows($check) > 0) {
        echo "<p style='color: green;'>✅ Table '$table' exists</p>";
    } else {
        echo "<p style='color: red;'>❌ Table '$table' missing</p>";
        $status = "❌ FAIL";
        $issues[] = "Table '$table' not found - run db_setup.php";
    }
}

echo "<h3>Categories</h3>";
$cat_result = mysqli_query($conn, "SELECT COUNT(*) as count FROM categories");
$cat_data = mysqli_fetch_assoc($cat_result);
$cat_count = $cat_data['count'];

if ($cat_count > 0) {
    echo "<p style='color: green;'>✅ " . $cat_count . " categories found</p>";
    echo "<p>Available categories:</p>";
    echo "<ul>";
    $cats = mysqli_query($conn, "SELECT * FROM categories");
    while ($cat = mysqli_fetch_assoc($cats)) {
        echo "<li>" . htmlspecialchars($cat['name']) . "</li>";
    }
    echo "</ul>";
} else {
    echo "<p style='color: red;'>❌ No categories found!</p>";
    echo "<p style='color: orange;'><strong>⚠️ Add at least one category before adding furniture:</strong></p>";
    echo "<p>Go to Admin Dashboard → Manage Furniture → scroll down or click <a href='furniture_init.php'>here to auto-add categories</a></p>";
    $status = "⚠️ WARNING";
    $issues[] = "No categories - cannot add furniture. Click link above to initialize.";
}

echo "<h3>Furniture Items</h3>";
$furn_result = mysqli_query($conn, "SELECT COUNT(*) as count FROM furniture");
$furn_data = mysqli_fetch_assoc($furn_result);
$furn_count = $furn_data['count'];

echo "<p>Total furniture items: <strong>$furn_count</strong></p>";

if ($furn_count > 0) {
    echo "<p style='color: green;'>✅ Sample items exist</p>";
    $items = mysqli_query($conn, "SELECT * FROM furniture LIMIT 5");
    echo "<ul>";
    while ($item = mysqli_fetch_assoc($items)) {
        echo "<li>" . htmlspecialchars($item['name']) . " - \$" . $item['price'] . "</li>";
    }
    echo "</ul>";
}

echo "<h3>Admin User</h3>";
$admin_check = mysqli_query($conn, "SELECT * FROM users WHERE username='admin'");
if (mysqli_num_rows($admin_check) > 0) {
    echo "<p style='color: green;'>✅ Admin user exists (username: admin)</p>";
} else {
    echo "<p style='color: red;'>❌ Admin user not found</p>";
    echo "<p>Create admin with password 'admin123' - run db_setup.php</p>";
}

echo "<h3>Test Adding Furniture</h3>";
if ($cat_count > 0) {
    echo "<form method='POST' action='' style='background: #f9f9f9; padding: 20px; border-radius: 5px;'>";
    echo "<p><input type='text' name='test_name' placeholder='Furniture name' required></p>";
    echo "<p>";
    echo "<select name='test_category'>";
    $cats = mysqli_query($conn, "SELECT id, name FROM categories");
    while ($cat = mysqli_fetch_assoc($cats)) {
        echo "<option value='" . $cat['id'] . "'>" . htmlspecialchars($cat['name']) . "</option>";
    }
    echo "</select>";
    echo "</p>";
    echo "<p><input type='number' name='test_price' placeholder='Price' step='0.01' min='0' required></p>";
    echo "<p><button type='submit' name='test_submit' class='btn'>Test Add Furniture</button></p>";
    echo "</form>";
    
    if (isset($_POST['test_submit'])) {
        $test_name = mysqli_real_escape_string($conn, $_POST['test_name']);
        $test_cat = mysqli_real_escape_string($conn, $_POST['test_category']);
        $test_price = mysqli_real_escape_string($conn, $_POST['test_price']);
        
        $insert_sql = "INSERT INTO furniture (name, description, price, category_id, quantity) 
                       VALUES ('$test_name', 'Test item', '$test_price', '$test_cat', 1)";
        
        if (mysqli_query($conn, $insert_sql)) {
            echo "<p style='color: green; background: #d4edda; padding: 15px; border-radius: 5px;'>";
            echo "✅ <strong>SUCCESS!</strong> Furniture item '$test_name' added to database!<br>";
            echo "The form IS working correctly. Check Admin → Manage Furniture to see it.";
            echo "</p>";
        } else {
            echo "<p style='color: red; background: #f8d7da; padding: 15px; border-radius: 5px;'>";
            echo "❌ <strong>ERROR:</strong> " . mysqli_error($conn);
            echo "</p>";
        }
    }
} else {
    echo "<p style='color: orange;'>⚠️ Cannot test - no categories exist yet. See section above.</p>";
}

echo "<hr>";
echo "<h2>Status: <span style='color: " . ($status == '✅ PASS' ? 'green' : ($status == "⚠️ WARNING' ? 'orange' : 'red')) . ";'>" . $status . "</span></h2>";

if (!empty($issues)) {
    echo "<h3>Action Items:</h3>";
    echo "<ol>";
    foreach ($issues as $issue) {
        echo "<li>$issue</li>";
    }
    echo "</ol>";
}

echo "<p style="margin-top: 30px>";
echo "<a href='admin/manage_furniture.php' class='btn'>Go to Manage Furniture</a> ";
echo "<a href='index.php' class='btn'>Go to Home</a>";
echo "</p>";

?>

<style>
    body {
        font-family: Arial, sans-serif;
        max-width: 1000px;
        margin: 20px auto;
        padding: 20px;
        background: #f5f5f5;
    }
    h1, h2, h3 { color: #2c3e50; }
    .btn {
        display: inline-block;
        background: #3498db;
        color: white;
        padding: 10px 20px;
        border-radius: 5px;
        text-decoration: none;
        cursor: pointer;
        border: none;
        margin-right: 10px;
    }
    .btn:hover {
        background: #2980b9;
    }
    input, select {
        padding: 8px;
        border: 1px solid #ddd;
        border-radius: 4px;
        font-size: 14px;
    }
    input[type='text'], input[type='number'], select {
        width: 100%;
        max-width: 400px;
    }
    ul { line-height: 1.8; }
</style>
