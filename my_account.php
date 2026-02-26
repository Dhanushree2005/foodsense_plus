<?php
include "../auth/session_check.php";
include "../../includes/db_connect.php";

$user_id = $_SESSION['customer_id'];

/* USER DETAILS */
$user = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT * FROM users WHERE id=$user_id")
);

/* SAVED FOODS */
$saved = mysqli_query($conn,"
SELECT f.* FROM saved_foods s
JOIN foods f ON s.food_id=f.id
WHERE s.user_id=$user_id
");
?>

<!DOCTYPE html>
<html>
<head>
<title>My Account | FoodSense+</title>
<link rel="stylesheet" href="../../assets/css/main.css">

<style>
body{background:#fff7f9;font-family:'Segoe UI';}
.section{background:#fff;padding:25px;margin:20px auto;width:85%;border-radius:20px;box-shadow:0 8px 20px rgba(0,0,0,.1)}
h2{color:#ff4b6e;margin-bottom:15px}
.profile p{font-size:16px;margin:6px 0}
.food-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:20px}
.food-card{text-align:center}
.food-card img{width:100%;height:130px;object-fit:cover;border-radius:15px}
.food-card h4{margin-top:8px}

.pay-box{display:flex;gap:30px;flex-wrap:wrap}
.pay-box div{flex:1}

.premium{background:linear-gradient(135deg,#ff9a9e,#fad0c4);color:#fff;text-align:center}
.premium button{margin-top:15px;padding:12px 30px;border:none;border-radius:25px;font-size:16px}

.logout-btn{
display:block;text-align:center;margin:30px auto;
width:200px;padding:12px;
background:#ff4b2b;color:#fff;
border-radius:30px;text-decoration:none;font-weight:bold
}
</style>
</head>

<body>

<!-- 1️⃣ PROFILE -->
<div class="section profile">
<h2>👤 My Profile</h2>
<p><b>Name:</b> <?= $user['name'] ?></p>
<p><b>Email:</b> <?= $user['email'] ?></p>
<p><b>Age:</b> <?= $user['age'] ?></p>
<p><b>Profession:</b> <?= $user['profession'] ?></p>
<p><b>Food Type:</b> <?= $user['food_type'] ?></p>
<p><b>Health Issues:</b> <?= $user['health_issue'] ?></p>
</div>

<!-- 2️⃣ WISHLIST -->
<div class="section">
<h2>❤️ Wishlist (Saved Foods)</h2>

<div class="food-grid">
<?php while($f=mysqli_fetch_assoc($saved)){ ?>
<div class="food-card">
<img src="../../assets/images/foods/<?= $f['image'] ?>">
<h4><?= $f['name'] ?></h4>
</div>
<?php } ?>
</div>
</div>

<!-- 3️⃣ + 4️⃣ PAYMENT DETAILS -->
<div class="section">
<h2>💳 Payment Details</h2>

<div class="pay-box">
<div>
<h3>📱 UPI</h3>
<p>foodsense@upi</p>
<img src="../../assets/images/qr.png" width="160">
</div>

<div>
<h3>🏦 Bank</h3>
<p>FoodSense Pvt Ltd</p>
<p>A/C: 1234567890</p>
<p>IFSC: FSNS000123</p>
</div>
</div>
</div>

<!-- 5️⃣ PREMIUM -->
<div class="section premium">
<h2>🌟 FoodSense+ Premium</h2>
<p>Personal diet • Ads free • Premium meals</p>
<button onclick="alert('Payment Gateway Coming Soon')">
Upgrade Premium ₹199/month
</button>
</div>

<!-- 6️⃣ LOGOUT -->
<a href="../../auth/logout.php" class="logout-btn">🚪 Logout</a>

</body>
</html>
