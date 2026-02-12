<?php
session_start();
include 'config.php';
include 'check_member.php';

$name  = $_POST['name'];
$price = $_POST['price'];
$detail = $_POST['detail'];

$member_id = $_SESSION['member_id'];

$sql = "INSERT INTO products (name, price, detail, user_id)
        VALUES ('$name','$price','$detail','$member_id')";

mysqli_query($conn,$sql);

header("Location: products.php"); // กลับหน้าสินค้าสมาชิก
exit();
?>
