<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include 'config.php';

// เก็บหน้าที่ต้องการกลับไปหลัง login
if(isset($_GET['redirect'])){
    $_SESSION['redirect_after_login'] = $_GET['redirect'];
}

$error = "";

if(isset($_POST['username']) && isset($_POST['password'])){
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = mysqli_prepare($conn, "SELECT * FROM members WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if(mysqli_num_rows($result) == 1){
        $row = mysqli_fetch_assoc($result);

       if(password_verify($password, $row['password'])){

    // 🔥 ล้างสถานะแอดมินออกก่อน
    unset($_SESSION['admin_id']);
    unset($_SESSION['admin_username']);

    // ตั้งค่าสถานะสมาชิก
    $_SESSION['member_id'] = $row['id'];
    $_SESSION['username'] = $row['username'];


            // ส่งกลับหน้าที่ผู้ใช้มาก่อนหน้า
            if(isset($_SESSION['redirect_after_login'])){
                $go = $_SESSION['redirect_after_login'];
                unset($_SESSION['redirect_after_login']);
                header("Location: $go");
            }else{
                header("Location: member_profile.php");
            }
            exit();
        }else{
            $error = "รหัสผ่านไม่ถูกต้อง";
        }
    }else{
        $error = "ไม่พบชื่อผู้ใช้";
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>เข้าสู่ระบบ</title>
<style>
body{font-family:Arial;background:#eef7f0;display:flex;justify-content:center;align-items:center;height:100vh;margin:0}
.box{background:#fff;padding:30px;border-radius:14px;width:320px;box-shadow:0 10px 30px rgba(0,0,0,.15);text-align:center}
input{width:100%;padding:10px;margin:8px 0;border-radius:8px;border:1px solid #ccc}
button{width:100%;padding:10px;background:#2e7d32;color:#fff;border:none;border-radius:20px;cursor:pointer}
button:hover{background:#1b5e20}
.error{color:red;margin-bottom:10px}
a{font-size:13px;color:#2e7d32;text-decoration:none}
.home{
    display:inline-block;
    margin-top:10px;
    padding:8px 16px;
    background:#bdbdbd;
    color:white;
    border-radius:18px;
    text-decoration:none;
    font-size:13px;
    transition:.2s;
}
.home:hover{
    background:#757575;
}

</style>
</head>
<body>
<div class="box">
<h2>เข้าสู่ระบบสมาชิก</h2>
<?php if($error != "") echo "<div class='error'>$error</div>"; ?>
<form method="POST">
<input type="text" name="username" placeholder="ชื่อผู้ใช้" required>
<input type="password" name="password" placeholder="รหัสผ่าน" required>
<button type="submit">เข้าสู่ระบบ</button>
</form>
<br>
<a href="member_register.php">สมัครสมาชิก</a>
<br>
<a href="index.php" class="home">← กลับหน้าแรก</a>
</div>
</body>
</html>