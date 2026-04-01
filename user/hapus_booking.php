<?php
session_start();
include "../koneksi.php";

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$booking_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

/* =========================
   CEK BOOKING MILIK USER
========================= */
$cek = mysqli_query($koneksi, "
    SELECT id FROM booking 
    WHERE id='$booking_id' 
    AND user_id='$user_id'
");

if(mysqli_num_rows($cek) == 1){
    // booking milik user → hapus
    mysqli_query($koneksi, "
        DELETE FROM booking 
        WHERE id='$booking_id'
    ");
}

header("Location: riwayat.php");
exit;