<?php
/**
 * Database Setup Script for Onyx Restaurant
 * This script will create all the necessary tables with proper foreign key relationships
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
    
    echo "Connected to database successfully!\n";
    
    // Read the SQL file
    $sqlFile = __DIR__ . '/complete_database_schema.sql';
    
    if (!file_exists($sqlFile)) {
        throw new Exception("SQL file not found: $sqlFile");
    }
    
    $sql = file_get_contents($sqlFile);
    
    // Execute the SQL
    $pdo->exec($sql);
    
    echo "Database schema created successfully!\n";
    echo "All tables are now connected with proper foreign key relationships.\n";
    
    // Verify the tables were created
    $tables = ['menu_items', 'carts', 'cart_items', 'orderss', 'order_items', 'contact_messages'];
    
    foreach ($tables as $table) {
        $stmt = $pdo->query("SHOW TABLES LIKE '$table'");
        if ($stmt->rowCount() > 0) {
            echo "✓ Table '$table' created successfully\n";
        } else {
            echo "✗ Table '$table' creation failed\n";
        }
    }
    
    // Show foreign key relationships
    echo "\nForeign Key Relationships:\n";
    echo "1. cart_items.cart_id → carts.cart_id (CASCADE)\n";
    echo "2. cart_items.product_id → menu_items.id (CASCADE)\n";
    echo "3. order_items.order_id → orderss.order_id (CASCADE)\n";
    echo "4. order_items.product_id → menu_items.id (SET NULL)\n";
    
} catch (PDOException $e) {
    echo "Database Error: " . $e->getMessage() . "\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
