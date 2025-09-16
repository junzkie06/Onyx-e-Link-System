<?php
// api/index.php

header('Content-Type: application/json');

require_once __DIR__ . '/../app/Models/Order.php';

$request = $_SERVER['REQUEST_URI'];
if (($q = strpos($request, '?')) !== false) {
    $request = substr($request, 0, $q);
}

switch ($request) {
    case '/api/menu':
        // Example static menu data (deprecated, now from DB)
        require_once __DIR__ . '/../app/Models/Menu.php';
        $menu = Menu::getAll();
        echo json_encode($menu);
        break;
    case '/api/order':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = json_decode(file_get_contents('php://input'), true);
            if (!isset($data['items']) || !isset($data['total'])) {
                http_response_code(400);
                echo json_encode(['error' => 'Missing items or total']);
                exit;
            }
            $orderId = Order::create($data['items'], $data['total']);
            echo json_encode(['success' => true, 'order_id' => $orderId]);
        } else {
            http_response_code(405);
            echo json_encode(['error' => 'Method Not Allowed']);
        }
        break;
    default:
        http_response_code(404);
        echo json_encode(['error' => 'Not Found']);
        break;
} 