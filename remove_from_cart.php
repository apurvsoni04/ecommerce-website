<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cart_id'])) {
    $cart_id = $_POST['cart_id'];
    $username = $_SESSION['username'];

    $conn = new mysqli("localhost", "root", "", "ecommerce");

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Secure deletion: ensure user can only delete their own cart item
    $stmt = $conn->prepare("DELETE FROM cart WHERE id = ? AND username = ?");
    $stmt->bind_param("is", $cart_id, $username);
    $stmt->execute();
    $stmt->close();
    $conn->close();
}

header("Location: cart.php");
exit;
?>
