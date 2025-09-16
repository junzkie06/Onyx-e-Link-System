<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' : ''; ?>Onyx Food Ordering</title>
    <link rel="stylesheet" href="/Onyx/public/styles.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
<?php include 'includes/header.php'; ?>

<!-- About Hero Section
<section class="about-hero">
    <div class="container">
        <div class="about-hero-content">
            <h1>About Onyx</h1>
            <p>Delivering culinary excellence since 2010</p>
        </div>
    </div>
</section> -->

<!-- About Section -->
<section class="about-section">
    <div class="container">
        <div class="about-content">
            <div class="about-text">
                <h2>Our Story</h2>
                <p>Onyx is a vibrant canteen located inside the JHCSC campus, dedicated to serving delicious and affordable meals to students, faculty, and staff. Established to create a welcoming space for the campus community, Onyx has become a favorite spot for gathering, sharing meals, and building friendships.</p>
                
                <p>Our mission is to provide quality food and a friendly atmosphere where everyone at JHCSC can relax, refuel, and connect. We believe that great food brings people together and helps make campus life more enjoyable and memorable.</p>
                <div class="stats">
                    <div class="stat">
                        <h3>Serving JHCSC</h3>
                        <p>Campus Community</p>
                    </div>
                    <div class="stat">
                        <h3>Hundreds</h3>
                        <p>of Happy Students Daily</p>
                    </div>
                    <div class="stat">
                        <h3>Diverse</h3>
                        <p>Menu Choices</p>
                    </div>
                </div>
            </div>
            <div class="about-image">
                <img src="/Onyx/background.jpg" alt="Onyx Canteen at JHCSC Campus">
            </div>
        </div>
    </div>
</section>

<!-- Values Section -->
<section class="values-section">
    <div class="container">
        <div class="section-header">
            <h2>Our Values</h2>
            <p>The principles that guide everything we do</p>
        </div>
        <div class="values-grid">
            <div class="value-item">
                <i class="fas fa-heart"></i>
                <h3>Passion</h3>
                <p>We're passionate about food and committed to creating dishes that delight our customers.</p>
            </div>
            <div class="value-item">
                <i class="fas fa-leaf"></i>
                <h3>Quality</h3>
                <p>We use only the finest, freshest ingredients to ensure every dish meets our high standards.</p>
            </div>
            <div class="value-item">
                <i class="fas fa-users"></i>
                <h3>Community</h3>
                <p>We're proud to be part of our local community and support local farmers and suppliers.</p>
            </div>
            <div class="value-item">
                <i class="fas fa-award"></i>
                <h3>Excellence</h3>
                <p>We strive for excellence in everything we do, from food preparation to customer service.</p>
            </div>
        </div>
    </div>
</section>

<!-- Team Section -->
<!-- <section class="team-section">
    <div class="container">
        <div class="section-header">
            <h2>Meet Our Team</h2>
            <p>The talented people behind Onyx</p>
        </div>
        <div class="team-grid">
            <div class="team-member">
                <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1974&q=80" alt="Chef Michael">
                <h3>Chef Michael</h3>
                <p>Head Chef</p>
                <p>With over 15 years of culinary experience, Chef Michael brings creativity and expertise to every dish.</p>
            </div>
            <div class="team-member">
                <img src="https://images.unsplash.com/photo-1494790108755-2616b612b786?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1974&q=80" alt="Sarah Johnson">
                <h3>Sarah Johnson</h3>
                <p>Operations Manager</p>
                <p>Sarah ensures that every order is delivered on time and with the care our customers deserve.</p>
            </div>
            <div class="team-member">
                <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80" alt="David Chen">
                <h3>David Chen</h3>
                <p>Sous Chef</p>
                <p>David's attention to detail and innovative approach to traditional dishes sets us apart.</p>
            </div>
        </div>
    </div>
</section> -->

<!-- Features Section -->
<section class="features-section">
    <div class="container">
        <div class="section-header">
            <h2>Why Choose Onyx?</h2>
            <p>We're committed to providing the best experience possible</p>
        </div>
        <div class="features-grid">
            <div class="feature">
                <i class="fas fa-clock"></i>
                <h3>Fast Delivery</h3>
                <!-- <p>30 minutes or free - that's our promise to you.</p> -->
            </div>
            <div class="feature">
                <i class="fas fa-star"></i>
                <h3>Quality Food</h3>
                <p>Fresh ingredients sourced from local suppliers.</p>
            </div>
            <div class="feature">
                <i class="fas fa-shield-alt"></i>
                <h3>Safe Delivery</h3>
                <p>Contactless delivery for your safety and convenience.</p>
            </div>
            <!-- <div class="feature">
                <i class="fas fa-phone"></i>
                <h3>24/7 Support</h3>
                <p>Our customer service team is always here to help.</p>
            </div> -->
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
                <span id="cartTotal">$0.00</span>
            </div>
            <button class="btn-primary" id="checkoutBtn">Checkout</button>
        </div>
    </div>
</div>
<script src="/Onyx/public/script.js"></script>
</body>
</html> 