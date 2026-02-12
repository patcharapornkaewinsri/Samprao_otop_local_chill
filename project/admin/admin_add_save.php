<?php
include 'db.php';

$name  = $_POST['name'];
$price = $_POST['price'];

$sql = "INSERT INTO products (name, price) VALUES ('$name', '$price')";
$conn->query($sql);

header("Location: admin_list.php");
exit;
