<?php
session_start();
// Security check: Redirect non-admins to login page
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit();
}

// Database connection details (assuming this works for your local environment)
$conn = new mysqli('localhost', 'root', '', 'ecommerce');
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

// Fetch all orders
$sql_orders = "SELECT * FROM orders ORDER BY created_at DESC";
$result_orders = $conn->query($sql_orders);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Orders</title>
    <style>
        /* Base Styles: Dark, Futuristic Background */
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: radial-gradient(ellipse at top, #0f172a, #000000), linear-gradient(180deg, #1e1b4b 0%, #0c0a1f 100%);
            background-attachment: fixed;
            color: #e2e8f0; /* Light gray text */
            padding: 40px 20px;
            min-height: 100vh;
            margin: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        /* Container (Luxe Card) */
        .container {
            max-width: 1200px;
            width: 100%;
            margin: 0 auto;
            background: linear-gradient(145deg, rgba(30, 41, 59, 0.95), rgba(15, 23, 42, 0.98));
            padding: 30px;
            border-radius: 20px;
            border: 1px solid rgba(96, 165, 250, 0.2);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.8), inset 0 1px 0 rgba(255, 255, 255, 0.05);
        }

        /* Heading */
        h1 {
            margin-top: 0;
            margin-bottom: 30px;
            font-size: 38px;
            font-weight: 800;
            background: linear-gradient(135deg, #60a5fa 0%, #a78bfa 50%, #ec4899 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: 1px;
            text-align: center;
        }

        /* Table Styling */
        table { 
            width: 100%; 
            border-collapse: separate; 
            border-spacing: 0;
            border-radius: 12px;
            overflow: hidden; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }

        th, td { 
            padding: 15px 10px; 
            text-align: center; 
            border: none;
            word-break: break-word; /* Handle long strings */
        }

        th { 
            background: linear-gradient(90deg, #374151, #1f2937); /* Darker header */
            color: #fff; 
            font-weight: 700;
            text-transform: uppercase;
            font-size: 14px;
        }

        tbody tr {
            background: #1f2937;
            transition: background 0.3s ease;
            border-bottom: 1px solid #334155;
        }

        tbody tr:last-child {
            border-bottom: none;
        }

        tbody tr:hover { 
            background: rgba(96,165,250,0.15); /* Subtle blue highlight */
        }

        /* Status Colors */
        .status-cancelled {
            color: #f87171; /* Red */
            font-weight: bold;
        }
        .status-active {
            color: #4ade80; /* Green */
            font-weight: bold;
        }

        /* Button Styling */
        .btn { 
            background: linear-gradient(135deg, #60a5fa, #a78bfa); 
            color: #fff; 
            border: none; 
            padding: 8px 16px; 
            border-radius: 8px; 
            cursor: pointer; 
            font-weight: 600;
            text-decoration: none;
            transition: transform 0.2s, box-shadow 0.2s;
            box-shadow: 0 4px 10px rgba(96, 165, 250, 0.3);
            display: inline-block;
        }

        .btn:hover { 
            background: linear-gradient(135deg, #a78bfa, #60a5fa);
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(167, 139, 250, 0.5);
        }

        .back { 
            margin-bottom: 30px; 
            align-self: flex-start;
            padding: 10px 20px;
            font-size: 14px;
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .container {
                padding: 20px;
            }
            h1 {
                font-size: 30px;
            }
            table, thead, tbody, th, td, tr {
                display: block;
            }
            thead tr {
                position: absolute;
                top: -9999px;
                left: -9999px;
            }
            tr { border: 1px solid #334155; margin-bottom: 10px; border-radius: 12px; }
            td { 
                border-bottom: 1px solid #334155; 
                text-align: right; 
                position: relative;
                padding-left: 50%;
                text-align: left;
            }
            td:before {
                position: absolute;
                left: 6px;
                width: 45%;
                padding-right: 10px;
                white-space: nowrap;
                content: attr(data-label);
                font-weight: bold;
                color: #94a3b8;
            }
            td:last-child {
                border-bottom: 0;
            }
        }

    </style>
</head>
<body>
    <div class="container">
        <a href="admin_home.php" class="btn back">⬅ Back to Admin Home</a>
        <h1>Manage Orders</h1>
        
        <?php if ($result_orders->num_rows > 0): ?>
            <table>
                <thead>
                    <tr><th>Order ID</th><th>User</th><th>Total (₹)</th><th>Date</th><th>Status</th><th>Details</th></tr>
                </thead>
                <tbody>
                <?php while ($order = $result_orders->fetch_assoc()): ?>
                    <tr>
                        <td data-label="Order ID"><?= $order['id'] ?></td>
                        <td data-label="User"><?= htmlspecialchars($order['username']) ?></td>
                        <td data-label="Total (₹)">₹<?= number_format($order['total'],2) ?></td>
                        <td data-label="Date"><?= $order['created_at'] ?></td>
                        <td data-label="Status">
                            <?php if ($order['status'] === 'cancelled'): ?>
                                <span class="status-cancelled">Cancelled</span>
                            <?php else: ?>
                                <span class="status-active">Active</span>
                            <?php endif; ?>
                        </td>
                        <td data-label="Details"><a href="view_order.php?order_id=<?= $order['id'] ?>" class="btn">View</a></td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p style="text-align: center; color: #94a3b8; padding: 30px;">No orders found in the database.</p>
        <?php endif; ?>
    </div>
    
    <footer style="margin-top:40px;text-align:center;color:#94a3b8;font-size:14px; width: 100%;">
        &copy; 2025 Luxe E-Commerce Admin Panel. All rights reserved.
    </footer>
</body>
</html>
<?php
$conn->close();
?>
