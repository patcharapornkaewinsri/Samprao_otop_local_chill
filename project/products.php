<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db.php';

$search = isset($_GET['search']) ? $_GET['search'] : '';

if($search != ''){
    $sql = "SELECT * FROM products 
            WHERE name LIKE '%$search%'";
}else{
    $sql = "SELECT * FROM products";
}

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>สินค้าทั้งหมด</title>

<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="theme.css">

</head>

<body>

<h1>สินค้าทั้งหมด</h1>

<div style="text-align:center; margin:15px;">
    <a href="index.php" class="btn">← กลับหน้าแรก</a>
</div>

<!-- 🔍 Search -->
<div style="text-align:center; margin-bottom:25px;">
<form method="get" class="search-box">
    <input type="text" name="search" placeholder="ค้นหาสินค้า..."
           value="<?= isset($_GET['search']) ? $_GET['search'] : '' ?>">
    <button type="submit">ค้นหา</button>
</form>
</div>


<div class="products">

<?php
if ($result && mysqli_num_rows($result) > 0) {

    while ($row = mysqli_fetch_assoc($result)) {
?>
    <div class="card">

        <a href="product-detail.php?id=<?= $row['id'] ?>">
            <img src="uploads/<?= $row['image'] ?>" alt="<?= $row['name'] ?>">
        </a>

        <h3>
            <a href="product-detail.php?id=<?= $row['id'] ?>">
                <?= $row['name'] ?>
            </a>
        </h3>

        <p class="price">
            ราคา <?= number_format($row['price'],2) ?> บาท
        </p>

    </div>
<?php
    }

} else {
?>
    <p style="text-align:center;font-size:20px;">
        😢 ไม่พบสินค้าที่ค้นหา
    </p>
<?php
}
?>

</div>

</body>
</html>
<style>
/* ===== Products Grid ===== */
.products{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(250px,1fr));
    gap:30px;
    padding:40px;
    max-width:1200px;
    margin:auto;
}

/* ===== Card ===== */
.card{
    background:#ffffff;
    border-radius:18px;
    overflow:hidden;
    box-shadow:0 10px 25px rgba(0,0,0,0.12);
    transition:.25s;
}
.card:hover{
    transform:translateY(-6px);
}

/* ===== Image ===== */
.card img{
    width:100%;
    height:220px;
    object-fit:cover;
    display:block;
}

/* ===== Text ===== */
.card h3{
    padding:12px 15px 0;
    font-size:18px;
}

.card h3 a{
    color:#2e7d32;
    text-decoration:none;
}

.price{
    padding:0 15px 18px;
    color:#fb8c00;
    font-weight:600;
}

</style>