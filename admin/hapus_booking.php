<?php
session_start();
include "../koneksi.php";

if(!isset($_SESSION['admin_id'])){
    header("Location: ../index.php");
    exit;
}

$id = (int)$_GET['id'];

// hanya boleh hapus booking yang ditolak
$cek = mysqli_query($koneksi, "
    SELECT * FROM booking 
    WHERE id='$id' AND status='ditolak'
");

if(mysqli_num_rows($cek) == 1){
    mysqli_query($koneksi, "DELETE FROM booking WHERE id='$id'");
}

header("Location: booking_approve.php");
exit;
