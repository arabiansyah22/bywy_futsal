<?php
session_start();
include "../koneksi.php";
if(!isset($_SESSION['admin_id'])){
    header("Location: ../index.php");
    exit;
}

$msg = "";

// tambah lapangan
if(isset($_POST['tambah_lapangan'])){
    $nama  = trim($_POST['nama']);
    $tipe  = trim($_POST['tipe']);
    $harga = $_POST['harga'];

    // upload gambar
    $gambar = $_FILES['gambar']['name'];
    $tmp    = $_FILES['gambar']['tmp_name'];

    // bikin nama unik biar tidak tabrakan
    $namaGambar = time() . '_' . $gambar;

    if($nama && $tipe && $harga && $gambar){
        move_uploaded_file($tmp, "../img/" . $namaGambar);

        mysqli_query($koneksi, "
            INSERT INTO lapangan (nama, tipe, harga_per_jam, gambar)
            VALUES ('$nama', '$tipe', '$harga', '$namaGambar')
        ");

        $msg = "Lapangan berhasil ditambahkan.";
    }
}

// hapus lapangan
if(isset($_GET['hapus'])){
    $id = (int)$_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM lapangan WHERE id='$id'");
    $msg = "Lapangan berhasil dihapus.";
}


// update harga
if(isset($_POST['simpan_harga'])){
    $id = $_POST['lap_id'];
    $harga = $_POST['harga'];
    mysqli_query($koneksi, "UPDATE lapangan SET harga_per_jam='$harga' WHERE id='$id'");
    $msg = "Harga lapangan diperbarui.";
}

// update tipe
if(isset($_POST['simpan_tipe'])){
    $id = $_POST['lap_id'];
    $tipe = $_POST['tipe'];
    mysqli_query($koneksi, "UPDATE lapangan SET tipe='$tipe' WHERE id='$id'");
    $msg = "Tipe lapangan diperbarui.";
}

$lapangan = mysqli_query($koneksi, "SELECT * FROM lapangan");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Lapangan</title>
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
    <h2 class="judul">Kelola Lapangan</h2>
<form method="POST" enctype="multipart/form-data" style="margin-bottom:20px;">
    <h3>Tambah Lapangan</h3>
    <input type="text" name="nama" placeholder="Nama Lapangan" required>
    <input type="text" name="tipe" placeholder="Tipe (Rumput / Vinyl)" required>
    <input type="number" name="harga" placeholder="Harga per Jam" required>
    <input type="file" name="gambar" accept="image/*" required>
    <button name="tambah_lapangan">Tambah</button>
</form>

    <?php if($msg){ echo "<div class='message'>$msg</div>"; } ?>
    <table>
        <tr>
            <th>Nama</th>
            <th>Tipe</th>
            <th>Harga/Jam</th>
            <th>Aksi</th>
        </tr>
        <?php while($row=mysqli_fetch_assoc($lapangan)){ ?>
        <tr>
            <td><?=$row['nama'];?></td>
            <td>
                <form method="POST" style="margin:0; display:inline;">
                    <input type="hidden" name="lap_id" value="<?=$row['id'];?>">
                    <input type="text" name="tipe" value="<?=$row['tipe'];?>" required style="width:120px;">
                    <button name="simpan_tipe">Simpan</button>
                </form>
            </td>
            <td>
                <form method="POST" style="margin:0; display:inline;">
                    <input type="hidden" name="lap_id" value="<?=$row['id'];?>">
                    <input type="number" name="harga" value="<?=$row['harga_per_jam'];?>" required style="width:120px;">
                    <button name="simpan_harga">Simpan</button>
                </form>
            </td>
            <td>
    <a class="btn"
       style="background:#dc3545;"
       onclick="return confirm('Yakin ingin menghapus lapangan ini?')"
       href="?hapus=<?=$row['id'];?>">
       Hapus
    </a>
</td>
        </tr>
        <?php } ?>
    </table>
</div>
</body>
</html>

