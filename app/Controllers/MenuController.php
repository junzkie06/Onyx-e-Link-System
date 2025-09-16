<?php
// app/Controllers/MenuController.php
require_once __DIR__ . '/../Models/Menu.php';

class MenuController {
    public function index($isHome = false) {
        if ($isHome) {
            include __DIR__ . '/../Views/includes/header.php';
            include __DIR__ . '/../Views/home.php';
            // Do NOT include the footer on the homepage
        } else {
            // Check if there's a search parameter
            $searchTerm = isset($_GET['search']) ? trim($_GET['search']) : '';
            
            // Debug: Log search information
            error_log('Search term received: ' . ($searchTerm ? $searchTerm : 'EMPTY'));
            error_log('GET parameters: ' . print_r($_GET, true));
            
            if (!empty($searchTerm)) {
                // Filter menu items based on search term
                $menuItems = Menu::searchItems($searchTerm);
                $searchResultsCount = count($menuItems);
                error_log('Search results count: ' . $searchResultsCount);
            } else {
                // Show all items if no search term
                $menuItems = Menu::getAll();
                $searchResultsCount = 0;
                error_log('No search term, showing all items: ' . count($menuItems));
            }
            
            $allCategories = Menu::getAllCategories(); // Get all unique categories
            include __DIR__ . '/../Views/includes/header.php';
            include __DIR__ . '/../Views/menu.php';
            include __DIR__ . '/../Views/includes/footer.php';
        }
    }
} 