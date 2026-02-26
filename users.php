<?php
include "../auth/admin_session.php";
include "../includes/db_connect.php";

$q=mysqli_query($conn,"SELECT * FROM users");
?>

<h2>👥 Users</h2>
<table border="1" cellpadding="10">
<tr><th>Name</th><th>Email</th><th>Food Type</th></tr>

<?php while($u=mysqli_fetch_assoc($q)){ ?>
<tr>
<td><?= $u['name'] ?></td>
<td><?= $u['email'] ?></td>
<td><?= $u['food_type'] ?></td>
</tr>
<?php } ?>
</table>
