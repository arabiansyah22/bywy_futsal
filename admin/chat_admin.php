<?php
session_start();
include "../koneksi.php";
if(!isset($_SESSION['admin_id'])){
    header("Location: ../index.php");
    exit;
}

$msg = "";

// balas chat
if(isset($_POST['balas'])){
    $pesan = mysqli_real_escape_string($koneksi, $_POST['pesan']);
    if(!empty($pesan)){
        mysqli_query($koneksi, "INSERT INTO chat(user_id, pesan, tipe, waktu) VALUES(0,'$pesan','admin',NOW())");
        $msg = "Balasan terkirim.";
    }
}

$chat = mysqli_query($koneksi, "SELECT chat.*, user.nama FROM chat LEFT JOIN user ON user.id=chat.user_id ORDER BY chat.id ASC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Chat Admin</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="box">
    <div class="topbar">
        <div>Halo <?=$_SESSION['admin_nama'];?></div>
        <div>
            <a href="dashboard.php">Dashboard</a> | 
            <a href="booking_approve.php">Semua Booking</a> | 
            <a href="data_lapangan.php">Data Lapangan</a> | 
            <a href="chat_admin.php">Chat</a> | 
            <a href="../logout.php">Logout</a>
        </div>
    </div>
    <h2 class="judul">Chat dengan User</h2>
    <?php if($msg){ echo "<div class='message'>$msg</div>"; } ?>
    <form method="POST">
        <textarea name="pesan" placeholder="Tulis pesan..." required style="height:70px;"></textarea>
        <button name="balas">Kirim</button>
    </form>
    <br>
    <div class="chat-box">
        <?php 
        if(mysqli_num_rows($chat) > 0){
            while($c = mysqli_fetch_assoc($chat)){ 
                $nama = $c['nama'] ? $c['nama'] : 'Admin';
                $waktu = date('d/m/Y H:i', strtotime($c['waktu']));
        ?>
        <div style="margin-bottom:12px; padding:8px; background:#f9f9f9; border-left:3px solid #ddd;">
            <b><?=$c['tipe'] == 'admin' ? 'Admin' : $nama;?></b>
            <br>
            <?=htmlspecialchars($c['pesan']);?>
            <br>
            <small style="color:#666;"><?=$waktu;?></small>
        </div>
        <?php 
            }
        } else {
            echo "<p style='color:#999;'>Belum ada pesan.</p>";
        }
        ?>
    </div>
    <hr>

<div class="lokasi-lapangan">
    <h3>📍 Lokasi Lapangan</h3>
    <p>
        BYWY Futsal <br>
        Jl. Meruya Selatan No.111, RT.07/RW.4, Meruya Sel., Kec. Kembangan, Kota Jakarta Barat, Daerah Khusus Ibukota Jakarta 11640
    </p>

    <div class="maps">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.4083720104377!2d106.73535007316717!3d-6.209746560822586!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f74579caeaa3%3A0x1805e718dad52a6a!2sBywi%20Futsal!5e0!3m2!1sid!2sid!4v1766699907720!5m2!1sid!2sid"
            width="100%"
            height="250"
            style="border:0;"
            allowfullscreen=""
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade">
        </iframe>
    </div>
</div>

</div>
</body>
</html>

