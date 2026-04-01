<?php
session_start();
include "koneksi.php";

$message = "";

// login user
if(isset($_POST['login_user'])){
    $email = trim($_POST['email']);
    $pass  = $_POST['password'];
    $query = mysqli_query($koneksi, "SELECT * FROM user WHERE email='$email'");
    $data  = mysqli_fetch_assoc($query);
    
    if($data && password_verify($pass, $data['password'])){
        $_SESSION['user_id'] = $data['id'];
        $_SESSION['nama']    = $data['nama'];
        header("Location: user/dashboard.php");
        exit;
    } else {
        $message = "Email atau password salah";
    }
}

// login admin
if(isset($_POST['login_admin'])){
    $user = trim($_POST['username']);
    $pass = $_POST['password'];
    $q = mysqli_query($koneksi, "SELECT * FROM admin WHERE username='$user'");
    $data = mysqli_fetch_assoc($q);
    
    if($data){
        if(password_verify($pass, $data['password'])){
            $_SESSION['admin_id'] = $data['id'];
            $_SESSION['admin_nama'] = $data['username'];
            header("Location: admin/dashboard.php");
            exit;
        } else {
            $message = "Password admin salah";
        }
    } else {
        $message = "Username admin tidak ditemukan";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>BYWY FUTSAL - Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="login-page">
<div class="box">
    <div style="text-align:center; margin-bottom:20px;">
        <img src="img/logo.jpg" alt="Logo" style="max-width:150px; height:auto;">
    </div>
    <h2 class="judul">BYWY FUTSAL</h2>
    <?php if($message){ echo "<div class='message'>$message</div>"; } ?>
    <div class="row">
        <form method="POST">
            <h3>Login User</h3>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button name="login_user">Masuk</button>
            <p class="note">Belum punya akun? <a href="register.php">Daftar</a></p>
        </form>
        <form method="POST">
            <h3>Login Admin</h3>
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button name="login_admin">Masuk Admin</button>
        </form>
    </div>
</div>
</body>
</html>
