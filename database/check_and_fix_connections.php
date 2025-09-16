<?php
/**
 * Check and Fix Database Connections for Onyx Restaurant
 * This script will check current database state and fix missing foreign key relationships
 */

// Database configuration
$host = 'localhost';
$dbname = 'onyx_dbs';
$username = 'root';
$password = '';

try {
    // Create PDO connection
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<h2>🔍 Database Connection Check</h2>";
    echo "Connected to database successfully!<br><br>";
    
    // Check if tables exist
    echo "<h3>📋 Checking Existing Tables:</h3>";
    $tables = ['menu_items', 'carts', 'cart_items', 'orderss', 'order_items', 'contact_messages'];
    $existingTables = [];
    
    foreach ($tables as $table) {
        $stmt = $pdo->query("SHOW TABLES LIKE '$table'");
        if ($stmt->rowCount() > 0) {
            echo "✅ Table '$table' exists<br>";
            $existingTables[] = $table;
        } else {
            echo "❌ Table '$table' does NOT exist<br>";
        }
    }
    
    echo "<br>";
    
    // Check foreign key relationships
    echo "<h3>🔗 Checking Foreign Key Relationships:</h3>";
    
    // Check cart_items foreign keys
    $stmt = $pdo->query("
        SELECT 
            CONSTRAINT_NAME,
            COLUMN_NAME,
            REFERENCED_TABLE_NAME,
            REFERENCED_COLUMN_NAME
        FROM information_schema.KEY_COLUMN_USAGE 
        WHERE TABLE_SCHEMA = '$dbname' 
        AND TABLE_NAME = 'cart_items' 
        AND REFERENCED_TABLE_NAME IS NOT NULL
    ");
    
    $cartItemsFKs = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (count($cartItemsFKs) >= 2) {
        echo "✅ cart_items foreign keys are properly set<br>";
        foreach ($cartItemsFKs as $fk) {
            echo "   - {$fk['COLUMN_NAME']} → {$fk['REFERENCED_TABLE_NAME']}.{$fk['REFERENCED_COLUMN_NAME']}<br>";
        }
    } else {
        echo "❌ cart_items foreign keys are missing or incomplete<br>";
    }
    
    // Check order_items foreign keys
    $stmt = $pdo->query("
        SELECT 
            CONSTRAINT_NAME,
            COLUMN_NAME,
            REFERENCED_TABLE_NAME,
            REFERENCED_COLUMN_NAME
        FROM information_schema.KEY_COLUMN_USAGE 
        WHERE TABLE_SCHEMA = '$dbname' 
        AND TABLE_NAME = 'order_items' 
        AND REFERENCED_TABLE_NAME IS NOT NULL
    ");
    
    $orderItemsFKs = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (count($orderItemsFKs) >= 2) {
        echo "✅ order_items foreign keys are properly set<br>";
        foreach ($orderItemsFKs as $fk) {
            echo "   - {$fk['COLUMN_NAME']} → {$fk['REFERENCED_TABLE_NAME']}.{$fk['REFERENCED_COLUMN_NAME']}<br>";
        }
    } else {
        echo "❌ order_items foreign keys are missing or incomplete<br>";
    }
    
    echo "<br>";
    
    // If tables exist but foreign keys are missing, offer to fix them
    if (count($existingTables) >= 6) {
        echo "<h3>🔧 Fix Missing Foreign Keys:</h3>";
        echo "<form method='post'>";
        echo "<input type='submit' name='fix_foreign_keys' value='Fix Foreign Key Relationships' style='background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer;'>";
        echo "</form>";
    } else {
        echo "<h3>🚨 Missing Tables Detected:</h3>";
        echo "<p>Some tables are missing. Please run the complete database setup first:</p>";
        echo "<a href='setup_database.php' style='background: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Run Complete Setup</a>";
    }
    
    // Handle foreign key fix request
    if (isset($_POST['fix_foreign_keys'])) {
        echo "<h3>🔧 Fixing Foreign Key Relationships...</h3>";
        
        try {
            // Drop existing foreign keys first
            $pdo->exec("ALTER TABLE `cart_items` DROP FOREIGN KEY IF EXISTS `cart_items_ibfk_1`");
            $pdo->exec("ALTER TABLE `cart_items` DROP FOREIGN KEY IF EXISTS `cart_items_ibfk_2`");
            $pdo->exec("ALTER TABLE `order_items` DROP FOREIGN KEY IF EXISTS `order_items_ibfk_1`");
            $pdo->exec("ALTER TABLE `order_items` DROP FOREIGN KEY IF EXISTS `order_items_ibfk_2`");
            
            // Add foreign keys back
            $pdo->exec("ALTER TABLE `cart_items` ADD CONSTRAINT `cart_items_ibfk_1` FOREIGN KEY (`cart_id`) REFERENCES `carts` (`cart_id`) ON DELETE CASCADE");
            $pdo->exec("ALTER TABLE `cart_items` ADD CONSTRAINT `cart_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `menu_items` (`id`) ON DELETE CASCADE");
            $pdo->exec("ALTER TABLE `order_items` ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orderss` (`order_id`) ON DELETE CASCADE");
            $pdo->exec("ALTER TABLE `order_items` ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `menu_items` (`id`) ON DELETE SET NULL");
            
            echo "✅ Foreign key relationships have been fixed successfully!<br>";
            echo "<script>location.reload();</script>";
            
        } catch (Exception $e) {
            echo "❌ Error fixing foreign keys: " . $e->getMessage() . "<br>";
        }
    }
    
    // Show current database structure
    echo "<h3>📊 Current Database Structure:</h3>";
    foreach ($existingTables as $table) {
        echo "<details>";
        echo "<summary><strong>$table</strong></summary>";
        
        $stmt = $pdo->query("DESCRIBE `$table`");
        $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
        echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
        
        foreach ($columns as $column) {
            echo "<tr>";
            echo "<td>{$column['Field']}</td>";
            echo "<td>{$column['Type']}</td>";
            echo "<td>{$column['Null']}</td>";
            echo "<td>{$column['Key']}</td>";
            echo "<td>{$column['Default']}</td>";
            echo "<td>{$column['Extra']}</td>";
            echo "</tr>";
        }
        echo "</table>";
        echo "</details>";
    }
    
} catch (PDOException $e) {
    echo "❌ Database Error: " . $e->getMessage() . "<br>";
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "<br>";
}
?>

<style>
body { font-family: Arial, sans-serif; margin: 20px; }
h2, h3 { color: #333; }
details { margin: 10px 0; }
summary { cursor: pointer; padding: 5px; background: #f8f9fa; }
table { font-size: 12px; }
th { background: #e9ecef; padding: 5px; }
td { padding: 5px; }
</style>
