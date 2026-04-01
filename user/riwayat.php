<?php
session_start();
include "../koneksi.php";

// ==========================
// PRINT INVOICE USER
// ==========================
if (isset($_GET['print'])) {
    $id_print = (int) $_GET['print'];

    $data_print = mysqli_fetch_assoc(mysqli_query($koneksi, "
        SELECT booking.*, 
        user.nama,
        user.email,
        user.no_hp,
        lapangan.nama as lapangan_nama,
        lapangan.tipe
        FROM booking
        JOIN user ON user.id = booking.user_id
        JOIN lapangan ON lapangan.id = booking.lapangan_id
        WHERE booking.id='$id_print'
        AND booking.user_id='" . $_SESSION['user_id'] . "'
    "));
    ?>
    <!DOCTYPE html>
    <html>

    <head>
        <title>Invoice Booking</title>
        <style>
            body {
                font-family: Arial;
            }

            .box {
                max-width: 600px;
                margin: auto;
            }

            h2 {
                text-align: center;
            }

            table {
                width: 100%;
                margin-top: 20px;
            }

            td {
                padding: 8px;
            }

            .total {
                font-size: 18px;
                font-weight: bold;
            }
        </style>
    </head>

    <body onload="window.print()">

        <div class="box">
            <h2>INVOICE BOOKING</h2>
            <hr>

            <table>
                <tr>
                    <td>Nama</td>
                    <td>: <?= $data_print['nama']; ?></td>
                </tr>
                <tr>
                    <td>Email</td>
                    <td>: <?= $data_print['email']; ?></td>
                </tr>
                <tr>
                    <td>No HP</td>
                    <td>: <?= $data_print['no_hp']; ?></td>
                </tr>
                <tr>
                    <td>Lapangan</td>
                    <td>: <?= $data_print['lapangan_nama']; ?> (<?= $data_print['tipe']; ?>)</td>
                </tr>
                <tr>
                    <td>Tanggal</td>
                    <td>: <?= $data_print['tanggal']; ?></td>
                </tr>
                <tr>
                    <td>Jam</td>
                    <td>: <?= $data_print['jam_mulai']; ?> - <?= $data_print['jam_selesai']; ?></td>
                </tr>
                <tr>
                    <td>Status</td>
                    <td>: <?= $data_print['status']; ?></td>
                </tr>
            </table>

            <hr>

            <table>
                <tr>
                    <td>Total Bayar</td>
                    <td class="total">: Rp <?= $data_print['total_harga']; ?></td>
                </tr>
            </table>

            <br><br>
            <p style="text-align:right;">Terima Kasih</p>
        </div>

    </body>

    </html>
    <?php
    exit;
}

if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

$id = $_SESSION['user_id'];
$data = mysqli_query($koneksi, "SELECT booking.*, lapangan.nama AS lapangan_nama
                                FROM booking 
                                JOIN lapangan ON booking.lapangan_id=lapangan.id
                                WHERE booking.user_id='$id'
                                ORDER BY booking.id DESC");
?>
<!DOCTYPE html>
<html>

<head>
    <title>Riwayat Booking</title>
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
                <a href="profil.php">Profil</a> |
            </div>
        </div>
        <h2 class="judul">Riwayat Booking</h2>
        <table>
            <tr>
                <th>Lapangan</th>
                <th>Tanggal</th>
                <th>Jam</th>
                <th>Total</th>
                <th>Pembayaran</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
            <?php while ($b = mysqli_fetch_assoc($data)) { ?>
                <tr>
                    <td><?= $b['lapangan_nama']; ?></td>
                    <td><?= $b['tanggal']; ?></td>
                    <td><?= $b['jam_mulai']; ?> - <?= $b['jam_selesai']; ?></td>
                    <td>Rp <?= $b['total_harga']; ?></td>
                    <td><?= $b['tipe_pembayaran'] ? $b['tipe_pembayaran'] : '-'; ?></td>
                    <td><?= $b['status']; ?></td>
                    <td>
                        <a class="btn" href="booking_detail.php?id=<?= $b['id']; ?>">Detail</a>

                        <a class="btn" href="?print=<?= $b['id']; ?>" target="_blank" style="background:#28a745;">
                            Print
                        </a>

                        <?php if ($b['status'] == 'ditolak') { ?>
                        <?php } elseif ($b['status'] == 'selesai') { ?>
                            <span style="color:green; font-size:13px;">Selesai</span <?php } ?> </td>

                </tr>
            <?php } ?>
        </table>
    </div>
</body>

</html>