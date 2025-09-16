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
        /* Alert Styles */
        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 1rem;
            font-weight: 500;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        /* Rating System Styles */
        .rating-container {
            margin-top: 10px;
        }
        
        .rating-stars {
            display: flex;
            flex-direction: row-reverse;
            justify-content: flex-end;
            gap: 5px;
        }
        
        .rating-stars input[type="radio"] {
            display: none;
        }
        
        .star-label {
            font-size: 2.5rem;
            color: #ddd;
            cursor: pointer;
            transition: all 0.3s ease;
            user-select: none;
            position: relative;
            display: inline-block;
        }
        
        .star-label:hover {
            transform: scale(1.1);
            color: #ff6b35;
        }
        
        .star-label:hover ~ .star-label {
            color: #ff6b35;
        }
        
        .rating-stars input[type="radio"]:checked ~ .star-label {
            color: #ff6b35;
            animation: starPop 0.3s ease;
        }
        
        @keyframes starPop {
            0% { transform: scale(1); }
            50% { transform: scale(1.2); }
            100% { transform: scale(1); }
        }
        
        .rating-text {
            margin-top: 12px;
            font-size: 1rem;
            color: #666;
            font-style: italic;
            text-align: center;
            padding: 8px 12px;
            background: rgba(255, 107, 53, 0.1);
            border-radius: 6px;
            border-left: 3px solid #ff6b35;
            transition: all 0.3s ease;
        }
        
        .rating-text.excellent { 
            color: #2a9d8f; 
            background: rgba(42, 157, 143, 0.1);
            border-left-color: #2a9d8f;
        }
        .rating-text.very-good { 
            color: #2a9d8f; 
            background: rgba(42, 157, 143, 0.1);
            border-left-color: #2a9d8f;
        }
        .rating-text.good { 
            color: #ff6b35; 
            background: rgba(255, 107, 53, 0.1);
            border-left-color: #ff6b35;
        }
        .rating-text.fair { 
            color: #ff6b35; 
            background: rgba(255, 107, 53, 0.1);
            border-left-color: #ff6b35;
        }
        .rating-text.poor { 
            color: #e63946; 
            background: rgba(230, 57, 70, 0.1);
            border-left-color: #e63946;
        }
    </style>
</head>
<body>
<?php include 'includes/header.php'; ?>
<?php
$pageTitle = "Contact";
?>

<!-- Contact Hero Section
<section class="contact-hero">
    <div class="container">
        <div class="contact-hero-content">
            <h1>Contact Us</h1>
            <p>We'd love to hear from you</p>
        </div>
    </div>
</section> -->

<!-- Contact Section -->
<section class="contact-section">
    <div class="container">
        <div class="contact-content">
            <div class="contact-info">
                <h2>Contact Us</h2>
                <p>Have a suggestion, or just want to say hello? We'd love to hear from you!</p>
                
                <div class="contact-item">
                    <i class="fas fa-phone"></i>
                    <div>
                        <h3>Phone</h3>
                        <p>+63 912 345 6789</p>
                        <p>Monday - Friday: 7:00 AM - 6:00 PM</p>
                    </div>
                </div>
                
                <div class="contact-item">
                    <i class="fas fa-envelope"></i>
                    <div>
                        <h3>Email</h3>
                        <p>onyx@jhcsc.edu.ph</p>
                        <p>orders@onyx.com</p>
                    </div>
                </div>
                
                <div class="contact-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <div>
                        <h3>Address</h3>
                        <p>Onyx Canteen</p>
                        <p>JHCSC Campus, Mati City, Zamboanga del Sur</p>
                    </div>
                </div>
                
                <div class="contact-item">
                    <i class="fas fa-clock"></i>
                    <div>
                        <h3>Hours</h3>
                        <p>Monday - Friday: 7:00 AM - 6:00 PM</p>
                        <!-- <p>Saturday: 8:00 AM - 5:00 PM</p> -->
                    </div>
                </div>
            </div>
            
            <div class="contact-form-container">
                <h2>Send us a Message</h2>
                <div id="contactAlert" class="alert" style="display: none;"></div>
                
                <form class="contact-form" id="contactForm" data-use-backend="true">
                    <div class="form-group">
                        <label for="name">Name *</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="subject">Subject</label>
                        <input type="text" id="subject" name="subject" placeholder="Optional">
                    </div>
                    
                    <!-- Rating Section for Online Food Delivery Services -->
                    <div class="form-group">
                        <label>Rate our Online Food Delivery Services *</label>
                        <div class="rating-container">
                            <div class="rating-stars">
                                <input type="radio" id="star5" name="rating" value="5" required>
                                <label for="star5" class="star-label" title="Excellent">★</label>
                                <input type="radio" id="star4" name="rating" value="4" required>
                                <label for="star4" class="star-label" title="Very Good">★</label>
                                <input type="radio" id="star3" name="rating" value="3" required>
                                <label for="star3" class="star-label" title="Good">★</label>
                                <input type="radio" id="star2" name="rating" value="2" required>
                                <label for="star2" class="star-label" title="Fair">★</label>
                                <input type="radio" id="star1" name="rating" value="1" required>
                                <label for="star1" class="star-label" title="Poor">★</label>
                            </div>
                            <div class="rating-text">
                                <span id="ratingText">Select a rating</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="message">Message *</label>
                        <textarea id="message" name="message" rows="5" required placeholder="Please enter your message here..."></textarea>
                    </div>
                    
                    <button type="submit" class="btn-primary" id="submitBtn">Send Message</button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Map Section
