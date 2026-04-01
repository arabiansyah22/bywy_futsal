<?php
include "koneksi.php";

// ambil data dari midtrans
$json = file_get_contents("php://input");
$data = json_decode($json, true);

$order_id = $data['order_id'];
$status = $data['transaction_status'];

// ambil id booking dari order_id
// contoh: BOOK-5-123123 → ambil angka 5
$explode = explode("-", $order_id);
$booking_id = $explode[1];

// ==============================
// LOGIKA STATUS
// ==============================
if ($status == "settlement" || $status == "capture") {

    // pembayaran sukses → langsung ACC
    mysqli_query($koneksi, "
        UPDATE booking 
        SET status='diterima' 
        WHERE id='$booking_id'
    ");

} elseif ($status == "pending") {

    mysqli_query($koneksi, "
        UPDATE booking 
        SET status='pending' 
        WHERE id='$booking_id'
    ");

} else {

    mysqli_query($koneksi, "
        UPDATE booking 
        SET status='gagal' 
        WHERE id='$booking_id'
    ");
}