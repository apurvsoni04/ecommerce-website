<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_SESSION['username'];
    $cart_id = $_POST['cart_id'];
    $quantity = max(1, intval($_POST['quantity'])); // Ensure minimum 1

    $conn = new mysqli("localhost", "root", "", "ecommerce");
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Update quantity for this user's item
    $stmt = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ? AND username = ?");
    $stmt->bind_param("iis", $quantity, $cart_id, $username);
    $stmt->execute();
    $stmt->close();
    $conn->close();
}

header("Location: cart.php");
exit;
?>
