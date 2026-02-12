<?php
session_start();
include 'check_member.php';
include 'db.php';

if(!isset($_SESSION['member_id'])){
    die("กรุณาเข้าสู่ระบบ");
}

$user_id = $_SESSION['member_id'];

if(isset($_GET['id'])){
    $id = intval($_GET['id']);

    // ลบเฉพาะสินค้าของตัวเอง
    $sql = "DELETE FROM products WHERE id='$id' AND user_id='$user_id'";
    mysqli_query($conn,$sql);
}

header("Location: member_products.php");
exit;
?>
