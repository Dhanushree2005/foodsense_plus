<?php
session_start();
include "../includes/db_connect.php";

if(isset($_POST['login'])){
    $u = $_POST['username'];
    $p = $_POST['password'];

    $q = mysqli_query($conn,"SELECT * FROM admin WHERE username='$u' AND password='$p'");
    if(mysqli_num_rows($q)==1){
        $_SESSION['admin']=$u;
        header("Location:dashboard.php");
    } else {
        $err="Invalid Login";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>
<style>
body{
 background:linear-gradient(135deg,#ffecd2,#fcb69f);
 display:flex;justify-content:center;align-items:center;height:100vh;
}
.box{
 background:white;padding:40px;border-radius:30px;text-align:center;
}
input,button{
 width:100%;padding:12px;margin:10px 0;border-radius:25px;
}
button{background:#ff7043;color:white;border:none;}
</style>
</head>
<body>

<div class="box">
<h2>🔐 Admin Login</h2>
<form method="post">
<input name="username" placeholder="Username">
<input name="password" type="password" placeholder="Password">
<button name="login">Login</button>
<p style="color:red"><?= $err??'' ?></p>
</form>
</div>

</body>
</html>
