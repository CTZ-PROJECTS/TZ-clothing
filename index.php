<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TZ Clothing Store</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #ffe4ec;
            color: #4a2c3a;
        }
        .navbar {
            background: #ffb6c7;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .logo img {
            height: 45px;
        }
        .logo h2 {
            color: #8b3c5c;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
            text-align: center;
        }
        .role-container {
            display: flex;
            gap: 30px;
            justify-content: center;
            flex-wrap: wrap;
            margin-top: 40px;
        }
        .role-card {
            background: white;
            border-radius: 30px;
            padding: 40px;
            text-align: center;
            width: 280px;
            cursor: pointer;
            transition: 0.3s;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            border: 2px solid #ffd9e2;
        }
        .role-card:hover {
            transform: translateY(-5px);
            border-color: #ff85a1;
        }
        .role-icon {
            font-size: 70px;
            margin-bottom: 20px;
        }
        .role-card h3 {
            color: #c45a7a;
            font-size: 28px;
        }
        .btn {
            background: #ff85a1;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 25px;
            cursor: pointer;
            margin-top: 15px;
            display: inline-block;
        }
        .btn-secondary {
            background: #c9a9b4;
        }
        h1 {
            font-size: 48px;
            color: #c45a7a;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="logo">
            <img src="logo.png" alt="Logo" onerror="this.style.display='none'">
            <h2>TZ Clothing Store</h2>
        </div>
    </div>

    <div class="container">
        <h1>TZ Clothing Store</h1>

        <div class="role-container">
            <div class="role-card" onclick="location.href='user.php'">
                <div class="role-icon">🛍️</div>
                <h3>Buyer</h3>
                <p>Sign up / Login to shop</p>
                <button class="btn">Shop</button>
            </div>

            <div class="role-card" onclick="location.href='admin.php'">
                <div class="role-icon">🔐</div>
                <h3>Admin</h3>
                <p>Manage products & orders</p>
                <button class="btn btn-secondary">Admin</button>
            </div>
        </div>
    </div>
</body>
</html>