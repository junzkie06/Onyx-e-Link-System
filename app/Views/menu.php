<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' : ''; ?>Onyx Food Ordering</title>
    <link rel="stylesheet" href="/Onyx/public/styles.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
.menu-item {
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 4px 16px rgba(0,0,0,0.10);
    overflow: hidden;
    margin: 0.5rem;
    width: calc(20% - 1rem);
    min-width: 200px;
    max-width: 280px;
    display: flex;
    flex-direction: column;
    align-items: center;
    transition: box-shadow 0.2s;
    flex: 1 1 200px;
}

.menu-item.highlighted {
    box-shadow: 0 0 20px rgba(255, 107, 53, 0.5);
    animation: highlightPulse 2s ease-in-out;
}

@keyframes highlightPulse {
    0%, 100% { box-shadow: 0 0 20px rgba(255, 107, 53, 0.5); }
    50% { box-shadow: 0 0 30px rgba(255, 107, 53, 0.8); }
}
.menu-item-image {
    width: 100%;
    height: 180px;
    object-fit: cover;
    border-top-left-radius: 20px;
    border-top-right-radius: 20px;
    cursor: pointer;
}
.menu-item-content {
    padding: 1.5rem 1rem 1rem 1rem;
    width: 100%;
    text-align: left;
}
.menu-modal {
    display: none;
    position: fixed;
    z-index: 9999;
    left: 0; top: 0; width: 100vw; height: 100vh;
    background: rgba(0,0,0,0.5);
    align-items: center;
    justify-content: center;
}
.menu-modal-content {
    background: #fff;
    border-radius: 16px;
    max-width: 400px;
    width: 90%;
    margin: 5vh auto;
    padding: 2rem 1.5rem 1.5rem 1.5rem;
    position: relative;
    box-shadow: 0 4px 24px rgba(0,0,0,0.2);
}
.menu-modal-content img {
    width: 100%;
    border-radius: 12px;
    margin-bottom: 1rem;
}
.menu-modal-content h2 {
    margin-top: 0;
}
.menu-modal-content .close-modal {
    position: absolute;
    top: 12px;
    right: 18px;
    font-size: 2rem;
    color: #888;
    cursor: pointer;
}
.menu-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    justify-content: center;
    align-items: stretch;
    padding: 1.5rem;
}
.add-to-cart-btn {
    background: #ff6b35;
    color: #fff;
    border: none;
    border-radius: 6px;
    padding: 0.5rem 1rem;
    font-size: 0.9rem;
    font-weight: 600;
    cursor: pointer;
    box-shadow: 0 2px 6px rgba(255,107,53,0.15);
    transition: all 0.2s ease;
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    min-width: 100px;
    justify-content: center;
}
.add-to-cart-btn:hover, .add-to-cart-btn:focus {
    background: #e55a2b;
    color: #fff;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(255,107,53,0.25);
    outline: none;
}
.add-to-cart-btn i {
    font-size: 0.9em;
}
.menu-item.unavailable {
    opacity: 0.6;
    filter: grayscale(100%);
    pointer-events: none;
    position: relative;
}
.menu-item.unavailable .menu-item-image {
    cursor: default;
    pointer-events: none;
}
.menu-item.unavailable .menu-image-link {
    pointer-events: none;
    cursor: default;
}
.menu-item.unavailable .add-to-cart-btn {
    background: #ccc;
    cursor: not-allowed;
    pointer-events: none;
}
.menu-item.unavailable .add-to-cart-btn:hover {
    background: #ccc;
    transform: none;
}
.menu-item.unavailable .quantity-btn {
    background: #ccc;
    cursor: not-allowed;
    pointer-events: none;
}
.menu-item.unavailable .quantity-btn:hover {
    background: #ccc;
}
.menu-item.unavailable .menu-item-content {
    pointer-events: none;
}
.menu-item.unavailable::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0,0,0,0.1);
    pointer-events: none;
    z-index: 5;
}
.unavailable-badge {
    position: absolute;
    top: 10px;
    right: 10px;
    background: #e63946;
    color: white;
    padding: 5px 10px;
    border-radius: 15px;
    font-size: 12px;
    font-weight: bold;
    z-index: 10;
}
.servings-info {
    margin: 0.5rem 0;
    padding: 0.5rem;
    background: #f8f9fa;
    border-radius: 8px;
    border-left: 3px solid #ff6b35;
}
.servings-text {
    font-size: 0.9rem;
    color: #666;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}
.servings-text i {
    color: #ff6b35;
    font-size: 0.8rem;
}
.available-servings {
    color: #2a9d8f;
    font-weight: 600;
}
.no-servings {
    color: #e63946;
    font-weight: 600;
}
/* Cart alert styles */
#cart-alert {
    position: fixed;
    z-index: 99999;
    background: #ff6b35;
    color: #fff;
    border: 1px solid #e55a2b;
    box-shadow: 0 2px 12px rgba(255,107,53,0.15);
    padding: 0.7rem 2rem;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 500;
    opacity: 0;
    pointer-events: none;
    white-space: normal;
    margin-top: 150px;
    margin-right: 100px;

    width: 270px;
    display: block;
    transform: translateY(-100%);
    transition: transform 0.45s cubic-bezier(.4,1.6,.4,1), opacity 0.3s;
    box-sizing: border-box;
}
#cart-alert.show {
    opacity: 1;
    pointer-events: auto;
    transform: translateY(0);
}
#cart-alert.hide {
    opacity: 0;
    pointer-events: none;
    transform: translateX(120%);
    transition: transform 0.45s cubic-bezier(.4,1.6,.4,1), opacity 0.3s;
}





