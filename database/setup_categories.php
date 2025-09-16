<?php
/**
 * Setup Categories Table for Onyx Restaurant
 * This script creates the categories table and inserts default categories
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
    
    echo "<h2>🔧 Setting up Categories Table</h2>";
    echo "Connected to database successfully!<br><br>";
    
    // Create categories table
    $pdo->exec("CREATE TABLE IF NOT EXISTS `categories` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `name` varchar(50) NOT NULL,
        `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
        PRIMARY KEY (`id`),
        UNIQUE KEY `unique_category_name` (`name`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");
    
    echo "✅ Categories table created successfully!<br>";
    
    // Insert default categories
    $defaultCategories = ['chicken', 'pork', 'beef', 'seafood', 'desserts', 'drinks'];
    $insertedCount = 0;
    
    foreach ($defaultCategories as $category) {
        try {
            $stmt = $pdo->prepare('INSERT IGNORE INTO categories (name) VALUES (?)');
            $stmt->execute([$category]);
            if ($stmt->rowCount() > 0) {
                $insertedCount++;
                echo "✅ Added category: " . ucfirst($category) . "<br>";
            } else {
                echo "ℹ️ Category already exists: " . ucfirst($category) . "<br>";
            }
        } catch (Exception $e) {
            echo "❌ Error adding category '$category': " . $e->getMessage() . "<br>";
        }
    }
    
    echo "<br>📊 Summary:<br>";
    echo "- Categories table: Created/Verified<br>";
    echo "- Default categories inserted: $insertedCount<br>";
    
    // Show all categories
    $stmt = $pdo->query('SELECT * FROM categories ORDER BY name');
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<br><h3>📋 All Categories in Database:</h3>";
    if (empty($categories)) {
        echo "<p>No categories found.</p>";
    } else {
        echo "<ul>";
        foreach ($categories as $cat) {
            echo "<li><strong>" . ucfirst($cat['name']) . "</strong> (ID: {$cat['id']}) - Created: {$cat['created_at']}</li>";
        }
        echo "</ul>";
    }
    
    echo "<br><div style='background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; border: 1px solid #c3e6cb;'>";
    echo "<strong>✅ Setup Complete!</strong><br>";
    echo "You can now add new categories in the admin menu page.";
    echo "</div>";
    
} catch (PDOException $e) {
    echo "❌ Database Error: " . $e->getMessage() . "<br>";
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "<br>";
}
?>

<style>
body { 
    font-family: Arial, sans-serif; 
    margin: 20px; 
    background: #f8f9fa;
}
h2, h3 { color: #333; }
ul { margin: 10px 0; }
li { margin: 5px 0; }
</style>

