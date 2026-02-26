<?php
session_start();

if(isset($_SESSION['user_id'])){
    header("Location: customer/dashboard/home.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>FoodSense+ | Eat Smart Live Healthy</title>

    <link rel="stylesheet" href="assets/css/main.css">
    <link rel="stylesheet" href="assets/css/flower_buttons.css">
    <link rel="manifest" href="manifest.json">
    <meta name="theme-color" content="#6bcf9a">


    <style>
        .welcome-box{
            background:#fff;
            padding:60px;
            margin-top:80px;
            border-radius:30px;
            box-shadow:0 15px 30px rgba(0,0,0,0.2);
        }

        h1{
            font-size:48px;
            margin-bottom:20px;
        }

        p{
            font-size:22px;
            margin-bottom:40px;
        }
    </style>
</head>

<body>
    <body style="background: url('../../assets/images/bg.jpg') no-repeat center center fixed; background-size: cover;">


<div class="container">

    <div class="welcome-box">
        <h1>🌸 FoodSense+</h1>
        <p>Eat Smart • Live Healthy • Know Your Food</p>

        <a href="customer/auth/register.php" class="flower-btn">🌼 Register</a>
        <a href="customer/auth/login.php" class="flower-btn">🌺 Login</a>
    </div>

</div>

</body>
</html>