/* Responsive design for quantity selector */
@media (max-width: 768px) {
    .menu-item-footer {
        flex-direction: column;
        gap: 0.75rem;
        align-items: stretch;
    }
    
    .quantity-selector {
        justify-content: center;
        margin: 0.25rem 0;
    }
    
    .add-to-cart-btn {
        width: 100%;
        justify-content: center;
        padding: 0.6rem 1rem;
        font-size: 0.95rem;
    }
    
    .menu-item-price {
        text-align: center;
        min-width: auto;
    }
    
    /* Mobile cart alert */
    #cart-alert {
        top: 80px;
        right: 15px;
        left: 15px;
        width: auto;
        font-size: 13px;
        padding: 0.8rem 1.2rem;
    }
    
    /* Mobile menu grid */
    .menu-item {
        width: calc(50% - 1rem);
        min-width: 150px;
        max-width: none;
    }
}

@media (max-width: 480px) {
    .menu-item {
        width: calc(100% - 1rem);
        min-width: 200px;
    }
}

@media (min-width: 1200px) {
    .menu-item {
        width: calc(20% - 1rem);
        min-width: 220px;
    }
}
.menu-item-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 1rem;
    gap: 0.5rem;
}

.quantity-selector {
    display: flex;
    align-items: center;
    gap: 0.3rem;
    background: #f8f9fa;
    border-radius: 6px;
    padding: 0.25rem;
    border: 1px solid #e9ecef;
}

.quantity-btn {
    background: #ff6b35;
    color: white;
    border: none;
    border-radius: 4px;
    width: 24px;
    height: 24px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    font-size: 12px;
    font-weight: bold;
    transition: all 0.2s ease;
}

.quantity-btn:hover {
    background: #e55a2b;
}

.quantity-btn:disabled {
    background: #ccc;
    cursor: not-allowed;
}

.quantity-display {
    min-width: 30px;
    text-align: center;
    font-weight: 600;
    color: #333;
    font-size: 14px;
}

/* Menu Search Styles */
.menu-search-container {
    position: fixed;
    top: 105px;
    right: 178vh;
    z-index: 100;
    display: flex;
    justify-content: flex-end;
    margin: 0;
}

.menu-search-box {
    position: relative;
    width: 180px;
    max-width: 300px;
}

.menu-search-input {
    width: 100%;
    padding: 12px 45px 12px 45px;
    border: 2px solid #e9ecef;
    border-radius: 25px;
    font-size: 0.9rem;
    background: white;
    transition: all 0.3s ease;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
}

.menu-search-input:focus {
    outline: none;
    border-color: #ff6b35;
    box-shadow: 0 4px 16px rgba(255,107,53,0.2);
}

