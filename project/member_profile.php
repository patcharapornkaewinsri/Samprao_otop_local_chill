<?php
session_start();
include 'config.php';

if(!isset($_SESSION['member_id'])){
    header("Location: member_login.php");
    exit();
}

$id = $_SESSION['member_id'];

$sql = "SELECT * FROM members WHERE id='$id'";
$result = mysqli_query($conn,$sql);
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>ข้อมูลสมาชิก</title>
<style>
body{font-family:Prompt;background:#f4f7f5;display:flex;justify-content:center;margin-top:80px;}
.box{background:#fff;padding:30px;border-radius:18px;width:350px;box-shadow:0 10px 25px rgba(0,0,0,.1)}
h2{color:#2e7d32}
a{display:inline-block;margin-top:15px;color:#fff;background:#2e7d32;padding:10px 18px;border-radius:20px;text-decoration:none}
</style>
</head>

<body>
<div class="box">
<h2>โปรไฟล์ของฉัน</h2>

<p><b>ชื่อผู้ใช้:</b> <?= $row['username'] ?></p>
<p><b>อีเมล:</b> <?= $row['email'] ?></p>

<a href="member_edit.php">แก้ไขข้อมูล</a>
</div>
</body>
</html>
