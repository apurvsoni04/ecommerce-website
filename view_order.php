<?php
session_start();
// Security check: Redirect non-admins to login page
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit();
}

// Check for Order ID
if (!isset($_GET['order_id'])) {
    header('Location: manage_orders.php');
    exit();
}
$order_id = (int)$_GET['order_id'];

// Database connection
$conn = new mysqli('localhost', 'root', '', 'ecommerce');
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

// Fetch Order Details
$sql_order = "SELECT * FROM orders WHERE id=?";
$stmt_order = $conn->prepare($sql_order);
$stmt_order->bind_param('i', $order_id);
$stmt_order->execute();
$result_order = $stmt_order->get_result();
$order = $result_order->fetch_assoc();
$stmt_order->close();

if (!$order) {
    echo "<p style='color:#ef4444;text-align:center;'>Order with ID #{$order_id} not found.</p>";
    $conn->close();
    exit();
}

// Fetch Order Items
$sql_items = "SELECT * FROM order_items WHERE order_id=?";
$stmt_items = $conn->prepare($sql_items);
$stmt_items->bind_param('i', $order_id);
$stmt_items->execute();
$result_items = $stmt_items->get_result();
$stmt_items->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Order #<?= $order_id ?> Details</title>
<style>
    /* Consistent Luxe Store Styling */
    body {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        background: radial-gradient(ellipse at top, #0f172a, #000000),
            linear-gradient(180deg, #1e1b4b 0%, #0c0a1f 100%);
        background-attachment: fixed;
        color: #e2e8f0;
        padding: 40px 20px 80px; /* Padding for fixed footer */
        min-height: 100vh;
        margin: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    /* Main Container */
    .container {
        max-width: 1000px;
        width: 100%;
        margin: 0 auto;
        background: linear-gradient(
            145deg,
            rgba(30, 41, 59, 0.95),
            rgba(15, 23, 42, 0.98)
        );
        padding: 30px;
        border-radius: 20px;
        border: 1px solid rgba(96, 165, 250, 0.2);
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.8),
            inset 0 1px 0 rgba(255, 255, 255, 0.05);
    }

    /* Heading */
    h1 {
        margin-top: 0;
        margin-bottom: 30px;
        font-size: 38px;
        font-weight: 800;
        background: linear-gradient(
            135deg,
            #60a5fa 0%,
            #a78bfa 50%,
            #ec4899 100%
        );
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        letter-spacing: 1px;
        text-align: center;
    }

    /* Order Info Card */
    .order-info {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        flex-wrap: wrap;
        margin-bottom: 30px;
        padding: 20px;
        border-radius: 12px;
        background: #1f2937;
        border: 1px solid #334155;
    }
    .info-block {
        padding: 10px 0;
        font-size: 16px;
        line-height: 1.6;
    }
    .info-block strong {
        color: #a78bfa;
        font-weight: 600;
        display: inline-block;
        min-width: 80px;
    }

    /* Status Styling (Badge) */
    .status-badge {
        padding: 8px 15px;
        border-radius: 12px;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 14px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        min-width: 100px;
        text-align: center;
        user-select: none;
    }

    .status-Pending {
        background: #f59e0b;
        color: #fff;
    } /* Amber */
    .status-Processing {
        background: #3b82f6;
        color: #fff;
    } /* Blue */
    .status-Shipped {
        background: #10b981;
        color: #fff;
    } /* Emerald */
    .status-Delivered {
        background: #059669;
        color: #fff;
    } /* Dark Green */
    .status-Cancelled {
        background: #ef4444;
        color: #fff;
    } /* Red */

    /* Table Styling */
    table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        border-radius: 12px;
        overflow: hidden;
        margin-top: 30px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
    }
    th,
    td {
        padding: 15px 10px;
        text-align: center;
        border: none;
        border-bottom: 1px solid #334155;
    }
    th {
        background: linear-gradient(90deg, #374151, #1f2937);
        color: #fff;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 14px;
    }
    tbody tr {
        background: #1f2937;
        transition: background 0.3s ease;
    }
    tbody tr:hover {
        background: rgba(96, 165, 250, 0.15);
    }
    img {
        width: 60px;
        height: 40px;
        object-fit: cover;
        border-radius: 6px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.5);
    }

    /* Button Styling */
    .btn {
        background: linear-gradient(135deg, #60a5fa, #a78bfa);
        color: #fff;
        border: none;
        padding: 10px 20px;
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
    }

    .message-box {
        padding: 15px;
        border-radius: 10px;
        margin-bottom: 20px;
        font-weight: 600;
    }
    .error {
        background: rgba(239, 68, 68, 0.2);
        color: #f87171;
        border: 1px solid #ef4444;
    }
    .success {
        background: rgba(34, 197, 94, 0.2);
        color: #4ade80;
        border: 1px solid #22c55e;
    }

    /* Responsive Table */
    @media (max-width: 768px) {
        .order-info {
            flex-direction: column;
            align-items: stretch;
        }
        .info-block {
            width: 100%;
            border-bottom: 1px dashed #334155;
        }

        table,
        thead,
        tbody,
        th,
        td,
        tr {
            display: block;
        }
        thead tr {
            position: absolute;
            top: -9999px;
            left: -9999px;
        }
        tr {
            border: 1px solid #334155;
            margin-bottom: 10px;
            border-radius: 12px;
        }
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
        <a href="manage_orders.php" class="btn back">⬅ Back to All Orders</a>
        <h1>Order #<?= $order_id ?> Details</h1>

        <div class="order-info">
            <div class="info-block">
                <strong>User:</strong> <?= htmlspecialchars($order['username']) ?><br />
                <strong>Date:</strong> <?= $order['created_at'] ?><br />
                <strong>Total:</strong> ₹<?= number_format($order['total'], 2) ?>
            </div>

            <div style="text-align: right; margin-top: 10px;">
                <div
                    style="font-size: 14px; color: #a5b4fc; margin-bottom: 8px;"
                >
                    Current Status:
                </div>
                <span
                    class="status-badge status-<?= $order['status'] ?>"
                    ><?= $order['status'] ?></span
                >
            </div>
        </div>

        <h2>Order Items</h2>
        <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price (₹)</th>
                    <th>Quantity</th>
                    <th>Subtotal (₹)</th>
                    <th>Image</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $grand_total = 0;
                while ($item = $result_items->fetch_assoc()):
                    $subtotal = $item['product_price'] * $item['quantity'];
                    $grand_total += $subtotal;
                ?>
                <tr>
                    <td data-label="Product">
                        <?= htmlspecialchars($item['product_name']) ?>
                    </td>
                    <td data-label="Price (₹)">
                        ₹<?= number_format($item['product_price'], 2) ?>
                    </td>
                    <td data-label="Quantity"><?= $item['quantity'] ?></td>
                    <td data-label="Subtotal (₹)">
                        ₹<?= number_format($subtotal, 2) ?>
                    </td>
                    <td data-label="Image">
                        <img
                            src="<?= htmlspecialchars($item['product_image'] ?? 'https://placehold.co/60x40/1e293b/a5b4fc?text=IMG') ?>"
                            alt="Product Image"
                        />
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
            <tfoot>
                <tr style="background: #1e1b4b; font-weight: bold;">
                    <td colspan="3" style="text-align: right; border-bottom: none;">
                        GRAND TOTAL:
                    </td>
                    <td data-label="Grand Total" style="border-bottom: none;">
                        ₹<?= number_format($grand_total, 2) ?>
                    </td>
                    <td style="border-bottom: none;"></td>
                </tr>
            </tfoot>
        </table>
    </div>

    <footer
        style="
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
        "
    >
        &copy; 2025 Luxe E-Commerce Admin Panel. All rights reserved.
    </footer>
</body>
</html>
<?php
$conn->close();
?>
