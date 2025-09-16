<?php
require_once __DIR__ . '/Database.php';

class Order {
    public static function create($items, $total) {
        $db = Database::getConnection();
        $stmt = $db->prepare('INSERT INTO orders (items, total) VALUES (?, ?)');
        $stmt->execute([json_encode($items), $total]);
        return $db->lastInsertId();
    }
} 