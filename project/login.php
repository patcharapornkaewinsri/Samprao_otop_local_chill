<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>เข้าสู่ระบบผู้ดูแลระบบ</title>

<style>
*{ box-sizing:border-box; }

body{
    margin:0;
    height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    font-family:'Prompt', Arial, Helvetica, sans-serif;
    background:linear-gradient(180deg,#f1f8f4,#e8f5e9);
}

.box{
    width:380px;
    background:#ffffff;
    padding:38px 34px;
    border-radius:22px;
    box-shadow:0 15px 35px rgba(0,0,0,0.12);
}

.box h2{
    margin-bottom:8px;
    color:#1b5e20;
    text-align:center;
}

.desc{
    text-align:center;
    font-size:14px;
    color:#777;
    margin-bottom:22px;
}

input{
    width:100%;
    padding:12px 14px;
    margin-bottom:16px;
    border:1px solid #cfd8dc;
    border-radius:12px;
    font-size:15px;
}

input:focus{
    outline:none;
    border-color:#2e7d32;
    box-shadow:0 0 0 3px rgba(46,125,50,.12);
}

button{
    width:100%;
    padding:12px;
    background:#2e7d32;
    color:#fff;
    border:none;
    border-radius:30px;
    font-size:16px;
    cursor:pointer;
}

button:hover{
    background:#43a047;
}

.back{
    display:block;
    text-align:center;
    margin-top:20px;
    color:#2e7d32;
    text-decoration:none;
    font-size:14px;
}

.member{
    display:block;
    text-align:center;
    margin-top:12px;
    color:#555;
    font-size:13px;
}
</style>
</head>

<body>

<div class="box">
    <h2>เข้าสู่ระบบผู้ดูแล</h2>
    <div class="desc">หน้านี้สำหรับผู้ดูแลระบบเท่านั้น</div>

    <form action="login_check.php" method="post">
        <input type="text" name="username" placeholder="ชื่อผู้ใช้แอดมิน" required>
        <input type="password" name="password" placeholder="รหัสผ่าน" required>
        <button type="submit">เข้าสู่ระบบ</button>
    </form>

    <a href="member_login.php" class="member">เข้าสู่ระบบสมาชิก</a>
    <a href="index.php" class="back">← กลับหน้าแรก</a>
</div>

</body>
</html>
