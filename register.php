<?php
session_start();
include "koneksi.php";

$message = "";

if(isset($_POST['register'])){
    $nama  = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $no_hp = trim($_POST['no_hp']);
    $pass  = $_POST['password'];
    $pass2 = $_POST['password2'];

    
    if($pass != $pass2){
        $message = "Password tidak sama";
    } else {
        if (!is_numeric($no_hp)) {
            $message = "Nomor HP harus berupa angka";
        }
        $cek = mysqli_query($koneksi, "SELECT * FROM user WHERE email='$email'");
        if(mysqli_num_rows($cek) > 0){
            $message = "Email sudah terdaftar";
        } else {
            $pass_hash = password_hash($pass, PASSWORD_BCRYPT);
            mysqli_query($koneksi, "INSERT INTO user(nama,email,no_hp,password)
            VALUES('$nama','$email','$no_hp','$pass_hash')");
            $message = "Akun berhasil dibuat. Silakan login.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register - BYWY FUTSAL</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="login-page">
<div class="box" style="max-width:450px;">
    <div style="text-align:center; margin-bottom:20px;">
        <img src="img/logo.jpg" alt="Logo" style="max-width:120px; height:auto;">
    </div>
    <h2 class="judul">Daftar Akun</h2>
    <?php if($message){ echo "<div class='message'>$message</div>"; } ?>
    <form method="POST">
        <label>Nama</label>
        <input type="text" name="nama" placeholder="Nama lengkap" required>
        <label>Email</label>
        <input type="email" name="email" placeholder="Email" required>
        <label>No. HP</label>
        <input type="text" name="no_hp" placeholder="Contoh: 08xxxxxxxxxx" required>
        <label>Password</label>
        <input type="password" name="password" placeholder="Password" required>
        <label>Konfirmasi Password</label>
        <input type="password" name="password2" placeholder="Ulangi password" required>
        <button name="register">Daftar</button>
    </form>
    <p class="note"><a href="login.php">Kembali ke Login</a></p>
</div>
</body>
</html>

