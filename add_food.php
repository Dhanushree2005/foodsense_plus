<?php
include "../includes/db_connect.php";
$success = "";

if(isset($_POST['add'])){

    $n  = $_POST['name'] ?? '';
    $c  = $_POST['calories'] ?? '';
    $p  = $_POST['protein'] ?? '';
    $f  = $_POST['fiber'] ?? '';
    $pr = $_POST['price'] ?? '';
    $type = $_POST['type'] ?? '';
    $category = $_POST['category'] ?? '';
    $image = $_POST['image'] ?? '';

    if($type != "" && $category != "" && $image != ""){
        mysqli_query($conn,"
        INSERT INTO foods(name,calories,protein,fiber,price,type,category,image)
        VALUES('$n','$c','$p','$f','$pr','$type','$category','$image')
        ");
        $success = "✅ Food Added Successfully!";
    } else {
        $success = "⚠ Please fill all fields!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Add Food | Admin</title>
<style>
body{
    background:linear-gradient(135deg,#ffecd2,#fcb69f);
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    font-family:'Segoe UI',sans-serif;
}
.card{
    background:white;
    width:450px;
    padding:35px;
    border-radius:35px;
    box-shadow:0 20px 40px rgba(0,0,0,0.2);
    text-align:center;
}
input,select{
    width:100%;
    padding:14px;
    margin:10px 0;
    border-radius:25px;
    border:1px solid #ddd;
}
button{
    width:100%;
    padding:15px;
    border:none;
    border-radius:30px;
    background:linear-gradient(135deg,#4caf50,#2e7d32);
    color:white;
    font-size:18px;
}
.success{
    background:#e8f5e9;
    padding:10px;
    border-radius:20px;
    margin-bottom:10px;
}
</style>
</head>
<body>

<div class="card">
<h2>➕ Add New Food</h2>

<?php if($success!=""){ ?>
<div class="success"><?= $success ?></div>
<?php } ?>

<form method="post">

<input name="name" placeholder="Food Name" required>
<input name="calories" placeholder="Calories" required>
<input name="protein" placeholder="Protein" required>
<input name="fiber" placeholder="Fiber" required>
<input name="price" placeholder="Price" required>

<select name="type" required>
<option value="">Select Type</option>
<option value="child">Child</option>
<option value="adult">Adult</option>
<option value="sports">Sports</option>
<option value="senior">Senior</option>
</select>

<input name="category" placeholder="Category (Veg / Non-Veg)" required>
<input name="image" placeholder="Image file name (egg.jpg)" required>

<button name="add">Add Food</button>

</form>
</div>

</body>
</html>