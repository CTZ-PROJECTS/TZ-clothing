<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TZ - Admin Portal</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #ffe4ec; color: #4a2c3a; }
        .navbar { background: #ffb6c7; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; }
        .logo { display: flex; align-items: center; gap: 12px; }
        .logo img { height: 45px; }
        .logo h2 { color: #8b3c5c; }
        .nav-links button { background: none; border: none; color: #6b3a4e; cursor: pointer; padding: 8px 15px; border-radius: 20px; font-size: 14px; }
        .btn { background: #ff85a1; color: white; border: none; padding: 8px 20px; border-radius: 25px; cursor: pointer; font-size: 14px; }
        .btn-secondary { background: #c9a9b4; }
        .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        .card { background: white; border-radius: 20px; padding: 20px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); margin-bottom: 20px; }
        .product-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 25px; margin-top: 20px; }
        .product-card { background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        .product-info { padding: 15px; }
        .product-info h4 { color: #c45a7a; margin-bottom: 8px; font-size: 18px; }
        .price { color: #ff6b8a; font-size: 20px; font-weight: bold; margin: 10px 0; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; color: #c45a7a; font-weight: 500; }
        input, select, textarea { padding: 10px; border: 2px solid #ffb6c7; border-radius: 12px; width: 100%; font-size: 14px; }
        .orders-table { width: 100%; border-collapse: collapse; }
        .orders-table th, .orders-table td { padding: 12px; text-align: left; border-bottom: 1px solid #ffd9e2; }
        .orders-table th { background: #ffd9e2; color: #8b3c5c; }
        .status-pending { color: #ff9800; font-weight: bold; }
        .status-approved { color: #4caf50; font-weight: bold; }
        .status-rejected { color: #f44336; font-weight: bold; }
        .tabs { display: flex; gap: 15px; margin-bottom: 20px; flex-wrap: wrap; }
        .product-card img { width: 100%; height: 220px; object-fit: cover; }
        .table-wrapper { overflow-x: auto; }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="logo">
            <img src="logo.png" alt="Logo" onerror="this.style.display='none'">
            <h2>TZ Admin</h2>
        </div>
        <div class="nav-links">
            <span id="adminUser">Admin</span>
            <button onclick="logout()">Logout</button>
        </div>
    </div>

    <div class="container">
        <div id="loginSection" style="display: none; text-align: center; margin-top: 100px;">
            <div class="card" style="max-width: 400px; margin: 0 auto;">
                <h2>Admin Login</h2>
                <div class="form-group"><label>Username</label><input type="text" id="adminUsername" placeholder="admin"></div>
                <div class="form-group"><label>Password</label><input type="password" id="adminPassword" placeholder="445678"></div>
                <button class="btn" onclick="adminLogin()">Login</button>
                <p style="margin-top: 15px;">Use: admin / 445678</p>
            </div>
        </div>

        <div id="mainSection">
            <div class="tabs">
                <button class="btn" onclick="showProducts()">Products</button>
                <button class="btn" onclick="showOrders()">Orders</button>
                <button class="btn" onclick="showAddProduct()">+ Add Product</button>
            </div>

            <div id="productsPanel">
                <h2>Products</h2>
                <div id="productsList" class="product-grid"></div>
            </div>

            <div id="ordersPanel" style="display: none;">
                <h2>Orders</h2>
                <div id="ordersList"></div>
            </div>

            <div id="addProductPanel" style="display: none;">
                <div class="card">
                    <h2>Add New Product</h2>
                    <form id="addProductForm" enctype="multipart/form-data">
                        <div class="form-group"><label>Product Name</label><input type="text" id="prodName" required></div>
                        <div class="form-group">
                            <label>Category</label>
                            <select id="prodCategory" required>
                                <option value="Clothes">Clothes</option>
                                <option value="Makeup">Makeup</option>
                                <option value="Accessories">Accessories</option>
                                <option value="Footwear">Footwear</option>
                            </select>
                        </div>
                        <div class="form-group"><label>Price (Rs)</label><input type="number" id="prodPrice" step="0.01" required></div>
                        <div class="form-group"><label>Stock Quantity</label><input type="number" id="prodStock" required></div>
                        <div class="form-group"><label>Sizes (comma: S,M,L,XL)</label><input type="text" id="prodSizes" placeholder="S,M,L,XL"></div>
                        <div class="form-group"><label>Product Image</label><input type="file" id="prodImage" accept="image/*"></div>
                        <button type="submit" class="btn">Add Product</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        let isLoggedIn = false;

        function checkAdminAuth() {
            const adminAuth = sessionStorage.getItem('adminAuth');
            if(adminAuth === 'true') {
                isLoggedIn = true;
                document.getElementById('loginSection').style.display = 'none';
                document.getElementById('mainSection').style.display = 'block';
                showProducts();
            } else {
                document.getElementById('loginSection').style.display = 'block';
                document.getElementById('mainSection').style.display = 'none';
            }
        }

        function adminLogin() {
            const username = document.getElementById('adminUsername').value;
            const password = document.getElementById('adminPassword').value;
            if(username === 'admin' && password === '445678') {
                sessionStorage.setItem('adminAuth', 'true');
                checkAdminAuth();
            } else {
                alert('Invalid credentials');
            }
        }

        function logout() {
            sessionStorage.removeItem('adminAuth');
            checkAdminAuth();
        }

        function showProducts() {
            document.getElementById('productsPanel').style.display = 'block';
            document.getElementById('ordersPanel').style.display = 'none';
            document.getElementById('addProductPanel').style.display = 'none';
            loadProducts();
        }

        function showOrders() {
            document.getElementById('productsPanel').style.display = 'none';
            document.getElementById('ordersPanel').style.display = 'block';
            document.getElementById('addProductPanel').style.display = 'none';
            loadOrders();
        }

        function showAddProduct() {
            document.getElementById('productsPanel').style.display = 'none';
            document.getElementById('ordersPanel').style.display = 'none';
            document.getElementById('addProductPanel').style.display = 'block';
        }

        function loadProducts() {
            fetch('api_products.php')
                .then(function(r) { return r.json(); })
                .then(function(products) {
                    var container = document.getElementById('productsList');
                    if(products.length === 0) {
                        container.innerHTML = '<div class="card"><p>No products.</p></div>';
                        return;
                    }
                    var html = '';
                    for(var i = 0; i < products.length; i++) {
                        var p = products[i];
                        var imageHtml = '';
                        if(p.image_url && p.image_url !== 'null' && p.image_url !== '') {
                           imageHtml = '<img src="/tz-clothing-store/' + p.image_url + '" style="width:100%; height:auto; max-height:220px; object-fit:contain;">';
                        }
                        html += '<div class="product-card">';
                        html += imageHtml;
                        html += '<div class="product-info">';
                        html += '<h4>' + escapeHtml(p.name) + '</h4>';
                        html += '<p>' + escapeHtml(p.category) + '</p>';
                        html += '<p class="price">Rs ' + p.price + '</p>';
                        html += '<p>Stock: ' + p.stock + '</p>';
                        html += '<button class="btn btn-secondary" onclick="deleteProduct(' + p.id + ')">Delete</button>';
                        html += '</div></div>';
                    }
                    container.innerHTML = html;
                });
        }

        function deleteProduct(id) {
            if(confirm('Delete this product?')) {
                fetch('api_delete_product.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id: id })
                }).then(function() { loadProducts(); });
            }
        }

        function loadOrders() {
            fetch('api_orders.php')
                .then(function(r) { return r.json(); })
                .then(function(orders) {
                    var container = document.getElementById('ordersList');
                    if(orders.length === 0) {
                        container.innerHTML = '<div class="card"><p>No orders.</p></div>';
                        return;
                    }
                    var html = '<div class="card table-wrapper"><table class="orders-table">';
                    html += '<tr>';
                    html += '<th>ID</th><th>Customer</th><th>Items</th><th>Size</th><th>Qty</th><th>Total</th><th>Status</th><th>Action</th><th>Message</th>';
                    html += '</tr>';
                    
                    for(var i = 0; i < orders.length; i++) {
                        var order = orders[i];
                        var statusClass = '';
                        if(order.status === 'approved') statusClass = 'status-approved';
                        else if(order.status === 'rejected') statusClass = 'status-rejected';
                        else statusClass = 'status-pending';
                        
                        html += '<tr>';
                        html += '<td>' + order.id + '</td>';
                        html += '<td>' + escapeHtml(order.username) + '</td>';
                        html += '<td>' + escapeHtml(order.items) + '</td>';
                        html += '<td>' + (order.size || '-') + '</td>';
                        html += '<td>' + order.quantity + '</td>';
                        html += '<td>Rs ' + order.total + '</td>';
                        html += '<td class="' + statusClass + '">' + order.status + '</td>';
                        html += '<td>';
                        if(order.status === 'pending') {
                            html += '<button class="btn" style="padding:5px 10px; font-size:12px; margin:2px;" onclick="approveOrder(' + order.id + ', \'approved\')">Approve</button>';
                            html += '<button class="btn btn-secondary" style="padding:5px 10px; font-size:12px; margin:2px;" onclick="approveOrder(' + order.id + ', \'rejected\')">Reject</button>';
                        } else {
                            html += 'Done';
                        }
                        html += '</td>';
                        html += '<td>' + escapeHtml(order.admin_message || '-') + '</td>';
                        html += '</tr>';
                    }
                    html += '</table></div>';
                    container.innerHTML = html;
                });
        }

        function approveOrder(orderId, status) {
            var msg = prompt('Message to customer:', status === 'approved' ? 'Order approved!' : 'Order rejected.');
            if(msg === null) return;
            fetch('api_approve_order.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id: orderId, status: status, message: msg })
            }).then(function() { loadOrders(); });
        }

        document.getElementById('addProductForm').addEventListener('submit', function(e) {
            e.preventDefault();
            var formData = new FormData();
            formData.append('name', document.getElementById('prodName').value);
            formData.append('category', document.getElementById('prodCategory').value);
            formData.append('price', document.getElementById('prodPrice').value);
            formData.append('stock', document.getElementById('prodStock').value);
            formData.append('sizes', document.getElementById('prodSizes').value);
            var img = document.getElementById('prodImage').files[0];
            if(img) formData.append('image', img);

            fetch('api_add_product.php', { method: 'POST', body: formData })
                .then(function(r) { return r.json(); })
                .then(function(data) {
                    if(data.success) {
                        alert('Product added successfully');
                        document.getElementById('addProductForm').reset();
                        showProducts();
                    } else {
                        alert('Error adding product');
                    }
                });
        });

        function escapeHtml(str) {
            if(!str) return '';
            return str.replace(/[&<>]/g, function(m) {
                if(m === '&') return '&amp;';
                if(m === '<') return '&lt;';
                if(m === '>') return '&gt;';
                return m;
            });
        }
        
        checkAdminAuth();
    </script>
</body>
</html>