<?php
include "../auth/admin_session.php";
include "../includes/db_connect.php";

$id=$_GET['id'];
$f=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM foods WHERE id=$id"));

if(isset($_POST['update'])){
    mysqli_query($conn,"UPDATE foods SET
    name='$_POST[name]',
    calories='$_POST[calories]',
    protein='$_POST[protein]',
    fiber='$_POST[fiber]',
    price='$_POST[price]'
    WHERE id=$id");
    header("Location: foods.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Food</title>

<style>
body{
    margin:0;
    font-family:Segoe UI, sans-serif;
    background:linear-gradient(135deg,#fce4ec,#e3f2fd);
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

.edit-box{
    background:white;
    padding:40px 45px;
    width:380px;
    border-radius:30px;
    box-shadow:0 20px 50px rgba(0,0,0,.25);
    text-align:center;
}

.edit-box h2{
    margin-bottom:25px;
    font-size:26px;
    color:#6c5ce7;
}

.edit-box input{
    width:100%;
    padding:14px;
    margin:10px 0;
    border-radius:25px;
    border:1px solid #ccc;
    font-size:15px;
}

.edit-box button{
    margin-top:20px;
    padding:14px;
    width:100%;
    border:none;
    border-radius:30px;
    background:linear-gradient(135deg,#ff7675,#fd79a8);
    color:white;
    font-size:17px;
    font-weight:600;
    cursor:pointer;
}
</style>
</head>

<body>

<!-- 🔴 THIS WRAPPER IS THE KEY -->
<div class="edit-box">

<h2>✏️ Edit Food</h2>

<form method="post">
    <input name="name" value="<?= $f['name'] ?>">
    <input name="calories" value="<?= $f['calories'] ?>">
    <input name="protein" value="<?= $f['protein'] ?>">
    <input name="fiber" value="<?= $f['fiber'] ?>">
    <input name="price" value="<?= $f['price'] ?>">
    <button name="update">Update</button>
</form>

</div>

</body>
</html>
