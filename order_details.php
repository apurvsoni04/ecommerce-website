<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$username = $_SESSION['username'];

// Initialize form variables
$name = $address = $mobile = $pincode = "";
$errorMessage = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_details'])) {
    $name = trim($_POST['name'] ?? "");
    $address = trim($_POST['address'] ?? "");
    $mobile = trim($_POST['mobile'] ?? "");
    $pincode = trim($_POST['pincode'] ?? "");

    // Basic validation
    if (!$name || !$address || !$mobile || !$pincode) {
        $errorMessage = "All fields are required.";
    } elseif (!preg_match('/^\d{10}$/', $mobile)) {
        $errorMessage = "Enter a valid 10-digit mobile number.";
    } elseif (!preg_match('/^\d{6}$/', $pincode)) {
        $errorMessage = "Enter a valid 6-digit pincode.";
    } else {
        // Save details in session and redirect to payment gateway
        $_SESSION['order_details'] = [
            'name' => htmlspecialchars($name),
            'address' => htmlspecialchars($address),
            'mobile' => htmlspecialchars($mobile),
            'pincode' => htmlspecialchars($pincode),
        ];
        header("Location: payment_gateway.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Enter Details - Luxe Store</title>
</head>
<body style="margin: 0; font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; background: radial-gradient(ellipse at top, #0f172a, #000000), linear-gradient(180deg, #1e1b4b 0%, #0c0a1f 100%); background-attachment: fixed; color: #ffffff; display: flex; flex-direction: column; min-height: 100vh; overflow-x: hidden;">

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
label {
  display: block;
  margin-bottom: 8px;
  font-weight: 600;
  color: #a78bfa;
}
input, textarea {
  width: 100%;
  padding: 12px 15px;
  margin-bottom: 20px;
  border-radius: 12px;
  border: 1px solid #60a5fa;
  background: rgba(30, 41, 59, 0.7);
  color: #cbd5e1;
  font-size: 16px;
  font-family: 'Inter', sans-serif;
  box-sizing: border-box;
  transition: border-color 0.3s ease;
}
input:focus, textarea:focus {
  border-color: #a78bfa;
  outline: none;
  box-shadow: 0 0 10px rgba(167, 139, 250, 0.6);
}
button {
  background: linear-gradient(90deg, #60a5fa, #a78bfa);
  color: white;
  padding: 14px 40px;
  border: none;
  border-radius: 12px;
  font-size: 18px;
  font-weight: 700;
  cursor: pointer;
  transition: all 0.3s ease;
  box-shadow: 0 4px 15px rgba(96, 165, 250, 0.4);
  letter-spacing: 1px;
}
button:hover {
  background: linear-gradient(90deg, #a78bfa, #60a5fa);
  transform: translateY(-3px);
  box-shadow: 0 8px 20px rgba(96, 165, 250, 0.6);
}
</style>

<header style="position: sticky; top: 0; z-index: 1000; background: rgba(15, 23, 42, 0.7); backdrop-filter: blur(20px) saturate(180%); -webkit-backdrop-filter: blur(20px) saturate(180%); border-bottom: 1px solid rgba(96, 165, 250, 0.1); box-shadow: 0 8px 32px rgba(0, 0, 0, 0.4); padding: 24px 40px; animation: fadeInUp 0.8s ease;">
<div style="max-width: 1400px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap;">
<h1 style="margin: 0; font-size: 36px; font-weight: 800; background: linear-gradient(135deg, #60a5fa 0%, #a78bfa 50%, #ec4899 100%); background-size: 200% auto; -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; letter-spacing: -0.5px; animation: shimmer 3s linear infinite;">Luxe Store Details</h1>
<nav style="display: flex; gap: 20px;">
<a href="home.php" style="text-decoration: none; color: #cbd5e1; font-weight: 600; font-size: 15px; padding: 8px 16px; border-radius: 8px; transition: all 0.3s ease;" onmouseover="this.style.color='#ffffff'; this.style.background='rgba(96, 165, 250, 0.2)';" onmouseout="this.style.color='#cbd5e1'; this.style.background='transparent';">🏠 Home</a>
<a href="cart.php" style="text-decoration: none; color: #cbd5e1; font-weight: 600; font-size: 15px; padding: 8px 16px; border-radius: 8px; transition: all 0.3s ease;" onmouseover="this.style.color='#ffffff'; this.style.background='rgba(96, 165, 250, 0.2)';" onmouseout="this.style.color='#cbd5e1'; this.style.background='transparent';">🛒 Cart</a>
</nav>
</div>
</header>

<main style="position: relative; z-index: 1; flex: 1; padding: 60px 40px; max-width: 600px; margin: 0 auto; width: 100%; box-sizing: border-box;">
<?php if ($errorMessage): ?>
<div style="padding: 15px; background: rgba(239, 68, 68, 0.2); color: #ef4444; border: 1px solid #ef4444; border-radius: 12px; margin-bottom: 25px; text-align: center; font-weight: 600; box-shadow: 0 0 15px rgba(239, 68, 68, 0.4); animation: fadeInUp 0.8s ease backwards;">
<p style="margin: 0; font-size: 16px;">❌ <?= htmlspecialchars($errorMessage) ?></p>
</div>
<?php endif; ?>

<form method="POST" novalidate>
<label for="name">Full Name</label>
<input type="text" id="name" name="name" value="<?= htmlspecialchars($name) ?>" placeholder="John Doe" required />

<label for="address">Address</label>
<textarea id="address" name="address" rows="4" placeholder="1234 Street, City, State" required><?= htmlspecialchars($address) ?></textarea>

<label for="mobile">Mobile Number</label>
<input type="tel" id="mobile" name="mobile" value="<?= htmlspecialchars($mobile) ?>" placeholder="10-digit mobile number" pattern="\d{10}" maxlength="10" minlength="10" required title="Enter exactly 10 digits" />

<label for="pincode">Pincode</label>
<input type="text" id="pincode" name="pincode" value="<?= htmlspecialchars($pincode) ?>" placeholder="6-digit pincode" pattern="\d{6}" maxlength="6" minlength="6" required title="Enter exactly 6 digits" />

<div style="text-align: center; margin-top: 30px;">
<button type="submit" name="submit_details">Continue to Confirm Order</button>
</div>
</form>
</main>

<footer style="position: relative; z-index: 1; background: rgba(15, 23, 42, 0.8); backdrop-filter: blur(20px); border-top: 1px solid rgba(96, 165, 250, 0.1); padding: 32px 40px; text-align: center; margin-top: auto;">
<div style="max-width: 1400px; margin: 0 auto;">
<p style="margin: 0 0 16px 0; font-size: 14px; color: #94a3b8; letter-spacing: 0.5px;">&copy; <?= date("Y") ?> Luxe Store. Crafted with excellence.</p>
</div>
</footer>

</body>
</html>
