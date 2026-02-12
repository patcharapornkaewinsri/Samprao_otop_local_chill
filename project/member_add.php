<?php
session_start();
include 'db.php';

// ===== ต้องล็อกอินก่อน =====
if(!isset($_SESSION['member_id'])){
    header("Location: member_login.php");
    exit();
}

// ===== บันทึกสินค้า =====
if (isset($_POST['submit'])) {

    $member_id   = $_SESSION['member_id'];
    $name        = $_POST['name'];
    $description = $_POST['description'];
    $price       = $_POST['price'];

    // ===== อัพโหลดรูป =====
    $image = $_FILES['image']['name'];
    $tmp   = $_FILES['image']['tmp_name'];

    if ($image != "") {
        move_uploaded_file($tmp, "uploads/".$image);
    } else {
        $image = "noimage.png";
    }

    // ===== บันทึกสินค้าเป็นของสมาชิกคนนั้น =====
    $sql = "INSERT INTO products (name, description, price, image, user_id)
            VALUES ('$name', '$description', '$price', '$image', '$member_id')";

    if(mysqli_query($conn, $sql)){
        // ไปหน้าสินค้าของสมาชิก ไม่ใช่แอดมิน
        header("Location: products.php");
        exit;
    } else {
        echo "เพิ่มสินค้าไม่สำเร็จ";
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
    font-family:'Prompt', Arial;
    min-height:100vh;
    background:linear-gradient(180deg,#f1f8f4,#e8f5e9);
    display:flex;
    justify-content:center;
    align-items:center;
}
.container{ width:460px; }
h2{ margin-bottom:15px; color:#1b5e20; text-align:center; }

form{
    background:#fff;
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
}
input:focus, textarea:focus{
    outline:none;
    border-color:#2e7d32;
    box-shadow:0 0 0 3px rgba(46,125,50,.12);
}

button{
    width:100%;
    background:#2e7d32;
    color:#fff;
    border:none;
    padding:12px;
    border-radius:30px;
    cursor:pointer;
}
button:hover{ background:#43a047; }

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

<h2>เพิ่มสินค้าของฉัน</h2>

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

<a href="products.php" class="back">⬅ กลับสินค้าของฉัน</a>

</div>
</body>
</html>
