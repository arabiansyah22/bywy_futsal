<?php
session_start();
include "../koneksi.php";

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$msg = "";

/* =========================
   AMBIL DATA USER
========================= */
$user = mysqli_fetch_assoc(mysqli_query($koneksi,
    "SELECT nama, email, no_hp FROM user WHERE id='$user_id'"
));

/* =========================
   UPDATE PROFIL
========================= */
if(isset($_POST['simpan'])){
    $nama  = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $no_hp = trim($_POST['no_hp']);

    if($pass){
        mysqli_query($koneksi, "
            UPDATE user SET 
            nama='$nama',
            email='$email',
            no_hp='$no_hp'
            WHERE id='$user_id'
        ");
    }

    $msg = "Profil berhasil diperbarui";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Profil Saya</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="box">

    <!-- TOPBAR -->
    <div class="topbar">
        <div>Profil User</div>
        <div>
            <a href="dashboard.php">Dashboard</a> |
            <a href="profil.php">Profil</a> |
            <a href="../logout.php">Logout</a>
        </div>
    </div>

    <h2 class="judul">Profil Saya</h2>

    <?php if($msg){ echo "<div class='message'>$msg</div>"; } ?>

    <div class="card" style="max-width:500px; margin:auto;">
        <form method="POST">
            <label>Nama</label>
            <input type="text" name="nama" value="<?=$user['nama'];?>" required>

            <label>Email</label>
            <input type="email" name="email" value="<?=$user['email'];?>" required>

            <label>No HP</label>
            <input type="text" name="no_hp" value="<?=$user['no_hp'];?>" required>

            <button name="simpan">Simpan Perubahan</button>
        </form>
    </div>

</div>

</body>
</html>
