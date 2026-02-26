<?php
$conn = mysqli_connect("localhost", "root", "", "foodsense_plus", 3306);

if(!$conn){
    die("Database Connection Failed: ".mysqli_connect_error());
}
?>
