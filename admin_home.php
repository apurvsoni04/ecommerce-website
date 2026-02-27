<?php
session_start();
// Security check: Redirect non-admins to login page
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luxe Admin Dashboard</title>
    <style>
        /* Base Styles: Dark, Futuristic Background */
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: radial-gradient(ellipse at top, #0f172a, #000000), linear-gradient(180deg, #1e1b4b 0%, #0c0a1f 100%);
            background-attachment: fixed;
            color: #fff;
            display: flex;
            flex-direction: column; /* Allows main content and footer to stack */
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding-bottom: 80px; /* Space for fixed footer */
        }

        /* Container (Luxe Card) */
        .container {
            background: linear-gradient(145deg, rgba(30, 41, 59, 0.9), rgba(15, 23, 42, 0.95));
            padding: 40px 50px;
            border-radius: 20px;
            border: 1px solid rgba(96, 165, 250, 0.2);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.7), inset 0 1px 0 rgba(255, 255, 255, 0.05);
            text-align: center;
            max-width: 90%;
            width: 700px;
        }
        
        /* Heading */
        h1 {
            margin-bottom: 20px;
            font-size: 38px;
            font-weight: 800;
            background: linear-gradient(135deg, #60a5fa 0%, #a78bfa 50%, #ec4899 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: 1px;
        }

        /* Navigation Links container */
        .nav-links {
            display: flex;
            flex-wrap: wrap; 
            justify-content: center;
            gap: 20px;
            margin-top: 40px;
        }

        /* Navigation Links base style */
        .nav-links a {
            flex: 1 1 200px; /* Responsive flex basis */
            max-width: 220px;
            padding: 20px 0;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 700;
            font-size: 16px;
            color: #fff;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        /* Specific Button Colors and Hover Effects */
        .nav-links .btn-orders {
            background: #a78bfa; /* Violet */
            box-shadow: 0 8px 20px rgba(167, 139, 250, 0.4);
        }
        .nav-links .btn-products {
            background: #38bdf8; /* Sky Blue */
            box-shadow: 0 8px 20px rgba(56, 189, 248, 0.4);
        }
        .nav-links .btn-logout {
            background: #ef4444; /* Red */
            box-shadow: 0 8px 20px rgba(239, 68, 68, 0.4);
        }

        .nav-links a:hover {
            transform: translateY(-5px) scale(1.02);
            opacity: 0.9;
            filter: brightness(1.1);
        }

        /* Footer */
        footer {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            text-align: center;
            color: #94a3b8;
            font-size: 14px;
            padding: 16px 0;
            background: rgba(15, 23, 42, 0.98);
            box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.2);
            z-index: 10;
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .container {
                padding: 30px;
            }
            h1 {
                font-size: 32px;
            }
            .nav-links {
                gap: 15px;
            }
            .nav-links a {
                flex-basis: 100%; /* Stack buttons on smaller screens */
                max-width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Admin Dashboard</h1>
        <div style="margin-bottom: 24px; font-size: 18px; color: #a5b4fc; font-weight: 500;">Welcome, Admin! Use the secure options below to manage your Luxe Store.</div>
        <div class="nav-links">
            <a href="manage_orders.php" class="btn-orders">Manage Orders</a>
            <a href="manage_products.php" class="btn-products">Product Management</a>
            <a href="logout.php" class="btn-logout">Logout</a>
        </div>
    </div>
    <footer>
        &copy; 2025 Luxe E-Commerce Admin Panel. All rights reserved.
    </footer>
</body>
</html>