.menu-search-icon {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #6c757d;
    font-size: 1rem;
    pointer-events: none;
}

.menu-clear-search-btn {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    background: #e9ecef;
    border: none;
    border-radius: 50%;
    width: 24px;
    height: 24px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    color: #6c757d;
    font-size: 0.8rem;
    transition: all 0.2s ease;
}

.menu-clear-search-btn:hover {
    background: #ff6b35;
    color: white;
}

@media (max-width: 768px) {
    .menu-search-container {
        position: relative;
        top: auto;
        right: auto;
        margin: 1rem;
        justify-content: center;
    }
    
    .menu-search-box {
        width: 100%;
        max-width: 400px;
    }
    
    .menu-search-input {
        padding: 10px 40px 10px 40px;
        font-size: 0.9rem;
    }
}
.menu-item-title {
    font-size: 1.2rem;
    font-weight: bold;
    margin-bottom: 0.5rem;
    word-break: break-word;
    white-space: normal;
    overflow: visible;
    text-overflow: unset;
    text-align: center;
}
.menu-item-description {
    font-size: 1rem;
    color: #555;
    word-break: break-word;
    white-space: normal;
    overflow: visible;
    text-overflow: unset;
    text-align: center;
}
.menu-item-content {
    padding: 1.5rem 1rem 1rem 1rem;
    width: 100%;
    text-align: left;
    word-break: break-word;
    white-space: normal;
}
.menu-item {
    min-width: 300px;
    max-width: 380px;
    width: calc(20% - 1rem);
}
.menu-grid {
    padding: 1.5rem;
}
</style>
</head>
<body>
<!-- Cart alert notification -->
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Get base path for links
$base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\') . '/';
?>

<!-- Standalone Header for Menu Page -->
<header class="header">
    <nav class="navbar">
        <div class="nav-brand">
            <h1 style="display:flex;align-items:center;gap:10px;margin:0;font-size:1.7rem;">
                <img src="/Onyx/public/assets/Onyx.png" alt="Onyx Logo" style="height:70px;width:70px;border-radius:50%;object-fit:cover;vertical-align:middle;display:inline-block;"> Onyx
            </h1>
        </div>
        <div class="nav-menu">
            <a href="<?php echo $base; ?>" class="nav-link <?php echo $_SERVER['REQUEST_URI'] == $base ? 'active' : ''; ?>">Home</a>
            <a href="<?php echo $base; ?>about" class="nav-link <?php echo strpos($_SERVER['REQUEST_URI'], $base . 'about') === 0 ? 'active' : ''; ?>">About</a>
            <a href="<?php echo $base; ?>contact" class="nav-link <?php echo strpos($_SERVER['REQUEST_URI'], $base . 'contact') === 0 ? 'active' : ''; ?>">Contact</a>
        </div>
        
        <div class="cart-nav" style="position:relative; margin-left:1rem;">
            <a href="<?php echo $base; ?>cart" class="nav-link" style="position:relative;">
                <i class="fas fa-shopping-cart" style="font-size:1.5rem;"></i>
                <?php $cart_count = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0; ?>
                <!-- <span id="cart-count-badge" style="position:absolute;top:-8px;right:-10px;background:red;color:white;border-radius:50%;padding:2px 5px;font-size:0.7rem;min-width:22px;text-align:center;transition:all 0.2s ease;display:inline-block;font-weight:bold;">
                    <?php echo $cart_count; ?>
                </span> -->
            </a>
            <!-- Cart alert notification -->
            <div id="cart-alert" style="display:none;position:absolute;top:-38px;right:-10px;z-index:1000;background:#28a745;color:white;padding:8px 12px;border-radius:8px;font-size:0.8rem;font-weight:500;box-shadow:0 4px 12px rgba(0,0,0,0.15);opacity:0;transform:translateY(-10px);transition:all 0.3s ease;white-space:nowrap;min-width:200px;text-align:center;"></div>
        </div>
       
        <div class="hamburger" id="hamburger">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </nav>
</header>

