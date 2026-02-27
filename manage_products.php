<?php
session_start();
// Security check: Redirect non-admins to login page
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit();
}

$conn = new mysqli('localhost', 'root', '', 'ecommerce');
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

$message = "";
$message_type = "";

// --- Handle delete product ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_product'])) {
    $product_id_to_delete = (int)$_POST['product_id_to_delete'];
    
    $sql = "DELETE FROM products WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $product_id_to_delete);
    
    if ($stmt->execute()) {
        $message = "Product ID #{$product_id_to_delete} successfully deleted.";
        $message_type = "success";
    } else {
        $message = "Error deleting product: " . $conn->error;
        $message_type = "error";
    }
    $stmt->close();
}

// --- Handle stock update ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_stock'])) {
    $product_id = (int)$_POST['product_id'];
    $new_stock = (int)$_POST['new_stock'];
    
    // Basic validation
    if ($new_stock < 0) {
        $message = "Stock cannot be negative.";
        $message_type = "error";
    } else {
        $sql = "UPDATE products SET stock=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('ii', $new_stock, $product_id);
        
        if ($stmt->execute()) {
            $message = "Stock for Product ID #{$product_id} successfully updated to {$new_stock}.";
            $message_type = "success";
        } else {
            $message = "Error updating stock: " . $conn->error;
            $message_type = "error";
        }
        $stmt->close();
    }
}

// --- Handle add product ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product'])) {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = (float)$_POST['price'];
    $stock = (int)$_POST['stock'];
    $image = trim($_POST['image']); 
    $category = trim($_POST['category']);
    
    if ($name && $price > 0 && $stock >= 0 && $image && $category) {
        $sql = "INSERT INTO products (name, description, price, image, category, stock) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('ssdssi', $name, $description, $price, $image, $category, $stock);
        
        if ($stmt->execute()) {
             $message = "Product '{$name}' successfully added!";
             $message_type = "success";
        } else {
            $message = "Error adding product: " . $conn->error;
            $message_type = "error";
        }
        $stmt->close();
    } else {
         $message = "Validation error: Please fill all fields correctly.";
         $message_type = "error";
    }
}

