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

// Handle quantity update request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_quantity'])) {
    $cart_id = (int) $_POST['cart_id'];
    $new_quantity = (int) $_POST['quantity'];

    if ($new_quantity > 0) {
        // --- 1. Fetch Product Stock for Dynamic Validation ---
        // We join cart and products table to get the current stock level
        $stock_sql = "SELECT p.stock, c.product_name 
                      FROM cart c
                      JOIN products p ON c.product_name = p.name
                      WHERE c.id = ? AND c.username = ?";
        $stmt_stock = $conn->prepare($stock_sql);
        $stmt_stock->bind_param("is", $cart_id, $username);
        $stmt_stock->execute();
        $stock_result = $stmt_stock->get_result();
        $stock_data = $stock_result->fetch_assoc();
        $stmt_stock->close();
        
        $available_stock = $stock_data['stock'] ?? 0;
        
        // --- 2. Dynamic Stock Validation and Update ---
        if ($available_stock > 0) {
            // Ensure the new quantity does not exceed available stock
            $final_quantity = min($new_quantity, $available_stock);
            
            $update_sql = "UPDATE cart SET quantity=? WHERE id=? AND username=?";
            $stmt_update = $conn->prepare($update_sql);
            $stmt_update->bind_param("iis", $final_quantity, $cart_id, $username);
            $stmt_update->execute();
            $stmt_update->close();
            
            // Redirect to reload page and show updated values
            header("Location: " . $_SERVER['PHP_SELF']);
            exit;
        }
        // If stock is 0, the item should likely be removed, but for now, we just skip the update.
    }
}

// Handle clear cart request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['clear_cart'])) {
    $clear_sql = "DELETE FROM cart WHERE username = ?";
    $stmt_clear = $conn->prepare($clear_sql);
    $stmt_clear->bind_param("s", $username);
    $stmt_clear->execute();
    $stmt_clear->close();

    // Redirect to reload the page
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// --- 3. Fetch Cart Items (Joining with Products to get 'stock') ---
$sql = "SELECT c.*, p.stock 
        FROM cart c 
        JOIN products p ON c.product_name = p.name 
        WHERE c.username=? 
        ORDER BY c.id ASC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Your Cart - Luxe Store</title>
