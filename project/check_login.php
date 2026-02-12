<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$_SESSION['user_id'] = $row['id'];
$_SESSION['username'] = $row['username'];
$_SESSION['role'] = $row['role'];

if($row['role'] == 'admin'){
    header("Location: admin_list.php");
}else{
    header("Location: member_products.php");
}
exit();

