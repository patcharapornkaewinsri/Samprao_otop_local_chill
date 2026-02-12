<?php
session_start();
include 'config.php';

$error = "";

if(isset($_POST['username']) && isset($_POST['password'])){

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = mysqli_prepare($conn,"SELECT * FROM admin WHERE username=?");
    mysqli_stmt_bind_param($stmt,"s",$username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if(mysqli_num_rows($result)==1){
        $row = mysqli_fetch_assoc($result);

        if(password_verify($password,$row['password'])){
            $_SESSION['admin_id'] = $row['id'];
            $_SESSION['admin_name'] = $row['username'];

            header("Location: admin_list.php");
            exit();
        }else{
            $error="รหัสผ่านไม่ถูกต้อง";
        }
    }else{
        $error="ไม่พบผู้ใช้แอดมิน";
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>Admin Login</title>
</head>
<body>

<h2>เข้าสู่ระบบแอดมิน</h2>

<?php if($error!="") echo $error; ?>

<form method="post">
<input type="text" name="username" placeholder="username" required><br>
<input type="password" name="password" placeholder="password" required><br>
<button type="submit">Login</button>
</form>

</body>
</html>
