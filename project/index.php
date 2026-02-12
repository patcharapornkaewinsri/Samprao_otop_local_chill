<?php
session_start();

/* ถ้ายังไม่เคยสมัคร/ยังไม่ล็อกอิน → ไปสมัครก่อน */
if(!isset($_SESSION['member_id'])){
    header("Location: member_register.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Samprao OTOP Local Chill</title>

    <!-- ฟอนต์ -->
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        body{
            margin:0;
            font-family:'Prompt', sans-serif;
            background:#f5f5f5;
        }

        /* ===== NAVBAR ===== */
        .navbar{
            background:#2e7d32;
            color:#fff;
            padding:15px 8%;
            display:flex;
            justify-content:space-between;
            align-items:center;
        }
        .navbar a{
            color:#fff;
            margin-left:20px;
            text-decoration:none;
        }

        /* ===== HERO ===== */
        .hero{
            min-height:420px;
            display:flex;
            justify-content:center;
            align-items:center;
            background:linear-gradient(135deg,#2e7d32,#66bb6a);
            padding:60px 8%;
        }
        .hero-left{
            background:rgba(255,255,255,0.9);
            padding:40px 60px;
            border-radius:25px;
            text-align:center;
            box-shadow:0 20px 60px rgba(0,0,0,0.15);
            animation:fadeUp .9s ease;
        }
        .hero-left h1{
            font-size:56px;
            color:#2e7d32;
            margin:0 0 10px;
        }
        .hero-left p{
            font-size:18px;
            line-height:1.8;
        }

        /* ===== CONTENT ===== */
        .content{
            background:#fff;
            padding:70px 20px;
            text-align:center;
            border-radius:25px;
            margin:60px auto;
            max-width:1000px;
            box-shadow:0 15px 40px rgba(0,0,0,0.08);
        }
        .btn{
            display:inline-block;
            margin-top:20px;
            background:#2e7d32;
            color:#fff;
            padding:12px 30px;
            border-radius:30px;
            text-decoration:none;
            transition:.3s;
        }
        .btn:hover{
            transform:translateY(-3px);
        }

        /* ===== INFO ===== */
        .info{
            max-width:1000px;
            margin:60px auto;
            padding:0 20px;
        }

        /* ===== FOOTER ===== */
        .footer{
            background:#2e7d32;
            color:#fff;
            padding:60px 8%;
            display:grid;
            grid-template-columns:repeat(3,1fr);
            gap:40px;
        }
        .footer div{
            background:rgba(255,255,255,0.08);
            padding:25px 30px;
            border-radius:18px;
            transition:.3s;
        }
        .footer div:hover{
            transform:translateY(-8px);
            background:rgba(255,255,255,0.15);
        }
        .footer h3{
            margin-top:0;
        }

        @media(max-width:900px){
            .footer{
                grid-template-columns:1fr;
            }
        }

        @keyframes fadeUp{
            from{opacity:0; transform:translateY(40px);}
            to{opacity:1; transform:translateY(0);}
        }
        
    </style>
</head>
<body>

<!-- Navbar -->
<div class="navbar">
    <div><strong>Samprao OTOP Local Chill</strong></div>
    <div>
        <a href="index.php">หน้าแรก</a>
        <a href="products.php">สินค้า</a>
        <a href="member_login.php?redirect=admin_add.php">เพิ่มสินค้า</a>

        <a href="login.php">แอดมิน</a>
    </div>
</div>

<!-- Hero -->
<div class="hero">
    <div class="hero-left">
        <h1>Welcome</h1>
        <p>
            ร่วมสนับสนุนสินค้า OTOP ผลิตภัณฑ์ชุมชนคุณภาพ<br>
            ของดีสามพร้าว รอคุณอยู่
        </p>
    </div>
</div>

<!-- Content -->
<div class="content">
    <h2>เว็บไซต์ประชาสัมพันธ์สินค้าผลิตภัณฑ์ชุมชนตำบลสามพร้าว</h2>
    <p>รวมสินค้าชุมชนคุณภาพ สนับสนุนผลิตภัณฑ์ท้องถิ่น</p>
    <a href="products.php" class="btn">ดูสินค้าทั้งหมด</a>
</div>

<!-- Info -->
<div class="info">
    <h2>การประชาสัมพันธ์สินค้า OTOP</h2>
    <p>
        การประชาสัมพันธ์สินค้า OTOP ช่วยให้สินค้าชุมชนเป็นที่รู้จัก
        และสร้างรายได้อย่างยั่งยืน
    </p>
     <p> การประชาสัมพันธ์สินค้า OTOP เป็นกระบวนการเผยแพร่ข้อมูลสินค้าให้เป็นที่รู้จักในวงกว้าง 
        ทั้งระดับท้องถิ่นและระดับประเทศ สะท้อนอัตลักษณ์และภูมิปัญญาของชุมชน </p>
      <p> ปัจจุบันใช้เว็บไซต์และสื่อสังคมออนไลน์ช่วยให้เข้าถึงลูกค้าได้ง่ายขึ้น ผู้บริโภคสามารถดูข้อมูลและติดต่อผู้ผลิตได้สะดวก </p>
</div>

<!-- Footer -->
<div class="footer">
    <div>
        <h3>เกี่ยวกับเรา</h3>
        <p>
            โครงการหนึ่งตำบลหนึ่งผลิตภัณฑ์
            ส่งเสริมภูมิปัญญาท้องถิ่น
        </p>
    </div>

    <div>
        <h3>ช่องทางการติดต่อ</h3>
        <p>
            ☎ 062-101-0696<br>
            ✉ 67319010038@udontech.ac.th
        </p>
    </div>

    <div>
        <h3>ตำแหน่งที่ตั้ง</h3>
        <p>📍 ตำบลสามพร้าว จังหวัดอุดรธานี 41000</p>
    </div>
</div>

</body>
</html>
