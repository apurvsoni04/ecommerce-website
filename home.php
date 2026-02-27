<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Home - E-Commerce</title>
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
  </style>

  <!-- Header -->
  <header style="position: sticky; top: 0; z-index: 1000; background: rgba(15, 23, 42, 0.7); backdrop-filter: blur(20px) saturate(180%); -webkit-backdrop-filter: blur(20px) saturate(180%); border-bottom: 1px solid rgba(96, 165, 250, 0.1); box-shadow: 0 8px 32px rgba(0, 0, 0, 0.4); padding: 24px 40px; animation: fadeInUp 0.8s ease;">
    <div style="max-width: 1400px; margin: 0 auto;">
      <h1 style="margin: 0 0 16px 0; font-size: 36px; font-weight: 800; background: linear-gradient(135deg, #60a5fa 0%, #a78bfa 50%, #ec4899 100%); background-size: 200% auto; -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; letter-spacing: -0.5px; animation: shimmer 3s linear infinite;">Luxe Store</h1>
      <nav style="display: flex; gap: 30px; flex-wrap: wrap;">
        <a href="cart.php" style="text-decoration: none; color: #cbd5e1; font-weight: 600; font-size: 15px; position: relative; padding: 8px 0; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); border-bottom: 2px solid transparent;" onmouseover="this.style.color='#ffffff'; this.style.borderBottomColor='#60a5fa';" onmouseout="this.style.color='#cbd5e1'; this.style.borderBottomColor='transparent';">
          <span style="position: relative; z-index: 1;">🛒 View Cart</span>
        </a>
        <a href="my_orders.php" style="text-decoration: none; color: #cbd5e1; font-weight: 600; font-size: 15px; position: relative; padding: 8px 0; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); border-bottom: 2px solid transparent;" onmouseover="this.style.color='#ffffff'; this.style.borderBottomColor='#a78bfa';" onmouseout="this.style.color='#cbd5e1'; this.style.borderBottomColor='transparent';">
          <span style="position: relative; z-index: 1;">📦 Your Orders</span>
        </a>
        <a href="logout.php" style="text-decoration: none; color: #cbd5e1; font-weight: 600; font-size: 15px; position: relative; padding: 8px 0; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); border-bottom: 2px solid transparent;" onmouseover="this.style.color='#ffffff'; this.style.borderBottomColor='#ec4899';" onmouseout="this.style.color='#cbd5e1'; this.style.borderBottomColor='transparent';">
          <span style="position: relative; z-index: 1;">🚪 Logout</span>
        </a>
      </nav>
    </div>
  </header>

  <!-- Main Grid -->
  <main style="position: relative; z-index: 1; flex: 1; display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 40px; padding: 60px 40px; max-width: 1400px; margin: 0 auto; width: 100%; box-sizing: border-box;">
    
    <!-- Mobile Card -->
    <div style="position: relative; background: linear-gradient(145deg, rgba(30, 41, 59, 0.6), rgba(15, 23, 42, 0.8)); border-radius: 24px; overflow: hidden; box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5), inset 0 1px 0 rgba(255, 255, 255, 0.05); transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1); border: 1px solid rgba(96, 165, 250, 0.1); animation: fadeInUp 0.8s ease 0.1s backwards;" onmouseover="this.style.transform='translateY(-16px) scale(1.02)'; this.style.boxShadow='0 30px 80px rgba(96, 165, 250, 0.4), 0 0 0 1px rgba(96, 165, 250, 0.3), inset 0 1px 0 rgba(255, 255, 255, 0.1)';" onmouseout="this.style.transform='translateY(0) scale(1)'; this.style.boxShadow='0 20px 60px rgba(0, 0, 0, 0.5), inset 0 1px 0 rgba(255, 255, 255, 0.05)';">
      <a href="mobile.php" style="display: flex; flex-direction: column; text-decoration: none; color: inherit; height: 100%;">
        <div style="position: relative; overflow: hidden; height: 280px;">
          <img src="mobile.jpg" alt="Mobile" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);" onmouseover="this.style.transform='scale(1.15) rotate(2deg)';" onmouseout="this.style.transform='scale(1) rotate(0deg)';">
          <div style="position: absolute; inset: 0; background: linear-gradient(180deg, transparent 0%, rgba(0, 0, 0, 0.7) 100%);"></div>
          <div style="position: absolute; top: 16px; right: 16px; background: rgba(96, 165, 250, 0.9); backdrop-filter: blur(10px); padding: 6px 14px; border-radius: 20px; font-size: 12px; font-weight: 700; letter-spacing: 0.5px; box-shadow: 0 4px 12px rgba(96, 165, 250, 0.4);">NEW</div>
        </div>
        <div style="padding: 24px;">
          <h3 style="margin: 0 0 8px 0; font-size: 24px; font-weight: 700; background: linear-gradient(135deg, #ffffff, #cbd5e1); -webkit-background-clip: text; -webkit-text-fill-color: transparent; letter-spacing: -0.5px;">Mobile</h3>
          <p style="margin: 0; color: #94a3b8; font-size: 14px; line-height: 1.6;">Premium smartphones with cutting-edge technology</p>
        </div>
      </a>
    </div>

    <!-- Laptop Card -->
    <div style="position: relative; background: linear-gradient(145deg, rgba(30, 41, 59, 0.6), rgba(15, 23, 42, 0.8)); border-radius: 24px; overflow: hidden; box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5), inset 0 1px 0 rgba(255, 255, 255, 0.05); transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1); border: 1px solid rgba(167, 139, 250, 0.1); animation: fadeInUp 0.8s ease 0.2s backwards;" onmouseover="this.style.transform='translateY(-16px) scale(1.02)'; this.style.boxShadow='0 30px 80px rgba(167, 139, 250, 0.4), 0 0 0 1px rgba(167, 139, 250, 0.3), inset 0 1px 0 rgba(255, 255, 255, 0.1)';" onmouseout="this.style.transform='translateY(0) scale(1)'; this.style.boxShadow='0 20px 60px rgba(0, 0, 0, 0.5), inset 0 1px 0 rgba(255, 255, 255, 0.05)';">
      <a href="laptop.php" style="display: flex; flex-direction: column; text-decoration: none; color: inherit; height: 100%;">
        <div style="position: relative; overflow: hidden; height: 280px;">
          <img src="laptop.jpg" alt="Laptop" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);" onmouseover="this.style.transform='scale(1.15) rotate(2deg)';" onmouseout="this.style.transform='scale(1) rotate(0deg)';">
          <div style="position: absolute; inset: 0; background: linear-gradient(180deg, transparent 0%, rgba(0, 0, 0, 0.7) 100%);"></div>
          <div style="position: absolute; top: 16px; right: 16px; background: rgba(167, 139, 250, 0.9); backdrop-filter: blur(10px); padding: 6px 14px; border-radius: 20px; font-size: 12px; font-weight: 700; letter-spacing: 0.5px; box-shadow: 0 4px 12px rgba(167, 139, 250, 0.4);">POPULAR</div>
        </div>
        <div style="padding: 24px;">
          <h3 style="margin: 0 0 8px 0; font-size: 24px; font-weight: 700; background: linear-gradient(135deg, #ffffff, #cbd5e1); -webkit-background-clip: text; -webkit-text-fill-color: transparent; letter-spacing: -0.5px;">Laptop</h3>
          <p style="margin: 0; color: #94a3b8; font-size: 14px; line-height: 1.6;">High-performance laptops for professionals</p>
        </div>
      </a>
    </div>

    <!-- TV Card -->
    <div style="position: relative; background: linear-gradient(145deg, rgba(30, 41, 59, 0.6), rgba(15, 23, 42, 0.8)); border-radius: 24px; overflow: hidden; box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5), inset 0 1px 0 rgba(255, 255, 255, 0.05); transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1); border: 1px solid rgba(236, 72, 153, 0.1); animation: fadeInUp 0.8s ease 0.3s backwards;" onmouseover="this.style.transform='translateY(-16px) scale(1.02)'; this.style.boxShadow='0 30px 80px rgba(236, 72, 153, 0.4), 0 0 0 1px rgba(236, 72, 153, 0.3), inset 0 1px 0 rgba(255, 255, 255, 0.1)';" onmouseout="this.style.transform='translateY(0) scale(1)'; this.style.boxShadow='0 20px 60px rgba(0, 0, 0, 0.5), inset 0 1px 0 rgba(255, 255, 255, 0.05)';">
      <a href="tv.php" style="display: flex; flex-direction: column; text-decoration: none; color: inherit; height: 100%;">
        <div style="position: relative; overflow: hidden; height: 280px;">
          <img src="tv.jpg" alt="TV" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);" onmouseover="this.style.transform='scale(1.15) rotate(2deg)';" onmouseout="this.style.transform='scale(1) rotate(0deg)';">
          <div style="position: absolute; inset: 0; background: linear-gradient(180deg, transparent 0%, rgba(0, 0, 0, 0.7) 100%);"></div>
          <div style="position: absolute; top: 16px; right: 16px; background: rgba(236, 72, 153, 0.9); backdrop-filter: blur(10px); padding: 6px 14px; border-radius: 20px; font-size: 12px; font-weight: 700; letter-spacing: 0.5px; box-shadow: 0 4px 12px rgba(236, 72, 153, 0.4);">4K UHD</div>
        </div>
        <div style="padding: 24px;">
          <h3 style="margin: 0 0 8px 0; font-size: 24px; font-weight: 700; background: linear-gradient(135deg, #ffffff, #cbd5e1); -webkit-background-clip: text; -webkit-text-fill-color: transparent; letter-spacing: -0.5px;">TV</h3>
          <p style="margin: 0; color: #94a3b8; font-size: 14px; line-height: 1.6;">Immersive entertainment experiences</p>
        </div>
      </a>
    </div>

    <!-- Headphone Card -->
    <div style="position: relative; background: linear-gradient(145deg, rgba(30, 41, 59, 0.6), rgba(15, 23, 42, 0.8)); border-radius: 24px; overflow: hidden; box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5), inset 0 1px 0 rgba(255, 255, 255, 0.05); transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1); border: 1px solid rgba(34, 211, 238, 0.1); animation: fadeInUp 0.8s ease 0.4s backwards;" onmouseover="this.style.transform='translateY(-16px) scale(1.02)'; this.style.boxShadow='0 30px 80px rgba(34, 211, 238, 0.4), 0 0 0 1px rgba(34, 211, 238, 0.3), inset 0 1px 0 rgba(255, 255, 255, 0.1)';" onmouseout="this.style.transform='translateY(0) scale(1)'; this.style.boxShadow='0 20px 60px rgba(0, 0, 0, 0.5), inset 0 1px 0 rgba(255, 255, 255, 0.05)';">
      <a href="headphone.php" style="display: flex; flex-direction: column; text-decoration: none; color: inherit; height: 100%;">
        <div style="position: relative; overflow: hidden; height: 280px;">
          <img src="headphone.jpg" alt="Headphone" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);" onmouseover="this.style.transform='scale(1.15) rotate(2deg)';" onmouseout="this.style.transform='scale(1) rotate(0deg)';">
          <div style="position: absolute; inset: 0; background: linear-gradient(180deg, transparent 0%, rgba(0, 0, 0, 0.7) 100%);"></div>
          <div style="position: absolute; top: 16px; right: 16px; background: rgba(34, 211, 238, 0.9); backdrop-filter: blur(10px); padding: 6px 14px; border-radius: 20px; font-size: 12px; font-weight: 700; letter-spacing: 0.5px; box-shadow: 0 4px 12px rgba(34, 211, 238, 0.4);">WIRELESS</div>
        </div>
        <div style="padding: 24px;">
          <h3 style="margin: 0 0 8px 0; font-size: 24px; font-weight: 700; background: linear-gradient(135deg, #ffffff, #cbd5e1); -webkit-background-clip: text; -webkit-text-fill-color: transparent; letter-spacing: -0.5px;">Headphone</h3>
          <p style="margin: 0; color: #94a3b8; font-size: 14px; line-height: 1.6;">Studio-quality audio wherever you go</p>
        </div>
      </a>
    </div>

  </main>

  <!-- Footer -->
  <footer style="position: relative; z-index: 1; background: rgba(15, 23, 42, 0.8); backdrop-filter: blur(20px); border-top: 1px solid rgba(96, 165, 250, 0.1); padding: 32px 40px; text-align: center; margin-top: auto;">
    <div style="max-width: 1400px; margin: 0 auto;">
      <p style="margin: 0 0 16px 0; font-size: 14px; color: #94a3b8; letter-spacing: 0.5px;">&copy; 2025 Luxe Store. Crafted with excellence.</p>
      <div style="display: flex; justify-content: center; gap: 24px; flex-wrap: wrap;">
        <a href="about_us.php" style="text-decoration: none; color: #cbd5e1; font-size: 14px; font-weight: 500; transition: all 0.3s ease; padding: 8px 16px; border-radius: 8px;" onmouseover="this.style.color='#ffffff'; this.style.background='rgba(96, 165, 250, 0.1)';" onmouseout="this.style.color='#cbd5e1'; this.style.background='transparent';">About</a>
        <a href="contect_us.php" style="text-decoration: none; color: #cbd5e1; font-size: 14px; font-weight: 500; transition: all 0.3s ease; padding: 8px 16px; border-radius: 8px;" onmouseover="this.style.color='#ffffff'; this.style.background='rgba(96, 165, 250, 0.1)';" onmouseout="this.style.color='#cbd5e1'; this.style.background='transparent';">Contact</a>
        <a href="privecy_policy.php" style="text-decoration: none; color: #cbd5e1; font-size: 14px; font-weight: 500; transition: all 0.3s ease; padding: 8px 16px; border-radius: 8px;" onmouseover="this.style.color='#ffffff'; this.style.background='rgba(96, 165, 250, 0.1)';" onmouseout="this.style.color='#cbd5e1'; this.style.background='transparent';">Privacy Policy</a>
      </div>
    </div>
  </footer>

</body>
</html>