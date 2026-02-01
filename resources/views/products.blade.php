<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HUSHUP | Products</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
       /* ===== CSS Variables ===== */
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

/* ===== Global Styles ===== */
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

.section-title {
    text-align: center;
    font-size: 2.5rem;
    margin-bottom: 1rem;
    color: var(--dark);
}

.section-subtitle {
    text-align: center;
    color: var(--accent);
    margin-bottom: 3rem;
    font-size: 1.1rem;
}

/* ===== Navigation ===== */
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

/* ===== Buttons ===== */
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

.btn-hero {
    background: var(--accent);
}

.btn-outline {
    background: transparent;
    border: 2px solid var(--accent);
    color: var(--accent);
}

.btn-outline:hover {
    background: var(--accent);
    color: white;
}

/* ===== Footer ===== */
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

/* ===== Responsive Design ===== */
@media (max-width: 992px) {
    .section-title {
        font-size: 2.2rem;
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

    .section-title {
        font-size: 2rem;
    }

    .btn {
        width: 100%;
    }
}

@media (max-width: 576px) {
    .section-title {
        font-size: 1.8rem;
    }

    .footer-content {
        grid-template-columns: 1fr;
    }
}



        /* ===== Products Header ===== */
        .products-header {
            background: linear-gradient(rgba(59, 42, 39, 0.8), rgba(59, 42, 39, 0.8)),
                        url('https://images.unsplash.com/photo-1595777457583-95e059d581b8?ixlib=rb-4.0.3&auto=format&fit=crop&w=1600&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            text-align: center;
            padding: 80px 20px;
            margin-bottom: 60px;
        }

        .products-header h1 {
            font-size: 3.5rem;
            margin-bottom: 15px;
        }

        .products-header p {
            font-size: 1.2rem;
            max-width: 700px;
            margin: 0 auto;
            opacity: 0.9;
        }

        /* ===== Products Grid ===== */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }

        .card {
            background: white;
            border-radius: var(--radius);
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: var(--transition);
        }

        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.12);
        }

        .product-image {
            height: 280px;
            overflow: hidden;
            position: relative;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .card:hover .product-image img {
            transform: scale(1.05);
        }

        .product-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .card:hover .product-overlay {
            opacity: 1;
        }

        .quick-view {
            background: white;
            color: var(--dark);
            border: none;
            padding: 10px 20px;
            border-radius: 4px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
        }

        .quick-view:hover {
            background: var(--accent);
            color: white;
        }

        .product-content {
            padding: 20px;
        }

        .product-content h4 {
            font-size: 1.3rem;
            margin-bottom: 8px;
            color: var(--dark);
        }

        .product-desc {
            color: var(--text);
            font-size: 0.95rem;
            margin-bottom: 15px;
            min-height: 40px;
        }

        .product-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .price {
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--accent);
        }

        .btn-sm {
            padding: 10px 20px;
            font-size: 0.9rem;
        }

        /* ===== Modal ===== */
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
            max-width: 900px;
            max-height: 90vh;
            overflow-y: auto;
            position: relative;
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

        .modal-product {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
        }

        .modal-image img {
            width: 100%;
            border-radius: var(--radius);
        }

        .modal-info h3 {
            font-size: 2rem;
            margin-bottom: 15px;
            color: var(--dark);
        }

        .modal-desc {
            color: var(--text);
            margin-bottom: 20px;
            font-size: 1.1rem;
        }

        .modal-price {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--accent);
            margin-bottom: 20px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .products-header h1 {
                font-size: 2.5rem;
            }

            .products-grid {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            }

            .modal-product {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 576px) {
            .products-header h1 {
                font-size: 2rem;
            }

            .products-header {
                padding: 60px 20px;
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
                <a href="{{ url('/products') }}" class="active">Products</a>
                <a href="{{ url('/about') }}">About</a>
                <a href="{{ url('/contact') }}">Contact</a>
                <a href="{{ url('/checkout') }}" class="cart-link">
                    <i class="fas fa-shopping-cart"></i>
                    <span id="cart-count">0</span>
                </a>
            </div>
            <button class="menu-toggle">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </nav>

    <!-- Products Header -->
    <div class="products-header">
        <h1>Our Collections</h1>
        <p>Explore our premium range of hijabs, abayas, and modest wear</p>
    </div>

    <!-- Products Grid -->
    <div class="container">
        <div class="products-grid" id="products-container">
            <!-- Products will load dynamically -->
        </div>
    </div>

    <!-- Quick View Modal -->
    <div id="quickViewModal" class="modal-overlay">
        <div class="modal">
            <button class="close-modal" onclick="closeQuickView()">&times;</button>
            <div class="modal-content">
                <div id="modal-content"></div>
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

    <script>

    // products.blade.php میں addToCart function کو یوں ٹھیک کریں:

function addToCart(productId) {
    fetch(`/api/products/${productId}`)
        .then(res => res.json())
        .then(data => {
            if(data.success) {
                const product = data.data;
                let cart = JSON.parse(localStorage.getItem('cart')) || [];
                const existing = cart.find(item => item.id == product.id);

                if(existing) {
                    existing.quantity += 1;
                } else {
                    cart.push({
                        id: product.id,
                        name: product.name,
                        price: product.price,
                        image: product.image_url,
                        quantity: 1
                    });
                }

                localStorage.setItem('cart', JSON.stringify(cart));
                updateCartCount();
                alert(`${product.name} added to cart!`);
            }
        })
        .catch(error => {
            console.error('Error adding to cart:', error);
            // Fallback: Create a dummy product if API fails
            let cart = JSON.parse(localStorage.getItem('cart')) || [];
            const dummyProduct = {
                id: productId,
                name: `Product ${productId}`,
                price: 29.99,
                image: 'https://via.placeholder.com/80',
                quantity: 1
            };

            cart.push(dummyProduct);
            localStorage.setItem('cart', JSON.stringify(cart));
            updateCartCount();
            alert('Product added to cart!');
        });
}



        // Load all products
        fetch('/api/products')
            .then(res => res.json())
            .then(data => {
                if(data.success) {
                    renderProducts(data.data);
                } else {
                    document.getElementById('products-container').innerHTML =
                        '<p style="text-align: center; color: var(--text); padding: 50px;">No products found</p>';
                }
            });

        function renderProducts(products) {
            const container = document.getElementById('products-container');
            container.innerHTML = '';

            if(products.length === 0) {
                container.innerHTML = '<p style="text-align: center; color: var(--text); padding: 50px;">No products found</p>';
                return;
            }

            products.forEach(product => {
                const productCard = `
                    <div class="card">
                        <div class="product-image">
                            <img src="${product.image_url}" alt="${product.name}">
                            <div class="product-overlay">
                                <button class="quick-view" onclick="showQuickView(${product.id})">Quick View</button>
                            </div>
                        </div>
                        <div class="product-content">
                            <h4>${product.name}</h4>
                            <p class="product-desc">${product.description.substring(0, 60)}...</p>
                            <div class="product-footer">
                                <div class="price">$${parseFloat(product.price).toFixed(2)}</div>
                                <button class="btn btn-sm add-to-cart" onclick="addToCart(${product.id})">Add to Cart</button>
                            </div>
                        </div>
                    </div>
                `;
                container.innerHTML += productCard;
            });
        }

        // Cart management
        let cart = JSON.parse(localStorage.getItem('cart')) || [];

        function addToCart(productId) {
            fetch(`/api/products/${productId}`)
                .then(res => res.json())
                .then(data => {
                    if(data.success) {
                        const product = data.data;
                        const existing = cart.find(item => item.id == product.id);

                        if(existing) {
                            existing.quantity += 1;
                        } else {
                            cart.push({
                                id: product.id,
                                name: product.name,
                                price: product.price,
                                image: product.image_url,
                                quantity: 1
                            });
                        }

                        localStorage.setItem('cart', JSON.stringify(cart));
                        updateCartCount();
                        alert(`${product.name} added to cart!`);
                    }
                });
        }

        function showQuickView(productId) {
            fetch(`/api/products/${productId}`)
                .then(res => res.json())
                .then(data => {
                    if(data.success) {
                        const product = data.data;
                        const modalContent = document.getElementById('modal-content');

                        modalContent.innerHTML = `
                            <div class="modal-product">
                                <div class="modal-image">
                                    <img src="${product.image_url}" alt="${product.name}">
                                </div>
                                <div class="modal-info">
                                    <h3>${product.name}</h3>
                                    <div class="modal-price">$${parseFloat(product.price).toFixed(2)}</div>
                                    <p class="modal-desc">${product.description}</p>
                                    <p><strong>Category:</strong> ${product.category}</p>
                                    <p><strong>Stock:</strong> ${product.stock} available</p>
                                    <div style="margin-top: 30px;">
                                        <button class="btn" onclick="addToCart(${product.id})" style="padding: 15px 30px; font-size: 1.1rem;">
                                            Add to Cart
                                        </button>
                                    </div>
                                </div>
                            </div>
                        `;

                        document.getElementById('quickViewModal').style.display = 'flex';
                    }
                });
        }

        function closeQuickView() {
            document.getElementById('quickViewModal').style.display = 'none';
        }

        function updateCartCount() {
            const count = cart.reduce((total, item) => total + (item.quantity || 1), 0);
            const cartCount = document.getElementById('cart-count');
            if(cartCount) {
                cartCount.textContent = count;
            }
        }

        // Mobile menu toggle
        document.addEventListener('DOMContentLoaded', function() {
            updateCartCount();

            const menuToggle = document.querySelector('.menu-toggle');
            const navLinks = document.querySelector('.nav-links');

            if(menuToggle) {
                menuToggle.addEventListener('click', function() {
                    navLinks.classList.toggle('active');
                });
            }

            document.addEventListener('click', function(event) {
                if(window.innerWidth <= 768) {
                    if(!navLinks.contains(event.target) && !menuToggle.contains(event.target)) {
                        navLinks.classList.remove('active');
                    }
                }
            });
        });

        // Close modal when clicking outside
        document.getElementById('quickViewModal').addEventListener('click', function(e) {
            if(e.target === this) {
                closeQuickView();
            }
        });
    </script>
</body>
</html>