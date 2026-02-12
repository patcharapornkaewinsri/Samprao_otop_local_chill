<?php
session_start();
include 'config.php';

$error = "";

if(isset($_POST['username']) && isset($_POST['password']) && isset($_POST['fullname']))
{
    $fullname = $_POST['fullname'];
    $phone = $_POST['phone'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    // เช็คชื่อซ้ำ
    $check = mysqli_query($conn,"SELECT id FROM members WHERE username='$username'");
    if(mysqli_num_rows($check) > 0){
        $error = "มีชื่อผู้ใช้นี้แล้ว";
    }else{

        // ⭐ สำคัญ: เข้ารหัสก่อนบันทึก
        $hash = password_hash($password, PASSWORD_DEFAULT);

        mysqli_query($conn,"INSERT INTO members(fullname,phone,username,password)
        VALUES('$fullname','$phone','$username','$hash')");

        echo "<script>
        alert('สมัครสมาชิกสำเร็จ');
        window.location='member_login.php';
        </script>";
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>สมัครสมาชิก</title>

<style>
body{
    font-family:'Prompt', sans-serif;
    background:linear-gradient(135deg,#2e7d32,#66bb6a);
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}
.box{
    background:#fff;
    padding:40px;
    width:350px;
    border-radius:18px;
    box-shadow:0 20px 50px rgba(0,0,0,0.2);
    text-align:center;
}
input{
    width:100%;
    padding:12px;
    margin:8px 0;
    border-radius:10px;
    border:1px solid #ccc;
}
button{
    width:100%;
    padding:12px;
    background:#2e7d32;
    color:#fff;
    border:none;
    border-radius:25px;
    margin-top:10px;
}
.error{color:red;}
</style>
</head>

<body>
<div class="box">
<h2>สมัครสมาชิก</h2>

<?php if($error!="") echo "<p class='error'>$error</p>"; ?>

<form method="post">
<input type="text" name="fullname" placeholder="ชื่อ-สกุล" required>
<input type="text" name="phone" placeholder="เบอร์โทร" required>
<input type="text" name="username" placeholder="ชื่อผู้ใช้" required>
<input type="password" name="password" placeholder="รหัสผ่าน" required>
<button type="submit">สมัครสมาชิก</button>
</form>

<br>
<a href="member_login.php">กลับไปเข้าสู่ระบบ</a>
</div>
</body>
</html>
