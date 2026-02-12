<?php
include 'db.php';

if(isset($_POST['register'])){
    $user = $_POST['username'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    mysqli_query($conn,"INSERT INTO users(username,password)
                        VALUES('$user','$pass')");

    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>สมัครสมาชิก</title>
<style>
body{
    font-family:Prompt;
    background:#eef2ee;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}
.box{
    background:white;
    padding:35px;
    border-radius:18px;
    width:320px;
    box-shadow:0 10px 30px rgba(0,0,0,.15);
}
input{
    width:100%;
    padding:10px;
    margin:8px 0;
    border-radius:10px;
    border:1px solid #ccc;
}
button{
    width:100%;
    padding:12px;
    background:#2e7d32;
    color:white;
    border:none;
    border-radius:20px;
}
</style>
</head>
<body>

<form method="post" class="box">
<h2>สมัครสมาชิก</h2>
<input type="text" name="username" placeholder="ชื่อผู้ใช้" required>
<input type="password" name="password" placeholder="รหัสผ่าน" required>
<button name="register">สมัครสมาชิก</button>
<a href="login.php">มีบัญชีแล้ว? เข้าสู่ระบบ</a>
</form>

</body>
</html>
