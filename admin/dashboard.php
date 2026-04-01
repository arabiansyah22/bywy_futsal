<?php
session_start();
include "../koneksi.php";
if(!isset($_SESSION['admin_id'])){
    header("Location: ../index.php");
    exit;
}

$book = mysqli_query($koneksi, "SELECT booking.*, 
    user.nama as user_nama, 
    user.no_hp, 
    lapangan.nama as lap_nama 
    FROM booking 
    JOIN user ON user.id = booking.user_id
    JOIN lapangan ON lapangan.id = booking.lapangan_id
    WHERE booking.status='pending'
    ORDER BY booking.id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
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
    <h2 class="judul">Booking Pending</h2>
    <?php if(mysqli_num_rows($book) > 0){ ?>
    <table>
        <tr>
            <th>User</th>
            <th>No. HP</th>
            <th>Lapangan</th>
            <th>Tanggal</th>
            <th>Jam</th>
            <th>Total</th>
            <th>Aksi</th>
        </tr>
        <?php while($b=mysqli_fetch_assoc($book)){ ?>
        <tr>
            <td><?=$b['user_nama'];?></td>
            <td><?=$b['no_hp'];?></td>
            <td><?=$b['lap_nama'];?></td>
            <td><?=$b['tanggal'];?></td>
            <td><?=$b['jam_mulai'];?> - <?=$b['jam_selesai'];?></td>
            <td>Rp <?=$b['total_harga'];?></td>
            <td><a class="btn" href="booking_approve.php?id=<?=$b['id'];?>">Lihat Detail</a></td>
        </tr>
        <?php } ?>
    </table>
    <?php } else { echo "<p>Tidak ada booking pending.</p>"; } ?>
</div>
</body>
</html>
