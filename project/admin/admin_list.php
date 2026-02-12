<?php
echo "TEST ADMIN PAGE";
include 'db.php';
$result = $conn->query("SELECT * FROM products");
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>แอดมินสินค้า</title>

<link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css?v=2">

<style>

/* ===== BG ===== */
body{
    font-family:'Prompt',sans-serif;
    background:#f1f8f4;
    padding:30px;
    color:#263238;
}

/* ===== TITLE ===== */
h2{
    color:#1b5e20;
    margin-bottom:20px;
}

/* ===== ADD BUTTON ===== */
.add-btn{
    display:inline-block;
    margin-bottom:20px;
    padding:10px 18px;
    background:#2e7d32;
    color:#fff;
    border-radius:25px;
    text-decoration:none;
    transition:.25s;
}
.add-btn:hover{
    background:#43a047;
    transform:translateY(-2px);
}

/* ===== TABLE CARD ===== */
.table-box{
    background:#ffffff;
    border-radius:18px;
    overflow:hidden;
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
}

/* ===== TABLE ===== */
table{
    width:100%;
    border-collapse:collapse;
}

thead{
    background:#e8f5e9;
}

th{
    padding:14px;
    color:#1b5e20;
    font-weight:600;
}

td{
    padding:12px;
    border-top:1px solid #f0f0f0;
}

/* hover row */
tbody tr:hover{
    background:#f9fdf9;
}

/* ===== IMAGE ===== */
img{
    border-radius:10px;
}

/* ===== ACTION BUTTONS ===== */
.edit{
    background:#ffb300;
    color:#fff;
    padding:6px 12px;
    border-radius:20px;
    text-decoration:none;
    font-size:14px;
}

.delete{
    background:#e53935;
    color:#fff;
    padding:6px 12px;
    border-radius:20px;
    text-decoration:none;
    font-size:14px;
}

.edit:hover{background:#ffa000;}
.delete:hover{background:#c62828;}

/* FIX บังคับ override */
body{
    background:#f1f8f4 !important;
}

h2{
    color:#1b5e20 !important;
}

thead{
    background:#e8f5e9 !important;
}

.add-btn{
    background:#2e7d32 !important;
    color:white !important;
}

</style>
</head>

<body>

<h2>รายการสินค้า</h2>

<a href="admin_add.php" class="add-btn">➕ เพิ่มสินค้า</a>

<div class="table-box">
<table>

<thead>
<tr>
    <th>ID</th>
    <th>ชื่อ</th>
    <th>ราคา</th>
    <th>รูป</th>
    <th>แก้ไข</th>
    <th>ลบ</th>
</tr>
</thead>

<tbody>

<?php while($row = $result->fetch_assoc()): ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['name'] ?></td>
    <td><?= number_format($row['price'],2) ?> บาท</td>

    <td>
        <?php if($row['image']!=""){ ?>
            <img src="uploads/<?= $row['image'] ?>" width="70">
        <?php } else { echo "-"; } ?>
    </td>

    <td>
        <a href="admin_edit.php?id=<?= $row['id'] ?>" class="edit">✏ แก้</a>
    </td>

    <td>
        <a href="admin_delete.php?id=<?= $row['id'] ?>"
        onclick="return confirm('แน่ใจว่าจะลบ?')"
        class="delete">🗑 ลบ</a>
    </td>
</tr>
<?php endwhile; ?>

</tbody>
</table>
</div>

</body>
</html>