</head>
<body style="margin: 0; font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; background: radial-gradient(ellipse at top, #0f172a, #000000), linear-gradient(180deg, #1e1b4b 0%, #0c0a1f 100%); background-attachment: fixed; color: #ffffff; display: flex; flex-direction: column; min-height: 100vh; overflow-x: hidden;">

  <!-- Animated background particles -->
  <div style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; pointer-events: none; z-index: 0; opacity: 0.3;">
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
    @keyframes glow {
      0%, 100% { box-shadow: 0 0 20px rgba(96, 165, 250, 0.3), 0 0 40px rgba(167, 139, 250, 0.2); }
      50% { box-shadow: 0 0 30px rgba(96, 165, 250, 0.5), 0 0 60px rgba(167, 139, 250, 0.3); }
    }
    .container {
      position: relative; z-index: 1; max-width: 1200px; margin: 40px auto; background: linear-gradient(145deg, rgba(30, 41, 59, 0.8), rgba(15, 23, 42, 0.9)); padding: 40px; border-radius: 24px; box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5), inset 0 1px 0 rgba(255, 255, 255, 0.05); border: 1px solid rgba(96, 165, 250, 0.1); animation: fadeInUp 0.8s ease;
    }
    table {
      width: 100%; border-collapse: collapse; margin-bottom: 30px; background: rgba(15, 23, 42, 0.6); border-radius: 16px; overflow: hidden; box-shadow: 0 8px 32px rgba(0, 0, 0, 0.4);
    }
    table th, table td {
      padding: 16px; border-bottom: 1px solid rgba(148, 163, 184, 0.2); text-align: center; transition: all 0.3s ease;
    }
    table th {
      background: linear-gradient(135deg, rgba(96, 165, 250, 0.2), rgba(167, 139, 250, 0.2)); color: #cbd5e1; font-size: 15px; font-weight: 700; letter-spacing: 0.5px;
    }
    table td {
      font-size: 14px; color: #e2e8f0;
    }
    table td img {
      width: 80px; height: 80px; object-fit: cover; border-radius: 12px; border: 1px solid rgba(96, 165, 250, 0.3); transition: transform 0.3s ease;
    }
    table td img:hover {
      transform: scale(1.05);
    }
    table tr:hover {
      background: rgba(96, 165, 250, 0.1);
    }
    .btn {
      background: linear-gradient(135deg, #60a5fa, #3b82f6); color: #ffffff; border: none; padding: 10px 20px; border-radius: 12px; cursor: pointer; font-weight: 600; font-size: 14px; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); box-shadow: 0 4px 14px rgba(96, 165, 250, 0.3); text-decoration: none; display: inline-block; text-align: center;
    }
    .btn:hover:not(:disabled) {
      transform: translateY(-2px); box-shadow: 0 6px 20px rgba(96, 165, 250, 0.4);
    }
    .btn:disabled, .clear-btn {
      background: linear-gradient(135deg, #ef4444, #dc2626); box-shadow: 0 4px 14px rgba(239, 68, 68, 0.3);
    }
    .clear-btn:hover {
      box-shadow: 0 6px 20px rgba(239, 68, 68, 0.4);
    }
    input[type="number"] {
      width: 70px; padding: 8px 12px; border-radius: 12px; border: 1px solid rgba(96, 165, 250, 0.3); background: rgba(30, 41, 59, 0.8); color: #ffffff; text-align: center; font-size: 14px; transition: all 0.3s ease;
    }
    input[type="number"]:focus {
      outline: none; border-color: #60a5fa; box-shadow: 0 0 0 2px rgba(96, 165, 250, 0.2);
    }
    .total {
      font-size: 24px; font-weight: 800; text-align: right; margin: 24px 0; color: #60a5fa; background: linear-gradient(135deg, #60a5fa, #a78bfa); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;
    }
    .empty-cart {
      text-align: center; padding: 60px 20px; color: #94a3b8; font-size: 18px;
    }
    .empty-cart .btn {
      margin-top: 20px; padding: 12px 24px; font-size: 16px;
    }
    .actions {
      display: flex; justify-content: center; gap: 20px; flex-wrap: wrap; margin-top: 24px;
    }
    .form-row {
      display: flex; justify-content: center; align-items: center; gap: 10px; flex-wrap: wrap;
    }
    p {
      text-align: center; font-size: 16px; margin: 20px 0; color: #94a3b8;
    }
    @media (max-width: 768px) {
      .container { padding: 20px; margin: 20px; }
      table { font-size: 12px; }
      table th, table td { padding: 10px; }
      table td img { width: 50px; height: 50px; }
      .actions { flex-direction: column; align-items: center; }
    }
  </style>

  <!-- Header -->
  <header style="position: sticky; top: 0; z-index: 1000; background: rgba(15, 23, 42, 0.7); backdrop-filter: blur(20px) saturate(180%); -webkit-backdrop-filter: blur(20px) saturate(180%); border-bottom: 1px solid rgba(96, 165, 250, 0.1); box-shadow: 0 8px 32px rgba(0, 0, 0, 0.4); padding: 24px 40px; animation: fadeInUp 0.8s ease;">
    <div style="max-width: 1400px; margin: 0 auto; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; width: 100%;">
      <h1 style="margin: 0; font-size: 32px; font-weight: 800; background: linear-gradient(135deg, #60a5fa 0%, #a78bfa 50%, #ec4899 100%); background-size: 200% auto; -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; letter-spacing: -0.5px; animation: shimmer 3s linear infinite;">Your Shopping Cart</h1>
      <nav style="display: flex; gap: 30px; flex-wrap: wrap;">
        <a href="home.php" style="text-decoration: none; color: #cbd5e1; font-weight: 600; font-size: 15px; position: relative; padding: 8px 0; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); border-bottom: 2px solid transparent;" onmouseover="this.style.color='#ffffff'; this.style.borderBottomColor='#60a5fa';" onmouseout="this.style.color='#cbd5e1'; this.style.borderBottomColor='transparent';">
          <span style="position: relative; z-index: 1;">🏠 Home</span>
        </a>
        <a href="logout.php" style="text-decoration: none; color: #cbd5e1; font-weight: 600; font-size: 15px; position: relative; padding: 8px 0; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); border-bottom: 2px solid transparent;" onmouseover="this.style.color='#ffffff'; this.style.borderBottomColor='#ec4899';" onmouseout="this.style.color='#cbd5e1'; this.style.borderBottomColor='transparent';">
          <span style="position: relative; z-index: 1;">🚪 Logout</span>
        </a>
      </nav>
    </div>
  </header>

  <!-- Main Content -->
  <main style="position: relative; z-index: 1; flex: 1; padding: 0 40px 40px; max-width: 1400px; margin: 0 auto; width: 100%; box-sizing: border-box;">
    <div class="container">
      <?php if ($result->num_rows > 0): ?>
        <table>
          <thead>
            <tr>
              <th>Product</th>
              <th>Image</th>
              <th>Price</th>
              <th>Quantity</th>
              <th>Subtotal</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $total = 0;
            $animationDelay = 0.1;
            while ($row = $result->fetch_assoc()):
                $subtotal = $row['product_price'] * $row['quantity'];
                $total += $subtotal;
            ?>
            <tr style="animation: fadeInUp 0.8s ease <?php echo $animationDelay; ?>s backwards;">
              <td><?php echo htmlspecialchars($row['product_name']); ?></td>
              <td><img src="<?php echo htmlspecialchars($row['product_image']); ?>" alt="Product image" onerror="this.onerror=null; this.src='https://placehold.co/80x80/1e293b/94a3b8?text=Image';" /></td>
              <td>₹<?php echo number_format($row['product_price'], 2); ?></td>
              <td>
                <form method="POST" class="form-row">
                  <input type="hidden" name="cart_id" value="<?php echo $row['id']; ?>" />
                  <!-- Use the dynamically fetched 'stock' value for the client-side max attribute -->
                  <input type="number" 
                         name="quantity" 
                         min="1" 
                         max="<?php echo $row['stock']; ?>" 
                         value="<?php echo $row['quantity']; ?>" />
                  <button type="submit" name="update_quantity" class="btn">Update</button>
                </form>
              </td>
              <td>₹<?php echo number_format($subtotal, 2); ?></td>
            </tr>
            <?php 
                $animationDelay += 0.1;
            endwhile; ?>
          </tbody>
        </table>
        <div class="total">Total: ₹<?php echo number_format($total, 2); ?></div>
        <div class="actions">
          <form action="checkout.php" method="POST" style="display: inline;">
            <button type="submit" class="btn">Proceed to Checkout</button>
          </form>
          <form method="POST" style="display: inline;">
            <!-- NOTE: Using a simple JS confirm for simplicity, but in a secure environment, a custom modal is recommended. -->
            <button type="submit" name="clear_cart" class="btn clear-btn" onclick="return confirm('Are you sure you want to clear your cart?');">Clear Cart</button>
          </form>
        </div>
      <?php else: ?>
        <div class="empty-cart">
          <p>Your cart is empty. Time to find some luxury!</p>
          <a href="home.php" class="btn">Continue Shopping</a>
        </div>
      <?php endif; ?>
    </div>
  </main>

  <!-- Footer -->
  <footer style="position: relative; z-index: 1; background: rgba(15, 23, 42, 0.8); backdrop-filter: blur(20px); border-top: 1px solid rgba(96, 165, 250, 0.1); padding: 32px 40px; text-align: center; margin-top: auto;">
    <div style="max-width: 1400px; margin: 0 auto;">
      <p style="margin: 0 0 16px 0; font-size: 14px; color: #94a3b8; letter-spacing: 0.5px;">&copy; 2025 Luxe Store. Crafted with excellence.</p>
    </div>
  </footer>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
