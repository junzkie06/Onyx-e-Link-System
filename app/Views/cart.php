<?php
// app/Views/cart.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
$total = 0;

// Get menu items data for display
require_once __DIR__ . '/../Models/Database.php';
$db = Database::getConnection();
$menuItems = [];

if (!empty($cart)) {
    $placeholders = str_repeat('?,', count(array_keys($cart)) - 1) . '?';
    $stmt = $db->prepare("SELECT id, name, price, image FROM menu_items WHERE id IN ($placeholders)");
    $stmt->execute(array_keys($cart));
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($items as $item) {
        $menuItems[$item['id']] = $item;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Cart - Onyx</title>
    <link rel="stylesheet" href="/Onyx/public/styles.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .cart-container table {
            table-layout: fixed;
            width: 100%;
        }
        .cart-container th, .cart-container td {
            padding: 12px 8px;
            text-align: center;
            word-break: break-word;
        }
        .cart-container th:first-child, .cart-container td:first-child {
            text-align: left;
            width: 35%;
        }
        .cart-container th:nth-child(2), .cart-container td:nth-child(2) {
            width: 15%;
        }
        .cart-container th:nth-child(3), .cart-container td:nth-child(3) {
            width: 15%;
        }
        .cart-container th:nth-child(4), .cart-container td:nth-child(4) {
            width: 20%;
        }
        .cart-container th:nth-child(5), .cart-container td:nth-child(5) {
            width: 15%;
        }
        
        .remove-btn {
            background: #e63946;
            color: white;
            border: none;
            border-radius: 6px;
            padding: 6px 12px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 600;
            transition: background 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
        
        .remove-btn:hover {
            background: #c1121f;
        }
        
        .remove-btn i {
            font-size: 10px;
        }
        
        .quantity-controls {
            display: flex;
            align-items: center;
            gap: 8px;
            justify-content: center;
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
            transition: background 0.2s;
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
        
        .update-btn {
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 4px;
            padding: 4px 8px;
            cursor: pointer;
            font-size: 10px;
            font-weight: 600;
            transition: background 0.2s;
            margin-left: 8px;
        }
        
        .update-btn:hover {
            background: #1d4ed8;
        }
        
        .update-btn:disabled {
            background: #ccc;
            cursor: not-allowed;
        }
        
        .cart-item-row {
            transition: opacity 0.3s ease;
        }
        
        .cart-item-row.removing {
            opacity: 0.5;
        }
        
        .cart-item-row.updating {
            opacity: 0.7;
        }
        
        .empty-cart-message {
            text-align: center;
            color: #888;
            font-size: 1.2rem;
            margin: 2rem 0;
        }
        
        .back-to-menu-btn {
            display: inline-block;
            margin-bottom: 1.5rem;
            color: #2563eb;
            background: #f0f4ff;
            border-radius: 6px;
            padding: 8px 18px;
            text-decoration: none;
            font-weight: 500;
            box-shadow: 0 2px 8px rgba(0,0,0,0.03);
            transition: background 0.2s;
        }
        
        .back-to-menu-btn:hover {
            background: #e0e7ff;
        }
    </style>
</head>
<body>
<?php include 'includes/header.php'; ?>
<div class="cart-container" style="max-width: 800px; margin: 8rem auto 2rem auto; background: #fff; border-radius: 16px; box-shadow: 0 4px 24px rgba(0,0,0,0.10); padding: 2.5rem 2rem 2rem 2rem; min-height: 300px;">
    <a href="/Onyx/public/menu" class="back-to-menu-btn">
        &larr; Back to Menu
    </a>
    <h2 style="text-align:center; color:#ff6b35; margin-bottom:2rem;">🛒 Your Cart</h2>
    <?php if (empty($cart)): ?>
        <div class="empty-cart-message">
            <p>Your cart is empty.</p>
            <a href="/Onyx/public/menu" class="back-to-menu-btn" style="margin-top: 1rem;">
                Continue Shopping
            </a>
        </div>
    <?php else: ?>
        <table style="width:100%;border-collapse:collapse; background:#fafafa; border-radius:10px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.04);">
            <thead>
                <tr style="background:#f7f7f7;">
                    <th style="text-align:left; padding:12px 8px; font-weight:600; color:#333;">Product</th>
                    <th style="padding:12px 8px; font-weight:600; color:#333;">Price</th>
                    <th style="padding:12px 8px; font-weight:600; color:#333;">Quantity</th>
                    <th style="padding:12px 8px; font-weight:600; color:#333;">Subtotal</th>
                    <th style="padding:12px 8px; font-weight:600; color:#333;">Action</th>
                </tr>
            </thead>
            <tbody id="cartTableBody">
                <?php foreach ($cart as $id => $qty):
                    $item = isset($menuItems[$id]) ? $menuItems[$id] : null;
                    if (!$item) continue;
                    $subtotal = $item['price'] * $qty;
                    $total += $subtotal;
                ?>
                <tr class="cart-item-row" data-product-id="<?= $id ?>">
                    <td style="padding:10px 8px; color:#222; font-weight:500;"><?= htmlspecialchars($item['name']) ?></td>
                    <td style="padding:10px 8px; color:#2563eb;">₱<?= number_format($item['price'], 2) ?></td>
                    <td style="padding:10px 8px; text-align:center; color:#333;">
                        <div class="quantity-controls">
                            <button class="quantity-btn" onclick="updateQuantity(<?= $id ?>, 'decrease')">-</button>
                            <span class="quantity-display"><?= $qty ?></span>
                            <button class="quantity-btn" onclick="updateQuantity(<?= $id ?>, 'increase')">+</button>
                        </div>
                    </td>
                    <td style="padding:10px 8px; color:#ff6b35; font-weight:600;">₱<?= number_format($subtotal, 2) ?></td>
                    <td style="padding:10px 8px; text-align:center;">
                        <button class="remove-btn" onclick="removeFromCart(<?= $id ?>, '<?= htmlspecialchars($item['name']) ?>')">
                            <i class="fas fa-trash"></i> Remove
                        </button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr style="background:#f7f7f7;">
                    <td colspan="3" style="text-align:right;font-weight:bold; padding:12px 8px; color:#333;">Total:</td>
                    <td style="font-weight:bold; color:#ff6b35; padding:12px 8px;" id="cartTotal">₱<?= number_format($total, 2) ?></td>
                    <td></td>
                </tr>
            </tfoot>
        </table>
        <div style="text-align:right; margin-top:2rem;">
            <a href="/Onyx/public/checkout.php" style="background:#ff6b35; color:#fff; padding:0.8rem 2.2rem; border-radius:8px; font-weight:600; text-decoration:none; font-size:1.1rem; box-shadow:0 2px 8px rgba(0,0,0,0.06); transition:background 0.2s;">Checkout</a>
        </div>
    <?php endif; ?>
</div>

<script>
function number_format(number, decimals) {
    return parseFloat(number).toFixed(decimals).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
}

function updateQuantity(productId, action) {
    const row = document.querySelector(`tr[data-product-id="${productId}"]`);
    if (!row) return;

    let currentQty = parseInt(row.querySelector('.quantity-display').textContent);
    let newQty = currentQty;

    if (action === 'increase') {
        newQty = currentQty + 1;
    } else if (action === 'decrease') {
        newQty = currentQty - 1;
    }

    if (newQty < 1) {
        newQty = 1; // Minimum quantity is 1
    }

    // Add updating class for visual feedback
    row.classList.add('updating');

    fetch('/Onyx/public/update_cart_quantity.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: 'product_id=' + encodeURIComponent(productId) + '&new_quantity=' + encodeURIComponent(newQty)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update the quantity display
            row.querySelector('.quantity-display').textContent = newQty;
            
            // Update subtotal
            const subtotalCell = row.querySelector('td:nth-child(4)');
            if (subtotalCell) {
                const item = <?= json_encode($menuItems) ?>[productId];
                if (item) {
                    subtotalCell.textContent = '₱' + number_format(item.price * newQty, 2);
                }
            }

            // Update cart total
            document.getElementById('cartTotal').textContent = '₱' + parseFloat(data.cart_total).toFixed(2);
            
            // Update cart badge in header
            const badge = document.getElementById('cart-count-badge');
            if (badge && data.cart_count !== undefined) {
                badge.textContent = data.cart_count;
            }
            
            // Show success message
            showNotification('Quantity updated successfully!', 'success');
        } else {
            showNotification('Error updating quantity: ' + (data.message || 'Unknown error'), 'error');
            // Revert quantity to original if update fails
            row.querySelector('.quantity-display').textContent = currentQty;
        }
        row.classList.remove('updating');
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Error updating quantity. Please try again.', 'error');
        row.classList.remove('updating');
    });
}

function removeFromCart(productId, productName) {
    const row = document.querySelector(`tr[data-product-id="${productId}"]`);
    if (!row) return;
    
    const currentQty = parseInt(row.querySelector('.quantity-display').textContent);
    
    if (currentQty === 1) {
        // Remove entire item
        if (confirm('Are you sure you want to remove "' + productName + '" from your cart?')) {
            removeItemCompletely(productId, row);
        }
    } else {
        // Show options for partial removal
        const removeQty = prompt(`How many "${productName}" would you like to remove?\n\nCurrent quantity: ${currentQty}\n\nEnter a number (1-${currentQty}) or click Cancel to remove all:`, currentQty);
        
        if (removeQty !== null) {
            const qtyToRemove = parseInt(removeQty);
            
            if (isNaN(qtyToRemove) || qtyToRemove < 1 || qtyToRemove > currentQty) {
                alert('Please enter a valid number between 1 and ' + currentQty);
                return;
            }
            
            if (qtyToRemove === currentQty) {
                // Remove entire item
                removeItemCompletely(productId, row);
            } else {
                // Remove partial quantity
                const newQty = currentQty - qtyToRemove;
                updateQuantityWithRemoval(productId, newQty, qtyToRemove);
            }
        }
    }
}

function removeItemCompletely(productId, row) {
    // Add removing class for visual feedback
    if (row) {
        row.classList.add('removing');
    }
    
    fetch('/Onyx/public/remove_from_cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: 'product_id=' + encodeURIComponent(productId)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Remove the row from the table
            if (row) {
                row.remove();
            }
            
            // Update cart total
            if (data.cart_total !== undefined) {
                document.getElementById('cartTotal').textContent = '₱' + parseFloat(data.cart_total).toFixed(2);
            }
            
            // Update cart badge in header
            const badge = document.getElementById('cart-count-badge');
            if (badge && data.cart_count !== undefined) {
                badge.textContent = data.cart_count;
            }
            
            // Check if cart is now empty
            const remainingRows = document.querySelectorAll('#cartTableBody tr');
            if (remainingRows.length === 0) {
                // Reload page to show empty cart message
                location.reload();
            }
            
            // Show success message
            showNotification('Item removed from cart successfully!', 'success');
        } else {
            showNotification('Error removing item from cart: ' + (data.message || 'Unknown error'), 'error');
            // Remove the removing class if there was an error
            if (row) {
                row.classList.remove('removing');
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Error removing item from cart. Please try again.', 'error');
        // Remove the removing class if there was an error
        if (row) {
            row.classList.remove('removing');
        }
    });
}

function updateQuantityWithRemoval(productId, newQty, removedQty) {
    const row = document.querySelector(`tr[data-product-id="${productId}"]`);
    if (!row) return;
    
    // Add updating class for visual feedback
    row.classList.add('updating');
    
    fetch('/Onyx/public/update_cart_quantity.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: 'product_id=' + encodeURIComponent(productId) + '&new_quantity=' + encodeURIComponent(newQty)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update the quantity display
            row.querySelector('.quantity-display').textContent = newQty;
            
            // Update subtotal
            const subtotalCell = row.querySelector('td:nth-child(4)');
            if (subtotalCell) {
                const item = <?= json_encode($menuItems) ?>[productId];
                if (item) {
                    subtotalCell.textContent = '₱' + number_format(item.price * newQty, 2);
                }
            }
            
            // Update cart total
            document.getElementById('cartTotal').textContent = '₱' + parseFloat(data.cart_total).toFixed(2);
            
            // Update cart badge in header
            const badge = document.getElementById('cart-count-badge');
            if (badge && data.cart_count !== undefined) {
                badge.textContent = data.cart_count;
            }
            
            // Show success message
            showNotification(removedQty + ' item(s) removed from cart successfully!', 'success');
        } else {
            showNotification('Error removing items: ' + (data.message || 'Unknown error'), 'error');
        }
        row.classList.remove('updating');
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Error removing items. Please try again.', 'error');
        row.classList.remove('updating');
    });
}

function showNotification(message, type) {
    // Create notification element
    const notification = document.createElement('div');
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: ${type === 'success' ? '#10b981' : '#ef4444'};
        color: white;
        padding: 12px 20px;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        z-index: 10000;
        font-weight: 500;
        max-width: 300px;
        word-wrap: break-word;
    `;
    notification.textContent = message;
    
    // Add to page
    document.body.appendChild(notification);
    
    // Remove after 3 seconds
    setTimeout(() => {
        notification.remove();
    }, 3000);
}
</script>
</body>
</html> 