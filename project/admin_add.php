<?php
session_start();
include 'check_member.php';
include 'db.php';

/* หาเจ้าของสินค้า */
if(isset($_SESSION['member_id'])){
    $owner_id = $_SESSION['member_id'];
}
elseif(isset($_SESSION['admin_id'])){
    $owner_id = $_SESSION['admin_id'];
}
else{
    die("ไม่พบผู้ใช้งาน");
}

if (isset($_POST['submit'])) {

    $name = mysqli_real_escape_string($conn,$_POST['name']);
    $description = mysqli_real_escape_string($conn,$_POST['description']);
    $price = mysqli_real_escape_string($conn,$_POST['price']);

    $image = "noimage.png";
    if(!empty($_FILES['image']['name'])){
        $image = time()."_".$_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "uploads/".$image);
    }

    $sql = "INSERT INTO products (name, description, price, image, user_id)
            VALUES ('$name','$description','$price','$image','$owner_id')";

    if(mysqli_query($conn,$sql)){
        header("Location: member_products.php");
        exit;
    }else{
        echo mysqli_error($conn);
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
    font-family:'Prompt',sans-serif;
    background:linear-gradient(180deg,#f1f8f4,#e8f5e9);
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

/* กล่อง */
.box{
    width:480px;
    background:#fff;
    padding:32px 36px;
    border-radius:22px;
    box-shadow:0 12px 35px rgba(0,0,0,.12);
}

/* หัวข้อ */
h2{
    text-align:center;
    margin-top:0;
    color:#1b5e20;
}

/* input */
input,textarea{
    width:100%;
    padding:12px 14px;
    margin-top:6px;
    margin-bottom:16px;
    border-radius:12px;
    border:1px solid #cfd8dc;
    font-size:14px;
    transition:.2s;
}

input:focus,textarea:focus{
    outline:none;
    border-color:#2e7d32;
    box-shadow:0 0 0 3px rgba(46,125,50,.12);
}

/* ปุ่ม */
button{
    width:100%;
    padding:13px;
    border:none;
    border-radius:40px;
    background:#2e7d32;
    color:white;
    font-size:15px;
    cursor:pointer;
    transition:.25s;
}
button:hover{
    background:#43a047;
    transform:translateY(-2px);
}

/* ลิงก์ */
.back{
    display:block;
    text-align:center;
    margin-top:18px;
    color:#2e7d32;
    text-decoration:none;
    font-weight:500;
}
.back:hover{
    text-decoration:underline;
}
</style>
</head>

<body>

<div class="box">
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

<button type="submit" name="submit">บันทึกสินค้า</button>
</form>

<a href="member_login.php" class="back">⬅ กลับหน้าล็อกอิน</a>
</div>

</body>
</html>
