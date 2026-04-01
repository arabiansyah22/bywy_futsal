<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>BYWY FUTSAL</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="beranda">

<!-- TOPBAR -->
<div class="topbar">
    <div class="logo">BYWY FUTSAL</div>
    <div class="menu">
        <a href="index.php">Beranda</a>
        <a href="lapangan.php">Lapangan</a>
        <?php if(isset($_SESSION['user_id'])){ ?>
            <a href="user/dashboard.php">Dashboard</a>
            <a href="logout.php">Logout</a>
        <?php } else { ?>
            <a href="login.php">Login</a>
            <a href="register.php">Daftar</a>
        <?php } ?>
    </div>
</div>

<!-- HERO SECTION -->
<div class="hero">
    <div class="hero-content">
        <h1>Selamat Datang di BYWY Futsal</h1>
        <p>
            Nikmati fasilitas lapangan futsal terbaik dengan sistem pemesanan
            yang mudah, cepat, dan praktis.
        </p>
        <a href="lapangan.php" class="btn">Lihat Lapangan</a>
    </div>
</div>

</body>
</html>