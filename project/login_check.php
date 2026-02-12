<?php
session_start();
include 'db.php';

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM admins WHERE username='$username'";
$result = mysqli_query($conn,$sql);

if(mysqli_num_rows($result)==1){

    $row = mysqli_fetch_assoc($result);

    if($password == $row['password']){

        // 🔴 เก็บ session แอดมิน (ไม่ใช่ member)
        $_SESSION['admin_id'] = $row['id'];
        $_SESSION['admin_username'] = $row['username'];

        header("Location: admin_list.php");
        exit();

    }else{
        echo "รหัสผ่านผิด";
    }

}else{
    echo "ไม่พบผู้ใช้";
}
?>
