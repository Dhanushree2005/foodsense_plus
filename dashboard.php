<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>User Dashboard</title>
    <style>
        body{
            font-family: Arial;
            background:#f2f6ff;
            text-align:center;
        }
        .box{
            margin:100px auto;
            width:400px;
            padding:30px;
            background:white;
            border-radius:15px;
            box-shadow:0 10px 30px rgba(0,0,0,.1);
        }
        a{
            display:inline-block;
            margin-top:20px;
            padding:10px 20px;
            background:#ff4d4d;
            color:white;
            text-decoration:none;
            border-radius:10px;
        }
    </style>
</head>
<body>

<div class="box">
    <h2>👋 Welcome User</h2>
    <p>This is your dashboard</p>
    <a href="../customer/dashboard.php"> <!-- if user folder -->

</div>

</body>
</html>
