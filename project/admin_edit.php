<?php
include 'db.php';
$id = $_GET['id'];
$user_id = $_SESSION['user_id'];

$result = mysqli_query($conn,"SELECT * FROM products WHERE id='$id' AND user_id='$user_id'");

$row = $result->fetch_assoc();

session_start();

if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $price = $_POST['price'];
    $id = $_POST['id'];
    $user_id = $_SESSION['user_id'];

    mysqli_query($conn,"
        UPDATE products 
        SET name='$name',price='$price' 
        WHERE id='$id' AND user_id='$user_id'
    ");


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

<style>
*{
    box-sizing:border-box;
}

/* ===== BG ===== */
body{
    margin:0;
    font-family:'Prompt',sans-serif;
    min-height:100vh;
    background:#f1f8f4;
    padding:40px;
    color:#263238;
}

/* ===== CARD ===== */
.box{
    max-width:520px;
    margin:auto;
    background:#ffffff;
    padding:32px;
    border-radius:20px;
    box-shadow:0 12px 28px rgba(0,0,0,0.08);
}

/* ===== TITLE ===== */
h2{
    text-align:center;
    color:#1b5e20;
    margin-bottom:22px;
}

/* ===== LABEL ===== */
label{
    display:block;
    margin-top:14px;
    color:#37474f;
    font-size:14px;
}

/* ===== INPUT ===== */
input, textarea{
    width:100%;
    padding:11px 12px;
    margin-top:6px;
    border-radius:10px;
    border:1px solid #cfd8dc;
    font-size:14px;
    transition:.2s;
}

input:focus, textarea:focus{
    outline:none;
    border-color:#2e7d32;
    box-shadow:0 0 0 3px rgba(46,125,50,0.15);
}

textarea{
    resize:vertical;
}

/* ===== BUTTON ===== */
button{
    margin-top:22px;
    width:100%;
    padding:13px;
    background:#2e7d32;
    color:#fff;
    border:none;
    border-radius:25px;
    font-size:15px;
    cursor:pointer;
    transition:.25s;
}

button:hover{
    background:#43a047;
    transform:translateY(-2px);
}

/* ===== BACK ===== */
.back{
    display:block;
    text-align:center;
    margin-top:18px;
    text-decoration:none;
    color:#1b5e20;
    font-size:14px;
}

.back:hover{
    text-decoration:underline;
}
</style>

</head>

<body>

<div class="box">
    <h2>แก้ไขสินค้า</h2>

    <form method="post" enctype="multipart/form-data">

        <label>ชื่อสินค้า</label>
        <input type="text" name="name" value="<?= $row['name'] ?>" required>

        <label>รายละเอียด</label>
        <textarea name="description"><?= $row['description'] ?></textarea>

        <label>ราคา</label>
        <input type="text" name="price" value="<?= $row['price'] ?>" required>

        <label>รูปใหม่ (ไม่เลือก = ใช้รูปเดิม)</label>
        <input type="file" name="image">

        <button type="submit" name="submit">อัปเดตสินค้า</button>
    </form>

    <a href="admin_list.php" class="back">⬅ กลับหน้ารายการสินค้า</a>
</div>

</body>
</html>
