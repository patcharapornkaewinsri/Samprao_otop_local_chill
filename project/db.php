<?php
$conn = mysqli_connect("localhost", "root", "", "project");

if (!$conn) {
    die("เชื่อมต่อฐานข้อมูลไม่สำเร็จ: " . mysqli_connect_error());
}
?>
