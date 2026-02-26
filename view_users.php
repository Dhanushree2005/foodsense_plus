<?php
include "../includes/db_connect.php";

/* SUCCESS MESSAGE */
$success = "";

/* ADD REWARD */
if(isset($_POST['reward'])){
    $uid = $_POST['user_id'];
    $points = $_POST['points'];

    $check = mysqli_query($conn,"SELECT * FROM user_rewards WHERE user_id='$uid'");
    if(mysqli_num_rows($check)>0){
        mysqli_query($conn,"
        UPDATE user_rewards 
        SET points = points + $points,
            level = IF(points + $points >=100,'Gold',
                     IF(points + $points >=50,'Silver','Bronze'))
        WHERE user_id='$uid'");
    }else{
        mysqli_query($conn,"
        INSERT INTO user_rewards(user_id,points,level)
        VALUES('$uid','$points',
        IF($points>=100,'Gold',IF($points>=50,'Silver','Bronze')))");
    }

    $success = "✅ Reward added successfully";
}

/* SEND NOTIFICATION */
if(isset($_POST['notify'])){
    $uid = $_POST['user_id'];
    $msg = $_POST['message'];

    mysqli_query($conn,"
    INSERT INTO admin_notifications(user_id,message)
    VALUES('$uid','$msg')");

    $success = "📩 Notification sent successfully";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin – User Management</title>

<style>
body{
    background:linear-gradient(135deg,#fff1eb,#ace0f9);
    font-family:Segoe UI;
}
h1{
    text-align:center;
    margin:20px;
}

/* BACK BUTTON */
.back-btn{
    display:inline-block;
    padding:10px 28px;
    background:#6f42c1;
    color:white;
    border-radius:30px;
    text-decoration:none;
    font-size:16px;
    box-shadow:0 5px 15px rgba(0,0,0,.2);
}

/* SUCCESS MESSAGE */
.success{
    width:60%;
    margin:15px auto;
    padding:15px;
    background:#d4edda;
    color:#155724;
    text-align:center;
    border-radius:20px;
    font-size:18px;
    box-shadow:0 5px 15px rgba(0,0,0,.15);
}

/* USER CARD */
.user-box{
    background:white;
    margin:25px auto;
    width:80%;
    padding:25px;
    border-radius:30px;
    box-shadow:0 10px 30px rgba(0,0,0,.15);
}

.actions{
    margin-top:15px;
}

input, textarea{
    padding:10px;
    width:220px;
    border-radius:15px;
    border:1px solid #ccc;
    margin-bottom:8px;
}

button{
    padding:10px 22px;
    border:none;
    border-radius:25px;
    color:white;
    cursor:pointer;
    font-size:14px;
}

.reward{
    background:#28a745;
}

.notify{
    background:#007bff;
}

.level{
    font-weight:bold;
    margin-top:5px;
}
</style>
</head>

<body>

<h1>👥 Admin – User Management</h1>

<!-- BACK TO DASHBOARD (TOP) -->
<div style="text-align:center;margin-bottom:15px;">
    <a href="dashboard.php" class="back-btn">⬅ Back to Admin Dashboard</a>
</div>

<!-- SUCCESS MESSAGE -->
<?php if($success!=""){ ?>
<div class="success"><?= $success ?></div>
<?php } ?>

<?php
$res = mysqli_query($conn,"
SELECT u.*, r.points, r.level
FROM users u
LEFT JOIN user_rewards r ON u.id = r.user_id
");

while($u=mysqli_fetch_assoc($res)){
?>
<div class="user-box">

    <h3>👤 <?= $u['name'] ?> (<?= $u['email'] ?>)</h3>
    <p>⭐ Points: <?= $u['points'] ?? 0 ?></p>
    <p class="level">🏅 Level: <?= $u['level'] ?? 'Bronze' ?></p>

    <!-- ADD REWARD -->
    <form method="post" class="actions">
        <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
        <input type="number" name="points" placeholder="Reward points" required>
        <button name="reward" class="reward">➕ Add Reward</button>
    </form>

    <!-- SEND NOTIFICATION -->
    <form method="post" class="actions">
        <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
        <textarea name="message" placeholder="Send message..." required></textarea><br>
        <button name="notify" class="notify">📩 Notify User</button>
    </form>

</div>
<?php } ?>

<!-- BACK TO DASHBOARD (BOTTOM) -->
<div style="text-align:center;margin:40px;">
    <a href="dashboard.php" class="back-btn">⬅ Back to Admin Dashboard</a>
</div>

</body>
</html>
