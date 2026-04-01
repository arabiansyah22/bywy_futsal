<?php
session_start();
include "koneksi.php";

$lapangan_id = isset($_GET['lapangan_id']) ? $_GET['lapangan_id'] : null;

/* =========================
   TENTUKAN TANGGAL
========================= */
$tanggal = isset($_GET['tanggal']) ? $_GET['tanggal'] : date('Y-m-d');

/* =========================
   AMBIL DATA LAPANGAN
========================= */
if ($lapangan_id) {
    // tampilkan satu lapangan saja
    $qLap = mysqli_query($koneksi, 
        "SELECT * FROM lapangan WHERE id='$lapangan_id'"
    );
} else {
    // tampilkan semua lapangan
    $qLap = mysqli_query($koneksi, 
        "SELECT * FROM lapangan"
    );
}

/* =========================
   AMBIL DATA BOOKING
========================= */
$qBook = mysqli_query($koneksi, "
    SELECT * FROM booking
    WHERE tanggal='$tanggal'
    AND status='diterima'
");

/* =========================
   SIMPAN BOOKING KE ARRAY
========================= */
$jadwal = [];
while($b = mysqli_fetch_assoc($qBook)){
    $jadwal[$b['lapangan_id']][] = $b;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Daftar Lapangan - BYWY FUTSAL</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="page-full">

<!-- TOPBAR -->
<div class="topbar">
    <div></div>
    <div>

    <?php if(isset($_SESSION['user_id'])){ ?>
        <!-- MENU SETELAH LOGIN -->
        <a href="user/dashboard.php">Dashboard</a> |
        <a href="lapangan.php">Lapangan</a> |
        <a href="user/riwayat.php">Riwayat</a> |
        <a href="user/chat.php">Chat</a> |
        <a href="user/profil.php">Profil</a> |

    <?php } else { ?>
        <!-- MENU SEBELUM LOGIN -->
        <a href="index.php">Dashboard</a> |
        <a href="lapangan.php">Lapangan</a> |
        <a href="login.php">Login</a> |
        <a href="register.php">Daftar</a>

    <?php } ?>

    </div>
</div>
<div class="page-wrapper">


<h2 class="judul">
<?= $lapangan_id ? "Booking Lapangan" : "Daftar Lapangan & Jadwal"; ?>
</h2>

<!-- PILIH TANGGAL -->
<form method="GET" style="margin-bottom:20px;">
    <input type="date" name="tanggal" value="<?=$tanggal;?>" required>
    <button>Lihat Jadwal</button>
</form>

<?php if(mysqli_num_rows($qLap) > 0){ ?>

<div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(300px, 1fr)); gap:20px;">

<?php while($l = mysqli_fetch_assoc($qLap)){ ?>

<div class="card">

    <!-- GAMBAR -->
<?php if(!empty($l['gambar'])){ ?>
    <img src="img/<?=$l['gambar'];?>"
         alt="<?=$l['nama'];?>"
         style="width:100%; height:180px; object-fit:cover; border-radius:4px; margin-bottom:10px;">
<?php } else { ?>
    <div style="
        width:100%;
        height:180px;
        background:#eee;
        display:flex;
        align-items:center;
        justify-content:center;
        color:#777;
        border-radius:4px;
        margin-bottom:10px;">
        Tidak ada gambar
    </div>
<?php } ?>

    <!-- INFO LAPANGAN -->
    <h3><?=$l['nama'];?></h3>
    <p><b>Tipe:</b> <?=$l['tipe'];?></p>
    <p><b>Harga:</b> Rp <?=$l['harga_per_jam'];?>/jam</p>

    <!-- FORM BOOKING (JIKA LOGIN) -->
    <?php if(isset($_SESSION['user_id'])){ ?>
    <form action="user/booking.php" method="GET" style="margin-bottom:12px;">
        <input type="hidden" name="lapangan_id" value="<?=$l['id'];?>">

        <label>Tanggal</label>
        <input type="date" name="tanggal" value="<?=$tanggal;?>" required>

        <label>Jam Mulai</label>
        <select name="jam_mulai" required>
            <?php for($i=8; $i<22; $i++): ?>
                <option value="<?=sprintf('%02d:00',$i);?>">
                    <?=sprintf('%02d:00',$i);?>
                </option>
            <?php endfor; ?>
        </select>

        <label>Jam Selesai</label>
        <select name="jam_selesai" required>
            <?php for($i=9; $i<=22; $i++): ?>
                <option value="<?=sprintf('%02d:00',$i);?>">
                    <?=sprintf('%02d:00',$i);?>
                </option>
            <?php endfor; ?>
        </select>

        <button style="margin-top:6px;">Booking</button>
    </form>
    <?php } ?>

    <!-- JADWAL -->
    <hr>
    <b>Jadwal (<?=$tanggal;?>)</b>

    <?php
    for($jam = 8; $jam < 22; $jam++){

        $mulai   = sprintf("%02d:00", $jam);
        $selesai = sprintf("%02d:00", $jam + 1);
        $tersedia = true;

        $slotMulai   = strtotime($mulai);
        $slotSelesai = strtotime($selesai);

        if(isset($jadwal[$l['id']])){
            foreach($jadwal[$l['id']] as $b){
                $bookMulai   = strtotime($b['jam_mulai']);
                $bookSelesai = strtotime($b['jam_selesai']);

                if($slotMulai < $bookSelesai && $slotSelesai > $bookMulai){
                    $tersedia = false;
                    break;
                }
            }
        }
    ?>

    <div style="display:flex; justify-content:space-between; margin:4px 0;">
        <span><?=$mulai;?> - <?=$selesai;?></span>

        <?php if($tersedia){ ?>
    <?php if(isset($_SESSION['user_id'])){ ?>
        <a href="user/booking.php?
            lapangan_id=<?=$l['id'];?>
            &tanggal=<?=$tanggal;?>
            &jam_mulai=<?=$mulai;?>
            &jam_selesai=<?=$selesai;?>"
           style="color:green; text-decoration:none;">
            Pilih
        </a>
    <?php } else { ?>
        <a href="login.php" style="color:green; text-decoration:none;">
            Tersedia
        </a>
    <?php } ?>
<?php } else { ?>
    <span style="color:red;">Tidak tersedia</span>
<?php } ?>

    </div>

    <?php } ?>

</div>

<?php } ?>
</div>

<?php } else { ?>
<p>Belum ada lapangan tersedia.</p>
<?php } ?>

</div>
</div>
</body>
</html>