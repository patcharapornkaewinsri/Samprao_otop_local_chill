<?php
session_start();
include 'db.php';

/* ===== ตรวจว่าใครล็อกอิน ===== */
$isAdmin = false;
$isMember = false;
$user_id = 0;

if(isset($_SESSION['admin_id'])){
    $isAdmin = true;
    $user_id = $_SESSION['admin_id'];
}

if(isset($_SESSION['member_id'])){
    $isMember = true;
    $user_id = $_SESSION['member_id'];
}

/* ถ้าไม่ล็อกอิน ห้ามเข้า */
if(!$isAdmin && !$isMember){
    header("Location: login.php");
    exit();
}

/* ===== เพิ่มสินค้า ===== */
if (isset($_POST['submit'])) {

    $name = mysqli_real_escape_string($conn,$_POST['name']);
    $description = mysqli_real_escape_string($conn,$_POST['description']);
    $price = mysqli_real_escape_string($conn,$_POST['price']);

    /* อัพโหลดรูป */
    $image = "";
    if(!empty($_FILES['image']['name'])){
        $image = time()."_".basename($_FILES['image']['name']);
        $tmp = $_FILES['image']['tmp_name'];
        move_uploaded_file($tmp, "uploads/".$image);
    }

    /* 🔥 ผูกสินค้าเข้ากับเจ้าของ */
    $sql = "INSERT INTO products (name, description, price, image, user_id)
            VALUES ('$name', '$description', '$price', '$image', '$user_id')";

    if(mysqli_query($conn, $sql)){

        if($isAdmin){
            header("Location: admin_list.php");
        }else{
            header("Location: member_products.php");
        }
        exit();

    } else {
        echo "เพิ่มสินค้าไม่สำเร็จ : ".mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>เพิ่มสินค้า</title>

<style>
body{
    margin:0;
    font-family:'Prompt', Arial, Helvetica, sans-serif;
    min-height:100vh;
    background:linear-gradient(180deg,#f1f8f4,#e8f5e9);
    display:flex;
    justify-content:center;
    align-items:center;
}
.container{ width:460px; }
h2{ margin-bottom:15px;color:#1b5e20;text-align:center; }

form{
    background:#ffffff;
    padding:28px 32px;
    border-radius:20px;
    box-shadow:0 12px 30px rgba(0,0,0,0.10);
}

input, textarea{
    width:100%;
    padding:11px 13px;
    margin-bottom:15px;
    border-radius:10px;
    border:1px solid #cfd8dc;
    font-size:14px;
}

button{
    width:100%;
    background:#2e7d32;
    color:#fff;
    border:none;
    padding:12px;
    border-radius:30px;
    cursor:pointer;
    font-size:15px;
}

.back{
    display:block;
    margin-top:18px;
    text-align:center;
    color:#2e7d32;
    text-decoration:none;
}
</style>
</head>

<body>

<div class="container">

<h2>เพิ่มสินค้า</h2>

<form method="post" enctype="multipart/form-data">

ชื่อสินค้า
<input type="text" name="name" required>

รายละเอียด
<textarea name="description"></textarea>

ราคา
<input type="number" step="0.01" name="price" required>

รูปสินค้า
<input type="file" name="image">

<button type="submit" name="submit">บันทึก</button>
</form>

<a href="index.php" class="back">⬅ กลับหน้าแรก</a>

</div>
</body>
</html>
