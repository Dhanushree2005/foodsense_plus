<?php
include "../auth/admin_session.php";
include "../includes/db_connect.php";

$q = mysqli_query($conn,"SELECT * FROM foods");
?>

<!DOCTYPE html>
<html>
<head>
<title>All Foods | Admin</title>

<style>
    .back-btn{
    display:inline-block;
    margin-bottom:25px;
    padding:14px 35px;
    background:linear-gradient(135deg,#6c5ce7,#a29bfe);
    color:white;
    text-decoration:none;
    border-radius:30px;
    font-weight:600;
    font-size:16px;
    box-shadow:0 10px 25px rgba(0,0,0,.25);
}

.back-btn:hover{
    transform:scale(1.05);
}

body{
    font-family:Segoe UI, sans-serif;
    background:linear-gradient(135deg,#fce4ec,#e3f2fd);
    margin:0;
    min-height:100vh;

    /* 🔥 CENTER FIX */
    display:flex;
    justify-content:center;
    align-items:center;
}

/* 🔥 BIG & CENTER BOX */
.page-box{
    background:white;
    padding:40px;
    border-radius:30px;
    box-shadow:0 25px 60px rgba(0,0,0,.3);

    width:90%;          /* SMALL illa */
    max-width:1200px;   /* BIG dashboard */
}

/* HEADING */
h2{
    margin-bottom:25px;
    color:#6c5ce7;
    text-align:center;
    font-size:30px;
}

/* ADD BUTTON */
.add-btn{
    display:inline-block;
    margin-bottom:25px;
    padding:14px 35px;
    background:linear-gradient(135deg,#55efc4,#00cec9);
    color:white;
    text-decoration:none;
    border-radius:30px;
    font-weight:600;
    font-size:16px;
}

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
    font-size:16px;
}

th{
    background:#6c5ce7;
    color:white;
    padding:16px;
}

td{
    padding:14px;
    text-align:center;
    border-bottom:1px solid #eee;
}

tr:hover{
    background:#f8f9ff;
}

/* ACTION LINKS */
.action a{
    margin:0 10px;
    text-decoration:none;
    font-weight:600;
    font-size:15px;
}

.edit{ color:#0984e3; }
.delete{ color:#d63031; }

</style>

</head>

<body>

<div class="page-box">

<h2>🍽 All Foods</h2>

<a href="add_food.php" class="add-btn">➕ Add Food</a>
<a href="dashboard.php" class="back-btn">🏠 Back to Dashboard</a>


<table>
<tr>
    <th>Name</th>
    <th>Calories</th>
    <th>Protein</th>
    <th>Fiber</th>
    <th>Action</th>
</tr>

<?php while($f=mysqli_fetch_assoc($q)){ ?>
<tr>
    <td><?= $f['name'] ?></td>
    <td><?= $f['calories'] ?></td>
    <td><?= $f['protein'] ?></td>
    <td><?= $f['fiber'] ?></td>
    <td class="action">
        <a href="edit_food.php?id=<?= $f['id'] ?>" class="edit">✏️ Edit</a>
        <a href="delete_food.php?id=<?= $f['id'] ?>" class="delete">🗑 Delete</a>
        
    </td>
</tr>
<?php } ?>

</table>

</div>

</body>
</html>
