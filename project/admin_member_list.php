<?php
include 'config.php';
include 'check_admin.php';

$sql = "SELECT * FROM members ORDER BY id DESC";
$result = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>จัดการสมาชิก</title>

<style>
body{
    margin:0;
    font-family:'Prompt',sans-serif;
    background:linear-gradient(180deg,#eef7f0,#e8f5e9);
}

/* กล่องหลัก */
.container{
    width:90%;
    max-width:900px;
    margin:60px auto;
    background:#fff;
    padding:30px;
    border-radius:20px;
    box-shadow:0 15px 40px rgba(0,0,0,.12);
}

/* หัวข้อ */
h2{
    text-align:center;
    color:#1b5e20;
    margin-bottom:25px;
}

/* ตาราง */
table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#2e7d32;
    color:#fff;
    padding:12px;
    font-weight:500;
}

td{
    padding:12px;
    text-align:center;
    border-bottom:1px solid #e0e0e0;
}

tr:hover{
    background:#f1f8f4;
}

/* ปุ่มลบ */
.delete{
    color:#e53935;
    text-decoration:none;
    font-weight:500;
}

.delete:hover{
    text-decoration:underline;
}

/* ปุ่มกลับ */
.back{
    display:inline-block;
    margin-top:20px;
    padding:10px 18px;
    background:#607d8b;
    color:#fff;
    border-radius:25px;
    text-decoration:none;
    transition:.2s;
}
.back:hover{
    background:#455a64;
}
</style>
</head>

<body>

<div class="container">
<h2>จัดการสมาชิก</h2>

<table>
<tr>
    <th>ID</th>
    <th>ชื่อ</th>
    <th>เบอร์</th>
    <th>Username</th>
    <th>จัดการ</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['fullname'] ?></td>
    <td><?= $row['phone'] ?></td>
    <td><?= $row['username'] ?></td>
    <td>
        <a class="delete" href="admin_member_delete.php?id=<?= $row['id'] ?>" onclick="return confirm('ลบจริงไหม?')">ลบ</a>
    </td>
</tr>
<?php } ?>
</table>

<a class="back" href="admin_list.php">← กลับหน้าหลังบ้าน</a>

</div>

</body>
</html>