// --- Fetch all products (must run after all POST handlers) ---
$sql_products = "SELECT * FROM products ORDER BY category, name";
$result_products = $conn->query($sql_products);
if (!$result_products) {
    die("Query error: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Management</title>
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

        /* Buttons and Navigation */
        .nav-bar {
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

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

        .logout { 
            background: linear-gradient(135deg, #ef4444, #f87171); /* Red gradient for danger/logout */
            box-shadow: 0 4px 10px rgba(239, 68, 68, 0.4);
        }
        .logout:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(239, 68, 68, 0.6);
        }
        .back-btn {
            background: #475569; /* Gray/Slate tone for back button */
            box-shadow: none;
        }
        .back-btn:hover {
            background: #64748b;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(100, 116, 139, 0.5);
        }

        /* Forms and Inputs */
        .section-title { 
            font-size: 26px; 
            margin: 40px 0 20px 0; 
            color: #a5b4fc; 
            font-weight: 700;
            border-bottom: 2px solid #334155;
            padding-bottom: 10px;
        }

        .product-form {
            padding: 20px;
            background: #1f2937;
            border-radius: 12px;
            box-shadow: inset 0 0 10px rgba(96, 165, 250, 0.05);
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
            align-items: center;
            margin-bottom: 40px;
        }

        input[type="text"], input[type="number"], select {
            padding: 10px;
            border-radius: 6px;
            border: 1px solid #334155;
            background: #0f172a;
            color: #e2e8f0;
            transition: border-color 0.3s;
            flex-grow: 1; /* Allow inputs to grow */
            min-width: 120px; /* Minimum width for smaller inputs */
        }
        input:focus, select:focus {
            border-color: #60a5fa;
            outline: none;
            box-shadow: 0 0 0 2px rgba(96, 165, 250, 0.2);
        }
        
        /* File Input Group Styling */
        .file-input-group {
            display: flex;
            gap: 8px;
            align-items: center;
            flex-grow: 1;
            min-width: 250px; 
        }
        .file-browse-btn {
            flex-shrink: 0;
            background: #475569; /* Gray/Slate tone for file button */
            padding: 10px 14px;
        }
        .file-browse-btn:hover {
            background: #64748b;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(100, 116, 139, 0.5);
        }
        .file-input-group input[type="text"] {
            cursor: pointer; 
            background-color: #1f2937; /* Darker background for the readonly display */
            flex-grow: 1;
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
            word-break: break-word;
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
            border-bottom: 1px solid #334155;
        }

        tbody tr:hover { 
            background: rgba(96,165,250,0.15);
        }

        /* Stock Update Form in Table */
        .stock-update-form {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
        }
        .stock-update-form input[type="number"] {
            width: 60px;
            text-align: center;
            padding: 6px;
        }
        
        /* NEW: Delete Button Styling */
        .delete-btn {
            background: linear-gradient(135deg, #dc2626, #f87171); /* Red gradient */
            box-shadow: 0 4px 10px rgba(220, 38, 38, 0.4);
            margin-top: 5px; 
        }
        .delete-btn:hover {
            background: linear-gradient(135deg, #f87171, #dc2626);
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(220, 38, 38, 0.6);
        }

        /* Message Box */
        .message-box {
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-weight: 600;
        }
        .error { background: rgba(239, 68, 68, 0.2); color: #f87171; border: 1px solid #ef4444; }
        .success { background: rgba(34, 197, 94, 0.2); color: #4ade80; border: 1px solid #22c55e; }
        
        /* Responsive adjustments (Mobile first) */
        @media (max-width: 768px) {
            .nav-bar {
                flex-direction: column;
                gap: 15px;
            }
            .product-form {
                flex-direction: column;
                align-items: stretch;
            }
            .product-form input, .product-form select, .product-form button, .file-input-group {
                width: 100% !important;
                min-width: 100px;
                box-sizing: border-box;
            }
            .file-input-group {
                flex-direction: row; 
            }
            .file-input-group input[type="text"] {
                flex-grow: 1;
            }
            
            /* Responsive Table (Stacking rows) */
            table, thead, tbody, th, td, tr {
                display: block;
            }
            thead tr {
                position: absolute;
                top: -9999px;
                left: -9999px;
            }
            tr { border: 1px solid #334155; margin-bottom: 15px; border-radius: 12px; }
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
            td:last-child { border-bottom: 0; }
            .stock-update-form { justify-content: flex-start; }
            .stock-update-form input[type="number"] { width: 40%; }
            /* Align delete button on mobile */
            .action-cell {
                display: flex;
                justify-content: flex-start;
            }
            .action-cell .btn {
                margin-top: 0;
            }
        }

    </style>
</head>
<body>
    <div class="container">
        <h1>Product Inventory & Creation</h1>
        
        <div class="nav-bar">
            <a href="admin_home.php" class="btn back-btn">⬅ Back to Admin Home</a>
            <a href="logout.php" class="btn logout">Logout</a>
        </div>
        
        <?php if ($message): ?>
            <div class="message-box <?= $message_type ?>"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <!-- Add New Product Section -->
        <div class="section-title">Add New Product</div>
        <form method="POST" class="product-form">
            <input type="text" name="name" placeholder="Name (e.g., iPhone 15 Pro)" required style="width:160px;">
            <input type="text" name="description" placeholder="Short Specification" required style="width:200px;">
            <input type="number" name="price" placeholder="Price (₹)" min="1" required style="width:100px;">
            <input type="number" name="stock" placeholder="Stock" min="0" required style="width:80px;">
            
            <div class="file-input-group">
                <input type="file" id="image_upload_hidden" accept="image/*" style="display: none;">
                <input type="text" id="image_display_text" name="image" placeholder="Image Filename or URL" required readonly>
                <button type="button" class="btn file-browse-btn" onclick="document.getElementById('image_upload_hidden').click()">Browse</button>
            </div>
            
            <select name="category" required style="width:120px;">
                <option value="">-- Category --</option>
                <option value="laptop">Laptop</option>
                <option value="mobile">Mobile</option>
                <option value="headphone">Headphone</option>
                <option value="tv">TV</option>
                <option value="accessories">Accessories</option>
            </select>
            <button type="submit" name="add_product" class="btn" style="min-width: 150px;">+ Add Product</button>
        </form>

        <!-- Product Stock Management Section -->
        <div class="section-title">Product Stock Management</div>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price (₹)</th>
                    <th>Stock</th>
                    <th>Update Stock</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($product = $result_products->fetch_assoc()): ?>
                <tr>
                    <td data-label="ID"><?= $product['id'] ?></td>
                    <td data-label="Name"><?= htmlspecialchars($product['name']) ?></td>
                    <td data-label="Category"><?= htmlspecialchars($product['category']) ?></td>
                    <td data-label="Price (₹)">₹<?= number_format($product['price'],2) ?></td>
                    <td data-label="Current Stock"><span style="color:<?= $product['stock'] > 0 ? '#4ade80' : '#f87171' ?>; font-weight:bold;"><?= $product['stock'] ?></span></td>
                    
                    <td data-label="Update Stock">
                        <form method="POST" class="stock-update-form">
                            <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                            <input type="number" name="new_stock" value="<?= $product['stock'] ?>" min="0" required>
                            <button type="submit" name="update_stock" class="btn" style="padding: 8px 12px; font-size: 14px;">Save</button>
                        </form>
                    </td>
                    
                    <td data-label="Actions" class="action-cell">
                        <form method="POST" onsubmit="return confirm('WARNING: Are you sure you want to permanently delete product ID <?= $product['id'] ?>?');">
                            <input type="hidden" name="product_id_to_delete" value="<?= $product['id'] ?>">
                            <button type="submit" name="delete_product" class="btn delete-btn" style="padding: 8px 12px; font-size: 14px;">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    
    <footer style="margin-top:40px;text-align:center;color:#94a3b8;font-size:14px; width: 100%;">
        &copy; 2025 Luxe E-Commerce Admin Panel. All rights reserved.
    </footer>

    <script>
        // JavaScript to capture the selected filename and display it in the visible text input
        document.addEventListener('DOMContentLoaded', function() {
            const hiddenFileInput = document.getElementById('image_upload_hidden');
            const displayText = document.getElementById('image_display_text');

            if (hiddenFileInput && displayText) {
                hiddenFileInput.addEventListener('change', function() {
                    if (this.files.length > 0) {
                        // Set the value of the visible text input (name="image") to the filename
                        displayText.value = this.files[0].name;
                    } else {
                        displayText.value = '';
                    }
                });
                
                // Also allow clicking the display field to open the file dialog
                displayText.addEventListener('click', function() {
                    hiddenFileInput.click();
                });
            }
        });
    </script>
</body>
</html>
<?php
$conn->close();
?>