<section class="map-section" style="margin-bottom: 4rem;">
    <div class="container">
        <div class="section-header">
            <h2>Find Us</h2>
            <p>Visit our restaurant or order online</p>
        </div>
        <div class="map-container">
            
            <div class="map-placeholder">
                <i class="fas fa-map-marked-alt"></i>
                <h3>Interactive Map</h3>
                <p>Onyx Canteen, JHCSC Campus, Mati City, Zamboanga del Sur <a href="https://maps.google.com/?q=JHCSC+Campus+Mati+City+Zamboanga+del+Sur+Philippines" target="_blank" class="btn-secondary">Open in Google Maps</a></p>
            </div>
        </div>
    </div>
</section> -->

<!-- FAQ Section -->
<!-- <section class="faq-section">
    <div class="container">
        <div class="section-header">
            <h2>Frequently Asked Questions</h2>
            <p>Find answers to common questions</p>
        </div>
        <div class="faq-grid">
            <div class="faq-item">
                <h3>What are your delivery hours?</h3>
                <p>We deliver from 11:00 AM to 11:00 PM Monday through Friday, and 12:00 PM to 12:00 AM on weekends.</p>
            </div>
            <div class="faq-item">
                <h3>How long does delivery take?</h3>
                <p>Our standard delivery time is 30-45 minutes. If your order takes longer than 30 minutes, delivery is free!</p>
            </div>
            <div class="faq-item">
                <h3>Do you offer catering services?</h3>
                <p>Yes! We offer catering for events of all sizes. Please contact us at least 48 hours in advance for catering orders.</p>
            </div>
            <div class="faq-item">
                <h3>Can I modify my order after placing it?</h3>
                <p>You can modify your order within 5 minutes of placing it by calling us directly.</p>
            </div>
            <div class="faq-item">
                <h3>What payment methods do you accept?</h3>
                <p>We accept cash, credit cards, debit cards, and all major digital payment platforms.</p>
            </div>
            <div class="faq-item">
                <h3>Is there a minimum order amount?</h3>
                <p>Yes, there's a $15 minimum order for delivery and $10 for pickup.</p>
            </div>
        </div>
    </div>
