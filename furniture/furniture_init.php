<?php
require_once 'config.php';

echo "<h1>🏪 Furniture Categories - Initialize</h1>";

$check = mysqli_query($conn, "SELECT COUNT(*) as count FROM categories");

$data = mysqli_fetch_assoc($check);

if ($data['count'] > 0) {
    echo "<p style='background: #d4edda; color: #155724; padding: 15px; border-radius: 5px;'>";
    echo "✅ <strong>" . $data['count'] . " categories already exist!</strong></p>";
    echo "<p>Existing categories:</p>";
    echo "<ul>";
    $cats = mysqli_query($conn, "SELECT * FROM categories");
    while ($cat = mysqli_fetch_assoc($cats)) {
        echo "<li>" . htmlspecialchars($cat['name']) . "</li>";
    }
    echo "</ul>";
} else {
    echo "<p style='background: #fff3cd; color: #856404; padding: 15px; border-radius: 5px;'>";
    echo "⚠️ No categories found. Adding default categories...</p>";
    
    $default_categories = [
        "Living Room",
        "Bedroom",
        "Dining Room",
        "Kitchen",
        "Office",
        "Outdoor",
        "Storage",
        "Bathroom"
    ];
    
    $count = 0;
    foreach ($default_categories as $cat) {
        $cat_escaped = mysqli_real_escape_string($conn, $cat);
        if (mysqli_query($conn, "INSERT INTO categories (name) VALUES ('$cat_escaped')")) {
            echo "<p style='color: green;'>✅ Added: $cat</p>";
            $count++;
        } else {
            echo "<p style='color: red;'>❌ Failed to add $cat: " . mysqli_error($conn) . "</p>";
        }
    }
    
    echo "<p style='background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin-top: 20px;'>";
    echo "✅ <strong>Success!</strong> Added $count categories. You can now add furniture!";
    echo "</p>";
}

echo "<p style='margin-top: 20px;'>";
echo "<a href='admin/manage_furniture.php' class='btn'>Go to Manage Furniture →</a>";
echo "</p>";

?>

<style>
    body {
        font-family: Arial, sans-serif;
        max-width: 600px;
        margin: 30px auto;
        padding: 20px;
        background: #f5f5f5;
    }
    h1 { color: #2c3e50; }
    .btn {
        display: inline-block;
        background: #3498db;
        color: white;
        padding: 12px 24px;
        border-radius: 5px;
        text-decoration: none;
        font-weight: bold;
    }
    .btn:hover {
        background: #2980b9;
    }
</style>