<!-- Cart Badge Update Functions -->
<script>
// Direct cart badge update function (no global scope issues)
function updateCartBadgeLocal(newCount) {
    var badge = document.getElementById('cart-count-badge');
    if (badge) {
        badge.textContent = newCount;
        badge.style.transform = 'scale(1.3)';
        badge.style.backgroundColor = '#28a745';
        setTimeout(function() {
            badge.style.transform = 'scale(1)';
            badge.style.backgroundColor = 'red';
        }, 200);
        console.log('Local cart badge updated to:', newCount);
        return true;
    }
    console.error('Cart badge element not found!');
    return false;
}

// Function to show cart alert notification
function showCartAlert(message) {
    var alertDiv = document.getElementById('cart-alert');
    if (alertDiv) {
        alertDiv.textContent = message;
        alertDiv.style.display = 'block';
        alertDiv.style.opacity = '1';
        alertDiv.style.transform = 'translateY(0)';
        
        setTimeout(function() {
            alertDiv.style.opacity = '0';
            alertDiv.style.transform = 'translateY(-10px)';
            setTimeout(function() {
                alertDiv.style.display = 'none';
            }, 300);
        }, 2000);
    }
}

// Debug function to test cart badge
function testCartBadge() {
    var badge = document.getElementById('cart-count-badge');
    if (badge) {
        console.log('Cart badge found! Current value:', badge.textContent);
        updateCartBadgeLocal(99); // Test with number 99
    } else {
        console.error('Cart badge element not found!');
    }
}

// Function to refresh cart badge from server
function refreshCartBadgeLocal() {
    fetch('/Onyx/public/get_cart_count.php', {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.cart_count !== undefined) {
            updateCartBadgeLocal(data.cart_count);
        }
    })
    .catch(error => {
        console.error('Error refreshing cart badge:', error);
    });
}
</script>

