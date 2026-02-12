<?php
include 'db.php';

if (isset($_POST['submit'])) {

    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];

    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    // ถ้ามีการอัปโหลดรูป
    if ($image != "") {
        move_uploaded_file($tmp, "uploads/".$image);
    }

    $sql = "INSERT INTO products (name, description, price, image)
            VALUES ('$name', '$description', '$price', '$image')";

    if(mysqli_query($conn, $sql)){
        header("Location: admin_list.php");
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
    font-family:Arial, Helvetica, sans-serif;
    background:#f2f2f2;
    padding:40px;
}
form{
    background:#fff;
    padding:20px;
    width:400px;
    border-radius:8px;
}
input,textarea{
    width:100%;
    padding:8px;
    margin-bottom:10px;
}
button{
    padding:10px 20px;
}
</style>
</head>
<body>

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

<br>
<a href="admin_list.php">⬅ กลับหน้ารายการสินค้า</a>

</body>
</html>
