<?php
session_start();
include "../koneksi.php";

// ==========================
// PRINT INVOICE
// ==========================
if (isset($_GET['print'])) {
    $id = (int) $_GET['print'];

    $data = mysqli_fetch_assoc(mysqli_query($koneksi, "
        SELECT booking.*, 
        user.nama as user_nama,
        user.email,
        user.no_hp,
        lapangan.nama as lap_nama,
        lapangan.tipe
        FROM booking
        JOIN user ON user.id = booking.user_id
        JOIN lapangan ON lapangan.id = booking.lapangan_id
        WHERE booking.id='$id'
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
                    <td>: <?= $data['user_nama']; ?></td>
                </tr>
                <tr>
                    <td>Email</td>
                    <td>: <?= $data['email']; ?></td>
                </tr>
                <tr>
                    <td>No HP</td>
                    <td>: <?= $data['no_hp']; ?></td>
                </tr>
                <tr>
                    <td>Lapangan</td>
                    <td>: <?= $data['lap_nama']; ?> (<?= $data['tipe']; ?>)</td>
                </tr>
                <tr>
                    <td>Tanggal</td>
                    <td>: <?= $data['tanggal']; ?></td>
                </tr>
                <tr>
                    <td>Jam</td>
                    <td>: <?= $data['jam_mulai']; ?> - <?= $data['jam_selesai']; ?></td>
                </tr>
                <tr>
                    <td>Status</td>
                    <td>: <?= $data['status']; ?></td>
                </tr>
            </table>

            <hr>

            <table>
                <tr>
                    <td>Total Bayar</td>
                    <td class="total">: Rp <?= $data['total_harga']; ?></td>
                </tr>
            </table>

            <br><br>
            <p style="text-align:right;">Ttd Admin</p>
        </div>

    </body>

    </html>
    <?php
    exit;
}

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../index.php");
    exit;
}

$msg = "";

// ==========================
// HAPUS BOOKING (SELESAI / DITOLAK)
// ==========================
if (isset($_GET['hapus'])) {
    $hid = (int) $_GET['hapus'];

    mysqli_query($koneksi, "
        DELETE FROM booking 
        WHERE id='$hid' 
        AND status IN ('ditolak','selesai')
    ");

    $msg = "Booking berhasil dihapus.";
}

// ==========================
// ACC / TOLAK / SELESAI BOOKING
// ==========================
if (isset($_GET['set']) && isset($_GET['id'])) {
    $status = $_GET['set'];
    $bid = (int) $_GET['id'];

    mysqli_query($koneksi, "
        UPDATE booking 
        SET status='$status' 
        WHERE id='$bid'
    ");

    $msg = "Status booking diubah menjadi $status.";
}

// detail booking
$bid = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$detail = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT booking.*, 
    user.nama as user_nama, 
    user.email, 
    user.no_hp,
    lapangan.nama as lap_nama, 
    lapangan.tipe 
    FROM booking 
    JOIN user ON user.id = booking.user_id
    JOIN lapangan ON lapangan.id = booking.lapangan_id
    WHERE booking.id='$bid'"));

$book = mysqli_query($koneksi, "SELECT booking.*, user.nama as user_nama, lapangan.nama as lap_nama 
    FROM booking 
    JOIN user ON user.id = booking.user_id
    JOIN lapangan ON lapangan.id = booking.lapangan_id
    ORDER BY booking.id DESC");
?>
<!DOCTYPE html>
<html>

<head>
    <title>Kelola Booking</title>
    <link rel="stylesheet" href="../style.css">
</head>

<body>
    <div class="box">
        <div class="topbar">
            <div>Halo <?= $_SESSION['admin_nama']; ?></div>
            <div>
                <a href="dashboard.php">Dashboard</a> |
                <a href="booking_approve.php">Semua Booking</a> |
                <a href="data_lapangan.php">Data Lapangan</a> |
                <a href="chat_admin.php">Chat</a> |
                <a href="../logout.php">Logout</a>
            </div>
        </div>
        <?php if ($msg) {
            echo "<div class='message'>$msg</div>";
        } ?>

        <?php if ($detail) { ?>
            <h2 class="judul">Detail Booking</h2>
            <div class="card">
                <p><b>User:</b> <?= $detail['user_nama']; ?> (<?= $detail['email']; ?>)</p>
                <p><b>No. HP:</b> <?= $detail['no_hp'] ? $detail['no_hp'] : '-'; ?></p>
                <p><b>Lapangan:</b> <?= $detail['lap_nama']; ?> (<?= $detail['tipe']; ?>)</p>
                <p><b>Tanggal:</b> <?= $detail['tanggal']; ?></p>
                <p><b>Jam:</b> <?= $detail['jam_mulai']; ?> - <?= $detail['jam_selesai']; ?></p>
                <p><b>Total Harga:</b> Rp <?= $detail['total_harga']; ?></p>
                <p><b>Tipe Pembayaran:</b> <?= $detail['tipe_pembayaran'] ? $detail['tipe_pembayaran'] : '-'; ?></p>
                <?php if ($detail['bukti_transfer']) { ?>
                    <p><b>Bukti Transfer:</b> <a href="../assets/uploads/<?= $detail['bukti_transfer']; ?>"
                            target="_blank">Lihat</a></p>
                <?php } ?>
                <p><b>Status:</b> <?= $detail['status']; ?></p>
                <?php if ($detail['status'] == 'pending') { ?>
                    <p>
                        <a class="btn" href="?id=<?= $bid; ?>&set=diterima">ACC</a>
                        <a class="btn" href="?id=<?= $bid; ?>&set=ditolak" style="background:#d9534f;">Tolak</a>
                    </p>
                <?php } ?>

                <?php if ($detail['status'] == 'diterima') { ?>
                    <p>
                        <a class="btn" href="?id=<?= $bid; ?>&set=selesai" style="background:#6c757d;">
                            Tandai Selesai
                        </a>
                    </p>
                <?php } ?>

            </div>
            <br>
        <?php } ?>

        <h2 class="judul">Semua Booking</h2>
        <table>
            <tr>
                <th>User</th>
                <th>Lapangan</th>
                <th>Tanggal</th>
                <th>Jam</th>
                <th>Total</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
            <?php while ($b = mysqli_fetch_assoc($book)) { ?>
                <tr>
                    <td><?= $b['user_nama']; ?></td>
                    <td><?= $b['lap_nama']; ?></td>
                    <td><?= $b['tanggal']; ?></td>
                    <td><?= $b['jam_mulai']; ?> - <?= $b['jam_selesai']; ?></td>
                    <td>Rp <?= $b['total_harga']; ?></td>
                    <td><?= $b['status']; ?></td>
                    <td>
                        <a class="btn" href="?id=<?= $b['id']; ?>">Detail</a>

                        <a class="btn" href="?print=<?= $b['id']; ?>" target="_blank" style="background:#28a745;">
                            Print
                        </a>

                        <?php if ($b['status'] == 'ditolak' || $b['status'] == 'selesai') { ?>
                            <a class="btn" style="background:#dc3545;"
                                onclick="return confirm('Yakin ingin menghapus booking ini?')" href="?hapus=<?= $b['id']; ?>">
                                Hapus
                            </a>
                        <?php } ?>
                    </td>

                </tr>
            <?php } ?>
        </table>
    </div>
</body>

</html>