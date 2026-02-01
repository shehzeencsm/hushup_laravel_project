// Load cart items on checkout page
function loadCartItems() {
    const container = document.getElementById('cart-items-container');
    const emptyCart = document.getElementById('empty-cart');
    const itemCount = document.getElementById('item-count');
    
    if(!container) return;
    
    if(cart.length === 0) {
        container.innerHTML = '';
        emptyCart.style.display = 'block';
        itemCount.textContent = '(0 items)';
        updateSummary();
        return;
    }
    
    emptyCart.style.display = 'none';
    itemCount.textContent = `(${cart.length} ${cart.length === 1 ? 'item' : 'items'})`;
    
    let html = '';
    cart.forEach(item => {
        html += `
            <div class="cart-item" data-id="${item.id}">
                <div class="cart-item-info">
                    <img src="${item.image}" alt="${item.name}">
                    <div>
                        <h4>${item.name}</h4>
                        <p>$${item.price.toFixed(2)} × ${item.quantity}</p>
                    </div>
                </div>
                <div class="cart-item-actions">
                    <div class="quantity-controls">
                        <button class="quantity-btn" onclick="updateQuantity('${item.id}', ${item.quantity - 1})">-</button>
                        <span>${item.quantity}</span>
                        <button class="quantity-btn" onclick="updateQuantity('${item.id}', ${item.quantity + 1})">+</button>
                    </div>
                    <button class="remove-btn" onclick="removeFromCart('${item.id}')">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        `;
    });
    
    container.innerHTML = html;
    updateSummary();
}

// Update order summary
function updateSummary() {
    const { subtotal, shipping, discount, total } = calculateTotal();
    
    document.getElementById('subtotal').textContent = `$${subtotal.toFixed(2)}`;
    document.getElementById('shipping').textContent = shipping === 0 ? 'FREE' : `$${shipping.toFixed(2)}`;
    document.getElementById('discount').textContent = discount === 0 ? '-$0.00' : `-$${discount.toFixed(2)}`;
    document.getElementById('total').textContent = `$${total.toFixed(2)}`;
}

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
        
        // Apply discount logic here
        // You would update the calculateTotal function to apply discounts
        
    } else {
        message.textContent = 'Invalid promo code';
        message.className = 'error';
    }
    
    setTimeout(() => {
        message.textContent = '';
        message.className = '';
    }, 3000);
});

// Load cart items when checkout page loads
if(document.querySelector('.checkout-section')) {
    document.addEventListener('DOMContentLoaded', function() {
        loadCartItems();
    });
}

// Mobile menu toggle (if not already in main script)
const menuToggle = document.querySelector('.menu-toggle');
const navLinks = document.querySelector('.nav-links');

if(menuToggle && navLinks) {
    menuToggle.addEventListener('click', function() {
        navLinks.classList.toggle('active');
    });
}