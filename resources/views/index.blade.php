<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HUSHUP | Premium Hijabs & Abayas</title>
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


        /* ===== Hero Section ===== */
        .hero-section {
            padding: 60px 0;
            background: linear-gradient(to right, var(--bg) 60%, rgba(196, 154, 138, 0.1));
        }

        .hero {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            align-items: center;
        }

        .hero-content h1 {
            font-size: 3.2rem;
            line-height: 1.2;
            margin-bottom: 1.5rem;
            color: var(--dark);
        }

        .hero-content p {
            font-size: 1.2rem;
            color: var(--text);
            margin-bottom: 2rem;
        }

        .hero-buttons {
            display: flex;
            gap: 15px;
        }

        .hero-image {
            border-radius: var(--radius);
            overflow: hidden;
            box-shadow: var(--shadow);
        }

        .hero-image img {
            width: 100%;
            height: 450px;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .hero-image:hover img {
            transform: scale(1.03);
        }

        /* ===== Featured Collections ===== */
        .featured-collections {
            padding: 80px 0;
            background: var(--light);
        }

        .collections-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }

        .collection-card {
            background: white;
            border-radius: var(--radius);
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: var(--transition);
        }

        .collection-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.12);
        }

        .collection-image {
            height: 250px;
            overflow: hidden;
        }

        .collection-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .collection-card:hover .collection-image img {
            transform: scale(1.05);
        }

        .collection-card h3 {
            padding: 20px 20px 10px;
            font-size: 1.5rem;
            color: var(--dark);
        }

        .collection-card p {
            padding: 0 20px;
            color: var(--text);
            margin-bottom: 15px;
        }

        .collection-link {
            display: inline-block;
            padding: 0 20px 20px;
            color: var(--accent);
            font-weight: 600;
            text-decoration: none;
            transition: var(--transition);
        }

        .collection-link:hover {
            color: var(--dark);
        }

        /* ===== Why Choose Us ===== */
        .why-choose {
            padding: 80px 0;
            background: var(--bg);
        }

        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }

        .feature {
            text-align: center;
            padding: 30px 20px;
            background: white;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            transition: var(--transition);
        }

        .feature:hover {
            transform: translateY(-5px);
        }

        .feature-icon {
            width: 70px;
            height: 70px;
            background: var(--primary);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 1.8rem;
        }

        .feature h3 {
            font-size: 1.4rem;
            margin-bottom: 10px;
            color: var(--dark);
        }

        .feature p {
            color: var(--text);
        }

        /* Responsive Hero */
        @media (max-width: 992px) {
            .hero {
                grid-template-columns: 1fr;
                gap: 40px;
            }
            
            .hero-content h1 {
                font-size: 2.8rem;
            }
        }

        @media (max-width: 768px) {
            .hero-content h1 {
                font-size: 2.3rem;
            }
            
            .hero-buttons {
                flex-direction: column;
            }
        }

        @media (max-width: 576px) {
            .hero-content h1 {
                font-size: 2rem;
            }
            
            .hero-content p {
                font-size: 1rem;
            }
            
            .featured-collections, .why-choose {
                padding: 60px 0;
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
                <a href="{{ url('/') }}" class="active">Home</a>
                <a href="{{ url('/products') }}">Products</a>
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

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container hero">
            <div class="hero-content">
                <h1>MARJAAN Luxury Abaya Collection</h1>
                <p>Reveal Your Dignity — Premium Abayas & Hijabs crafted with elegance and care</p>
                <div class="hero-buttons">
                    <button class="btn btn-hero" onclick="window.location.href='{{ url('/products') }}'">Shop Now</button>
                    <a href="{{ url('/products') }}" class="btn btn-outline">Explore Collection</a>
                </div>
            </div>
            <div class="hero-image">
                <img src="https://images.unsplash.com/photo-1595777457583-95e059d581b8?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=774&q=80" alt="Luxury Abaya">
            </div>
        </div>
    </section>

    <!-- Featured Collections -->
    <section class="featured-collections">
        <div class="container">
            <h2 class="section-title">Our Premium Collections</h2>
            <p class="section-subtitle">Carefully curated for the modern woman</p>
            
            <div class="collections-grid" id="featured-products">
                <!-- Products will load dynamically -->
            </div>
        </div>
    </section>

    <!-- Why Choose Us -->
    <section class="why-choose">
        <div class="container">
            <h2 class="section-title">Why Choose HUSHUP?</h2>
            <div class="features">
                <div class="feature">
                    <div class="feature-icon">
                        <i class="fas fa-award"></i>
                    </div>
                    <h3>Premium Quality</h3>
                    <p>Our materials are carefully selected for durability and comfort</p>
                </div>
                <div class="feature">
                    <div class="feature-icon">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <h3>Value for Money</h3>
                    <p>Affordable luxury without compromising on quality</p>
                </div>
                <div class="feature">
                    <div class="feature-icon">
                        <i class="fas fa-truck"></i>
                    </div>
                    <h3>Free Shipping</h3>
                    <p>Free delivery on orders over $50</p>
                </div>
                <div class="feature">
                    <div class="feature-icon">
                        <i class="fas fa-headset"></i>
                    </div>
                    <h3>24/7 Support</h3>
                    <p>Our customer service team is always ready to help</p>
                </div>
            </div>
        </div>
    </section>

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
        // index.blade.php میں یہ function شامل کریں یا update کریں:

document.addEventListener('DOMContentLoaded', function() {
    updateCartCount();
    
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

function updateCartCount() {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    const count = cart.reduce((total, item) => total + (item.quantity || 1), 0);
    const cartCount = document.getElementById('cart-count');
    if(cartCount) {
        cartCount.textContent = count;
    }
}


        // Load featured products
        fetch('/api/products')
            .then(res => res.json())
            .then(data => {
                if(data.success) {
                    const container = document.getElementById('featured-products');
                    container.innerHTML = '';
                    
                    // Show only 3 featured products
                    data.data.slice(0, 3).forEach(product => {
                        const productCard = `
                            <div class="collection-card">
                                <div class="collection-image">
                                    <img src="${product.image_url}" alt="${product.name}">
                                </div>
                                <h3>${product.name}</h3>
                                <p>${product.description.substring(0, 80)}...</p>
                                <a href="{{ url('/products') }}" class="collection-link">View Details →</a>
                            </div>
                        `;
                        container.innerHTML += productCard;
                    });
                }
            });

        // Cart management
        let cart = JSON.parse(localStorage.getItem('cart')) || [];
        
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
            
            // Close menu when clicking outside on mobile
            document.addEventListener('click', function(event) {
                if(window.innerWidth <= 768) {
                    if(!navLinks.contains(event.target) && !menuToggle.contains(event.target)) {
                        navLinks.classList.remove('active');
                    }
                }
            });
        });
    </script>
</body>
</html>