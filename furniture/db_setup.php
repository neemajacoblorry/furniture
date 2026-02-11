<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = "localhost";
$username = "root";
$password = "";
$database = "furniture_management";

$conn = mysqli_connect($host, $username, $password);

if (!$conn) {
    die("<h2>❌ MySQL Connection Failed</h2>" .
        "<p>Error: " . mysqli_connect_error() . "</p>" .
        "<p>Make sure MySQL (or MariaDB) is running!</p>" .
        "<p>In XAMPP: Start Apache and MySQL services</p>");
}

echo "<h1>🔧 Furniture Management System - Database Setup</h1>";

$db_check = mysqli_query($conn, "SHOW DATABASES LIKE '$database'");

if (mysqli_num_rows($db_check) == 0) {
    echo "<h2>📦 Creating Database...</h2>";
    
    if (mysqli_query($conn, "CREATE DATABASE $database CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci")) {
        echo "<p style='color: green;'>✅ Database '$database' created successfully!</p>";
    } else {
        echo "<p style='color: red;'>❌ Failed to create database: " . mysqli_error($conn) . "</p>";
        exit;
    }
}

if (!mysqli_select_db($conn, $database)) {
    echo "<p style='color: red;'>❌ Failed to select database: " . mysqli_error($conn) . "</p>";
    exit;
}

echo "<h2>✨ Checking/Creating Tables...</h2>";

$users_sql = "CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    user_type ENUM('admin', 'user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if (mysqli_query($conn, $users_sql)) {
    echo "<p style='color: green;'>✅ Users table OK</p>";
} else {
    echo "<p style='color: red;'>❌ Users table error: " . mysqli_error($conn) . "</p>";
}

$categories_sql = "CREATE TABLE IF NOT EXISTS categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    description TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if (mysqli_query($conn, $categories_sql)) {
    echo "<p style='color: green;'>✅ Categories table OK</p>";
} else {
    echo "<p style='color: red;'>❌ Categories table error: " . mysqli_error($conn) . "</p>";
}

$furniture_sql = "CREATE TABLE IF NOT EXISTS furniture (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    category_id INT,
    quantity INT DEFAULT 1,
    image_url VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if (mysqli_query($conn, $furniture_sql)) {
    echo "<p style='color: green;'>✅ Furniture table OK</p>";
} else {
    echo "<p style='color: red;'>❌ Furniture table error: " . mysqli_error($conn) . "</p>";
}

$orders_sql = "CREATE TABLE IF NOT EXISTS orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    furniture_id INT NOT NULL,
    quantity INT NOT NULL,
    total_price DECIMAL(10,2) NOT NULL,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (furniture_id) REFERENCES furniture(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if (mysqli_query($conn, $orders_sql)) {
    echo "<p style='color: green;'>✅ Orders table OK</p>";
} else {
    echo "<p style='color: red;'>❌ Orders table error: " . mysqli_error($conn) . "</p>";
}

$cart_sql = "CREATE TABLE IF NOT EXISTS cart (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    furniture_id INT NOT NULL,
    quantity INT DEFAULT 1,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (furniture_id) REFERENCES furniture(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if (mysqli_query($conn, $cart_sql)) {
    echo "<p style='color: green;'>✅ Cart table OK</p>";
} else {
    echo "<p style='color: red;'>❌ Cart table error: " . mysqli_error($conn) . "</p>";
}

echo "<hr>";
echo "<h2>👤 Admin User Setup</h2>";

$admin_check = mysqli_query($conn, "SELECT id FROM users WHERE username='admin'");

if (mysqli_num_rows($admin_check) == 0) {
    echo "<p>No admin user found. Creating default admin account...</p>";
    
    $admin_pass_hash = password_hash('admin123', PASSWORD_DEFAULT);
    $admin_sql = "INSERT INTO users (username, email, password, user_type) 
                  VALUES ('admin', 'admin@furniture.com', '$admin_pass_hash', 'admin')";
    
    if (mysqli_query($conn, $admin_sql)) {
        echo "<p style='color: green;'>✅ Admin user created!</p>";
        echo "<p><strong>Login Credentials:</strong></p>";
        echo "<ul>";
        echo "<li>Username: <code>admin</code></li>";
        echo "<li>Email: <code>admin@furniture.com</code></li>";
        echo "<li>Password: <code>admin123</code></li>";
        echo "</ul>";
        echo "<p style='color: red;'><strong>⚠️ Change this password after first login!</strong></p>";
    } else {
        echo "<p style='color: red;'>❌ Failed to create admin: " . mysqli_error($conn) . "</p>";
    }
} else {
    echo "<p style='color: green;'>✅ Admin user already exists</p>";
}

$cat_check = mysqli_query($conn, "SELECT COUNT(*) as count FROM categories");
$cat_result = mysqli_fetch_assoc($cat_check);

if ($cat_result['count'] == 0) {
    echo "<p>No categories found. Adding default categories...</p>";
    
    $categories = ["Living Room", "Bedroom", "Kitchen", "Outdoor", "Office"];
    
    foreach ($categories as $cat) {
        $insert = "INSERT INTO categories (name) VALUES ('$cat')";
        if (mysqli_query($conn, $insert)) {
            echo "<p style='color: green;'>✅ Category '$cat' added</p>";
        }
    }
} else {
    echo "<p style='color: green;'>✅ Categories already exist (" . $cat_result['count'] . " total)</p>";
}

echo "<hr>";
echo "<h2>✅ System Status</h2>";

$tables = ["users", "categories", "furniture", "orders", "cart"];
$all_tables_exist = true;

foreach ($tables as $table) {
    $check = mysqli_query($conn, "SHOW TABLES FROM $database LIKE '$table'");
    if (mysqli_num_rows($check) == 0) {
        echo "<p style='color: red;'>❌ Table '$table' missing</p>";
        $all_tables_exist = false;
    }
}

if ($all_tables_exist) {
    echo "<p style='color: green;'><strong>✅ All tables created successfully!</strong></p>";
    echo "<p>You can now:</p>";
    echo "<ol>";
    echo "<li><a href='index.php'>Go to Homepage</a></li>";
    echo "<li><a href='auth/login.php'>Login to System</a></li>";
    echo "<li><a href='auth/register.php'>Register New Account</a></li>";
    echo "</ol>";
    
    echo "<h3>Next Steps:</h3>";
    echo "<ol>";
    echo "<li>Login with admin account (username: admin, password: admin123)</li>";
    echo "<li>Add some furniture items in Admin > Manage Furniture</li>";
    echo "<li>Create test user accounts and place orders</li>";
    echo "<li>Approve orders as admin</li>";
    echo "</ol>";
} else {
    echo "<p style='color: red;'><strong>❌ Setup incomplete. Please contact support.</strong></p>";
}

mysqli_close($conn);
?>

<style>
    body {
        font-family: Arial, sans-serif;
        max-width: 800px;
        margin: 20px auto;
        padding: 20px;
        background: #f5f5f5;
    }
    h1, h2 { color: #2c3e50; }
    p { line-height: 1.6; }
    code { background: #f0f0f0; padding: 2px 6px; border-radius: 3px; }
    a { color: #3498db; text-decoration: none; }
    a:hover { text-decoration: underline; }
    ul, ol { margin: 10px 0; }
    hr { margin: 30px 0; border: none; border-top: 1px solid #ddd; }
</style>
