<?php
session_start();
include "../koneksi.php";

if(!isset($_SESSION['user_id'])){
    header("Location: ../index.php");
    exit;
}

$lapangan = mysqli_query($koneksi, "SELECT * FROM lapangan");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - BYWY FUTSAL</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="box">
    <div class="topbar">
    <div>Halo, <?=$_SESSION['nama'];?></div>
    <div>
        <a href="dashboard.php">Dashboard</a> |
        <a href="../lapangan.php">Lapangan</a> | 
        <a href="riwayat.php">Riwayat</a> | 
        <a href="chat.php">Chat</a> | 
        <a href="profil.php">Profil</a> |
    </div>
</div>

    <h2 class="judul">Daftar Lapangan Futsal</h2>
    <?php if(mysqli_num_rows($lapangan) > 0){ ?>
    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(280px, 1fr)); gap:20px; margin-top:20px;">
        <?php while($d=mysqli_fetch_assoc($lapangan)){ 
            $gambar = !empty($d['gambar']) 
            ? "../img/".$d['gambar'] 
            : "../img/no-image.jpg";
        ?>
        <div class="card" style="text-align:center; display:flex; flex-direction:column;">
            <img src="<?=$gambar;?>" 
            alt="<?=$d['nama'];?>"
            style="width:100%; height:180px; object-fit:cover; border-radius:4px; margin-bottom:10px; border-radius:4px; margin-bottom:10px;">
            <h3><?=$d['nama'];?></h3>
            <p><b>Tipe:</b> <?=$d['tipe'];?></p>
            <p><b>Harga:</b> Rp <?=$d['harga_per_jam'];?>/jam</p>
            <a class="btn"
                style="margin-top:auto;"
                href="../lapangan.php?lapangan_id=<?=$d['id'];?>">Booking</a>
        </div>
        <?php } ?>
    </div>
    <?php } else { ?>
    <p>Belum ada lapangan tersedia. Silakan hubungi admin.</p>
    <?php } ?>
</div>
</body>
</html>