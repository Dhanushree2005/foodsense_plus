<?php
session_start();
include "../../includes/db_connect.php";

if (!isset($_SESSION['customer_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['customer_id'];

/* TOTAL CALCULATION */
$res = mysqli_query($conn, "
    SELECT SUM(f.price * c.quantity) AS total
    FROM cart c
    JOIN foods f ON c.food_id = f.id
    WHERE c.user_id = $user_id
");

if(!$res){
    die("SQL ERROR: " . mysqli_error($conn));
}

$row = mysqli_fetch_assoc($res);
$total = $row['total'] ?? 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Checkout</title>
    <link rel="stylesheet" href="../../assets/css/main.css">
    <link rel="stylesheet" href="../../assets/css/flower_buttons.css">
</head>
<body class="flower-bg">

<h1>💳 Checkout</h1>

<h2>Total Amount: ₹<?= $total ?></h2>

<a href="../payment/payment.php" class="flower-btn big">
    Proceed to Payment 🌸
</a>

</body>
</html>
