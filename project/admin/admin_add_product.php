<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>เพิ่มสินค้า</title>
</head>
<body>

<h2>เพิ่มสินค้า OTOP</h2>

<form action="admin_save_product.php" method="post" enctype="multipart/form-data">
    ชื่อสินค้า:<br>
    <input type="text" name="name" required><br><br>

    รายละเอียด:<br>
    <textarea name="description" required></textarea><br><br>

    ราคา:<br>
    <input type="number" name="price" step="0.01" required><br><br>

    รูปสินค้า:<br>
    <input type="file" name="image" required><br><br>

    <button type="submit">บันทึกสินค้า</button>
</form>

</body>
</html>
