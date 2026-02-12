<?php
session_start();
include 'check_member.php';
include 'db.php';

$user_id = $_SESSION['member_id'];

$sql = "SELECT * FROM products WHERE user_id = '$user_id' ORDER BY id DESC";
$result = mysqli_query($conn,$sql);

$member_id = $_SESSION['member_id'];
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>สินค้าของฉัน</title>
<style>
body{font-family:'Prompt',sans-serif;background:#f4f6f8;margin:0}
.header{background:#2e7d32;color:white;padding:14px 30px;display:flex;justify-content:space-between;align-items:center}
.container{width:1100px;margin:30px auto}
.grid{display:grid;grid-template-columns:repeat(4,1fr);gap:20px}
.card{background:white;border-radius:16px;padding:15px;box-shadow:0 6px 16px rgba(0,0,0,0.08);transition:.2s}
.card:hover{transform:translateY(-4px)}
img{width:100%;height:180px;object-fit:cover;border-radius:12px;background:#eee}
.name{font-size:18px;font-weight:600;margin-top:10px}
.price{color:#2e7d32;font-weight:bold;margin-top:5px}
.desc{color:#555;font-size:14px;margin-top:6px}
.btns{margin-top:10px;display:flex;gap:8px}
.btn{flex:1;text-align:center;padding:6px;border-radius:10px;text-decoration:none;color:white;font-size:13px}
.edit{background:#1976d2}
.del{background:#c62828}
.topbtn{
    background:#43a047;
    padding:8px 16px;
    border-radius:20px;
    color:white;
    text-decoration:none;
    font-size:14px;
    margin-left:15px;
    transition:.2s;
}
.topbtn:hover{
    background:#1b5e20;
}
.right{
    display:flex;
    align-items:center;
    gap:12px;
}

</style>
</head>
<body>
<div class="header">
    <div class="header">
    <div>สินค้าของสมาชิก</div>

    <div class="right">
        <a class="topbtn" href="admin_add.php">+ เพิ่มสินค้า</a>
        <div>👤 <?php echo $_SESSION['username']; ?></div>
    </div>
</div>

<div class="container">
<div class="grid">
<?php
$sql = "SELECT * FROM products WHERE user_id='$member_id' ORDER BY id DESC";
$result = mysqli_query($conn,$sql);

while($row = mysqli_fetch_assoc($result)){
    $img = (!empty($row['image']) && file_exists('uploads/'.$row['image'])) ? 'uploads/'.$row['image'] : 'noimg.png';
?>
    <div class="card">
        <img src="<?php echo $img; ?>">
        <div class="name"><?php echo $row['name']; ?></div>
        <div class="price"><?php echo $row['price']; ?> บาท</div>
        <div class="desc"><?php echo $row['description']; ?></div>
        <div class="btns">
            <a class="btn edit" href="member_edit.php?id=<?php echo $row['id']; ?>">แก้ไข</a>
            <a class="btn del" href="member_delete.php?id=<?php echo $row['id']; ?>" onclick="return confirm('ลบสินค้า?')">ลบ</a>
        </div>
    </div>
<?php } ?>
</div>
</div>
</body>
</html>