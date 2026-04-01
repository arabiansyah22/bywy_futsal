<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "bywy_futsal";

$koneksi = mysqli_connect($host, $user, $pass, $db);
if(!$koneksi){
    die("Koneksi gagal");
}

