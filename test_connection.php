<?php
/**
 * Database Connection Test
 *
 * Run this to verify your database is set up correctly
 * Access: http://localhost/web1/test_connection.php
 */

echo "<h2>🔍 Database Connection Test</h2>";

// Test 1: Check if db_connect.php exists
echo "<h3>Test 1: Files Check</h3>";
if (file_exists('php/db_connect.php')) {
    echo "✅ db_connect.php found<br>";
} else {
    echo "❌ db_connect.php NOT found<br>";
}

// Test 2: Try to connect
echo "<h3>Test 2: Database Connection</h3>";
try {
    require_once 'php/db_connect.php';
    echo "✅ Connected to database successfully<br>";
    echo "Database: <strong>razer_website</strong><br><br>";

    // Test 3: Check if tables exist
    echo "<h3>Test 3: Tables Check</h3>";

    $tables = ['users', 'products'];
    foreach ($tables as $table) {
        $result = $conn->query("SHOW TABLES LIKE '$table'");
        if ($result && $result->num_rows > 0) {
            echo "✅ Table '<strong>$table</strong>' exists<br>";

            // Count rows
            $count_result = $conn->query("SELECT COUNT(*) as count FROM $table");
            $count = $count_result->fetch_assoc()['count'];
            echo "&nbsp;&nbsp;&nbsp;└─ Rows: $count<br>";
        } else {
            echo "❌ Table '<strong>$table</strong>' NOT found<br>";
        }
    }

    // Test 4: Check for admin user
    echo "<h3>Test 4: Admin User Check</h3>";
    $admin_check = $conn->query("SELECT username, email, created_at FROM users WHERE username = 'admin'");

    if ($admin_check && $admin_check->num_rows > 0) {
        $admin = $admin_check->fetch_assoc();
        echo "✅ Admin user exists<br>";
        echo "&nbsp;&nbsp;&nbsp;Username: <strong>" . htmlspecialchars($admin['username']) . "</strong><br>";
        echo "&nbsp;&nbsp;&nbsp;Email: " . htmlspecialchars($admin['email']) . "<br>";
        echo "&nbsp;&nbsp;&nbsp;Created: " . $admin['created_at'] . "<br>";
    } else {
        echo "❌ Admin user NOT found<br>";
        echo "<strong style='color: red;'>⚠️ This is likely your problem!</strong><br>";
    }

    // Test 5: Check products
    echo "<h3>Test 5: Products Check</h3>";
    $products_result = $conn->query("SELECT COUNT(*) as count FROM products");
    if ($products_result) {
        $product_count = $products_result->fetch_assoc()['count'];
        echo "✅ Products table accessible<br>";
        echo "&nbsp;&nbsp;&nbsp;Total products: <strong>$product_count</strong><br>";

        if ($product_count > 0) {
            echo "<br>Sample products:<br>";
            $sample = $conn->query("SELECT product_name, category, price FROM products LIMIT 3");
            while ($row = $sample->fetch_assoc()) {
                echo "&nbsp;&nbsp;&nbsp;• " . htmlspecialchars($row['product_name']) . " (" . htmlspecialchars($row['category']) . ") - $" . $row['price'] . "<br>";
            }
        }
    }

    $conn->close();

} catch (Exception $e) {
    echo "❌ Database connection failed<br>";
    echo "Error: " . $e->getMessage() . "<br>";
}

echo "<hr>";
echo "<h3>📋 Next Steps:</h3>";
echo "<ol>";
echo "<li>If admin user is missing: <a href='setup_admin.php'><strong>Run setup_admin.php</strong></a></li>";
echo "<li>If tables are missing: Import the database from db/razer_website.sql in phpMyAdmin</li>";
echo "<li>If connection fails: Check XAMPP MySQL is running</li>";
echo "<li>After fixing: <a href='login.php'>Try logging in again</a></li>";
echo "</ol>";

echo "<hr>";
echo "<small style='color: #666;'>⚠️ Delete this file (test_connection.php) after debugging is complete.</small>";
?>
