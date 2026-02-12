<?php
include 'db.php';

$id = $_GET['id'];
$sql = "SELECT * FROM products WHERE id = $id";
$result = mysqli_query($conn, $sql);
$product = mysqli_fetch_assoc($result);

if(!$product){
    echo "ไม่พบสินค้า";
    exit;
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title><?= $product['name'] ?></title>

<style>body{
    margin:0;
    font-family:'Prompt', Arial, Helvetica, sans-serif;
    background:linear-gradient(180deg,#f1f8f4,#e8f5e9);
}

/* ===== Container ===== */
.container{
    max-width:900px;
    margin:50px auto;
    background:#ffffff;
    padding:35px;
    border-radius:20px;
    box-shadow:0 12px 30px rgba(0,0,0,0.10);
    animation: fadeUp .6s ease;
}

/* ===== Image ===== */
.container img{
    width:100%;
    max-height:420px;
    object-fit:cover;
    border-radius:16px;
    margin-bottom:25px;
}

/* ===== Title ===== */
h1{
    margin-bottom:10px;
    color:#1b5e20;
    font-size:28px;
    font-weight:600;
}

/* ===== Description ===== */
p{
    line-height:1.8;
    color:#455a64;
    font-size:15px;
}

/* ===== Price ===== */
.price{
    color:#2e7d32;
    font-size:24px;
    font-weight:bold;
    margin:18px 0;
}

/* ===== Back Button ===== */
.back{
    display:inline-block;
    margin-top:25px;
    padding:12px 24px;
    background:#2e7d32;
    color:#fff;
    text-decoration:none;
    border-radius:30px;
    font-weight:500;
    transition:.25s;
}
.back:hover{
    background:#43a047;
    transform: translateY(-2px);
}

/* ===== Animation ===== */
@keyframes fadeUp{
    from{opacity:0; transform:translateY(20px);}
    to{opacity:1; transform:translateY(0);}
}

</style>
</head>

<body>

<div class="container">

    <img src="uploads/<?= $product['image'] ?>" alt="<?= $product['name'] ?>">

    <h1><?= $product['name'] ?></h1>

    <p>
        <?= $product['description'] ? $product['description'] : 'ไม่มีรายละเอียดสินค้า' ?>
    </p>

    <div class="price">
        ราคา <?= number_format($product['price'],2) ?> บาท
    </div>

    <a href="products.php" class="back">← กลับหน้าสินค้า</a>

</div>

</body>
</html>