<!-- Menu Section -->
<section class="menu-section">
<div class="menu-search-container">
                    <div class="menu-search-box">
                        <i class="fas fa-search menu-search-icon"></i>
                        <input type="text" id="menuSearchInput" placeholder="Search items..." class="menu-search-input">
                        <button type="button" id="menuClearSearch" class="menu-clear-search-btn" style="display: none;">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    </div>
                    
    <div class="container" style="margin-top: 50px;">
        <div class="section-header">
            <div class="header-content">
                <div class="header-text">
                    <h2>Our Menu</h2>
                    <p>Discover our delicious selection of dishes</p>
                </div>
                
            </div>
        </div>
        
        <!-- Category Filter -->
        <div class="category-filter">
            <!-- All Categories as Separate Buttons -->
            <a href="menu" class="category-btn<?php echo !isset($_GET['category']) || $_GET['category'] === 'all' ? ' active' : ''; ?>" data-category="all">All</a>
            <?php 
            // Ensure $allCategories is defined and is an array
            if (!isset($allCategories) || !is_array($allCategories) || empty($allCategories)) {
                // Extract categories from menu items as fallback
                $allCategories = [];
                foreach ($menuItems as $item) {
                    if (!empty($item['category']) && !in_array($item['category'], $allCategories)) {
                        $allCategories[] = $item['category'];
                    }
                }
                sort($allCategories);
            }
            ?>
            <?php foreach ($allCategories as $category): ?>
                <a href="menu?category=<?= urlencode($category) ?>" class="category-btn<?php echo (isset($_GET['category']) && $_GET['category'] === $category) ? ' active' : ''; ?>" data-category="<?= htmlspecialchars($category) ?>"><?= ucfirst(htmlspecialchars($category)) ?></a>
            <?php endforeach; ?>
        </div>



        <!-- Menu Grid -->
        <div class="menu-grid" id="menuGrid">
            <?php
            // Menu items data
            // Debug: Print menu items and their categories
            echo "<!-- Debug: Total menu items: " . count($menuItems) . " -->";
            $itemCategories = [];
            foreach ($menuItems as $item) {
                if (!empty($item['category'])) {
                    $itemCategories[] = $item['category'];
                }
            }
            echo "<!-- Debug: Categories from menu items: " . implode(', ', array_unique($itemCategories)) . " -->";
            ?>
            <?php
            // Filter menu items by selected category if set
            $selectedCategory = isset($_GET['category']) ? $_GET['category'] : 'all';
            if ($selectedCategory !== 'all') {
                $menuItems = array_filter($menuItems, function($item) use ($selectedCategory) {
                    return isset($item['category']) && $item['category'] === $selectedCategory;
                });
                // Re-index array for foreach
                $menuItems = array_values($menuItems);
            }
            ?>
            <?php foreach ($menuItems as $item): 
                $isUnavailable = isset($item['servings_limit']) && $item['servings_limit'] !== null && $item['servings_available'] <= 0;
            ?>
                <div class="menu-item <?= $isUnavailable ? 'unavailable' : '' ?>" data-category="<?= htmlspecialchars($item['category'] ?? '') ?>" id="item-<?= $item['id'] ?>">
                    <?php if ($isUnavailable): ?>
                        <div class="unavailable-badge">Out of Stock</div>
                    <?php endif; ?>
                    <a href="#" class="menu-image-link" data-id="<?= $item['id'] ?>" data-name="<?= htmlspecialchars($item['name']) ?>" data-description="<?= htmlspecialchars($item['description']) ?>" data-price="<?= number_format($item['price'], 2) ?>" data-image="<?= htmlspecialchars($item['image']) ?>">
                        <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" class="menu-item-image">
                    </a>
                    <div class="menu-item-content">
                        <h3 class="menu-item-title"><?= htmlspecialchars($item['name']) ?></h3>
                        <p class="menu-item-description"><?= htmlspecialchars($item['description']) ?></p>
                        
                        <!-- Servings Information -->
                        <?php if (isset($item['servings_limit']) && $item['servings_limit'] !== null): ?>
                            <div class="servings-info">
                                <span class="servings-text">
                                    <i class="fas fa-utensils"></i>
                                    <?php if ($item['servings_available'] > 0): ?>
                                        <span class="available-servings"><?= $item['servings_available'] ?>/<?= $item['servings_limit'] ?> servings left</span>
                                    <?php else: ?>
                                        <span class="no-servings">0/<?= $item['servings_limit'] ?> servings left (Out of stock)</span>
                                    <?php endif; ?>
                                </span>
                            </div>
                        <?php endif; ?>
                        
                        <div class="menu-item-footer">
                            <span class="menu-item-price">₱<?= number_format($item['price'], 2) ?></span>
                            <div class="quantity-selector">
                                <button type="button" class="quantity-btn minus-btn" data-product-id="<?= $item['id'] ?>" <?= $isUnavailable ? 'disabled' : '' ?>>
                                    <i class="fas fa-minus"></i>
                                </button>
                                <span class="quantity-display" data-product-id="<?= $item['id'] ?>">1</span>
                                <button type="button" class="quantity-btn plus-btn" data-product-id="<?= $item['id'] ?>" <?= $isUnavailable ? 'disabled' : '' ?>>
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                            <button type="button" class="add-to-cart-btn" data-product-id="<?= $item['id'] ?>" <?= $isUnavailable ? 'disabled' : '' ?>>
                                <i class="fas fa-shopping-cart"></i> <?= $isUnavailable ? 'Unavailable' : 'Add to Cart' ?>
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        

    </div>
</section>

<!-- Cart Modal -->
<div class="cart-modal" id="cartModal">
    <div class="cart-content">
        <div class="cart-header">
            <h3>Your Cart</h3>
            <button class="close-cart" id="closeCart">&times;</button>
        </div>
        <div class="cart-items" id="cartItems">
            <!-- Cart items will be populated by JavaScript -->
        </div>
        <div class="cart-footer">
            <div class="cart-total">
                <span>Total:</span>
                <span id="cartTotal">₱0.00</span>
            </div>
            <button class="btn-primary" id="checkoutBtn">Checkout</button>
        </div>
    </div>
</div>

<!-- Modal for menu item details -->
<div id="menuModal" class="menu-modal">
  <div class="menu-modal-content">
    <span id="closeMenuModal" class="close-modal">&times;</span>
    <div id="modalDetails"></div>
  </div>
</div>

<div id="noItemsMsg" style="display:none; text-align:center; color:#888; font-size:1.2rem; margin-top:2rem;">No items found in this category.</div>
<div id="filterMessage" style="display:none; text-align:center; color:#fff; font-size:1.2rem; margin-top:2rem; background:#ff6b35; padding:10px 20px; border-radius:20px; z-index:1000;"></div>