</section> -->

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
<script>
// Contact form handling - load after script.js
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM Content Loaded - Contact Form');
    
    const contactForm = document.getElementById('contactForm');
    const contactAlert = document.getElementById('contactAlert');
    const submitBtn = document.getElementById('submitBtn');
    
    console.log('Contact form:', contactForm);
    console.log('Contact alert:', contactAlert);
    console.log('Submit button:', submitBtn);
    
    if (!contactForm) {
        console.error('Contact form not found!');
        return;
    }
    
    // Email validation function
    function isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }
    
    // Show alert function
    function showAlert(message, type) {
        contactAlert.textContent = message;
        contactAlert.className = 'alert ' + (type === 'success' ? 'alert-success' : 'alert-error');
        contactAlert.style.display = 'block';
        
        // Scroll to alert
        contactAlert.scrollIntoView({ behavior: 'smooth', block: 'center' });
        
        // Hide alert after 5 seconds for success, 8 seconds for error
        setTimeout(() => {
            contactAlert.style.display = 'none';
        }, type === 'success' ? 5000 : 8000);
    }
    
    contactForm.addEventListener('submit', function(e) {
        console.log('Form submitted!');
        e.preventDefault();
        
        // Get form data directly from elements
        const name = document.getElementById('name').value.trim();
        const email = document.getElementById('email').value.trim();
        const subject = document.getElementById('subject').value.trim();
        const message = document.getElementById('message').value.trim();
        const rating = document.querySelector('input[name="rating"]:checked')?.value;
        
        console.log('Form data:', { name, email, subject, message, rating });
        
        // Simple validation
        if (!name || !email || !message || !rating) {
            showAlert('Please fill in all required fields including the rating.', 'error');
            return;
        }
        
        if (!isValidEmail(email)) {
            showAlert('Please enter a valid email address.', 'error');
            return;
        }
        
        // Disable submit button
        submitBtn.disabled = true;
        submitBtn.textContent = 'Sending...';
        
        // Create FormData object
        const formData = new FormData();
        formData.append('name', name);
        formData.append('email', email);
        formData.append('subject', subject);
        formData.append('message', message);
        formData.append('rating', rating); // Add rating to FormData
        
        console.log('Sending form data to:', '/Onyx/public/contact_submit.php');
        
        // Send AJAX request
        fetch('/Onyx/public/contact_submit.php', {
            method: 'POST',
            body: formData
        })
        .then(response => {
            console.log('Response status:', response.status);
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            console.log('Response data:', data);
            
            if (data.success) {
                showAlert(data.message, 'success');
                // Clear form
                contactForm.reset();
            } else {
                showAlert(data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Fetch error:', error);
            showAlert('An error occurred while sending your message. Please try again or contact us directly.', 'error');
        })
        .finally(() => {
            // Re-enable submit button
            submitBtn.disabled = false;
            submitBtn.textContent = 'Send Message';
        });
    });
    
    // Add real-time validation
    const inputs = contactForm.querySelectorAll('input, textarea');
    inputs.forEach(input => {
        input.addEventListener('blur', function() {
            const fieldName = this.name;
            const value = this.value.trim();
            
            // Only show error if field is required and empty
            if ((fieldName === 'name' || fieldName === 'email' || fieldName === 'message') && !value) {
                this.style.borderColor = '#e63946';
            } else if (fieldName === 'email' && value && !isValidEmail(value)) {
                this.style.borderColor = '#e63946';
            } else {
                this.style.borderColor = '#ddd';
            }
        });
        
        input.addEventListener('input', function() {
            // Clear error styling when user starts typing
            if (this.style.borderColor === '#e63946') {
                this.style.borderColor = '#ddd';
            }
        });
    });
    
    // Rating system functionality
    const ratingStars = document.querySelectorAll('.rating-stars input[type="radio"]');
    const ratingText = document.getElementById('ratingText');
    
    ratingStars.forEach(star => {
        star.addEventListener('change', function() {
            const rating = parseInt(this.value);
            let text = '';
            let className = '';
            
            switch(rating) {
                case 5:
                    text = 'Excellent - Outstanding service!';
                    className = 'excellent';
                    break;
                case 4:
                    text = 'Very Good - Great experience!';
                    className = 'very-good';
                    break;
                case 3:
                    text = 'Good - Satisfactory service';
                    className = 'good';
                    break;
                case 2:
                    text = 'Fair - Room for improvement';
                    className = 'fair';
                    break;
                case 1:
                    text = 'Poor - Needs significant improvement';
                    className = 'poor';
                    break;
                default:
                    text = 'Select a rating';
                    className = '';
            }
            
            ratingText.textContent = text;
            ratingText.className = 'rating-text ' + className;
        });
    });
});
</script>
</body>
</html> 