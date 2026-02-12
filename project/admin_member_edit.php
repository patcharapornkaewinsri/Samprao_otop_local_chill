<?php
include 'config.php';
include 'check_login.php';

$id = $_GET['id'];
$sql = "SELECT * FROM members WHERE member_id='$id'";
$result = mysqli_query($conn,$sql);
$row = mysqli_fetch_assoc($result);
?>

<h2>แก้ไขสมาชิก</h2>

<form action="admin_member_update.php" method="post">
<input type="hidden" name="id" value="<?= $row['member_id'] ?>">

ชื่อผู้ใช้ : <input type="text" name="username" value="<?= $row['username'] ?>"><br><br>
ชื่อ : <input type="text" name="firstname" value="<?= $row['firstname'] ?>"><br><br>
นามสกุล : <input type="text" name="lastname" value="<?= $row['lastname'] ?>"><br><br>
เบอร์ : <input type="text" name="phone" value="<?= $row['phone'] ?>"><br><br>

<button type="submit">บันทึก</button>

</form>
