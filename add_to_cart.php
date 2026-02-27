<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Connect to database
$conn = new mysqli("localhost", "root", "","ecommerce");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Sanitize input

$product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
$product_name = $_POST['product_name'];
$product_price = (float) $_POST['product_price'];
$product_image = $_POST['product_image'];
$quantity = (int) $_POST['quantity'];
$username = $_SESSION['username'];
 
// Check current stock
$sql_stock = "SELECT stock FROM products WHERE id=?";
$stmt_stock = $conn->prepare($sql_stock);
$stmt_stock->bind_param("i", $product_id);
$stmt_stock->execute();
$result_stock = $stmt_stock->get_result();
if ($result_stock->num_rows > 0) {
    $row_stock = $result_stock->fetch_assoc();
    if ($row_stock['stock'] < $quantity) {
        $stmt_stock->close();
        $conn->close();
        echo "<script>alert('Not enough stock available!'); window.location.href='cart.php';</script>";
        exit;
    }
} else {
    $stmt_stock->close();
    $conn->close();
    echo "<script>alert('Product not found!'); window.location.href='cart.php';</script>";
    exit;
}
$stmt_stock->close();

// Optional: Check if product already exists in cart for this user, then update quantity
$sql_check = "SELECT * FROM cart WHERE username=? AND product_name=?";
$stmt_check = $conn->prepare($sql_check);
$stmt_check->bind_param("ss", $username, $product_name);
$stmt_check->execute();
$result = $stmt_check->get_result();


if ($result->num_rows > 0) {
    // Update existing cart item quantity
    $sql_update = "UPDATE cart SET quantity = quantity + ? WHERE username = ? AND product_name = ?";
    $stmt_update = $conn->prepare($sql_update);
    $stmt_update->bind_param("iss", $quantity, $username, $product_name);
    $stmt_update->execute();
    $stmt_update->close();
} else {
    // Insert new item into cart
    $sql_insert = "INSERT INTO cart (username, product_name, product_price, product_image, quantity) VALUES (?, ?, ?, ?, ?)";
    $stmt_insert = $conn->prepare($sql_insert);
    $stmt_insert->bind_param("ssdsi", $username, $product_name, $product_price, $product_image, $quantity);
    $stmt_insert->execute();
    $stmt_insert->close();
}


$stmt_check->close();
$conn->close();

header("Location: cart.php");
exit;
?>
