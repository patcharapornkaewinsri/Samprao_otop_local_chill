<?php
include 'config.php';

$id = $_POST['id'];
$username = $_POST['username'];
$firstname = $_POST['firstname'];
$lastname = $_POST['lastname'];
$phone = $_POST['phone'];

$sql = "UPDATE members SET 
username='$username',
firstname='$firstname',
lastname='$lastname',
phone='$phone'
WHERE member_id='$id'";

mysqli_query($conn,$sql);

header("Location: admin_member_list.php");
?>
