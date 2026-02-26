<?php
session_start();
include "../auth/session_check.php";
include "../../includes/db_connect.php";
$customer_id = $_SESSION['customer_id'];
$res = mysqli_query($conn,"SELECT points FROM users WHERE id='$customer_id'");
$user = mysqli_fetch_assoc($res);
$points = $user['points'];
$badges = [];
if($points >= 10) $badges[] = "First Healthy Meal ✅";
if($points >= 50) $badges[] = "Healthy Starter 🌱";
if($points >= 100) $badges[] = "Nutrition Hero 💪";
if($points >= 200) $badges[] = "Master of Health 🏆";
echo json_encode(['badges'=>$badges]);
?>
