<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HUSHUP | Admin Dashboard</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        :root {
            --primary: #c49a8a;
            --accent: #a4685c;
            --dark: #3b2a27;
            --light: #fef9f7;
            --bg: #f6dfd6;
            --text: #5a4a46;
            --shadow: 0 6px 16px rgba(0, 0, 0, 0.08);
            --radius: 14px;
            --transition: all 0.3s ease;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background: #f5f5f5;
        }

        .admin-container {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 250px;
            background: var(--dark);
            color: white;
            padding: 20px 0;
        }

        .logo {
            padding: 0 20px 30px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 20px;
        }

        .logo h2 {
            margin: 0;
            font-size: 1.8rem;
        }

        .nav-links {
            padding: 0 20px;
        }

        .nav-links a {
            display: flex;
            align-items: center;
            gap: 12px;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            padding: 12px 15px;
            border-radius: 6px;
            margin-bottom: 8px;
            transition: var(--transition);
        }

        .nav-links a:hover, .nav-links a.active {
            background: rgba(255, 255, 255, 0.1);
            color: white;
        }

        .main-content {
            flex: 1;
            padding: 20px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
            background: white;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            margin-bottom: 30px;
        }

        .header h1 {
            color: var(--dark);
            margin: 0;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            background: var(--primary);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: var(--dark);
        }

        .content-section {
            background: white;
            border-radius: var(--radius);
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: var(--shadow);
        }

        .section-title {
            color: var(--dark);
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid var(--bg);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th {
            background: var(--bg);
            color: var(--dark);
            font-weight: 600;
            text-align: left;
            padding: 15px;
            border-bottom: 2px solid var(--primary);
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #eee;
            color: var(--text);
        }

        tr:hover {
            background: #f9f9f9;
        }

        .action-btn {
            background: none;
            border: 1px solid #ddd;
            padding: 6px 12px;
            border-radius: 4px;
            cursor: pointer;
            margin-right: 5px;
            font-size: 0.85rem;
            transition: var(--transition);
        }

        .action-btn.edit {
            color: var(--accent);
            border-color: var(--accent);
        }

        .action-btn.edit:hover {
            background: var(--accent);
            color: white;
        }

        .action-btn.delete {
            color: #dc3545;
            border-color: #dc3545;
        }

        .action-btn.delete:hover {
            background: #dc3545;
            color: white;
        }

        .tabs {
            display: flex;
            border-bottom: 2px solid #eee;
            margin-bottom: 20px;
        }

        .tab-btn {
            padding: 12px 25px;
            background: none;
            border: none;
            cursor: pointer;
            font-weight: 500;
            color: var(--text);
            border-bottom: 2px solid transparent;
            margin-bottom: -2px;
        }

        .tab-btn.active {
            color: var(--accent);
            border-bottom-color: var(--accent);
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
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
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 1rem;
        }

        .btn {
            background: var(--accent);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
        }

        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 1000;
        }

        .modal {
            background: white;
            border-radius: var(--radius);
            padding: 30px;
            width: 90%;
            max-width: 500px;
        }

        .message {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 6px;
            font-weight: 500;
        }

        .message.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .message.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        @media (max-width: 768px) {
            .admin-container {
                flex-direction: column;
            }
            
            .sidebar {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="sidebar">
            <div class="logo">
                <h2>HUSHUP</h2>
                <p>Admin Dashboard</p>
            </div>
            
            <div class="nav-links">
                <a href="#" class="active" onclick="switchTab('dashboard')">
                    📊 Dashboard
                </a>
                <a href="#" onclick="switchTab('products')">
                    📦 Products
                </a>
                <a href="#" onclick="switchTab('orders')">
                    📋 Orders
                </a>
                <a href="#" onclick="switchTab('add-product')">
                    ➕ Add Product
                </a>
                 <a href="#" onclick="switchTab('messages')"> <!-- نئی tab -->
                  📧 Messages
                  </a>
                   
                <a href="/" style="margin-top: 30px;">
                    🏠 Back to Site
                </a>
            </div>
        </div>

        <div id="messages-tab" class="tab-content">
    <div class="content-section">
        <h2 class="section-title">Contact Messages</h2>
        <div id="messages-container">
            <!-- Messages will load here -->
        </div>
    </div>
</div>

        <div class="main-content">
            <div class="header">
                <h1>Admin Dashboard</h1>
                <div>Welcome, Admin</div>
            </div>

            <div id="message-container"></div>

            <div id="dashboard-tab" class="tab-content active">
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon">📦</div>
                        <div>
                            <h3>Total Products</h3>
                            <div class="stat-number" id="total-products">0</div>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon">📋</div>
                        <div>
                            <h3>Total Orders</h3>
                            <div class="stat-number" id="total-orders">0</div>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon">💰</div>
                        <div>
                            <h3>Total Revenue</h3>
                            <div class="stat-number" id="total-revenue">$0</div>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon">⏳</div>
                        <div>
                            <h3>Pending Orders</h3>
                            <div class="stat-number" id="pending-orders">0</div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="products-tab" class="tab-content">
                <div class="content-section">
                    <h2 class="section-title">Products Management</h2>
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="products-table">
                            <!-- Products will load here -->
                        </tbody>
                    </table>
                </div>
            </div>

            <div id="orders-tab" class="tab-content">
                <div class="content-section">
                    <h2 class="section-title">Orders Management</h2>
                    <table>
                        <thead>
                            <tr>
                                <th>Order #</th>
                                <th>Customer</th>
                                <th>Date</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="orders-table">
                            <!-- Orders will load here -->
                        </tbody>
                    </table>
                </div>
            </div>

            <div id="add-product-tab" class="tab-content">
    <div class="content-section">
        <h2 class="section-title">Add New Product</h2>
        <form id="add-product-form">
            @csrf <!-- یہ لائن شامل کریں -->
            
            <div class="form-group">
                <label for="product-name">Product Name *</label>
                <input type="text" id="product-name" name="name" required>
            </div>
            
            <div class="form-group">
                <label for="product-category">Category *</label>
                <select id="product-category" name="category" required>
                    <option value="">Select Category</option>
                    <option value="jilbab">Jilbab</option>
                    <option value="kaftaan">Kaftaan</option>
                    <option value="hijab">Hijab</option>
                    <option value="abaya">Abaya</option>
                    <option value="accessories">Accessories</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="product-price">Price ($) *</label>
                <input type="number" step="0.01" id="product-price" name="price" required>
            </div>
            
            <div class="form-group">
                <label for="product-stock">Stock Quantity *</label>
                <input type="number" id="product-stock" name="stock" required>
            </div>
            
            <div class="form-group">
                <label for="product-description">Description *</label>
                <textarea id="product-description" name="description" rows="4" required></textarea>
            </div>
            
            <div class="form-group">
                <label for="product-image">Image URL *</label>
                <input type="url" id="product-image" name="image_url" required 
                       placeholder="https://example.com/image.jpg">
            </div>
            
            <button type="submit" class="btn">Add Product</button>
        </form>
    </div>
</div>

    <!-- Edit Product Modal -->
    <div class="modal-overlay" id="edit-modal">
        <div class="modal">
            <h2>Edit Product</h2>
            <form id="edit-product-form">
                <input type="hidden" id="edit-product-id">
                
                <div class="form-group">
                    <label for="edit-product-name">Product Name *</label>
                    <input type="text" id="edit-product-name" name="name" required>
                </div>
                
                <div class="form-group">
                    <label for="edit-product-price">Price ($) *</label>
                    <input type="number" step="0.01" id="edit-product-price" name="price" required>
                </div>
                
                <div class="form-group">
                    <label for="edit-product-stock">Stock Quantity *</label>
                    <input type="number" id="edit-product-stock" name="stock" required>
                </div>
                
                <button type="submit" class="btn">Update Product</button>
            </form>
        </div>
    </div>

    <script>
    // Global variables
    let allProducts = [];
    
    function switchTab(tabName) {
        // Hide all tabs
        document.querySelectorAll('.tab-content').forEach(tab => {
            tab.classList.remove('active');
        });
        
        // Remove active from all nav links
        document.querySelectorAll('.nav-links a').forEach(btn => {
            btn.classList.remove('active');
        });
        
        // Show selected tab
        const tabElement = document.getElementById(`${tabName}-tab`);
        if (tabElement) {
            tabElement.classList.add('active');
        }
        
        // Mark button as active
        event.target.classList.add('active');
        
        // Load data if needed
        if (tabName === 'dashboard') {
            loadDashboardStats();
        } else if (tabName === 'products') {
            loadProducts();
        } else if (tabName === 'orders') {
            loadOrders();
        }
    }
    
    function showMessage(message, type = 'success') {
        const container = document.getElementById('message-container');
        if (!container) return;
        
        // Clear previous messages
        container.innerHTML = '';
        
        const messageDiv = document.createElement('div');
        messageDiv.className = `message ${type}`;
        messageDiv.textContent = message;
        container.appendChild(messageDiv);
        
        console.log(`${type.toUpperCase()}: ${message}`);
        
        setTimeout(() => {
            if (messageDiv.parentNode === container) {
                container.removeChild(messageDiv);
            }
        }, 5000);
    }
    
    async function loadDashboardStats() {
        try {
            const response = await fetch('/admin/stats');
            if (!response.ok) throw new Error('Failed to load stats');
            const data = await response.json();
            
            if (data.success) {
                document.getElementById('total-products').textContent = data.stats.total_products;
                document.getElementById('total-orders').textContent = data.stats.total_orders;
                document.getElementById('total-revenue').textContent = '$' + data.stats.total_revenue;
                document.getElementById('pending-orders').textContent = data.stats.pending_orders;
            }
        } catch (error) {
            console.error('Error loading stats:', error);
        }
    }
    
    async function loadProducts() {
        console.log('Loading products...');
        
        try {
            const response = await fetch('/api/products');
            if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
            
            const data = await response.json();
            console.log('Products response:', data);
            
            if (data.success) {
                allProducts = data.data;
                renderProductsTable(data.data);
            } else {
                showMessage('Failed to load products', 'error');
            }
        } catch (error) {
            console.error('Error loading products:', error);
            showMessage('Error loading products. Using sample data.', 'error');
            
            // Use sample data
            allProducts = [
                {
                    id: 1,
                    name: 'Sample Hijab',
                    category: 'hijab',
                    price: 29.99,
                    stock: 10
                },
                {
                    id: 2,
                    name: 'Sample Abaya',
                    category: 'abaya',
                    price: 89.99,
                    stock: 5
                }
            ];
            renderProductsTable(allProducts);
        }
    }
    
    function renderProductsTable(products) {
        const tbody = document.getElementById('products-table');
        if (!tbody) return;
        
        if (!products || products.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="6" style="text-align: center; color: var(--text); padding: 30px;">
                        No products found. Add your first product!
                    </td>
                </tr>
            `;
            return;
        }
        
        let html = '';
        products.forEach(product => {
            html += `
                <tr>
                    <td>${product.id}</td>
                    <td>${product.name}</td>
                    <td>${product.category || 'N/A'}</td>
                    <td>$${parseFloat(product.price || 0).toFixed(2)}</td>
                    <td>${product.stock || 0}</td>
                    <td>
                        <button class="action-btn edit" onclick="openEditModal(${product.id})">
                            Edit
                        </button>
                        <button class="action-btn delete" onclick="deleteProduct(${product.id})">
                            Delete
                        </button>
                    </td>
                </tr>
            `;
        });
        
        tbody.innerHTML = html;
    }
    
    // Add event listener for add product form
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize dashboard
        loadDashboardStats();
        loadProducts();
        
        // Add product form
        const addProductForm = document.getElementById('add-product-form');
        if (addProductForm) {
            addProductForm.addEventListener('submit', async function(e) {
                e.preventDefault();
                
                // Collect form data
                const formData = {
                    name: document.getElementById('product-name').value,
                    category: document.getElementById('product-category').value,
                    description: document.getElementById('product-description').value,
                    price: parseFloat(document.getElementById('product-price').value),
                    stock: parseInt(document.getElementById('product-stock').value),
                    image_url: document.getElementById('product-image').value
                };
                
                console.log('Submitting product:', formData);
                
                try {
                    const response = await fetch('/api/products', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                        },
                        body: JSON.stringify(formData)
                    });
                    
                    const data = await response.json();
                    console.log('Add product response:', data);
                    
                    if (data.success) {
                        showMessage('Product added successfully!');
                        addProductForm.reset();
                        loadProducts();
                        switchTab('products');
                    } else {
                        showMessage(data.message || 'Failed to add product', 'error');
                    }
                } catch (error) {
                    console.error('Error adding product:', error);
                    showMessage('Error adding product: ' + error.message, 'error');
                }
            });
        }
        
        // Edit product form
        const editProductForm = document.getElementById('edit-product-form');
        if (editProductForm) {
            editProductForm.addEventListener('submit', async function(e) {
                e.preventDefault();
                
                const productId = document.getElementById('edit-product-id').value;
                const formData = {
                    name: document.getElementById('edit-product-name').value,
                    price: parseFloat(document.getElementById('edit-product-price').value),
                    stock: parseInt(document.getElementById('edit-product-stock').value)
                };
                
                try {
                    const response = await fetch(`/api/products/${productId}`, {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                        },
                        body: JSON.stringify(formData)
                    });
                    
                    const data = await response.json();
                    
                    if (data.success) {
                        showMessage('Product updated successfully!');
                        document.getElementById('edit-modal').style.display = 'none';
                        loadProducts();
                    } else {
                        showMessage(data.message || 'Failed to update product', 'error');
                    }
                } catch (error) {
                    console.error('Error updating product:', error);
                    showMessage('Error updating product: ' + error.message, 'error');
                }
            });
        }
    });
    
    // Other functions remain the same...

async function loadOrders() {
    console.log('Loading orders...');
    
    try {
        const response = await fetch('/admin/orders');
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const data = await response.json();
        console.log('Orders response:', data);
        
        if (data.success) {
            renderOrdersTable(data.data);
        } else {
            showMessage(data.message || 'Failed to load orders', 'error');
        }
    } catch (error) {
        console.error('Error loading orders:', error);
        showMessage('Error loading orders. ' + error.message, 'error');
        
        // Show empty state
        const tbody = document.getElementById('orders-table');
        tbody.innerHTML = `
            <tr>
                <td colspan="6" style="text-align: center; color: var(--text); padding: 30px;">
                    No orders found yet. Orders will appear here when customers place orders.
                </td>
            </tr>
        `;
    }
}

function renderOrdersTable(orders) {
    const tbody = document.getElementById('orders-table');
    if (!tbody) return;
    
    if (!orders || orders.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="6" style="text-align: center; color: var(--text); padding: 30px;">
                    No orders found yet.
                </td>
            </tr>
        `;
        return;
    }
    
    let html = '';
    orders.forEach(order => {
        // Parse cart items to count items
        let itemCount = 0;
        try {
            const cartItems = JSON.parse(order.cart_items);
            itemCount = Array.isArray(cartItems) ? cartItems.length : 0;
        } catch (e) {
            itemCount = 0;
        }
        
        html += `
            <tr>
                <td>${order.order_number || 'N/A'}</td>
                <td>
                    ${order.customer_name}<br>
                    <small style="color: var(--text);">${itemCount} item(s)</small>
                </td>
                <td>${new Date(order.created_at).toLocaleDateString()}</td>
                <td>$${parseFloat(order.total_amount || 0).toFixed(2)}</td>
                <td>
                    <span style="
                        background: ${order.order_status === 'pending' ? '#fff3cd' : 
                                    order.order_status === 'completed' ? '#d4edda' : '#f8d7da'};
                        color: ${order.order_status === 'pending' ? '#856404' : 
                                order.order_status === 'completed' ? '#155724' : '#721c24'};
                        padding: 4px 8px;
                        border-radius: 4px;
                        font-size: 0.85rem;
                    ">
                        ${order.order_status || 'pending'}
                    </span>
                </td>
                <td>
                    <button class="action-btn edit" onclick="viewOrder(${order.id})">
                        View
                    </button>
                </td>
            </tr>
        `;
    });
    
    tbody.innerHTML = html;
}

function viewOrder(orderId) {
    fetch(`/api/orders/${orderId}`)
        .then(res => res.json())
        .then(data => {
            if(data.success) {
                const order = data.data;
                let message = `Order Details:\n\n`;
                message += `Order #: ${order.order_number}\n`;
                message += `Customer: ${order.customer_name}\n`;
                message += `Email: ${order.customer_email}\n`;
                message += `Phone: ${order.customer_phone}\n`;
                message += `Address: ${order.customer_address}\n`;
                message += `Payment: ${order.payment_method}\n`;
                message += `Total: $${order.total_amount}\n`;
                message += `Status: ${order.order_status}\n`;
                message += `Date: ${new Date(order.created_at).toLocaleString()}\n\n`;
                message += `Items:\n`;
                
                try {
                    const cartItems = JSON.parse(order.cart_items);
                    if (Array.isArray(cartItems)) {
                        cartItems.forEach(item => {
                            const quantity = item.quantity || 1;
                            const price = parseFloat(item.price || 0);
                            message += `- ${item.name} x ${quantity} = $${(price * quantity).toFixed(2)}\n`;
                        });
                    } else {
                        message += 'No items found\n';
                    }
                } catch (e) {
                    message += 'Unable to parse items\n';
                }
                
                alert(message);
            } else {
                alert('Failed to load order details: ' + (data.message || 'Unknown error'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error loading order details');
        });
}


// Open Edit Modal function
function openEditModal(productId) {
    console.log('Opening edit modal for product ID:', productId);
    
    fetch(`/api/products/${productId}`)
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            console.log('Edit modal data:', data);
            
            if (data.success && data.data) {
                const product = data.data;
                document.getElementById('edit-product-id').value = product.id;
                document.getElementById('edit-product-name').value = product.name;
                document.getElementById('edit-product-price').value = product.price;
                document.getElementById('edit-product-stock').value = product.stock;
                document.getElementById('edit-modal').style.display = 'flex';
            } else {
                showMessage('Failed to load product data: ' + (data.message || 'Unknown error'), 'error');
            }
        })
        .catch(error => {
            console.error('Error loading product:', error);
            showMessage('Error loading product: ' + error.message, 'error');
        });
}

// Delete Product function
function deleteProduct(productId) {
    console.log('Deleting product ID:', productId);
    
    if (!confirm('Are you sure you want to delete this product? This action cannot be undone.')) {
        return;
    }
    
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || 
                     document.querySelector('input[name="_token"]')?.value;
    
    if (!csrfToken) {
        showMessage('CSRF token not found. Please refresh the page.', 'error');
        return;
    }
    
    fetch(`/api/products/${productId}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Content-Type': 'application/json'
        }
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        console.log('Delete response:', data);
        
        if (data.success) {
            showMessage('Product deleted successfully!');
            // Refresh products list
            loadProducts();
        } else {
            showMessage('Failed to delete product: ' + (data.message || 'Unknown error'), 'error');
        }
    })
    .catch(error => {
        console.error('Error deleting product:', error);
        showMessage('Error deleting product: ' + error.message, 'error');
    });
}


// Close edit modal
function closeEditModal() {
    document.getElementById('edit-modal').style.display = 'none';
}

// Close modal when clicking outside
document.getElementById('edit-modal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeEditModal();
    }
});

// Escape key to close modal
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeEditModal();
    }
});


// Dashboard tab switching function میں update کریں
function switchTab(tabName) {
    // Hide all tabs
    document.querySelectorAll('.tab-content').forEach(tab => {
        tab.classList.remove('active');
    });
    
    // Remove active from all buttons
    document.querySelectorAll('.nav-links a').forEach(btn => {
        btn.classList.remove('active');
    });
    
    // Show selected tab
    document.getElementById(`${tabName}-tab`).classList.add('active');
    
    // Mark button as active
    event.target.classList.add('active');
    
    // Load data if needed
    if(tabName === 'dashboard') {
        loadDashboardStats();
    } else if(tabName === 'products') {
        loadProducts();
    } else if(tabName === 'orders') {
        loadOrders();
    } else if(tabName === 'messages') {
        loadMessages(); // نئی function
    }
}

// Messages management functions
async function loadMessages() {
    console.log('Loading messages...');
    
    try {
        const response = await fetch('/api/contact-messages');
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const data = await response.json();
        console.log('Messages response:', data);
        
        if (data.success) {
            renderMessages(data.data);
        } else {
            showMessage(data.message || 'Failed to load messages', 'error');
        }
    } catch (error) {
        console.error('Error loading messages:', error);
        showMessage('Error loading messages. ' + error.message, 'error');
        
        // Show empty state
        const container = document.getElementById('messages-container');
        container.innerHTML = `
            <div style="text-align: center; color: var(--text); padding: 30px;">
                <p>No messages found yet.</p>
                <p>Messages will appear here when customers contact you.</p>
            </div>
        `;
    }
}

function renderMessages(messages) {
    const container = document.getElementById('messages-container');
    if (!container) return;
    
    if (!messages || messages.length === 0) {
        container.innerHTML = `
            <div style="text-align: center; color: var(--text); padding: 30px;">
                <p>No messages found yet.</p>
                <p>Messages will appear here when customers contact you.</p>
            </div>
        `;
        return;
    }
    
    let html = '';
    messages.forEach(message => {
        const isUnread = message.status === 'unread';
        const timeAgo = getTimeAgo(message.created_at);
        
        html += `
            <div class="message-card" style="
                background: ${isUnread ? '#f0f8ff' : 'white'};
                border: 1px solid ${isUnread ? '#c3e6cb' : '#eee'};
                border-left: 4px solid ${isUnread ? '#007bff' : '#6c757d'};
                border-radius: 8px;
                padding: 20px;
                margin-bottom: 15px;
                transition: var(--transition);
            ">
                <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 10px;">
                    <div>
                        <h4 style="margin: 0; color: var(--dark);">${message.subject}</h4>
                        <p style="margin: 5px 0 0; color: var(--text); font-size: 0.9rem;">
                            From: <strong>${message.name}</strong> 
                            (${message.email}) 
                            ${message.phone ? '| Phone: ' + message.phone : ''}
                        </p>
                    </div>
                    <div style="text-align: right;">
                        <span style="
                            background: ${isUnread ? '#007bff' : '#6c757d'};
                            color: white;
                            padding: 3px 8px;
                            border-radius: 12px;
                            font-size: 0.8rem;
                        ">
                            ${isUnread ? 'NEW' : message.status}
                        </span>
                        <p style="margin: 5px 0 0; color: var(--text); font-size: 0.8rem;">
                            ${timeAgo}
                        </p>
                    </div>
                </div>
                
                <div style="
                    background: #f8f9fa;
                    padding: 15px;
                    border-radius: 6px;
                    margin: 10px 0;
                    font-size: 0.95rem;
                    color: var(--text);
                ">
                    ${message.message.replace(/\n/g, '<br>')}
                </div>
                
                <div style="display: flex; gap: 10px;">
                    <button class="action-btn edit" onclick="markAsRead(${message.id})" style="padding: 5px 10px; font-size: 0.85rem;">
                        ${isUnread ? 'Mark as Read' : 'Mark as Unread'}
                    </button>
                    <button class="action-btn delete" onclick="deleteMessage(${message.id})" style="padding: 5px 10px; font-size: 0.85rem;">
                        Delete
                    </button>
                    <button class="action-btn edit" onclick="replyToMessage(${message.id}, '${message.email}')" style="padding: 5px 10px; font-size: 0.85rem;">
                        Reply
                    </button>
                </div>
            </div>
        `;
    });
    
    container.innerHTML = html;
}

function getTimeAgo(dateString) {
    const date = new Date(dateString);
    const now = new Date();
    const diffMs = now - date;
    const diffMins = Math.floor(diffMs / 60000);
    const diffHours = Math.floor(diffMs / 3600000);
    const diffDays = Math.floor(diffMs / 86400000);
    
    if (diffMins < 1) return 'Just now';
    if (diffMins < 60) return `${diffMins} min${diffMins > 1 ? 's' : ''} ago`;
    if (diffHours < 24) return `${diffHours} hour${diffHours > 1 ? 's' : ''} ago`;
    if (diffDays < 30) return `${diffDays} day${diffDays > 1 ? 's' : ''} ago`;
    return date.toLocaleDateString();
}

function markAsRead(messageId) {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
    
    fetch(`/api/contact-messages/${messageId}/toggle-status`, {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showMessage('Message status updated!');
            loadMessages();
        } else {
            showMessage('Failed to update message status', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showMessage('Error updating message status', 'error');
    });
}

function deleteMessage(messageId) {
    if (!confirm('Are you sure you want to delete this message?')) return;
    
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
    
    fetch(`/api/contact-messages/${messageId}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': csrfToken
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showMessage('Message deleted!');
            loadMessages();
        } else {
            showMessage('Failed to delete message', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showMessage('Error deleting message', 'error');
    });
}

function replyToMessage(messageId, email) {
    const subject = prompt('Enter reply subject:');
    if (!subject) return;
    
    const message = prompt('Enter your reply message:');
    if (!message) return;
    
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
    
    fetch(`/api/contact-messages/${messageId}/reply`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        },
        body: JSON.stringify({
            to: email,
            subject: subject,
            message: message
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showMessage('Reply sent successfully!');
            // Mark as replied
            markAsRead(messageId);
        } else {
            showMessage('Failed to send reply', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showMessage('Error sending reply', 'error');
    });
}

</script>



</body>
</html>