<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_SESSION['order_details']) || !isset($_SESSION['cart_items']) || !isset($_SESSION['order_total'])) {
    header("Location: order_details.php");
    exit;
}

$username = $_SESSION['username'];
$orderDetails = $_SESSION['order_details'];
$orderTotal = $_SESSION['order_total'];

$paymentError = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pay_submit'])) {
    if (empty($_POST['payment_method'])) {
        $paymentError = "Please select a payment method.";
    } else {
        $paymentMethod = $_POST['payment_method'];
        // Process selected payment method here or redirect accordingly
        
        // For demo, just simulate success and redirect to order confirmation
        $_SESSION['payment_method'] = $paymentMethod;
        header("Location: order_confirmation.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Payment Gateway - Luxe Store</title>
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

  .floating-bg div {
    position: absolute;
    border-radius: 50%;
    filter: blur(80px);
    opacity: 0.3;
    animation: float 20s infinite ease-in-out;
  }
  .floating-bg .blue {
    width: 300px; height: 300px;
    background: radial-gradient(circle, rgba(96,165,250,0.15), transparent);
    top: 10%;
    left: 20%;
  }
  .floating-bg .purple {
    width: 400px; height: 400px;
    background: radial-gradient(circle, rgba(167,139,250,0.15), transparent);
    bottom: 10%;
    right: 10%;
    animation-direction: reverse;
    animation-duration: 25s;
  }
  @keyframes float {
    0%, 100% { transform: translate(0, 0) scale(1); }
    50% { transform: translate(50px, 50px) scale(1.1); }
  }

  header {
    position: sticky;
    top: 0;
    z-index: 1000;
    background: rgba(15, 23, 42, 0.7);
    backdrop-filter: blur(20px) saturate(180%);
    -webkit-backdrop-filter: blur(20px) saturate(180%);
    border-bottom: 1px solid rgba(96, 165, 250, 0.1);
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.4);
    padding: 24px 40px;
    animation: fadeInUp 0.8s ease;
  }
  header h1 {
      margin: 0;
      font-size: 36px;
      font-weight: 800;
      background: linear-gradient(135deg, #60a5fa 0%, #a78bfa 50%, #ec4899 100%);
      background-size: 200% auto;
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      letter-spacing: -0.5px;
      animation: shimmer 3s linear infinite;
  }
  nav a {
    text-decoration: none;
    color: #cbd5e1;
    font-weight: 600;
    font-size: 15px;
    padding: 8px 16px;
    border-radius: 8px;
    transition: all 0.3s ease;
  }
  nav a:hover {
    color: #ffffff;
    background: rgba(96, 165, 250, 0.2);
  }

  main {
    position: relative;
    z-index: 1;
    flex: 1;
    padding: 60px 40px;
    max-width: 600px;
    margin: 0 auto;
    width: 100%;
    box-sizing: border-box;
  }

  h2 {
    color: #a78bfa;
    margin-bottom: 40px;
  }

  .order-info {
    background: rgba(30, 41, 59, 0.7);
    padding: 20px;
    border-radius: 12px;
    margin-bottom: 40px;
    color: #cbd5e1;
  }
  .order-info h3 {
    margin-top: 0;
    color: #60a5fa;
  }
  .order-info p {
    margin: 6px 0;
  }

  form {
    background: rgba(30, 41, 59, 0.7);
    padding: 30px;
    border-radius: 24px;
    color: #cbd5e1;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5), inset 0 1px 0 rgba(255, 255, 255, 0.05);
  }

  .payment-methods {
    display: flex;
    flex-direction: column;
    gap: 20px;
    margin-bottom: 30px;
  }

  label.payment-option {
    display: flex;
    align-items: center;
    cursor: pointer;
    border: 2px solid transparent;
    border-radius: 12px;
    padding: 15px 20px;
    font-weight: 600;
    font-size: 18px;
    transition: all 0.3s ease;
    background-color: rgba(59, 130, 246, 0.1);
    color: #cbd5e1;
  }

  label.payment-option:hover {
    border-color: #60a5fa;
    background-color: rgba(96, 165, 250, 0.2);
    color: #fff;
  }

  input[type="radio"] {
    display: none;
  }

  input[type="radio"]:checked + label.payment-option {
    border-color: #a78bfa;
    background: linear-gradient(90deg, #60a5fa, #a78bfa);
    color: white;
    box-shadow: 0 0 15px rgba(167, 139, 250, 0.6);
  }

  button.pay-btn {
    display: inline-block;
    background: linear-gradient(90deg, #60a5fa, #a78bfa);
    color: white;
    padding: 14px 40px;
    border: none;
    border-radius: 12px;
    font-size: 20px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(96, 165, 250, 0.4);
    letter-spacing: 1px;
  }
  button.pay-btn:hover {
    background: linear-gradient(90deg, #a78bfa, #60a5fa);
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(96, 165, 250, 0.6);
  }

  .error-msg {
    background: rgba(239, 68, 68, 0.2);
    color: #ef4444;
    border: 1px solid #ef4444;
    border-radius: 12px;
    margin-bottom: 25px;
    text-align: center;
    font-weight: 600;
    box-shadow: 0 0 15px rgba(239, 68, 68, 0.4);
    animation: fadeInUp 0.8s ease backwards;
    padding: 15px;
  }
</style>
</head>
<body>

<div class="floating-bg">
  <div class="blue"></div>
  <div class="purple"></div>
</div>

<header>
  <div style="max-width: 1400px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap;">
    <h1>Luxe Store Payment</h1>
    <nav>
      <a href="home.php">🏠 Home</a>
      <a href="cart.php">🛒 Cart</a>
    </nav>
  </div>
</header>

<main>
  <h2>Choose Payment Method</h2>

  <div class="order-info">
    <h3>Your Order Details</h3>
    <p><strong>Name:</strong> <?= $orderDetails['name'] ?></p>
    <p><strong>Address:</strong> <?= nl2br($orderDetails['address']) ?></p>
    <p><strong>Mobile:</strong> <?= $orderDetails['mobile'] ?></p>
    <p><strong>Pincode:</strong> <?= $orderDetails['pincode'] ?></p>
    <p><strong>Order Total:</strong> ₹<?= number_format($orderTotal, 2) ?></p>
  </div>

  <?php if ($paymentError): ?>
  <div class="error-msg"><?= htmlspecialchars($paymentError) ?></div>
  <?php endif; ?>

  <form method="POST" novalidate>
    <div class="payment-methods">
      <input type="radio" id="card" name="payment_method" value="card" />
      <label class="payment-option" for="card">Credit/Debit Card</label>

      <input type="radio" id="cod" name="payment_method" value="cod" />
      <label class="payment-option" for="cod">Cash on Delivery</label>

      <input type="radio" id="gpay" name="payment_method" value="gpay" />
      <label class="payment-option" for="gpay">GPay</label>

      <input type="radio" id="netbanking" name="payment_method" value="netbanking" />
      <label class="payment-option" for="netbanking">Netbanking</label>
    </div>

    <button type="submit" name="pay_submit" class="pay-btn">Pay Now</button>
  </form>
</main>

<footer style="position: relative; z-index: 1; background: rgba(15, 23, 42, 0.8); backdrop-filter: blur(20px); border-top: 1px solid rgba(96, 165, 250, 0.1); padding: 32px 40px; text-align: center; margin-top: auto; color:#94a3b8; font-size:14px; letter-spacing:0.5px;">
  &copy; <?= date("Y") ?> Luxe Store. Crafted with excellence.
</footer>

</body>
</html>
