<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Headphone Products - Luxe Store</title>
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
    .product-form {
      display: flex; justify-content: center; align-items: center; gap: 10px; flex-wrap: wrap; margin-top: 16px;
    }
    .product-form input[type="number"] {
      width: 70px; padding: 8px 12px; border-radius: 12px; border: 1px solid rgba(34, 211, 238, 0.3); background: rgba(30, 41, 59, 0.8); color: #ffffff; text-align: center; font-size: 14px; transition: all 0.3s ease;
    }
    .product-form input[type="number"]:focus {
      outline: none; border-color: #22d3ee; box-shadow: 0 0 0 2px rgba(34, 211, 238, 0.2);
    }
    .product-form button {
      background: linear-gradient(135deg, #22d3ee, #06b6d4); color: #ffffff; border: none; padding: 10px 20px; border-radius: 12px; cursor: pointer; font-weight: 600; font-size: 14px; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); box-shadow: 0 4px 14px rgba(34, 211, 238, 0.3);
    }
    .product-form button:hover:not(:disabled) {
      transform: translateY(-2px); box-shadow: 0 6px 20px rgba(34, 211, 238, 0.4);
    }
    .product-form button:disabled {
      background: linear-gradient(135deg, #64748b, #475569); cursor: not-allowed; box-shadow: 0 4px 14px rgba(107, 114, 128, 0.3);
    }
    .stock-info {
      color: #fbbf24; font-weight: 600; font-size: 14px; margin: 8px 0; text-align: center;
    }
    .no-products {
      text-align: center; padding: 60px 20px; font-size: 18px; color: #94a3b8; grid-column: 1 / -1;
    }
  </style>

  <!-- Header -->
  <header style="position: sticky; top: 0; z-index: 1000; background: rgba(15, 23, 42, 0.7); backdrop-filter: blur(20px) saturate(180%); -webkit-backdrop-filter: blur(20px) saturate(180%); border-bottom: 1px solid rgba(96, 165, 250, 0.1); box-shadow: 0 8px 32px rgba(0, 0, 0, 0.4); padding: 24px 40px; animation: fadeInUp 0.8s ease;">
    <div style="max-width: 1400px; margin: 0 auto; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; width: 100%;">
      <h1 style="margin: 0; font-size: 32px; font-weight: 800; background: linear-gradient(135deg, #60a5fa 0%, #a78bfa 50%, #ec4899 100%); background-size: 200% auto; -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; letter-spacing: -0.5px; animation: shimmer 3s linear infinite;">Headphone Products</h1>
      <nav style="display: flex; gap: 30px; flex-wrap: wrap;">
        <a href="home.php" style="text-decoration: none; color: #cbd5e1; font-weight: 600; font-size: 15px; position: relative; padding: 8px 0; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); border-bottom: 2px solid transparent;" onmouseover="this.style.color='#ffffff'; this.style.borderBottomColor='#60a5fa';" onmouseout="this.style.color='#cbd5e1'; this.style.borderBottomColor='transparent';">
          <span style="position: relative; z-index: 1;">🏠 Home</span>
        </a>
        <a href="cart.php" style="text-decoration: none; color: #cbd5e1; font-weight: 600; font-size: 15px; position: relative; padding: 8px 0; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); border-bottom: 2px solid transparent;" onmouseover="this.style.color='#ffffff'; this.style.borderBottomColor='#a78bfa';" onmouseout="this.style.color='#cbd5e1'; this.style.borderBottomColor='transparent';">
          <span style="position: relative; z-index: 1;">🛒 View Cart</span>
        </a>
        <a href="logout.php" style="text-decoration: none; color: #cbd5e1; font-weight: 600; font-size: 15px; position: relative; padding: 8px 0; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); border-bottom: 2px solid transparent;" onmouseover="this.style.color='#ffffff'; this.style.borderBottomColor='#ec4899';" onmouseout="this.style.color='#cbd5e1'; this.style.borderBottomColor='transparent';">
          <span style="position: relative; z-index: 1;">🚪 Logout</span>
        </a>
      </nav>
    </div>
  </header>

  <!-- Main Grid -->
  <main style="position: relative; z-index: 1; flex: 1; display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 40px; padding: 60px 40px; max-width: 1400px; margin: 0 auto; width: 100%; box-sizing: border-box;">
    
    <?php
    require_once 'db.php';
    $sql = "SELECT * FROM products WHERE category = 'headphone'";
    $result = $conn->query($sql);
    if ($result && $result->num_rows > 0) {
        $animationDelay = 0.1;
        while ($row = $result->fetch_assoc()) {
            $borderColor = 'rgba(34, 211, 238, 0.1)'; // Cyan theme for headphone
            $hoverShadowColor = 'rgba(34, 211, 238, 0.4)';
            $priceColor = '#22d3ee'; // Cyan for price
            if ($row['stock'] > 0) {
                $badgeText = 'IN STOCK';
                $badgeBg = 'rgba(34, 197, 94, 0.9)';
            } else {
                $badgeText = 'OUT OF STOCK';
                $badgeBg = 'rgba(239, 68, 68, 0.9)';
            }
    ?>
    <div style="position: relative; background: linear-gradient(145deg, rgba(30, 41, 59, 0.6), rgba(15, 23, 42, 0.8)); border-radius: 24px; overflow: hidden; box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5), inset 0 1px 0 rgba(255, 255, 255, 0.05); transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1); border: 1px solid <?php echo $borderColor; ?>; animation: fadeInUp 0.8s ease <?php echo $animationDelay; ?>s backwards;" onmouseover="this.style.transform='translateY(-16px) scale(1.02)'; this.style.boxShadow='0 30px 80px <?php echo $hoverShadowColor; ?>, 0 0 0 1px <?php echo str_replace('0.4', '0.3', $hoverShadowColor); ?>, inset 0 1px 0 rgba(255, 255, 255, 0.1)';" onmouseout="this.style.transform='translateY(0) scale(1)'; this.style.boxShadow='0 20px 60px rgba(0, 0, 0, 0.5), inset 0 1px 0 rgba(255, 255, 255, 0.05)';">
      <div style="position: relative; overflow: hidden; height: 280px;">
        <img src="<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);" onmouseover="this.style.transform='scale(1.15) rotate(2deg)';" onmouseout="this.style.transform='scale(1) rotate(0deg)';">
        <div style="position: absolute; inset: 0; background: linear-gradient(180deg, transparent 0%, rgba(0, 0, 0, 0.7) 100%);"></div>
        <div style="position: absolute; top: 16px; right: 16px; background: <?php echo $badgeBg; ?>; backdrop-filter: blur(10px); padding: 6px 14px; border-radius: 20px; font-size: 12px; font-weight: 700; letter-spacing: 0.5px; box-shadow: 0 4px 12px <?php echo str_replace('0.9', '0.4', $badgeBg); ?>; color: #ffffff;"><?php echo $badgeText; ?></div>
      </div>
      <div style="padding: 24px;">
        <h3 style="margin: 0 0 8px 0; font-size: 24px; font-weight: 700; background: linear-gradient(135deg, #ffffff, #cbd5e1); -webkit-background-clip: text; -webkit-text-fill-color: transparent; letter-spacing: -0.5px;"><?php echo htmlspecialchars($row['name']); ?></h3>
        <p style="margin: 0 0 8px 0; color: #94a3b8; font-size: 14px; line-height: 1.6;"><?php echo htmlspecialchars($row['description']); ?></p>
        <p style="margin: 0 0 8px 0; font-size: 20px; font-weight: 700; color: <?php echo $priceColor; ?>;">₹<?php echo htmlspecialchars($row['price']); ?></p>
        <p class="stock-info">Stock: <?php echo $row['stock']; ?></p>
        <?php if ($row['stock'] > 0) { ?>
        <form action="add_to_cart.php" method="POST" class="product-form">
          <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>" />
          <input type="hidden" name="product_name" value="<?php echo htmlspecialchars($row['name']); ?>" />
          <input type="hidden" name="product_price" value="<?php echo htmlspecialchars($row['price']); ?>" />
          <input type="hidden" name="product_image" value="<?php echo htmlspecialchars($row['image']); ?>" />
          <input type="number" name="quantity" min="1" max="<?php echo $row['stock']; ?>" value="1" required />
          <button type="submit">Add to Cart</button>
        </form>
        <?php } else { ?>
        <button class="product-form" disabled style="width: 100%; padding: 10px; background: linear-gradient(135deg, #ef4444, #dc2626);">Out of Stock</button>
        <?php } ?>
      </div>
    </div>
    <?php
            $animationDelay += 0.1;
        }
    } else {
    ?>
    <div class="no-products">
      <h3 style="color: #94a3b8; margin-bottom: 16px;">No headphone products available at the moment.</h3>
      <a href="home.php" style="color: #22d3ee; text-decoration: none; font-weight: 600;">← Back to Home</a>
    </div>
    <?php
    }
    $conn->close();
    ?>

  </main>

  <!-- Footer -->
  <footer style="position: relative; z-index: 1; background: rgba(15, 23, 42, 0.8); backdrop-filter: blur(20px); border-top: 1px solid rgba(96, 165, 250, 0.1); padding: 32px 40px; text-align: center; margin-top: auto;">
    <div style="max-width: 1400px; margin: 0 auto;">
      <p style="margin: 0 0 16px 0; font-size: 14px; color: #94a3b8; letter-spacing: 0.5px;">&copy; 2025 Luxe Store. Crafted with excellence.</p>
    </div>
  </footer>

</body>
</html>
