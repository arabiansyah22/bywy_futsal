<?php
session_start();
include "../koneksi.php";
require_once "../midtrans_config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

$msg = "";
$bid = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$booking = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT booking.*, lapangan.nama as lap_nama, lapangan.tipe, lapangan.gambar 
    FROM booking 
    JOIN lapangan ON lapangan.id = booking.lapangan_id
    WHERE booking.id='$bid' AND booking.user_id='" . $_SESSION['user_id'] . "'"));

if (!$booking) {
    header("Location: dashboard.php");
    exit;
}

if (isset($_POST['simpan'])) {
    $tipe = $_POST['tipe_pembayaran'];
    $bukti = "";

    if (isset($_FILES['bukti']) && $_FILES['bukti']['error'] == 0) {
        $nama_file = time() . "_" . $_FILES['bukti']['name'];
        $target = "../assets/uploads/" . $nama_file;
        if (move_uploaded_file($_FILES['bukti']['tmp_name'], $target)) {
            $bukti = $nama_file;
        }
    }

    mysqli_query($koneksi, "UPDATE booking SET tipe_pembayaran='$tipe', bukti_transfer='$bukti' WHERE id='$bid'");
    $msg = "Pembayaran berhasil disimpan. Tunggu konfirmasi admin.";
    $booking = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT booking.*, lapangan.nama as lap_nama, lapangan.tipe 
        FROM booking 
        JOIN lapangan ON lapangan.id = booking.lapangan_id
        WHERE booking.id='$bid'"));
}
$order_id = "BOOK-" . $booking['id'] . "-" . time();

$params = array(
    'transaction_details' => array(
        'order_id' => $order_id,
        'gross_amount' => (int) $booking['total_harga'],
    ),
    'customer_details' => array(
        'first_name' => $_SESSION['nama'],
    ),
);

$snapToken = \Midtrans\Snap::getSnapToken($params);
?>
<!DOCTYPE html>
<html>

<head>
    <title>Detail Booking</title>
    <link rel="stylesheet" href="../style.css">
</head>

<body>
    <div class="box">
        <div class="topbar">
            <div>Halo, <?= $_SESSION['nama']; ?></div>
            <div>
                <a href="dashboard.php">Dashboard</a> |
                <a href="../lapangan.php">Lapangan</a> |
                <a href="riwayat.php">Riwayat</a> |
                <a href="chat.php">Chat</a> |
                <a href="../logout.php">Logout</a>
            </div>
        </div>
        <h2>Detail Booking</h2>
        <?php if ($msg) {
            echo "<div class='message'>$msg</div>";
        } ?>

        <?php
        $gambar = !empty($booking['gambar'])
            ? "../img/" . $booking['gambar']
            : "../img/no-image.jpg";
        ?>
        <div class="card" style="text-align:center;">
            <img src="../img/<?= $gambar; ?>" alt="<?= $booking['lap_nama']; ?>"
                style="width:100%; max-height:250px; object-fit:cover; border-radius:4px; margin-bottom:15px;">
            <h3><?= $booking['lap_nama']; ?></h3>
            <p><b>Tipe:</b> <?= $booking['tipe']; ?></p>
            <p><b>Tanggal:</b> <?= $booking['tanggal']; ?></p>
            <p><b>Jam:</b> <?= $booking['jam_mulai']; ?> - <?= $booking['jam_selesai']; ?></p>
            <p><b>Total Harga:</b> Rp <?= $booking['total_harga']; ?></p>
            <p><b>Transfer ke:</b> 5495135134 a/n Wiby Yamato</p>
            <p><b>Status:</b> <?= $booking['status']; ?></p>
        </div>

        <button id="pay-button">Bayar Sekarang</button>

        <?php
        /*
        =========================================
        SISTEM LAMA (MANUAL) - DINONAKTIFKAN
        =========================================

        if (!$booking['tipe_pembayaran']) {
            <form method="POST" enctype="multipart/form-data">
                <label>Tipe Pembayaran</label>
                <select name="tipe_pembayaran" required>
                    <option value="">Pilih</option>
                    <option value="DP">DP (50%)</option>
                    <option value="Full">Full Payment</option>
                </select>
                <label>Upload Bukti Transfer</label>
                <input type="file" name="bukti" accept="image/*" required>
                <p class="note">Kirim bukti transfer melalui form ini atau chat admin</p>
                <button name="simpan">Simpan</button>
            </form>
        } else {
            <div class="card">
                <p><b>Tipe Pembayaran:</b> <?= $booking['tipe_pembayaran']; ?></p>
                <p><b>Bukti Transfer:</b> ...</p>
                <p class="note">Pembayaran sudah dikirim.</p>
            </div>
        }

        */
        ?>
        <br>
        <a href="riwayat.php">Lihat Riwayat</a>
    </div>
    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="CLIENT_KEY_KAMU"></script>

    <script>
        document.getElementById('pay-button').onclick = function () {
            snap.pay('<?= $snapToken ?>', {
                onSuccess: function (result) {
                    alert("Pembayaran berhasil!");
                    window.location.href = "riwayat.php";
                },
                onPending: function (result) {
                    alert("Menunggu pembayaran!");
                },
                onError: function (result) {
                    alert("Pembayaran gagal!");
                }
            });
        };
    </script>
</body>

</html>