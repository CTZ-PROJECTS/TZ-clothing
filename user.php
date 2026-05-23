<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TZ - Buyer Portal</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #ffe4ec; color: #4a2c3a; }
        .navbar { background: #ffb6c7; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; }
        .logo { display: flex; align-items: center; gap: 12px; }
        .logo img { height: 45px; }
        .logo h2 { color: #8b3c5c; }
        .nav-links { display: flex; gap: 15px; align-items: center; flex-wrap: wrap; }
        .nav-links button { background: none; border: none; color: #6b3a4e; cursor: pointer; padding: 8px 15px; border-radius: 20px; font-size: 14px; }
        .nav-links button:hover { background: #ffe4ec; }
        .btn { background: #ff85a1; color: white; border: none; padding: 8px 20px; border-radius: 25px; cursor: pointer; font-size: 14px; }
        .btn-secondary { background: #c9a9b4; }
        .btn-active { background: #ff85a1; }
        .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        .card { background: white; border-radius: 20px; padding: 20px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); margin-bottom: 20px; }
        .product-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 25px; margin-top: 20px; }
        .product-card { background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        .product-card img { width: 100%; height: 220px; object-fit: contain; background: #fff0f3; padding: 10px; }
        .product-info { padding: 15px; }
        .product-info h4 { color: #c45a7a; margin-bottom: 8px; }
        .price { color: #ff6b8a; font-size: 20px; font-weight: bold; margin: 10px 0; }
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center; }
        .modal-content { background: white; border-radius: 20px; padding: 30px; max-width: 400px; width: 90%; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; color: #c45a7a; font-weight: 500; }
        input, select, textarea { padding: 10px; border: 2px solid #ffb6c7; border-radius: 12px; width: 100%; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 16px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ffd9e2; }
        th { background: #ffd9e2; color: #8b3c5c; }
        .status-approved { color: #4caf50; font-weight: bold; }
        .status-pending { color: #ff9800; font-weight: bold; }
        .status-rejected { color: #f44336; font-weight: bold; }
        .filter-buttons { display: flex; gap: 10px; flex-wrap: wrap; }
        .size-select { width: auto; display: inline-block; margin-right: 10px; }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="logo">
            <img src="logo.png" alt="Logo" onerror="this.style.display='none'">
            <h2>TZ Store</h2>
        </div>
        <div class="nav-links">
            <span id="userNameDisplay">Guest</span>
            <button onclick="showLoginModal()" id="loginBtn">Login</button>
            <button onclick="showSignupModal()" id="signupBtn">Sign Up</button>
            <button onclick="logout()" id="logoutBtn" style="display:none;">Logout</button>
            <button onclick="showInbox()" id="inboxBtn" class="btn" style="display:none;">📥 Inbox</button>
            <button onclick="showCart()" id="cartBtn" class="btn" style="display:none;">🛒 Cart</button>
        </div>
    </div>

    <div class="container">
        <div class="card">
            <div class="filter-buttons">
                <button class="btn btn-secondary" onclick="filterCategory('all')">All</button>
                <button class="btn" onclick="filterCategory('Clothes')">👗 Clothes</button>
                <button class="btn" onclick="filterCategory('Makeup')">💄 Makeup</button>
                <button class="btn" onclick="filterCategory('Accessories')">👑 Accessories</button>
                <button class="btn" onclick="filterCategory('Footwear')">👠 Footwear</button>
            </div>
        </div>
        <div id="productsGrid" class="product-grid"></div>
    </div>

    <div id="loginModal" class="modal"><div class="modal-content"><h2>Login</h2><div class="form-group"><label>Username</label><input type="text" id="loginUsername"></div><div class="form-group"><label>Password</label><input type="password" id="loginPassword"></div><button class="btn" onclick="userLogin()">Login</button><button class="btn btn-secondary" onclick="closeModals()">Cancel</button></div></div>
    <div id="signupModal" class="modal"><div class="modal-content"><h2>Sign Up</h2><div class="form-group"><label>Username</label><input type="text" id="signupUsername"></div><div class="form-group"><label>Password</label><input type="password" id="signupPassword"></div><button class="btn" onclick="userSignup()">Sign Up</button><button class="btn btn-secondary" onclick="closeModals()">Cancel</button></div></div>
    <div id="cartModal" class="modal"><div class="modal-content" style="max-width:600px;"><h2>Your Cart</h2><div id="cartItems"></div><div id="shippingSection" style="display:none;"><div class="form-group"><label>Shipping Address</label><textarea id="shippingAddress" rows="3"></textarea></div><button class="btn" onclick="placeOrder()">Place Order</button></div><button class="btn btn-secondary" onclick="closeModals()">Close</button></div></div>
    <div id="inboxModal" class="modal"><div class="modal-content" style="max-width:600px;"><h2>📬 Inbox</h2><div id="inboxMessages"></div><button class="btn btn-secondary" onclick="closeModals()">Close</button></div></div>

    <script>
        let currentUser = null, currentCategory = 'all', allProducts = [], cart = [];
        function checkUserSession() { const saved = sessionStorage.getItem('currentUser'); if(saved) { currentUser = JSON.parse(saved); updateUI(); } loadProducts(); }
        function updateUI() { const loggedIn = !!currentUser; document.getElementById('loginBtn').style.display = loggedIn ? 'none' : 'inline-block'; document.getElementById('signupBtn').style.display = loggedIn ? 'none' : 'inline-block'; document.getElementById('logoutBtn').style.display = loggedIn ? 'inline-block' : 'none'; document.getElementById('inboxBtn').style.display = loggedIn ? 'inline-block' : 'none'; document.getElementById('cartBtn').style.display = loggedIn ? 'inline-block' : 'none'; document.getElementById('userNameDisplay').innerText = loggedIn ? '👤 ' + currentUser.username : 'Guest'; }
        function showLoginModal() { document.getElementById('loginModal').style.display = 'flex'; }
        function showSignupModal() { document.getElementById('signupModal').style.display = 'flex'; }
        function closeModals() { document.querySelectorAll('.modal').forEach(m => m.style.display = 'none'); }
        function userLogin() { const u = document.getElementById('loginUsername').value, p = document.getElementById('loginPassword').value; fetch('api_login.php', { method:'POST', headers:{'Content-Type':'application/json'}, body:JSON.stringify({username:u, password:p, role:'user'}) }).then(r=>r.json()).then(d=>{ if(d.success) { currentUser = { userId: d.userId, username: d.username }; sessionStorage.setItem('currentUser', JSON.stringify(currentUser)); updateUI(); closeModals(); loadProducts(); alert('Login successful'); } else alert('Login failed: ' + d.error); }); }
        function userSignup() { const u = document.getElementById('signupUsername').value, p = document.getElementById('signupPassword').value; fetch('api_signup.php', { method:'POST', headers:{'Content-Type':'application/json'}, body:JSON.stringify({username:u, password:p}) }).then(r=>r.json()).then(d=>{ if(d.success) { alert('Signup successful! Please login.'); closeModals(); showLoginModal(); } else alert('Signup failed: ' + d.error); }); }
        function logout() { currentUser = null; sessionStorage.removeItem('currentUser'); cart = []; updateUI(); loadProducts(); }
        function loadProducts() { fetch('api_products.php').then(r=>r.json()).then(p=>{ allProducts = p; displayProducts(); }); }
        function filterCategory(cat) {
    currentCategory = cat;
    displayProducts();
    
    // Update button colors
    document.querySelectorAll('.filter-buttons button').forEach(btn => {
        if(btn.innerText.includes(cat) || (cat === 'all' && btn.innerText === 'All')) {
            btn.style.background = '#ff85a1';
            btn.style.color = 'white';
        } else {
            btn.style.background = '#c9a9b4';
            btn.style.color = 'white';
        }
    });
}
        function displayProducts() {
    let filtered = currentCategory === 'all' ? allProducts : allProducts.filter(p => p.category === currentCategory);
    if(filtered.length === 0) {
        document.getElementById('productsGrid').innerHTML = '<div class="card"><p>No products.</p></div>';
        return;
    }
    let html = '';
    filtered.forEach(p => {
        let imageHtml = '';
        if(p.image_url && p.image_url !== 'null' && p.image_url !== '') {
            imageHtml = '<img src="/tz-clothing-store/' + p.image_url + '" style="width:100%; height:auto; max-height:220px; object-fit:contain;">';
        } else {
            imageHtml = '<div style="height:200px; background:#ffd9e2; display:flex; align-items:center; justify-content:center;">📷 No Image</div>';
        }
        html += `<div class="product-card">
            ${imageHtml}
            <div class="product-info">
                <h4>${escapeHtml(p.name)}</h4>
                <p>${escapeHtml(p.category)}</p>
                <p class="price">Rs ${p.price}</p>
                <p>Stock: ${p.stock}</p>
                <select id="size_${p.id}" class="size-select">${p.sizes.split(',').map(s => `<option value="${s}">Size ${s}</option>`).join('')}</select>
                <input type="number" id="qty_${p.id}" value="1" min="1" max="${p.stock}" style="width:60px; margin:10px 0;">
                <button class="btn" onclick="addToCart(${p.id}, '${escapeHtml(p.name)}', ${p.price})">Add to Cart</button>
            </div>
        </div>`;
    });
    document.getElementById('productsGrid').innerHTML = html;
}
        function addToCart(id, name, price) { if(!currentUser) { alert('Please login'); showLoginModal(); return; } const size = document.getElementById(`size_${id}`).value; const qty = parseInt(document.getElementById(`qty_${id}`).value); const existing = cart.find(i => i.productId === id && i.size === size); existing ? existing.quantity += qty : cart.push({ productId: id, name, price, size, quantity: qty }); alert('Added to cart'); }
        function showCart() { if(!currentUser) { alert('Please login'); showLoginModal(); return; } const cartDiv = document.getElementById('cartItems'), shipDiv = document.getElementById('shippingSection'); if(cart.length === 0) { cartDiv.innerHTML = '<p>Cart empty.</p>'; shipDiv.style.display = 'none'; } else { let total = 0, html = '<table style="width:100%"> <tr><th>Product</th><th>Size</th><th>Qty</th><th>Price</th><th>Total</th><th></th></tr>'; cart.forEach((item, idx) => { const itemTotal = item.price * item.quantity; total += itemTotal; html += `<tr><td>${escapeHtml(item.name)}</td><td>${item.size}</td><td>${item.quantity}</td><td>$${item.price}</td><td>Rs ${itemTotal}</td><td><button class="btn btn-secondary" onclick="removeFromCart(${idx})">Remove</button></td></tr>`; }); html += `<tr><td colspan="4"><strong>Total</strong></td><td colspan="2"><strong>Rs ${total}</strong></td></tr></table>`; cartDiv.innerHTML = html; shipDiv.style.display = 'block'; window.cartTotal = total; } document.getElementById('cartModal').style.display = 'flex'; }
        function removeFromCart(i) { cart.splice(i,1); showCart(); }
        function placeOrder() { const addr = document.getElementById('shippingAddress').value; if(!addr) { alert('Enter shipping address'); return; } const itemsList = cart.map(i => `${i.name} (${i.size}) x${i.quantity}`).join(', '); const total = cart.reduce((s,i) => s + (i.price * i.quantity), 0); fetch('api_order.php', { method:'POST', headers:{'Content-Type':'application/json'}, body:JSON.stringify({ userId: currentUser.userId, items: itemsList, total, shippingAddress: addr, size: cart.map(i=>i.size).join(','), quantity: cart.reduce((s,i)=>s+i.quantity,0) }) }).then(r=>r.json()).then(d=>{ if(d.success) { alert('Order placed! Check inbox for updates.'); cart = []; closeModals(); document.getElementById('shippingAddress').value = ''; } else alert('Error placing order'); }); }
        function showInbox() { if(!currentUser) return; fetch(`api_inbox.php?user_id=${currentUser.userId}`).then(r=>r.json()).then(d=>{ const box = document.getElementById('inboxMessages'); if(!d.inbox || d.inbox.length === 0) box.innerHTML = '<p>No messages yet.</p>'; else { let html = ''; d.inbox.forEach(msg => { html += `<div class="card" style="margin-bottom:10px;"><p><strong>Order #${msg.order_id}</strong></p><p>Status: ${msg.status}</p><p>Message: ${escapeHtml(msg.message)}</p><p><small>${msg.date}</small></p></div>`; }); box.innerHTML = html; } document.getElementById('inboxModal').style.display = 'flex'; }); }
        function escapeHtml(str) { if(!str) return ''; return str.replace(/[&<>]/g, function(m) { if(m==='&') return '&amp;'; if(m==='<') return '&lt;'; if(m==='>') return '&gt;'; return m; }); }
        checkUserSession();
    </script>
</body>
</html>