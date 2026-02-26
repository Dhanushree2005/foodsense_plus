<?php
include "../includes/db_connect.php";
$id=$_GET['id'];
mysqli_query($conn,"DELETE FROM foods WHERE id='$id'");
header("Location:view_foods.php");
