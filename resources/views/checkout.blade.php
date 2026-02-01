<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HUSHUP | Checkout</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #f6dfd6;
            --primary: #c49a8a;
            --accent: #a4685c;
            --dark: #3b2a27;
            --light: #fef9f7;
            --text: #5a4a46;
            --shadow: 0 6px 16px rgba(0, 0, 0, 0.08);
            --radius: 14px;
            --transition: all 0.3s ease;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Poppins', Arial, sans-serif;
            background: var(--bg);
            color: var(--dark);
            line-height: 1.6;
            overflow-x: hidden;
        }

        h1, h2, h3, h4 {
            font-family: 'Playfair Display', serif;
            font-weight: 600;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Navigation */
        nav {
            background: var(--primary);
            color: white;
            padding: 15px 0;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .nav-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .logo {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            font-weight: 700;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            font-size: 1rem;
            transition: var(--transition);
            padding: 8px 12px;
            border-radius: 6px;
        }

        .nav-links a:hover, .nav-links a.active {
            background-color: rgba(255, 255, 255, 0.15);
        }

        .cart-link {
            position: relative;
            background: var(--accent);
            padding: 8px 15px;
            border-radius: 20px;
        }

        #cart-count {
            position: absolute;
            top: -8px;
            right: -8px;
            background: white;
            color: var(--accent);
            font-size: 0.8rem;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        .menu-toggle {
            display: none;
            background: none;
            border: none;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
        }

        /* Checkout Section */
        .checkout-section {
            padding: 60px 0;
            min-height: 70vh;
        }

        .checkout-section .section-title {
            text-align: left;
            margin-bottom: 40px;
            font-size: 2.5rem;
            color: var(--dark);
        }

        .checkout-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 40px;
        }

        .checkout-left {
            display: flex;
            flex-direction: column;
            gap: 30px;
        }

        .cart-items-container, .checkout-form {
            background: white;
            border-radius: var(--radius);
            padding: 30px;
            box-shadow: var(--shadow);
        }

        .cart-items-container h2, .checkout-form h2 {
            font-size: 1.5rem;
            margin-bottom: 20px;
            color: var(--dark);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        #item-count {
            font-size: 1rem;
            color: var(--text);
            font-weight: normal;
        }

        .cart-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 0;
            border-bottom: 1px solid #eee;
        }

        .cart-item:last-child {
            border-bottom: none;
        }

        .cart-item-info {
            display: flex;
            align-items: center;
            gap: 20px;
            flex: 1;
        }

        .cart-item-info img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
        }

        .cart-item-info h4 {
            font-size: 1.1rem;
            margin-bottom: 5px;
            color: var(--dark);
        }

        .cart-item-info p {
            color: var(--accent);
            font-weight: 600;
        }

        .remove-btn {
            background: none;
            border: none;
            color: #ff6b6b;
            font-size: 1.2rem;
            cursor: pointer;
            transition: var(--transition);
            padding: 5px;
            border-radius: 4px;
        }

        .remove-btn:hover {
            color: #ff3333;
            background: rgba(255, 107, 107, 0.1);
        }

        .empty-cart {
            text-align: center;
            padding: 40px;
        }

        .empty-cart p {
            font-size: 1.2rem;
            color: var(--text);
            margin-bottom: 20px;
        }

        .empty-cart .btn {
            display: inline-block;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--dark);
        }

        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 1rem;
            font-family: 'Poppins', sans-serif;
            transition: var(--transition);
        }

        .form-group input:focus, .form-group select:focus, .form-group textarea:focus {
            border-color: var(--accent);
            outline: none;
        }

        .payment-methods {
            margin-bottom: 30px;
        }

        .payment-option {
            border: 1px solid #ddd;
            border-radius: 6px;
            padding: 15px;
            margin-bottom: 10px;
            cursor: pointer;
            transition: var(--transition);
        }

        .payment-option.active {
            border-color: var(--accent);
            background: rgba(196, 154, 138, 0.05);
        }

        .payment-option input {
            display: none;
        }

        .payment-option label {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            margin: 0;
        }

        .payment-option i {
            font-size: 1.2rem;
            color: var(--accent);
        }

        .payment-option span {
            font-weight: 500;
            color: var(--dark);
        }

        .card-details, .paypal-details, .cod-details {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }

        .paypal-details p, .cod-details p {
            color: var(--text);
            padding: 15px;
            background: rgba(196, 154, 138, 0.05);
            border-radius: 6px;
        }

        .checkout-right {
            display: flex;
            flex-direction: column;
            gap: 30px;
        }

        .cart-summary, .promo-code, .return-policy {
            background: white;
            border-radius: var(--radius);
            padding: 30px;
            box-shadow: var(--shadow);
        }

        .cart-summary h2 {
            font-size: 1.5rem;
            margin-bottom: 20px;
            color: var(--dark);
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }

        .summary-row.discount {
            color: #4caf50;
        }

        .summary-row.total {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--dark);
            border-bottom: none;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 2px solid #eee;
        }

        .btn {
            background: var(--accent);
            color: white;
            padding: 14px 28px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: var(--transition);
            font-weight: 600;
            font-size: 1rem;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(164, 104, 92, 0.2);
        }

        .cart-summary .btn {
            width: 100%;
            padding: 18px;
            font-size: 1.1rem;
            margin-top: 20px;
        }

        .secure-checkout {
            text-align: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }

        .secure-checkout i {
            color: #4caf50;
            font-size: 1.2rem;
            margin-right: 8px;
        }

        .secure-checkout span {
            font-weight: 600;
            color: var(--dark);
        }

        .secure-checkout p {
            color: var(--text);
            font-size: 0.9rem;
            margin-top: 5px;
        }

        .promo-code h3 {
            font-size: 1.2rem;
            margin-bottom: 15px;
            color: var(--dark);
        }

        .promo-input {
            display: flex;
            gap: 10px;
        }

        .promo-input input {
            flex: 1;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
        }

        .promo-input .btn {
            white-space: nowrap;
            padding: 12px 20px;
        }

        #promoMessage {
            margin-top: 10px;
            padding: 10px;
            border-radius: 4px;
            font-size: 0.9rem;
        }

        #promoMessage.success {
            background: rgba(76, 175, 80, 0.1);
            color: #2e7d32;
            border: 1px solid #4caf50;
        }

        #promoMessage.error {
            background: rgba(244, 67, 54, 0.1);
            color: #d32f2f;
            border: 1px solid #f44336;
        }

        .return-policy h3 {
            font-size: 1.2rem;
            margin-bottom: 15px;
            color: var(--dark);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .return-policy h3 i {
            color: var(--accent);
        }

        .return-policy p {
            color: var(--text);
            font-size: 0.95rem;
        }

        /* Order Success Modal */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            padding: 20px;
        }

        .modal {
            background: white;
            border-radius: var(--radius);
            width: 100%;
            max-width: 500px;
            max-height: 90vh;
            overflow-y: auto;
            position: relative;
        }

        .modal-small {
            max-width: 500px;
        }

        .close-modal {
            position: absolute;
            top: 15px;
            right: 15px;
            background: none;
            border: none;
            font-size: 2rem;
            color: var(--dark);
            cursor: pointer;
            z-index: 10;
        }

        .modal-content {
            padding: 40px;
        }

        .success-icon {
            text-align: center;
            margin-bottom: 20px;
        }

        .success-icon i {
            font-size: 4rem;
            color: #4caf50;
        }

        .modal-content h2 {
            text-align: center;
            margin-bottom: 15px;
            color: var(--dark);
        }

        .modal-content p {
            text-align: center;
            color: var(--text);
            margin-bottom: 10px;
        }

        .modal-buttons {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }

        .modal-buttons .btn {
            flex: 1;
        }

        /* Footer */
        footer {
            background: var(--dark);
            color: white;
            padding: 60px 0 20px;
            margin-top: 80px;
        }

        .footer-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-bottom: 40px;
        }

        .footer-logo h2 {
            font-size: 2rem;
            margin-bottom: 15px;
        }

        .footer-logo p {
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 20px;
        }

        .social-icons {
            display: flex;
            gap: 15px;
        }

        .social-icons a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border-radius: 50%;
            transition: var(--transition);
        }

        .social-icons a:hover {
            background: var(--accent);
            transform: translateY(-3px);
        }

        .footer-links h3, .footer-contact h3 {
            font-size: 1.3rem;
            margin-bottom: 20px;
            position: relative;
            padding-bottom: 10px;
        }

        .footer-links h3:after, .footer-contact h3:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 40px;
            height: 2px;
            background: var(--accent);
        }

        .footer-links a {
            display: block;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            margin-bottom: 10px;
            transition: var(--transition);
        }

        .footer-links a:hover {
            color: white;
            padding-left: 5px;
        }

        .footer-contact p {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
            color: rgba(255, 255, 255, 0.8);
        }

        .footer-contact i {
            color: var(--accent);
            width: 20px;
        }

        .footer-bottom {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.9rem;
        }

        /* Responsive */
        @media (max-width: 992px) {
            .checkout-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .menu-toggle {
                display: block;
            }
            
            .nav-links {
                position: fixed;
                top: 70px;
                right: -100%;
                flex-direction: column;
                background: var(--primary);
                width: 250px;
                padding: 20px;
                border-radius: 0 0 0 var(--radius);
                box-shadow: -5px 5px 15px rgba(0, 0, 0, 0.1);
                transition: right 0.3s ease;
                z-index: 99;
            }
            
            .nav-links.active {
                right: 0;
            }
            
            .form-row {
                grid-template-columns: 1fr;
            }
            
            .modal-buttons {
                flex-direction: column;
            }
            
            .cart-item-info {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
            
            .cart-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            
            .remove-btn {
                align-self: flex-end;
            }
        }

        @media (max-width: 576px) {
            .checkout-section {
                padding: 40px 0;
            }
            
            .checkout-section .section-title {
                font-size: 2rem;
            }
            
            .cart-items-container, .checkout-form, .cart-summary, .promo-code, .return-policy {
                padding: 20px;
            }
            
            .footer-content {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav>
        <div class="nav-container">
            <h2 class="logo">HUSHUP</h2>
            <div class="nav-links">
                <a href="{{ url('/') }}">Home</a>
                <a href="{{ url('/products') }}">Products</a>
                <a href="{{ url('/about') }}">About</a>
                <a href="{{ url('/contact') }}">Contact</a>
                <a href="{{ url('/checkout') }}" class="active cart-link">
                    <i class="fas fa-shopping-cart"></i>
                    <span id="cart-count">0</span>
                </a>
            </div>
            <button class="menu-toggle">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </nav>

    <!-- Checkout Section -->
    <section class="checkout-section">
        <div class="container">
            <h1 class="section-title">Checkout</h1>
            
            <div class="checkout-grid">
                <div class="checkout-left">
                    <!-- Cart Items -->
                    <div class="cart-items-container">
                        <h2>Your Cart <span id="item-count">(0 items)</span></h2>
                        <div id="cart-items-container">
                            <!-- Cart items will be loaded dynamically -->
                        </div>
                        <div id="empty-cart" class="empty-cart" style="display: none;">
                            <p>Your cart is empty</p>
                            <a href="{{ url('/products') }}" class="btn">Continue Shopping</a>
                        </div>
                    </div>
                    
                    <!-- Checkout Form -->
                    <div class="checkout-form">
                        <h2>Shipping Information</h2>
                        <form id="checkoutForm">
                            @csrf
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="customer_name">Full Name</label>
                                    <input type="text" id="customer_name" name="customer_name" required>
                                </div>
                                <div class="form-group">
                                    <label for="customer_email">Email Address</label>
                                    <input type="email" id="customer_email" name="customer_email" required>
                                </div>
                            </div>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="customer_phone">Phone Number</label>
                                    <input type="tel" id="customer_phone" name="customer_phone" required>
                                </div>
                                <div class="form-group">
                                    <label for="customer_address">Shipping Address</label>
                                    <textarea id="customer_address" name="customer_address" rows="3" required></textarea>
                                </div>
                            </div>
                            
                            <!-- Payment Method -->
                            <div class="payment-methods">
                                <h3>Payment Method</h3>
                                <div class="payment-option active">
                                    <input type="radio" id="cod" name="payment_method" value="cod" checked>
                                    <label for="cod">
                                        <i class="fas fa-money-bill-wave"></i>
                                        <span>Cash on Delivery</span>
                                    </label>
                                    <div class="cod-details">
                                        <p>Pay when you receive your order. Additional charges may apply.</p>
                                    </div>
                                </div>
                                
                                <div class="payment-option">
                                    <input type="radio" id="card" name="payment_method" value="card">
                                    <label for="card">
                                        <i class="fas fa-credit-card"></i>
                                        <span>Credit/Debit Card</span>
                                    </label>
                                    <div class="card-details" style="display: none;">
                                        <!-- Card details would go here -->
                                    </div>
                                </div>
                            </div>
                            
                            <button type="submit" class="btn" id="place-order-btn">Place Order</button>
                        </form>
                    </div>
                </div>
                
                <div class="checkout-right">
                    <!-- Order Summary -->
                    <div class="cart-summary">
                        <h2>Order Summary</h2>
                        <div class="summary-row">
                            <span>Subtotal</span>
                            <span id="subtotal">$0.00</span>
                        </div>
                        <div class="summary-row">
                            <span>Shipping</span>
                            <span id="shipping">$5.00</span>
                        </div>
                        <div class="summary-row discount">
                            <span>Discount</span>
                            <span id="discount">-$0.00</span>
                        </div>
                        <div class="summary-row total">
                            <span>Total</span>
                            <span id="total">$0.00</span>
                        </div>
                        
                        <div class="secure-checkout">
                            <p><i class="fas fa-lock"></i> <span>Secure Checkout</span></p>
                            <p>Your payment information is encrypted and secure.</p>
                        </div>
                    </div>
                    
                    <!-- Promo Code -->
                    <div class="promo-code">
                        <h3>Promo Code</h3>
                        <div class="promo-input">
                            <input type="text" id="promo-code" placeholder="Enter code">
                            <button class="btn" id="apply-promo">Apply</button>
                        </div>
                        <div id="promoMessage"></div>
                    </div>
                    
                    <!-- Return Policy -->
                    <div class="return-policy">
                        <h3><i class="fas fa-undo-alt"></i> Return Policy</h3>
                        <p>30-day return policy. Free returns for unworn items with original tags.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Success Modal -->
    <div id="successModal" class="modal-overlay" style="display: none;">
        <div class="modal modal-small">
            <button class="close-modal" onclick="closeSuccessModal()">&times;</button>
            <div class="modal-content">
                <div class="success-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h2>Order Placed Successfully!</h2>
                <p>Thank you for your purchase. Your order ID is: <strong id="order-id"></strong></p>
                <p>We have sent a confirmation email to your address.</p>
                <div class="modal-buttons">
                    <a href="{{ url('/') }}" class="btn">Continue Shopping</a>
                    <a href="#" class="btn" onclick="closeSuccessModal()">Track Order</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <div class="footer-container">
            <div class="footer-content">
                <div class="footer-logo">
                    <h2>HUSHUP</h2>
                    <p>Premium Hijabs, Abayas and accessories for the confident woman</p>
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-pinterest-p"></i></a>
                        <a href="#"><i class="fab fa-tiktok"></i></a>
                    </div>
                </div>
                <div class="footer-links">
                    <h3>Quick Links</h3>
                    <a href="{{ url('/') }}">Home</a>
                    <a href="{{ url('/products') }}">Products</a>
                    <a href="{{ url('/about') }}">About</a>
                    <a href="{{ url('/contact') }}">Contact</a>
                </div>
                <div class="footer-contact">
                    <h3>Contact Info</h3>
                    <p><i class="fas fa-phone"></i> +923354327895</p>
                    <p><i class="fas fa-envelope"></i> hushup@gmail.com</p>
                    <p><i class="fas fa-map-marker-alt"></i> Shop No. 04, Second Floor, Dolmen Mall, Karachi</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; {{ date('Y') }} HUSHUP. All rights reserved.</p>
            </div>
        </div>
    </footer>

    // checkout.blade.php کے script section میں تبدیلی کریں

<script>
    // Cart management
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    
    function updateCartCount() {
        const count = cart.reduce((total, item) => total + (item.quantity || 1), 0);
        const cartCount = document.getElementById('cart-count');
        if(cartCount) {
            cartCount.textContent = count;
        }
    }
    
    // Load cart items on checkout page - FIXED VERSION
    function loadCartItems() {
        const container = document.getElementById('cart-items-container');
        const emptyCart = document.getElementById('empty-cart');
        const itemCount = document.getElementById('item-count');
        
        if(!container) return;
        
        // Debug log
        console.log('Cart from localStorage:', cart);
        console.log('Cart length:', cart.length);
        
        if(!cart || cart.length === 0) {
            container.innerHTML = '';
            if(emptyCart) emptyCart.style.display = 'block';
            if(itemCount) itemCount.textContent = '(0 items)';
            updateSummary();
            return;
        }
        
        if(emptyCart) emptyCart.style.display = 'none';
        if(itemCount) itemCount.textContent = `(${cart.length} ${cart.length === 1 ? 'item' : 'items'})`;
        
        let html = '';
        cart.forEach((item, index) => {
            // Ensure all required fields exist
            const itemId = item.id || index;
            const itemName = item.name || 'Unnamed Product';
            const itemPrice = parseFloat(item.price) || 0;
            const itemQuantity = parseInt(item.quantity) || 1;
            const itemImage = item.image || 'https://via.placeholder.com/80';
            const itemTotal = (itemPrice * itemQuantity).toFixed(2);
            
            html += `
                <div class="cart-item" data-id="${itemId}">
                    <div class="cart-item-info">
                        <img src="${itemImage}" alt="${itemName}">
                        <div>
                            <h4>${itemName}</h4>
                            <p>$${itemPrice.toFixed(2)} × ${itemQuantity}</p>
                        </div>
                    </div>
                    <div style="text-align: right;">
                        <p style="font-weight: 600; color: var(--accent);">$${itemTotal}</p>
                        <button class="remove-btn" onclick="removeFromCart('${itemId}')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            `;
        });
        
        container.innerHTML = html;
        updateSummary();
    }
    
    function removeFromCart(productId) {
        cart = cart.filter(item => {
            const itemId = item.id || item.product_id;
            return itemId != productId;
        });
        localStorage.setItem('cart', JSON.stringify(cart));
        updateCartCount();
        loadCartItems();
    }
    
    function updateSummary() {
        if(!cart || cart.length === 0) {
            document.getElementById('subtotal').textContent = '$0.00';
            document.getElementById('shipping').textContent = '$5.00';
            document.getElementById('discount').textContent = '-$0.00';
            document.getElementById('total').textContent = '$0.00';
            return;
        }
        
        const subtotal = cart.reduce((total, item) => {
            const price = parseFloat(item.price) || 0;
            const quantity = parseInt(item.quantity) || 1;
            return total + (price * quantity);
        }, 0);
        
        const shipping = subtotal >= 50 ? 0 : 5; // Free shipping over $50
        const discount = 0; // Could be calculated based on promo code
        const total = subtotal + shipping - discount;
        
        document.getElementById('subtotal').textContent = `$${subtotal.toFixed(2)}`;
        document.getElementById('shipping').textContent = shipping === 0 ? 'FREE' : `$${shipping.toFixed(2)}`;
        document.getElementById('discount').textContent = discount === 0 ? '-$0.00' : `-$${discount.toFixed(2)}`;
        document.getElementById('total').textContent = `$${total.toFixed(2)}`;
    }
    
    // Payment Method Toggle
    document.querySelectorAll('.payment-option').forEach(option => {
        option.addEventListener('click', function() {
            document.querySelectorAll('.payment-option').forEach(opt => {
                opt.classList.remove('active');
            });
            this.classList.add('active');
            
            // Hide all payment details
            document.querySelectorAll('.card-details, .paypal-details, .cod-details').forEach(detail => {
                detail.style.display = 'none';
            });
            
            // Show selected payment details
            const method = this.querySelector('input').value;
            const details = this.querySelector(`.${method}-details`);
            if(details) {
                details.style.display = 'block';
            }
        });
    });

    // Checkout Form Submission - UPDATED VERSION
document.getElementById('checkoutForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    if(!cart || cart.length === 0) {
        alert('Your cart is empty!');
        return;
    }
    
    // Collect form data
    const formData = {
        customer_name: document.getElementById('customer_name').value,
        customer_email: document.getElementById('customer_email').value,
        customer_phone: document.getElementById('customer_phone').value,
        customer_address: document.getElementById('customer_address').value,
        payment_method: document.querySelector('input[name="payment_method"]:checked').value,
        cart_items: JSON.stringify(cart),
        total_amount: document.getElementById('total').textContent.replace('$', '')
    };
    
    // Disable button
    const submitBtn = document.getElementById('place-order-btn');
    submitBtn.disabled = true;
    submitBtn.textContent = 'Processing...';
    
    // Send order to server
    fetch('/api/orders', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
        },
        body: JSON.stringify(formData)
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            // Show success modal
            document.getElementById('order-id').textContent = data.order_number || data.id;
            document.getElementById('successModal').style.display = 'flex';
            
            // Clear cart
            cart = [];
            localStorage.removeItem('cart');
            updateCartCount();
            loadCartItems();
        } else {
            alert('Failed to place order: ' + (data.message || 'Unknown error'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while placing your order. Please try again.');
    })
    .finally(() => {
        // Re-enable button
        submitBtn.disabled = false;
        submitBtn.textContent = 'Place Order';
    });
});
    
    // Promo code
    document.getElementById('apply-promo')?.addEventListener('click', function() {
        const code = document.getElementById('promo-code').value;
        const message = document.getElementById('promoMessage');
        
        // Sample promo codes
        const promoCodes = {
            'HUSHUP10': 10,
            'WELCOME20': 20,
            'FREESHIP': 'free'
        };
        
        if(code in promoCodes) {
            message.textContent = 'Promo code applied successfully!';
            message.className = 'success';
        } else {
            message.textContent = 'Invalid promo code';
            message.className = 'error';
        }
        
        setTimeout(() => {
            message.textContent = '';
            message.className = '';
        }, 3000);
    });
    
    function closeSuccessModal() {
        document.getElementById('successModal').style.display = 'none';
    }
    
    // Close modal when clicking outside
    document.getElementById('successModal').addEventListener('click', function(e) {
        if(e.target === this) {
            closeSuccessModal();
        }
    });
    
    // Mobile menu toggle
    document.addEventListener('DOMContentLoaded', function() {
        updateCartCount();
        loadCartItems();
        
        const menuToggle = document.querySelector('.menu-toggle');
        const navLinks = document.querySelector('.nav-links');
        
        if(menuToggle) {
            menuToggle.addEventListener('click', function() {
                navLinks.classList.toggle('active');
            });
        }
        
        // Close menu when clicking outside on mobile
        document.addEventListener('click', function(event) {
            if(window.innerWidth <= 768) {
                if(!navLinks.contains(event.target) && !menuToggle.contains(event.target)) {
                    navLinks.classList.remove('active');
                }
            }
        });
    });

    
// Checkout Form Submission
document.getElementById('checkoutForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    
    if(!cart || cart.length === 0) {
        alert('Your cart is empty!');
        return;
    }
    
    // Collect form data
    const formData = {
        customer_name: document.getElementById('customer_name').value,
        customer_email: document.getElementById('customer_email').value,
        customer_phone: document.getElementById('customer_phone').value,
        customer_address: document.getElementById('customer_address').value,
        payment_method: document.querySelector('input[name="payment_method"]:checked').value,
        cart_items: JSON.stringify(cart),
        total_amount: parseFloat(document.getElementById('total').textContent.replace('$', ''))
    };
    
    // Validate form
    if (!formData.customer_name || !formData.customer_email || !formData.customer_phone || !formData.customer_address) {
        alert('Please fill all required fields');
        return;
    }
    
    // Disable button
    const submitBtn = document.getElementById('place-order-btn');
    const originalText = submitBtn.textContent;
    submitBtn.disabled = true;
    submitBtn.textContent = 'Processing...';
    
    try {
        // Send order to server
        const response = await fetch('/api/orders', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
            },
            body: JSON.stringify(formData)
        });
        
        const data = await response.json();
        
        if(data.success) {
            // Show success modal
            document.getElementById('order-id').textContent = data.order_number;
            document.getElementById('successModal').style.display = 'flex';
            
            // Clear cart
            localStorage.removeItem('cart');
            updateCartCount();
            loadCartItems();
        } else {
            alert('Failed to place order: ' + (data.message || 'Unknown error'));
        }
    } catch (error) {
        console.error('Error:', error);
        alert('An error occurred while placing your order. Please try again.');
    } finally {
        // Re-enable button
        submitBtn.disabled = false;
        submitBtn.textContent = originalText;
    }
});



</script>
</body>
</html>