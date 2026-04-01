<?php
session_start();
include "../koneksi.php";

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit;
}

if(
    !isset($_GET['lapangan_id']) ||
    !isset($_GET['tanggal']) ||
    !isset($_GET['jam_mulai']) ||
    !isset($_GET['jam_selesai'])
){
    header("Location: ../index.php");
    exit;
}

$msg = "";
$lap_id  = (int)$_GET['lapangan_id'];
$tanggal = $_GET['tanggal'];
$mulai   = $_GET['jam_mulai'];
$selesai = $_GET['jam_selesai'];

if(isset($_GET['durasi'])){
    $mulai = $_GET['jam_mulai'];
    $durasi = (int)$_GET['durasi'];

    $start = strtotime($mulai);
    $selesai = date("H:i", $start + ($durasi * 3600));
}

$q = mysqli_query($koneksi, "SELECT * FROM lapangan WHERE id='$lap_id'");
$lap = mysqli_fetch_assoc($q);

if(isset($_POST['submit'])){
    $tanggal = $_POST['tanggal'];
    $mulai   = $_POST['jam_mulai'];
    $selesai = $_POST['jam_selesai'];
    
    $start = strtotime($mulai);
    $end   = strtotime($selesai);
    $durasi = ($end - $start) / 3600;
    
    if($durasi <= 0){
        $msg = "Jam selesai harus lebih besar dari jam mulai.";
    } else {

        // =========================
        // CEK BENTROK JADWAL
        // =========================
        $cek = mysqli_query($koneksi, "
            SELECT id FROM booking
            WHERE lapangan_id='$lap_id'
            AND tanggal='$tanggal'
            AND status!='ditolak'
            AND (
                jam_mulai < '$selesai'
                AND jam_selesai > '$mulai'
            )
        ");

        if(mysqli_num_rows($cek) > 0){
            $msg = "Maaf, jadwal tersebut sudah dibooking. Silakan pilih jam lain.";
        } else {

            // =========================
            // HITUNG & SIMPAN BOOKING
            // =========================
            $total = $durasi * $lap['harga_per_jam'];

            mysqli_query($koneksi, "
                INSERT INTO booking
                (user_id, lapangan_id, tanggal, jam_mulai, jam_selesai, total_harga, status) 
                VALUES
                ('".$_SESSION['user_id']."','$lap_id','$tanggal','$mulai','$selesai','$total','pending')
            ");

            $booking_id = mysqli_insert_id($koneksi);
            header("Location: booking_detail.php?id=$booking_id");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Booking Lapangan</title>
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
            <a href="../logout.php">Logout</a>
        </div>
    </div>
    <h2>Booking Lapangan</h2>
    <?php if($msg){ echo "<div class='message'>$msg</div>"; } ?>
    <?php if($lap){ 

    $gambar = !empty($lap['gambar']) 
        ? "../img/".$lap['gambar'] 
        : "../img/no-image.jpg";
?>
<div class="card" style="text-align:center;">
    <img src="<?=$gambar;?>" alt="<?=$lap['nama'];?>"
         style="width:100%; max-height:250px; object-fit:cover; border-radius:4px; margin-bottom:15px;">

    <h3><?=$lap['nama'];?></h3>
    <p><b>Tipe:</b> <?=$lap['tipe'];?></p>
    <p><b>Harga per jam:</b> Rp <?=$lap['harga_per_jam'];?></p>
</div>
    <form method="POST">
        <p><b>Tanggal:</b> <?=$tanggal;?></p>
        <p><b>Jam:</b> <?=$mulai;?> - <?=$selesai;?></p>
        
        <input type="hidden" name="tanggal" value="<?=$tanggal;?>">
        <input type="hidden" name="jam_mulai" value="<?=$mulai;?>">
        <input type="hidden" name="jam_selesai" value="<?=$selesai;?>">
        
        <button name="submit">Konfirmasi Booking</button>
    </form>

    <?php } else { 
        echo "<p>Lapangan tidak ditemukan.</p>";
        echo "<a href='dashboard.php'>Kembali ke Dashboard</a>";
    } ?>
</div>
</body>
</html>
