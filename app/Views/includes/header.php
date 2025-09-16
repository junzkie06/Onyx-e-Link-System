<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Get base path for links
$base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\') . '/';

// Load menu items for search if we're on the menu page
// (No longer needed, but you can keep/remove as desired)
?>
<!-- Header -->
<header class="header">
    <nav class="navbar">
        <div class="nav-brand">
            <h1>
                <img src="/Onyx/public/assets/Onyx.png" alt="Onyx Logo"> Onyx
            </h1>
        </div>
        <div class="nav-menu" id="navMenu">
            <a href="<?php echo $base; ?>" class="nav-link <?php echo $_SERVER['REQUEST_URI'] == $base ? 'active' : ''; ?>">Home</a>
            <!-- <a href="<?php echo $base; ?>menu" class="nav-link <?php echo strpos($_SERVER['REQUEST_URI'], $base . 'menu') === 0 ? 'active' : ''; ?>">Menu</a> -->
            <a href="<?php echo $base; ?>about" class="nav-link <?php echo strpos($_SERVER['REQUEST_URI'], $base . 'about') === 0 ? 'active' : ''; ?>">About</a>
            <a href="<?php echo $base; ?>contact" class="nav-link <?php echo strpos($_SERVER['REQUEST_URI'], $base . 'contact') === 0 ? 'active' : ''; ?>">Contact</a>
        </div>
        
        <!-- Removed Search Bar -->

        <!-- <div class="cart-nav" style="position:relative; margin-left:1rem;">
            <a href="<?php echo $base; ?>cart" class="nav-link" style="position:relative;">
                <i class="fas fa-shopping-cart" style="font-size:1.5rem;"></i>
                <?php $cart_count = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0; ?>
                <span id="cart-count-badge" style="position:absolute;top:-8px;right:-10px;background:red;color:white;border-radius:50%;padding:2px 5px;font-size:0.6rem;min-width:22px;text-align:center;">
                    <?php echo $cart_count; ?>
                </span>
            </a>
            <!-- Cart alert notification -->
            <div id="cart-alert" style="display:none;position:absolute;top:-38px;right:-10px;z-index:1000;"></div>
        </div> 
       
        <div class="hamburger" id="hamburger">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </nav>
</header>

<style>
.header {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    border-bottom: 1px solid rgba(255, 255, 255, 0.2);
    z-index: 1000;
    box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
}

.navbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0.5rem 2rem;
    max-width: 1400px;
    margin: 0 auto;
    position: relative;
}

.nav-brand h1 {
    display: flex;
    align-items: center;
    gap: 12px;
    margin: 0;
    font-size: 1.7rem;
    font-weight: 700;
    color: #333;
}

.nav-brand img {
    height: 50px;
    width: 50px;
    border-radius: 50%;
    object-fit: cover;
    vertical-align: middle;
    display: inline-block;
}

.nav-menu {
    display: flex;
    align-items: center;
    gap: 2rem;
    list-style: none;
    margin: 0;
    padding: 0;
}

.nav-link {
    text-decoration: none;
    color: #666;
    font-weight: 500;
    font-size: 0.95rem;
    padding: 0.5rem 0;
    transition: all 0.3s ease;
    position: relative;
}

.nav-link:hover {
    color: #ff6b35;
}

.nav-link.active {
    color: #ff6b35;
    font-weight: 600;
}

.nav-link.active::after {
    content: '';
    position: absolute;
    bottom: -2px;
    left: 0;
    right: 0;
    height: 2px;
    background: #ff6b35;
    border-radius: 1px;
}

.hamburger {
    display: none;
    flex-direction: column;
    cursor: pointer;
    padding: 0.5rem;
    z-index: 1001;
    background: transparent;
    border: none;
    outline: none;
}

.hamburger span {
    width: 25px;
    height: 3px;
    background: #333;
    margin: 3px 0;
    transition: all 0.3s ease;
    border-radius: 2px;
    display: block;
}

.hamburger.active span:nth-child(1) {
    transform: rotate(45deg) translate(5px, 5px);
}

.hamburger.active span:nth-child(2) {
    opacity: 0;
}

.hamburger.active span:nth-child(3) {
    transform: rotate(-45deg) translate(7px, -6px);
}

