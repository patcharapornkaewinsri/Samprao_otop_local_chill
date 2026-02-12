<?php
include 'config.php';
include 'check_admin.php';

$id = $_GET['id'];

$sql = "DELETE FROM members WHERE id = '$id'";
mysqli_query($conn,$sql);

header("Location: admin_member_list.php");
exit();
?>
