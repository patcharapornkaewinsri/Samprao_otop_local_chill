<?php
session_start();
include 'config.php';

$name  = $_POST['name'];
$price = $_POST['price'];

// ถ้าเป็นสมาชิก
if(isset($_SESSION['member_id'])){
    $user_id = $_SESSION['member_id'];

    $sql = "INSERT INTO products (name, price, user_id)
            VALUES ('$name','$price','$user_id')";

    mysqli_query($conn,$sql);

    header("Location: products.php"); // กลับหน้าสินค้าสมาชิก
    exit();
}


// ถ้าเป็นแอดมิน
if(isset($_SESSION['admin_id'])){
    $sql = "INSERT INTO products (name, price)
            VALUES ('$name','$price')";

    mysqli_query($conn,$sql);

    header("Location: admin_list.php");
    exit();
}


// ยังไม่ได้ล็อกอิน
header("Location: index.php");
exit();
?>