/* Mobile Responsive */
@media (max-width: 768px) {
    .navbar {
        padding: 0.5rem 1rem;
    }
    
    .nav-brand h1 {
        font-size: 1.4rem;
    }
    
    .nav-brand img {
        height: 40px;
        width: 40px;
    }
    
    .nav-menu {
        position: fixed;
        top: 0;
        right: -100%;
        width: 280px;
        height: 100vh;
        background: rgba(255, 255, 255, 0.98);
        backdrop-filter: blur(20px);
        flex-direction: column;
        justify-content: flex-start;
        align-items: flex-start;
        padding: 5rem 2rem 2rem 2rem;
        gap: 1.5rem;
        transition: all 0.3s ease;
        box-shadow: -5px 0 20px rgba(0, 0, 0, 0.1);
        border-left: 1px solid rgba(255, 255, 255, 0.2);
        z-index: 1000;
        transform: translateX(0);
    }
    
    .nav-menu.active {
        right: 0;
        transform: translateX(0);
    }
    
    .nav-menu:not(.active) {
        right: -100%;
        transform: translateX(100%);
    }
    
    .nav-link {
        font-size: 1.1rem;
        padding: 0.75rem 0;
        width: 100%;
        border-bottom: 1px solid rgba(0, 0, 0, 0.1);
    }
    
    .nav-link.active::after {
        display: none;
    }
    
    .nav-link.active {
        background: rgba(255, 107, 53, 0.1);
        padding: 0.75rem 1rem;
        border-radius: 6px;
        border-bottom: none;
    }
    
    .hamburger {
        display: flex !important;
        align-items: center;
        justify-content: center;
    }
    
    /* Overlay when menu is open */
    .nav-menu.active::before {
        content: '';
        position: fixed;
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        background: rgba(0, 0, 0, 0.5);
        z-index: -1;
    }
    
    /* Ensure nav-menu is properly positioned */
    .nav-menu {
        z-index: 1000;
    }
}

@media (max-width: 480px) {
    .navbar {
        padding: 0.5rem 0.75rem;
    }
    
    .nav-brand h1 {
        font-size: 1.2rem;
        gap: 8px;
    }
    
    .nav-brand img {
        height: 35px;
        width: 35px;
    }
    
    .nav-menu {
        width: 100vw;
        right: -100vw;
        transform: translateX(100vw);
    }
    
    .nav-menu.active {
        right: 0;
        transform: translateX(0);
    }
    
    .nav-menu:not(.active) {
        right: -100vw;
        transform: translateX(100vw);
    }
}

/* Animation for menu items */
.nav-menu.active .nav-link {
    animation: slideInRight 0.3s ease forwards;
    opacity: 0;
}

.nav-menu.active .nav-link:nth-child(1) { animation-delay: 0.1s; }
.nav-menu.active .nav-link:nth-child(2) { animation-delay: 0.2s; }
.nav-menu.active .nav-link:nth-child(3) { animation-delay: 0.3s; }

@keyframes slideInRight {
    from {
        opacity: 0;
        transform: translateX(30px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

/* Cart alert notification styles */
#cart-alert {
    background: #28a745;
    color: white;
    padding: 8px 12px;
    border-radius: 8px;
    font-size: 0.8rem;
    font-weight: 500;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    opacity: 0;
    transform: translateY(-10px);
    transition: all 0.3s ease;
    white-space: nowrap;
    min-width: 200px;
    text-align: center;
}

#cart-alert.show {
    opacity: 1;
    transform: translateY(0);
}

#cart-alert.hide {
    opacity: 0;
    transform: translateY(-10px);
}

#cart-count-badge {
    transition: all 0.2s ease;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const hamburger = document.getElementById('hamburger');
    const navMenu = document.getElementById('navMenu');
    
    // Function to open menu
    function openMenu() {
        hamburger.classList.add('active');
        navMenu.classList.add('active');
        document.body.style.overflow = 'hidden';
        console.log('Menu opened');
    }
    
    // Function to close menu
    function closeMenu() {
        hamburger.classList.remove('active');
        navMenu.classList.remove('active');
        document.body.style.overflow = '';
        console.log('Menu closed');
    }
    
    hamburger.addEventListener('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        if (navMenu.classList.contains('active')) {
            closeMenu();
        } else {
            openMenu();
        }
    });
    
    // Close menu when clicking on a link
    const navLinks = document.querySelectorAll('.nav-link');
    navLinks.forEach(link => {
        link.addEventListener('click', () => {
            closeMenu();
        });
    });
    
    // Close menu when clicking outside
    document.addEventListener('click', function(e) {
        if (!hamburger.contains(e.target) && !navMenu.contains(e.target)) {
            closeMenu();
        }
    });
    
    // Close menu on window resize
    window.addEventListener('resize', function() {
        if (window.innerWidth > 768) {
            closeMenu();
        }
    });
    
    // Close menu on escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && navMenu.classList.contains('active')) {
            closeMenu();
        }
    });
});

// Global cart badge update function
function updateCartBadgeGlobal(newCount) {
    var badge = document.getElementById('cart-count-badge');
    if (badge) {
        badge.textContent = newCount;
        badge.style.transform = 'scale(1.3)';
        badge.style.backgroundColor = '#28a745';
        setTimeout(function() {
            badge.style.transform = 'scale(1)';
            badge.style.backgroundColor = 'red';
        }, 200);
        console.log('Global cart badge updated to:', newCount);
        return true;
    }
    console.error('Cart badge element not found in header!');
    return false;
}

// Global function to fetch and update cart count
function refreshCartBadge() {
    fetch('/Onyx/public/get_cart_count.php', {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.cart_count !== undefined) {
            updateCartBadgeGlobal(data.cart_count);
        }
    })
    .catch(error => {
        console.error('Error refreshing cart badge:', error);
    });
}

// Make functions available globally
window.updateCartBadgeGlobal = updateCartBadgeGlobal;
window.refreshCartBadge = refreshCartBadge;
</script>