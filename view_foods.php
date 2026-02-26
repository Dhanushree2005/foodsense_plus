<?php
include "../includes/db_connect.php";
$res = mysqli_query($conn,"SELECT * FROM foods");
?>

<!DOCTYPE html>
<html>
<head>
<title>View Foods | Admin</title>

<style>
body{
    background:linear-gradient(135deg,#fdfbfb,#ebedee);
    font-family:'Segoe UI',sans-serif;
}
.container{
    max-width:1100px;
    margin:40px auto;
}
h2{
    text-align:center;
    margin-bottom:30px;
}
.grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(240px,1fr));
    gap:25px;
}
.card{
    background:white;
    border-radius:25px;
    padding:20px;
    text-align:center;
    box-shadow:0 12px 30px rgba(0,0,0,0.15);
}
.card h3{
    margin:10px 0;
}
.info{
    background:#fff5f5;
    padding:10px;
    border-radius:15px;
    margin:8px 0;
}
.del{
    display:inline-block;
    margin-top:12px;
    padding:10px 25px;
    background:linear-gradient(135deg,#ff5252,#d32f2f);
    color:white;
    border-radius:25px;
    text-decoration:none;
    font-size:15px;
}
.edit{
    display:inline-block;
    margin-top:10px;
    padding:10px 25px;
    background:linear-gradient(135deg,#42a5f5,#1e88e5);
    color:white;
    border-radius:25px;
    text-decoration:none;
    font-size:15px;
}
.back{
    display:block;
    text-align:center;
    margin-top:30px;
    text-decoration:none;
    color:#555;
}
</style>
</head>

<body>

<div class="container">
<h2>🍽️ Available Foods</h2>

<div class="grid">
<?php while($f=mysqli_fetch_assoc($res)){ ?>
    <div class="card">
        <h3><?= $f['name'] ?></h3>

        <div class="info">🔥 Calories: <?= $f['calories'] ?> kcal</div>
        <div class="info">💪 Protein: <?= $f['protein'] ?> g</div>
        <div class="info">🌿 Fiber: <?= $f['fiber'] ?> g</div>
        <div class="info">💰 Price: ₹<?= $f['price'] ?></div>

        <!-- DELETE -->
        <a class="del"
        href="delete_food.php?id=<?= $f['id'] ?>"
        onclick="return confirm('Delete this food?')">
        ❌ Delete
        </a>

        <!-- EDIT -->
        <a class="edit"
        href="edit_food.php?id=<?= $f['id'] ?>">
        ✏️ Edit
        </a>

    </div>
<?php } ?>
</div>

<a class="back" href="dashboard.php">⬅ Back to Admin Dashboard</a>
</div>

</body>
</html>
