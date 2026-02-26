<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>FoodSense+</title>
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="../assets/css/flower_buttons.css">
    <link rel="stylesheet" href="../assets/css/food_cards.css">
</head>
<body>

<div class="top-nav">
    <a href="../dashboard/home.php" class="flower-btn">🏠 Home</a>
    <a href="../products/gallery.php" class="flower-btn">🍱 Foods</a>
    <a href="../cart/cart.php" class="flower-btn">🛒 Cart</a>
    <a href="../diet/weekly.php" class="flower-btn">🥗 Diet</a>
    <a href="../qr/scan.php" class="flower-btn">📷 QR</a>
    <a href="../auth/logout.php" class="flower-btn">🚪 Logout</a>
</div>

<div class="container">
