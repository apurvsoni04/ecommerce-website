<?php
session_start();

// --- 1. AUTHENTICATION CHECK ---
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$username = $_SESSION['username'];

// --- 2. DATABASE CONNECTION ---
$conn = new mysqli("localhost", "root", "", "ecommerce");
if ($conn->connect_error) {
    // In a production environment, this should log the error and show a user-friendly message
    die("Connection failed: " . $conn->connect_error);
}

// --- 3. HANDLE CANCEL ORDER POST REQUEST ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_order'])) {
    $order_id = (int)$_POST['order_id'];

    // Check if order is active and belongs to the user
    $stmt_check = $conn->prepare("SELECT status FROM orders WHERE id=? AND username=?");
    $stmt_check->bind_param("is", $order_id, $username);
    $stmt_check->execute();
    $result_check = $stmt_check->get_result();
    
    if ($result_check->num_rows > 0) {
        $order_row = $result_check->fetch_assoc();
        
        if ($order_row['status'] === 'active') {
            $conn->begin_transaction(); // Start transaction for atomicity

            try {
                // a) Set order status to cancelled
                $stmt_cancel = $conn->prepare("UPDATE orders SET status='cancelled' WHERE id=? AND username=?");
                $stmt_cancel->bind_param("is", $order_id, $username);
                $stmt_cancel->execute();
                $stmt_cancel->close();

                // b) Restore stock for each product in the order
                $sql_items = "SELECT product_name, quantity FROM order_items WHERE order_id=?";
                $stmt_items = $conn->prepare($sql_items);
                $stmt_items->bind_param("i", $order_id);
                $stmt_items->execute();
                $result_items = $stmt_items->get_result();
                
                while ($item = $result_items->fetch_assoc()) {
                    $stmt_update_stock = $conn->prepare("UPDATE products SET stock = stock + ? WHERE name = ?");
                    $stmt_update_stock->bind_param("is", $item['quantity'], $item['product_name']);
                    $stmt_update_stock->execute();
                    $stmt_update_stock->close();
                }
                $stmt_items->close();
                
                $conn->commit(); // Commit transaction
            } catch (Exception $e) {
                $conn->rollback(); // Rollback on error
                // In a real app, you would log $e->getMessage() here
            }
        }
    }
    $stmt_check->close();
    
    // Redirect to refresh page
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// --- 4. FETCH ORDERS FOR DISPLAY ---
$sql_orders = "SELECT * FROM orders WHERE username=? ORDER BY order_date DESC";
$stmt_orders = $conn->prepare($sql_orders);
$stmt_orders->bind_param("s", $username);
$stmt_orders->execute();
$result_orders = $stmt_orders->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Orders - Luxe Store</title>
    <style>
        /* Base styles mirroring home.php */
        body {
            margin: 0;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: radial-gradient(ellipse at top, #0f172a, #000000), linear-gradient(180deg, #1e1b4b 0%, #0c0a1f 100%);
            background-attachment: fixed;
            color: #ffffff;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Animations */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes shimmer {
            0% { background-position: -1000px 0; }
            100% { background-position: 1000px 0; }
        }

        /* Header (Sticky, Blurred) */
        header {
            position: sticky; top: 0; z-index: 1000;
            background: rgba(15, 23, 42, 0.7);
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            border-bottom: 1px solid rgba(96, 165, 250, 0.1);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.4);
            padding: 24px 40px;
            display: flex; justify-content: space-between; align-items: center;
            animation: fadeInUp 0.8s ease;
        }
        header .logo {
            margin: 0; font-size: 36px; font-weight: 800;
            background: linear-gradient(135deg, #60a5fa 0%, #a78bfa 50%, #ec4899 100%);
            background-size: 200% auto;
            -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;
            letter-spacing: -0.5px;
            animation: shimmer 3s linear infinite;
        }
        header nav a {
            text-decoration: none; color: #cbd5e1; font-weight: 600; font-size: 15px;
            padding: 8px 16px; margin-left: 10px;
            border-radius: 12px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
        }
        header nav a:hover {
            color: #ffffff;
            background: rgba(96, 165, 250, 0.2);
            box-shadow: 0 0 10px rgba(96, 165, 250, 0.5);
        }

        /* Container */
        .container { 
            max-width: 1200px; margin: 60px auto; 
            padding: 0 40px; 
            position: relative; z-index: 1;
        }
        .container > p, .container > a {
            font-size: 18px; margin-top: 20px; text-align: center; display: block;
        }
        .container a.start-shopping {
            color: #a78bfa; text-decoration: none; font-weight: 700;
            padding: 10px 20px; border: 2px solid #a78bfa; border-radius: 12px;
            display: inline-block; margin: 30px auto;
            transition: all 0.3s ease;
        }
        .container a.start-shopping:hover {
            background: rgba(167, 139, 250, 0.1);
            box-shadow: 0 0 20px rgba(167, 139, 250, 0.6);
        }

        /* Order Card Style */
        .order-card {
            background: linear-gradient(145deg, rgba(30, 41, 59, 0.6), rgba(15, 23, 42, 0.8));
            border-radius: 24px;
            padding: 30px;
            margin-bottom: 40px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.6), inset 0 1px 0 rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(96, 165, 250, 0.15);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            animation: fadeInUp 0.8s ease backwards;
        }
        .order-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(96, 165, 250, 0.2), 0 0 2px rgba(96, 165, 250, 0.4);
        }
        .order-card h2 { 
            margin-top: 0; font-size: 28px; font-weight: 700;
            color: #60a5fa; /* Blue accent */
            border-bottom: 2px solid rgba(96, 165, 250, 0.3);
            padding-bottom: 10px; margin-bottom: 15px;
        }
        .order-date { font-size: 14px; color: #94a3b8; margin-bottom: 25px; }

        /* Table Styling */
        table { 
            width: 100%; border-collapse: separate; border-spacing: 0; 
            margin-bottom: 25px; 
            border-radius: 12px; overflow: hidden;
        }
        table thead { background: rgba(59, 130, 246, 0.2); }
        table th { 
            padding: 15px; text-align: left; 
            font-size: 14px; font-weight: 700; color: #60a5fa;
        }
        table td { 
            padding: 15px; text-align: left; 
            border-bottom: 1px solid #334155; 
            color: #cbd5e1;
        }
        table tbody tr:last-child td { border-bottom: none; }
        table tbody tr:hover { background: rgba(96, 165, 250, 0.05); }
        
        table img { 
            width: 50px; height: 50px; object-fit: cover; 
            border-radius: 8px; border: 1px solid #334155;
            box-shadow: 0 2px 5px rgba(0,0,0,0.3);
        }

        .total { 
            text-align: right; 
            font-size: 22px; 
            font-weight: 800; 
            color: #a78bfa; /* Purple accent */
            padding-top: 15px;
            border-top: 1px solid rgba(167, 139, 250, 0.3);
        }

        /* Cancel Button & Status */
        form { margin-top: 20px; text-align: right; }
        .cancel-btn { 
            background: linear-gradient(90deg, #ef4444, #f97316); 
            color: #fff; 
            border: none; 
            padding: 10px 20px; 
            border-radius: 12px; 
            cursor: pointer; 
            font-weight: 700; 
            transition: all 0.3s ease; 
            box-shadow: 0 4px 10px rgba(239, 68, 68, 0.4);
        }
        .cancel-btn:hover { 
            background: linear-gradient(90deg, #f87171, #f97316); 
            box-shadow: 0 6px 15px rgba(239, 68, 68, 0.7);
            transform: translateY(-2px);
        }
        .cancelled-status {
            color: #f97316; /* Orange/Red accent for cancelled */
            font-weight: bold;
            font-size: 18px;
            display: block;
            text-align: right;
            padding-top: 10px;
        }

        /* Footer */
        footer { 
            position: relative; z-index: 1; 
            background: rgba(15, 23, 42, 0.8); 
            backdrop-filter: blur(20px); 
            border-top: 1px solid rgba(96, 165, 250, 0.1); 
            padding: 32px 40px; 
            text-align: center; 
            margin-top: auto;
        }
        footer a { 
            text-decoration: none; color: #cbd5e1; font-size: 14px; font-weight: 500; 
            transition: all 0.3s ease; padding: 8px 16px; border-radius: 8px;
        }
        footer a:hover {
            color: #ffffff;
            background: rgba(96, 165, 250, 0.1);
        }
    </style>
</head>
<body>

<header>
    <h1 class="logo">Luxe Store</h1>
    <nav>
        <a href="home.php">🏠 Home</a>
        <a href="cart.php">🛒 Cart</a>
        <a href="logout.php">🚪 Logout</a>
    </nav>
</header>

<div class="container">
    <h1 style="font-size: 40px; font-weight: 800; margin-bottom: 40px; text-align: center; color: #ffffff; text-shadow: 0 0 10px rgba(96, 165, 250, 0.3);">📦 Your Orders</h1>

    <?php if($result_orders->num_rows === 0): ?>
    <p>You haven't placed any orders with Luxe Store yet.</p>
    <a href="home.php" class="start-shopping">Start Shopping Now &rarr;</a>
    <?php else: ?>
    
    <?php while($order = $result_orders->fetch_assoc()): ?>
    <div class="order-card" style="animation-delay: <?= (0.1 * $order['id'] % 5) + 0.1 ?>s;">
        <h2>Order ID: #<?= $order['id'] ?></h2>
        <div class="order-date">Ordered on: <?= date("d M Y | h:i A", strtotime($order['order_date'])) ?></div>

        <?php
        // Fetch items for the current order
        $sql_items = "SELECT * FROM order_items WHERE order_id = ?";
        $stmt_items = $conn->prepare($sql_items);
        $stmt_items->bind_param("i", $order['id']);
        $stmt_items->execute();
        $result_items = $stmt_items->get_result();
        ?>

        <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Image</th>
                    <th>Price (₹)</th>
                    <th>Quantity</th>
                    <th>Subtotal (₹)</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $order_total = 0;
            while($item = $result_items->fetch_assoc()):
                $subtotal = $item['product_price'] * $item['quantity'];
                $order_total += $subtotal;
            ?>
                <tr>
                    <td><?= htmlspecialchars($item['product_name']) ?></td>
                    <td><img src="<?= htmlspecialchars($item['product_image']) ?>" alt="<?= htmlspecialchars($item['product_name']) ?>" /></td>
                    <td><?= number_format($item['product_price'], 2) ?></td>
                    <td><?= $item['quantity'] ?></td>
                    <td><?= number_format($subtotal, 2) ?></td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
        
        <div class="total">Grand Total: ₹<?= number_format($order_total, 2) ?></div>

        <?php if ($order['status'] === 'active'): ?>
        <form method="POST" onsubmit="return confirm('Are you sure you want to cancel Order #<?= $order['id'] ?>? This action cannot be undone.');">
            <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
            <button type="submit" name="cancel_order" class="cancel-btn">Cancel Order</button>
        </form>
        <?php else: ?>
        <span class="cancelled-status">Order Cancelled</span>
        <?php endif; ?>

        <?php $stmt_items->close(); ?>
    </div>
    <?php endwhile; ?>
    
    <?php endif; ?>
</div>

<footer>
    <p style="margin: 0 0 10px 0; font-size: 14px; color: #94a3b8;">&copy; <?= date("Y") ?> Luxe Store. Crafted with excellence.</p>
</footer>
</body>
</html>

<?php
$stmt_orders->close();
$conn->close();
?>