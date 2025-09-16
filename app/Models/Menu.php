<?php
require_once __DIR__ . '/Database.php';

class Menu {
    public static function getAll() {
        $db = Database::getConnection();
        $stmt = $db->query('SELECT * FROM menu_items ORDER BY id DESC');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getAvailable() {
        $db = Database::getConnection();
        $stmt = $db->query('SELECT * FROM menu_items WHERE servings_limit IS NULL OR servings_available > 0 ORDER BY id DESC');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getByIds($ids) {
        if (empty($ids)) return [];
        $db = Database::getConnection();
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $db->prepare('SELECT * FROM menu_items WHERE id IN (' . $placeholders . ')');
        $stmt->execute($ids);
        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
        // Re-index by id for easy lookup
        $indexed = [];
        foreach ($items as $item) {
            $indexed[$item['id']] = $item;
        }
        return $indexed;
    }

    public static function getAllCategories() {
        $db = Database::getConnection();
        $stmt = $db->query('SELECT DISTINCT category FROM menu_items WHERE category IS NOT NULL AND category != "" ORDER BY category');
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    public static function searchItems($searchTerm) {
        $db = Database::getConnection();
        $searchPattern = '%' . $searchTerm . '%';
        
        // Debug: Log search details
        error_log('Menu::searchItems called with term: ' . $searchTerm);
        error_log('Search pattern: ' . $searchPattern);
        
        $stmt = $db->prepare('
            SELECT * FROM menu_items 
            WHERE (name LIKE ? OR description LIKE ? OR category LIKE ?) 
            ORDER BY 
                CASE 
                    WHEN name LIKE ? THEN 1
                    WHEN category LIKE ? THEN 2
                    WHEN description LIKE ? THEN 3
                    ELSE 4
                END, name ASC
        ');
        $stmt->execute([
            $searchPattern, $searchPattern, $searchPattern,
            $searchPattern, $searchPattern, $searchPattern
        ]);
        
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        error_log('Database search returned ' . count($results) . ' items');
        
        return $results;
    }
} 