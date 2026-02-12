<?php
session_start();
include 'check_member.php';
include 'db.php';

if(!isset($_GET['id'])){
    header("Location: member_products.php");
    exit();
}

$id = $_GET['id'];
$member_id = $_SESSION['member_id'];

/* ดึงข้อมูลสินค้า (ต้องเป็นของตัวเองเท่านั้น) */
$sql = "SELECT * FROM products WHERE id='$id' AND user_id='$member_id'";
$result = mysqli_query($conn,$sql);
$data = mysqli_fetch_assoc($result);

if(!$data){
    echo "ไม่พบสินค้า";
    exit();
}

/* เมื่อกดบันทึก */
if(isset($_POST['submit'])){

    $name = $_POST['name'];
    $price = $_POST['price'];

    $update = "UPDATE products 
               SET name='$name', price='$price'
               WHERE id='$id' AND user_id='$member_id'";

    if(mysqli_query($conn,$update)){
        header("Location: member_products.php");
        exit();
    }else{
        echo "แก้ไขไม่สำเร็จ";
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>แก้ไขสินค้า</title>

<style>
body{
    margin:0;
    font-family:'Prompt',sans-serif;
    background:linear-gradient(180deg,#f1f8f4,#e8f5e9);
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}
.box{
    background:white;
    padding:30px;
    border-radius:18px;
    width:380px;
    box-shadow:0 12px 30px rgba(0,0,0,.12);
}
h2{margin-top:0;text-align:center;color:#1b5e20}
input{
    width:100%;
    padding:10px;
    margin:10px 0;
    border-radius:10px;
    border:1px solid #ccc;
}
button{
    width:100%;
    padding:12px;
    border:none;
    background:#2e7d32;
    color:white;
    border-radius:25px;
    cursor:pointer;
    margin-top:10px;
}
button:hover{background:#1b5e20}
.back{
    display:block;
    text-align:center;
    margin-top:12px;
    text-decoration:none;
    color:#2e7d32;
}
</style>
</head>
<body>

<div class="box">
<h2>แก้ไขสินค้า</h2>

<form method="post">
    ชื่อสินค้า
    <input type="text" name="name" value="<?php echo $data['name']; ?>" required>

    ราคา
    <input type="number" name="price" value="<?php echo $data['price']; ?>" required>

    <button type="submit" name="submit">บันทึก</button>
</form>

<a href="member_products.php" class="back">← กลับ</a>
</div>

</body>
</html>
