<?php
session_start();
include "../includes/db_connect.php";

if(!isset($_SESSION['customer_id'])){
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['customer_id'];

$res = mysqli_query($conn,"
SELECT * FROM admin_notifications
WHERE user_id='$user_id'
ORDER BY created_at DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>My Notifications</title>

<style>
body{
    margin:0;
    min-height:100vh;
    background:linear-gradient(135deg,#667eea,#764ba2);
    font-family:'Segoe UI',sans-serif;
    display:flex;
    justify-content:center;
    align-items:center;
}

.wrapper{
    width:85%;
    max-width:900px;
    background:white;
    padding:40px;
    border-radius:35px;
    box-shadow:0 30px 60px rgba(0,0,0,.3);
}

h1{
    text-align:center;
    font-size:36px;
    margin-bottom:30px;
    color:#444;
}

.notify{
    background:linear-gradient(135deg,#ffecd2,#fcb69f);
    padding:25px;
    margin:20px 0;
    border-radius:25px;
    font-size:20px;
    box-shadow:0 10px 25px rgba(0,0,0,.15);
    position:relative;
}

.notify::before{
    content:"🔔";
    font-size:28px;
    position:absolute;
    left:-15px;
    top:-15px;
    background:white;
    padding:12px;
    border-radius:50%;
    box-shadow:0 5px 15px rgba(0,0,0,.2);
}

.time{
    margin-top:10px;
    font-size:14px;
    color:#555;
}

.empty{
    text-align:center;
    font-size:22px;
    padding:30px;
    background:#f1f1f1;
    border-radius:20px;
}

.back-btn{
    display:block;
    width:220px;
    margin:35px auto 0;
    text-align:center;
    padding:15px;
    border-radius:30px;
    font-size:20px;
    text-decoration:none;
    color:white;
    background:linear-gradient(135deg,#43cea2,#185a9d);
    box-shadow:0 10px 25px rgba(0,0,0,.3);
}
.back-btn:hover{
    transform:scale(1.05);
}
</style>
</head>

<body>

<div class="wrapper">

<h1>🔔 My Notifications</h1>

<?php if(mysqli_num_rows($res)==0){ ?>
    <div class="empty">No notifications yet 😊</div>
<?php } ?>

<?php while($n=mysqli_fetch_assoc($res)){ ?>
<div class="notify">
    <?= $n['message'] ?>
    <div class="time">
        ⏰ <?= date("d M Y • h:i A", strtotime($n['created_at'])) ?>
    </div>
</div>
<?php } ?>

<a href="dashboard.php" class="back-btn">⬅ Back to Home</a>

</div>

</body>
</html>
