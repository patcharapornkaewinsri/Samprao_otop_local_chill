<?php
include 'db.php';

$name = $_POST['name'];
$description = $_POST['description'];
$price = $_POST['price'];

$image = $_FILES['image']['name'];
$tmp = $_FILES['image']['tmp_name'];

move_uploaded_file($tmp, "uploads/".$image);

$sql = "INSERT INTO products (name, description, price, image)
        VALUES ('$name', '$description', '$price', '$image')";

mysqli_query($conn, $sql);

header("location: admin_add_product.php");
?>
