<?php
include 'db.php';

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM products WHERE id=$id");
$row = $result->fetch_assoc();

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];

    if ($_FILES['image']['name'] != "") {
        $image = $_FILES['image']['name'];
        $tmp = $_FILES['image']['tmp_name'];
        move_uploaded_file($tmp, "uploads/".$image);

        $sql = "UPDATE products SET
                name='$name',
                description='$description',
                price='$price',
                image='$image'
                WHERE id=$id";
    } else {
        $sql = "UPDATE products SET
                name='$name',
                description='$description',
                price='$price'
                WHERE id=$id";
    }

    mysqli_query($conn, $sql);
    header("Location: admin_list.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>แก้ไขสินค้า</title>

<link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;600&display=swap" rel="stylesheet">

<style>

body{
    font-family:'Prompt',sans-serif;
    background:#f1f8f4;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
    margin:0;
}

.card{
    background:white;
    width:420px;
    padding:30px;
    border-radius:18px;
    box-shadow:0 12px 25px rgba(0,0,0,0.12);
}

h2{
    text-align:center;
    color:#1b5e20;
    margin-bottom:25px;
}

label{
    font-weight:600;
    color:#2e7d32;
}

input, textarea{
    width:100%;
    padding:12px;
    margin-top:6px;
    margin-bottom:18px;
    border:1px solid #ddd;
    border-radius:10px;
    font-size:14px;
}

input:focus, textarea:focus{
    outline:none;
    border-color:#43a047;
}

img{
    display:block;
    margin:10px auto;
    border-radius:12px;
}

button{
    width:100%;
    padding:12px;
    background:#2e7d32;
    color:white;
    border:none;
    border-radius:25px;
    font-size:15px;
    cursor:pointer;
    transition:.25s;
}

button:hover{
    background:#43a047;
}

.back{
    display:block;
    text-align:center;
    margin-top:15px;
    text-decoration:none;
    color:#2e7d32;
}

.back:hover{
    text-decoration:underline;
}

</style>
</head>

<body>

<div class="card">
<h2>แก้ไขสินค้า</h2>

<form method="post" enctype="multipart/form-data">

<label>ชื่อสินค้า</label>
<input type="text" name="name" value="<?= $row['name'] ?>">

<label>
