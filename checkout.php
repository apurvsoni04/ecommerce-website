<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$username = $_SESSION['username'];

// Connect to database
$conn = new mysqli("localhost", "root", "", "ecommerce");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch cart items
$sql = "SELECT * FROM cart WHERE username=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

// If cart is empty, redirect back to cart page
if ($result->num_rows === 0) {
    header("Location: cart.php");
    exit;
}

$total = 0;
$items = [];
while ($row = $result->fetch_assoc()) {
    $subtotal = $row['product_price'] * $row['quantity'];
    $total += $subtotal;
    $items[] = $row;
}
$stmt->close();

$errorMessage = "";

// On form submission, redirect to order_details.php instead of placing order
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    // Store cart items and total in session to retrieve later on order_details.php or order confirmation
    $_SESSION['cart_items'] = $items;
    $_SESSION['order_total'] = $total;
    header("Location: order_details.php");
    exit;
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Checkout - Luxe Store</title>
</head>
<body style="margin: 0; font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; background: radial-gradient(ellipse at top, #0f172a, #000000), linear-gradient(180deg, #1e1b4b 0%, #0c0a1f 100%); background-attachment: fixed; color: #ffffff; display: flex; flex-direction: column; min-height: 100vh; overflow-x: hidden;">

    <div style="position: fixed; top: 0; left: 0; width:100%; height: 100%; pointer-events:none; z-index:0; opacity:0.3;">
        <div style="position: absolute; width: 300px; height: 300px; background: radial-gradient(circle, rgba(96, 165, 250, 0.15), transparent); border-radius: 50%; top: 10%; left: 20%; filter: blur(80px); animation: float 20s infinite ease-in-out;"></div>
        <div style="position: absolute; width: 400px; height: 400px; background: radial-gradient(circle, rgba(167, 139, 250, 0.15), transparent); border-radius: 50%; bottom: 10%; right: 10%; filter: blur(80px); animation: float 25s infinite ease-in-out reverse;"></div>
    </div>

    <style>
        @keyframes float {
            0%, 100% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(50px, 50px) scale(1.1); }
        }
        @keyframes shimmer {
            0% { background-position: -1000px 0; }
            100% { background-position: 1000px 0; }
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>

    <header style="position: sticky; top:0; z-index: 1000; background: rgba(15, 23, 42, 0.7);backdrop-filter: blur(20px) saturate(180%);-webkit-backdrop-filter: blur(20px) saturate(180%); border-bottom: 1px solid rgba(96, 165, 250, 0.1); box-shadow: 0 8px 32px rgba(0,0,0,0.4); padding: 24px 40px; animation: fadeInUp 0.8s ease;">
        <div style="max-width: 1400px; margin: 0 auto; display:flex; justify-content: space-between; align-items:center; flex-wrap: wrap;">
            <h1 style="margin:0; font-size:36px; font-weight: 800; background: linear-gradient(135deg, #60a5fa 0%, #a78bfa 50%, #ec4899 100%); background-size:200% auto; -webkit-background-clip:text; -webkit-text-fill-color: transparent; background-clip: text; letter-spacing: -0.5px; animation: shimmer 3s linear infinite;">Luxe Store Checkout</h1>
            <nav style="display:flex; gap:20px;">
                <a href="home.php" style="text-decoration:none; color:#cbd5e1; font-weight:600; font-size:15px; padding: 8px 16px; border-radius:8px; transition: all 0.3s ease;"
                    onmouseover="this.style.color='#ffffff'; this.style.background='rgba(96, 165, 250, 0.2)';"
                    onmouseout="this.style.color='#cbd5e1'; this.style.background='transparent';">🏠 Home</a>
                <a href="cart.php" style="text-decoration:none; color:#cbd5e1; font-weight:600; font-size:15px; padding: 8px 16px; border-radius:8px; transition: all 0.3s ease;"
                    onmouseover="this.style.color='#ffffff'; this.style.background='rgba(96, 165, 250, 0.2)';"
                    onmouseout="this.style.color='#cbd5e1'; this.style.background='transparent';">🛒 Cart</a>
            </nav>
        </div>
    </header>

    <main style="position: relative; z-index: 1; flex:1; padding: 60px 40px; max-width: 900px; margin: 0 auto; width: 100%; box-sizing: border-box;">
        <div style="background: linear-gradient(145deg, rgba(30, 41, 59, 0.7), rgba(15, 23, 42, 0.9)); padding: 40px; border-radius: 24px; box-shadow: 0 20px 60px rgba(0,0,0,0.5), inset 0 1px 0 rgba(255,255,255,0.05); border: 1px solid rgba(167, 139, 250, 0.2); animation: fadeInUp 0.8s ease 0.1s backwards;">
            <h2 style="font-size: 32px; margin: 0 0 30px 0; font-weight: 700; color: #a78bfa; border-bottom: 1px solid rgba(167, 139, 250, 0.3); padding-bottom: 15px;">Order Summary</h2>

            <table style="width:100%; border-collapse: separate; border-spacing: 0; margin-bottom: 25px; border-radius: 12px; overflow: hidden;">
                <thead>
                    <tr style="background: rgba(59, 130, 246, 0.2);">
                        <th style="padding: 15px; text-align: left; font-size: 14px; font-weight: 700; color: #60a5fa;">Product</th>
                        <th style="padding: 15px; text-align: center; font-size: 14px; font-weight: 700; color: #60a5fa;">Quantity</th>
                        <th style="padding: 15px; text-align: right; font-size: 14px; font-weight: 700; color: #60a5fa;">Price (₹)</th>
                        <th style="padding: 15px; text-align: right; font-size: 14px; font-weight: 700; color: #60a5fa;">Subtotal (₹)</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach($items as $item):
                    $subtotal = $item['product_price'] * $item['quantity'];
                ?>
                    <tr style="transition: background 0.3s ease;" onmouseover="this.style.background='rgba(96, 165, 250, 0.05)';" onmouseout="this.style.background='transparent';">
                        <td style="padding: 15px; border-bottom: 1px solid #334155; color: #cbd5e1;"><?= htmlspecialchars($item['product_name']) ?></td>
                        <td style="padding: 15px; border-bottom: 1px solid #334155; color: #cbd5e1; text-align: center;"><?= $item['quantity'] ?></td>
                        <td style="padding: 15px; border-bottom: 1px solid #334155; color: #cbd5e1; text-align: right;"><?= number_format($item['product_price'],2) ?></td>
                        <td style="padding: 15px; border-bottom: 1px solid #334155; color: #cbd5e1; text-align: right;"><?= number_format($subtotal,2) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>

            <div style="text-align: right; font-size: 24px; font-weight: 800; margin: 20px 0 30px; color: #a78bfa; padding-top: 15px; border-top: 2px dashed rgba(167, 139, 250, 0.3);">
                Order Total: ₹<?= number_format($total,2) ?>
            </div>

            <form method="POST" style="text-align: center; display: flex; justify-content: space-between; align-items: center; margin-top: 30px;">
                <a href="cart.php" style="color: #cbd5e1; text-decoration: none; font-weight: 600; padding: 10px 20px; border: 1px solid #94a3b8; border-radius: 12px; transition: all 0.3s ease;" onmouseover="this.style.color='#ffffff'; this.style.borderColor='#60a5fa'; this.style.boxShadow='0 0 10px rgba(96, 165, 250, 0.4)';">
                    &larr; Back to Cart
                </a>
                <button type="submit" name="place_order" style="background: linear-gradient(90deg, #60a5fa, #a78bfa); color: #fff; padding: 14px 40px; border: none; border-radius: 12px; font-size: 18px; font-weight: 700; cursor: pointer; transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(96, 165, 250, 0.4); letter-spacing: 1px;" onmouseover="this.style.background='linear-gradient(90deg, #a78bfa, #60a5fa)'; this.style.transform='translateY(-3px)'; this.style.boxShadow='0 8px 20px rgba(96, 165, 250, 0.6)';">
                    Confirm & Place Order
                </button>
            </form>

        </div>
    </main>

    <footer style="position: relative; z-index: 1; background: rgba(15, 23, 42, 0.8); backdrop-filter: blur(20px); border-top: 1px solid rgba(96, 165, 250, 0.1); padding: 32px 40px; text-align: center; margin-top: auto;">
        <div style="max-width: 1400px; margin: 0 auto;">
            <p style="margin: 0 0 16px 0; font-size: 14px; color: #94a3b8; letter-spacing: 0.5px;">&copy; <?= date("Y") ?> Luxe Store. Crafted with excellence.</p>
        </div>
    </footer>

</body>
</html>
