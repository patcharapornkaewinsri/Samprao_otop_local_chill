<?php
include "db.php";

$id = $_GET['id'];
$sql = "SELECT * FROM products WHERE id = $id";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title><?php echo $row['name']; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="header">รายละเอียดสินค้า</div>

<div class="detail-box">

    <h2><?php echo $row['name']; ?></h2>

    <div class="product-img">
        <img src="uploads/<?php echo $row['image']; ?>">
    </div>

    <p><?php echo $row['description']; ?></p>

    <div class="price">
        ราคา <?php echo number_format($row['price'], 2); ?> บาท
    </div>

    <a class="back" href="index.php">← กลับหน้าสินค้า</a>

</div>

</body>
</html>
