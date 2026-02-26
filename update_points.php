<?php
session_start();
include "../auth/session_check.php";
include "../../includes/db_connect.php";
$customer_id = $_SESSION['customer_id'];
$data = json_decode(file_get_contents('php://input'), true);
$pointsPerMeal = 10;
mysqli_query($conn, "UPDATE users SET points = points + $pointsPerMeal WHERE id='$customer_id'");
?>