<script>
    var menuItems = <?php echo json_encode($menuItems); ?>;
</script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Test cart badge on page load
    console.log('Page loaded, testing cart badge...');
    setTimeout(function() {
        testCartBadge();
    }, 500);
    const buttons = document.querySelectorAll('.category-btn');
    const items = document.querySelectorAll('.menu-item');
    const noItemsMsg = document.getElementById('noItemsMsg');
    
    // Search functionality
    const searchInput = document.getElementById('menuSearchInput');
    const clearSearchBtn = document.getElementById('menuClearSearch');
    let searchTimeout;
    
    // Handle hash navigation for search results
    if (window.location.hash) {
        const itemId = window.location.hash.replace('#item-', '');
        const targetItem = document.getElementById('item-' + itemId);
        if (targetItem) {
            // Scroll to the item
            setTimeout(() => {
                targetItem.scrollIntoView({ behavior: 'smooth', block: 'center' });
                // Add highlight effect
                targetItem.classList.add('highlighted');
                setTimeout(() => {
                    targetItem.classList.remove('highlighted');
                }, 2000);
            }, 500);
        }
    }
    


    function updateNoItemsMsg() {
        let anyVisible = false;
        items.forEach(item => {
            if (item.style.display !== 'none') anyVisible = true;
        });
        noItemsMsg.style.display = anyVisible ? 'none' : '';
    }
    
    // Search functionality
    function performSearch() {
        const searchTerm = searchInput.value.toLowerCase().trim();
        console.log('Performing search for:', searchTerm);
        
        // Get currently active category
        const activeButton = document.querySelector('.category-btn.active');
        const selectedCategory = activeButton ? activeButton.getAttribute('data-category') : 'all';
        
        // Apply filters with current search term and category
        applyFilters(selectedCategory, searchTerm);
        
        // Deactivate all category buttons when searching
        if (searchTerm !== '') {
            buttons.forEach(b => b.classList.remove('active'));
        }
    }
    
    // Search input event listener
    searchInput.addEventListener('input', function() {
        const hasValue = this.value.trim() !== '';
        clearSearchBtn.style.display = hasValue ? 'flex' : 'none';
        
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(performSearch, 300);
    });
    
    // Clear search button
    clearSearchBtn.addEventListener('click', function() {
        searchInput.value = '';
        clearSearchBtn.style.display = 'none';
        performSearch(); // Reset the display
        console.log('Search cleared');
    });


    
    // Function to show filter message
    function showFilterMessage(message) {
        // Create or update filter message element
        let filterMsg = document.getElementById('filterMessage');
        if (!filterMsg) {
            filterMsg = document.createElement('div');
            filterMsg.id = 'filterMessage';
            filterMsg.style.cssText = `
                position: fixed;
                top: 100px;
                left: 50%;
                transform: translateX(-50%);
                background: #ff6b35;
                color: white;
                padding: 10px 20px;
                border-radius: 20px;
                z-index: 1000;
                font-weight: 600;
                box-shadow: 0 4px 12px rgba(255,107,53,0.3);
            `;
            document.body.appendChild(filterMsg);
        }
        
        filterMsg.textContent = message;
        filterMsg.style.display = 'block';
        
        // Hide message after 2 seconds
        setTimeout(() => {
            filterMsg.style.display = 'none';
        }, 2000);
    }

    // Function to apply both category and search filters
    function applyFilters(selectedCategory, searchTerm) {
        let foundItems = 0;
        let totalItems = items.length;
        
        items.forEach(item => {
            const itemCategory = item.getAttribute('data-category');
            const itemName = item.querySelector('.menu-item-title').textContent.toLowerCase();
            const itemDescription = item.querySelector('.menu-item-description').textContent.toLowerCase();
            const itemCategoryLower = itemCategory.toLowerCase();
            
            // Check if item matches category filter
            const matchesCategory = selectedCategory === 'all' || itemCategory === selectedCategory;
            
            // Check if item matches search filter
            const matchesSearch = searchTerm === '' || 
                itemName.includes(searchTerm) || 
                itemDescription.includes(searchTerm) || 
                itemCategoryLower.includes(searchTerm);
            
            // Show item only if it matches both filters
            if (matchesCategory && matchesSearch) {
                item.style.display = 'flex';
                foundItems++;
                console.log('✓ Showing item:', item.querySelector('.menu-item-title').textContent);
            } else {
                item.style.display = 'none';
                console.log('✗ Hiding item:', item.querySelector('.menu-item-title').textContent);
            }
        });
        
        console.log(`Filtered items: Found ${foundItems} out of ${totalItems} total items`);
        
        // Show message for category filtering (not for search)
        if (selectedCategory !== 'all' && searchTerm === '') {
            if (foundItems > 0) {
                showFilterMessage(`Showing ${foundItems} items from ${selectedCategory} category`);
            } else {
                showFilterMessage(`No items found in ${selectedCategory} category`);
            }
        }
        
        updateNoItemsMsg();
    }
    updateNoItemsMsg(); // Initial check

    // Modal logic for menu item view
    document.querySelectorAll('.menu-image-link').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Check if item is unavailable
            if (this.closest('.menu-item').classList.contains('unavailable')) {
                alert('This item is currently out of stock and cannot be added to cart.');
                return; // Don't open modal for unavailable items
            }
            
            const name = this.getAttribute('data-name');
            const description = this.getAttribute('data-description');
            const price = this.getAttribute('data-price');
            const image = this.getAttribute('data-image');
            document.getElementById('modalDetails').innerHTML = `
                <img src="${image}" alt="${name}">
                <h2>${name}</h2>
                <p>${description}</p>
                <div style="font-size:1.3rem; color:#2563eb; font-weight:700; margin-bottom:1rem;">₱${price}</div>
            `;
            document.getElementById('menuModal').style.display = 'flex';
        });
    });
    document.getElementById('closeMenuModal').onclick = function() {
        document.getElementById('menuModal').style.display = 'none';
    };
    window.addEventListener('click', function(e) {
        if (e.target === document.getElementById('menuModal')) {
            document.getElementById('menuModal').style.display = 'none';
        }
    });

    // Quantity selector functionality
    document.body.addEventListener('click', function(e) {
        // Handle minus button clicks
        if (e.target.closest('.minus-btn')) {
            var btn = e.target.closest('.minus-btn');
            var productId = btn.getAttribute('data-product-id');
            var quantityDisplay = document.querySelector('.quantity-display[data-product-id="' + productId + '"]');
            var currentQuantity = parseInt(quantityDisplay.textContent);
            
            if (currentQuantity > 1) {
                quantityDisplay.textContent = currentQuantity - 1;
            }
        }
        
        // Handle plus button clicks
        if (e.target.closest('.plus-btn')) {
            var btn = e.target.closest('.plus-btn');
            var productId = btn.getAttribute('data-product-id');
            var quantityDisplay = document.querySelector('.quantity-display[data-product-id="' + productId + '"]');
            var currentQuantity = parseInt(quantityDisplay.textContent);
            
            // Check if there are enough servings available
            var menuItem = btn.closest('.menu-item');
            var servingsInfo = menuItem.querySelector('.servings-info');
            if (servingsInfo) {
                var servingsText = servingsInfo.querySelector('.servings-text');
                var availableSpan = servingsText.querySelector('.available-servings');
                if (availableSpan) {
                    var availableServings = parseInt(availableSpan.textContent);
                    if (currentQuantity < availableServings) {
                        quantityDisplay.textContent = currentQuantity + 1;
                    } else {
                        alert('Cannot add more than available servings.');
                    }
                } else {
                    // No servings limit, allow unlimited quantity
                    quantityDisplay.textContent = currentQuantity + 1;
                }
            } else {
                // No servings limit, allow unlimited quantity
                quantityDisplay.textContent = currentQuantity + 1;
            }
        }
    });

    // Add to Cart AJAX logic using event delegation (reliable for dynamic content)
    document.body.addEventListener('click', function(e) {
        if (e.target.closest('.add-to-cart-btn')) {
            var btn = e.target.closest('.add-to-cart-btn');
            
            // Check if item is unavailable
            if (btn.disabled || btn.closest('.menu-item').classList.contains('unavailable')) {
                alert('This item is currently out of stock and cannot be added to cart.');
                e.preventDefault();
                return;
            }
            
            var productId = btn.getAttribute('data-product-id');
            var quantityDisplay = document.querySelector('.quantity-display[data-product-id="' + productId + '"]');
            var quantity = parseInt(quantityDisplay.textContent);
            
            fetch('/Onyx/public/add_to_cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: 'product_id=' + encodeURIComponent(productId) + '&quantity=' + encodeURIComponent(quantity)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Use the correct cart count from server response
                    if (data.cart_count !== undefined) {
                        updateCartBadgeLocal(data.cart_count);
                        console.log('Cart updated from server: ' + data.cart_count + ' total items');
                    } else {
                        // Fallback: calculate locally if server doesn't return count
                        var badge = document.getElementById('cart-count-badge');
                        if (badge) {
                            var currentCount = parseInt(badge.textContent) || 0;
                            var newCount = currentCount + quantity;
                            updateCartBadgeLocal(newCount);
                            console.log('Cart updated locally: ' + currentCount + ' + ' + quantity + ' = ' + newCount);
                        }
                    }
                    // Show cart alert notification with improved auto-close
                    var item = menuItems.find(i => i.id == productId);
                    var alertDiv = document.getElementById('cart-alert');
                    if (alertDiv && item) {
                        alertDiv.textContent = quantity + 'x "' + item.name + '" added to cart!';
                        alertDiv.classList.remove('hide');
                        alertDiv.style.display = 'block';
                        // Force reflow for transition restart
                        void alertDiv.offsetWidth;
                        alertDiv.classList.add('show');
                        
                        // Clear any existing timeout
                        if (alertDiv._timeout) {
                            clearTimeout(alertDiv._timeout);
                        }
                        
                        // Auto-close alert after 2.5 seconds with smooth animation
                        alertDiv._timeout = setTimeout(function() {
                            alertDiv.classList.remove('show');
                            alertDiv.classList.add('hide');
                            // Hide completely after fade out animation
                            setTimeout(function() { 
                                alertDiv.style.display = 'none';
                                alertDiv.classList.remove('hide');
                                // Refresh cart badge count when alert closes to ensure accuracy
                                refreshCartBadgeLocal();
                            }, 400);
                        }, 2500);
                    }
                    // Update servings display for this item
                    var menuItem = btn.closest('.menu-item');
                    var servingsInfo = menuItem.querySelector('.servings-info');
                    if (servingsInfo) {
                        var servingsText = servingsInfo.querySelector('.servings-text');
                        var availableSpan = servingsText.querySelector('.available-servings');
                        if (availableSpan) {
                            var currentServings = parseInt(availableSpan.textContent);
                            var remainingServings = currentServings - quantity;
                            if (remainingServings > 0) {
                                availableSpan.textContent = remainingServings + ' servings left';
                                // Reset quantity to 1
                                quantityDisplay.textContent = '1';
                            } else {
                                // Item is now out of stock
                                menuItem.classList.add('unavailable');
                                servingsText.innerHTML = '<i class="fas fa-utensils"></i><span class="no-servings">Out of stock</span>';
                                btn.disabled = true;
                                btn.innerHTML = '<i class="fas fa-shopping-cart"></i> Unavailable';
                                
                                // Disable quantity buttons
                                var minusBtn = menuItem.querySelector('.minus-btn');
                                var plusBtn = menuItem.querySelector('.plus-btn');
                                if (minusBtn) minusBtn.disabled = true;
                                if (plusBtn) plusBtn.disabled = true;
                                
                                // Add out of stock badge
                                if (!menuItem.querySelector('.unavailable-badge')) {
                                    var badge = document.createElement('div');
                                    badge.className = 'unavailable-badge';
                                    badge.textContent = 'Out of Stock';
                                    menuItem.appendChild(badge);
                                }
                            }
                        }
                    } else {
                        // Reset quantity to 1 if no servings limit
                        quantityDisplay.textContent = '1';
                    }
                    
                    // No page reload needed - cart badge updates automatically
                }
            });
            e.preventDefault();
        }
    });
});
</script>
<script src="/Onyx/public/script.js"></script>
</body>
</html> 