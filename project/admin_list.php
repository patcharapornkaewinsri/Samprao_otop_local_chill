<?php
include 'db.php';
$result = $conn->query("SELECT * FROM products");
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>รายการสินค้า</title>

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
.wrapper{
    background:#ffffff;
    border-radius:20px;
    padding:30px;
    box-shadow:0 12px 28px rgba(0,0,0,0.08);
}

/* ===== TOP BAR ===== */
.top-bar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}

.top-bar h2{
    margin:0;
    color:#1b5e20;
}

/* ===== BUTTONS ===== */
.logout{
    background:#546e7a;
    color:#fff;
    padding:10px 16px;
    border-radius:25px;
    text-decoration:none;
    font-size:14px;
    transition:.25s;
}
.logout:hover{
    background:#37474f;
}

.add{
    display:inline-block;
    margin-bottom:18px;
    background:#2e7d32;
    color:#fff;
    padding:11px 20px;
    border-radius:25px;
    text-decoration:none;
    font-size:14px;
    transition:.25s;
}
.add:hover{
    background:#43a047;
    transform:translateY(-2px);
}

/* ===== TABLE ===== */
table{
    width:100%;
    border-collapse:collapse;
    background:#fff;
    border-radius:14px;
    overflow:hidden;
}

th{
    background:#e8f5e9;
    color:#1b5e20;
    padding:13px;
    font-weight:600;
}

td{
    padding:12px;
    text-align:center;
    border-bottom:1px solid #edf2ef;
}

tr:hover{
    background:#f6fbf7;
}

/* ===== IMAGE ===== */
img{
    border-radius:10px;
}

/* ===== ACTION ===== */
.edit{
    color:#2e7d32;
    text-decoration:none;
    font-weight:500;
}
.edit:hover{
    text-decoration:underline;
}

.delete{
    color:#d32f2f;
    text-decoration:none;
    font-weight:500;
}
.delete:hover{
    text-decoration:underline;
}
</style>

</head>

<body>

<div class="wrapper">

    <div class="top-bar">
        <h2>รายการสินค้า</h2>
        <a href="login.php" class="logout">⬅ กลับหน้าล็อกอิน</a>
        <a href="admin_member_list.php">จัดการสมาชิก</a>

    </div>

    <a href="admin_add.php" class="add">➕ เพิ่มสินค้า</a>

    <table>
        <tr>
            <th>ID</th>
            <th>ชื่อ</th>
            <th>ราคา</th>
            <th>รูป</th>
            <th>แก้ไข</th>
            <th>ลบ</th>
        </tr>

        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['name'] ?></td>
            <td><?= number_format($row['price'],2) ?></td>
            <td>
                <?php if($row['image']!=""){ ?>
                    <img src="uploads/<?= $row['image'] ?>" width="60">
                <?php } else { echo "-"; } ?>
            </td>
            <td>
                <a href="admin_edit.php?id=<?= $row['id'] ?>" class="edit">✏ แก้ไข</a>
            </td>
            <td>
                <a href="admin_delete.php?id=<?= $row['id'] ?>"
                   onclick="return confirm('แน่ใจว่าจะลบ?')"
                   class="delete">🗑 ลบ</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

</div>

</body>
</html>
