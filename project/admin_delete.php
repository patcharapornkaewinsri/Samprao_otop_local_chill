<?php
include 'db.php';

session_start();
$id = $_GET['id'];
$user_id = $_SESSION['user_id'];

mysqli_query($conn,"DELETE FROM products WHERE id='$id' AND user_id='$user_id'");

header("Location: admin_list.php");
exit;
