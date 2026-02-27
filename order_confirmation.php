<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
if (!isset($_SESSION['order_details'], $_SESSION['cart_items'], $_SESSION['order_total'], $_SESSION['payment_method'])) {
    header("Location: home.php");
    exit;
}

$username = $_SESSION['username'];
$orderDetails = $_SESSION['order_details'];
$cartItems = $_SESSION['cart_items'];
$orderTotal = $_SESSION['order_total'];
$paymentMethod = $_SESSION['payment_method'];

// Connect to database
$conn = new mysqli("localhost", "root", "", "ecommerce");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$orderPlaced = false;
$errorMessage = "";

// Use transaction to insert order, order_items, update stock, and clear cart
$conn->begin_transaction();

try {
    // 1. Insert into orders table
    $insertOrderSql = "INSERT INTO orders (username, total, name, address, mobile, pincode, payment_method) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmtOrder = $conn->prepare($insertOrderSql);
    $stmtOrder->bind_param(
        "sdsssss",
        $username,
        $orderTotal,
        $orderDetails['name'],
        $orderDetails['address'],
        $orderDetails['mobile'],
        $orderDetails['pincode'],
        $paymentMethod
    );
    $stmtOrder->execute();
    $orderId = $stmtOrder->insert_id;
    $stmtOrder->close();

    // 2. Insert into order_items and update product stock
    $insertItemSql = "INSERT INTO order_items (order_id, product_name, product_price, quantity, product_image) VALUES (?, ?, ?, ?, ?)";
    $stmtItem = $conn->prepare($insertItemSql);

    $updateStockSql = "UPDATE products SET stock = stock - ? WHERE name = ?";
    $stmtStock = $conn->prepare($updateStockSql);

    foreach ($cartItems as $item) {
        // Insert order item
        $stmtItem->bind_param(
            "isdis",
            $orderId,
            $item['product_name'],
            $item['product_price'],
            $item['quantity'],
            $item['product_image']
        );
        $stmtItem->execute();

        // Update stock
        $stmtStock->bind_param("is", $item['quantity'], $item['product_name']);
        $stmtStock->execute();
    }
    $stmtItem->close();
    $stmtStock->close();

    // 3. Clear user's cart
    $clearCartSql = "DELETE FROM cart WHERE username=?";
    $stmtClearCart = $conn->prepare($clearCartSql);
    $stmtClearCart->bind_param("s", $username);
    $stmtClearCart->execute();
    $stmtClearCart->close();

    $conn->commit();
    $orderPlaced = true;
} catch (Exception $e) {
    $conn->rollback();
    $errorMessage = "Order failed: " . $e->getMessage();
}

$conn->close();

// Clear sessions related to order & cart on success
if ($orderPlaced) {
    unset($_SESSION['order_details'], $_SESSION['cart_items'], $_SESSION['order_total'], $_SESSION['payment_method']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Order Confirmation - Luxe Store</title>
<style>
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
  /* Styles similar to previous files omitted here for brevity, use your existing styles */
</style>
</head>
<body>

<header>
  <div style="max-width: 1400px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap;">
    <h1>Luxe Store Order Confirmation</h1>
    <nav>
      <a href="home.php">🏠 Home</a>
      <a href="cart.php">🛒 Cart</a>
    </nav>
  </div>
</header>

<main style="text-align:center; padding: 60px 40px; max-width:700px; margin: 0 auto;">

<?php if ($orderPlaced): ?>
    <div style="background: linear-gradient(145deg, rgba(34,197,94,0.3), rgba(20,83,45,0.5)); color:#22c55e; border:1px solid #22c55e; border-radius:24px; box-shadow:0 0 30px rgba(34,197,94,0.6); padding: 40px 30px; margin-bottom: 40px; font-weight:700; font-size:22px;">
        🎉 Thank you for your purchase, <strong><?= htmlspecialchars($username) ?></strong>! Your order has been successfully placed.
    </div>

    <div style="background: rgba(30,41,59,0.7); padding: 25px; border-radius: 18px; color: #cbd5e1; margin-bottom: 30px; text-align: left;">
        <h3 style="color:#60a5fa; margin-top:0;">Shipping Details</h3>
        <p><strong>Name:</strong> <?= htmlspecialchars($orderDetails['name']) ?></p>
        <p><strong>Address:</strong> <?= nl2br(htmlspecialchars($orderDetails['address'])) ?></p>
        <p><strong>Mobile:</strong> <?= htmlspecialchars($orderDetails['mobile']) ?></p>
        <p><strong>Pincode:</strong> <?= htmlspecialchars($orderDetails['pincode']) ?></p>
    </div>

    <div style="background: rgba(30,41,59,0.7); padding: 25px; border-radius: 18px; color: #cbd5e1; margin-bottom: 30px; text-align: left;">
        <h3 style="color:#60a5fa; margin-top:0;">Payment Method</h3>
        <p><?= htmlspecialchars(ucfirst($paymentMethod)) ?></p>
    </div>

    <a href="home.php" style="display:inline-block; padding:15px 35px; background: linear-gradient(90deg, #60a5fa, #a78bfa); color: white; border-radius: 12px; font-weight: 700; font-size: 18px; text-decoration: none; transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(96,165,250,0.4);">Continue Shopping</a>
<?php else: ?>
    <div style="padding: 40px; background: rgba(239, 68, 68, 0.2); color: #ef4444; border: 1px solid #ef4444; border-radius: 24px; margin-bottom: 25px; font-weight: 600;">
        <h2>Order Failed</h2>
        <p><?= htmlspecialchars($errorMessage) ?></p>
        <a href="cart.php" style="color: #60a5fa; font-weight: 700; text-decoration: none;">Back to Cart</a>
    </div>
<?php endif; ?>

</main>

<footer style="position: relative; z-index: 1; background: rgba(15, 23, 42, 0.8); backdrop-filter: blur(20px); border-top: 1px solid rgba(96, 165, 250, 0.1); padding: 32px 40px; text-align: center; margin-top: auto; color:#94a3b8; font-size:14px; letter-spacing: 0.5px;">
    &copy; <?= date("Y") ?> Luxe Store. Crafted with excellence.
</footer>

</body>
</html>
