<?php
// app/Controllers/CartController.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../Models/Menu.php';

class CartController {
    public function index() {
        $cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
        $menuItems = [];
        if (!empty($cart)) {
            $menuItems = Menu::getByIds(array_keys($cart));
        }
        include __DIR__ . '/../Views/cart.php';
    }
} 