<?php
include 'authcheck.php';
include 'config.php';

// Set the default timezone to UTC
date_default_timezone_set('UTC');

$view = $dbconnect->query('SELECT * FROM transaksi_detail, barang, user, transaksi WHERE user.nama_user=transaksi.nama_user AND transaksi.id_transaksi=transaksi_detail.id_transaksi AND barang.id_barang=transaksi_detail.id_barang');

?>

<!DOCTYPE html>
<html>
<head>
    <title>List Riwayat Kasir</title>
    <link rel="stylesheet" href="bootstrap/dist/css/bootstrap.css">
    <link rel="stylesheet" href="index.css">

    <style>
        body {
            background-image: url("bootstrap/img/desa2.jpg");
            background-size: cover; /* or "contain" depending on your preference */
            background-repeat: no-repeat;
            background-position: center center;
        }

        table tr td, table tr th {
            background-color: rgba(0, 0, 0, 0.20) !important;
            backdrop-filter: blur(2px) brightness(115%);
        }

        .bg-chill {
            background-color: #39A7FF;
            }

        .specific-btn:hover {
            background-color: #e3fff350; /* Change this to the desired brighter color on hover */
            transition: background-color 0.3s ease, color 0.3s ease; /* Smooth transition effect */
        }

    </style>
</head>
<body>
<div class="container">

    <?php if (isset($_SESSION['success']) && $_SESSION['success'] != '') { ?>

        <div class="alert alert-success" role="alert">
            <?= $_SESSION['success'] ?>
        </div>

        <?php
        }
        $_SESSION['success'] = '';
    ?>

    <div class="content mt-3">
        <div class="card bg-chill bg-gradient">
            <div class="card-body">
                <a href="index.php" class="btn text-light specific-btn">Dashboard</a>
                <a href="barang.php" class="btn text-light specific-btn">Barang</a>
                <a href="role.php" class="btn text-light specific-btn">Role</a>
                <a href="user.php" class="btn text-light specific-btn">User</a>
                <a href="riwayat_kasir.php" class="btn text-light specific-btn">History Pembayaran</a>
                <a href="logout.php" class="btn text-light specific-btn">Logout</a>
            </div>
        </div>
    </div>

    <h1 class="mt-3 text-white">List Riwayat Kasir</h1>
    <a href="export_excel.php" class="btn btn-primary mt-3">Cetak laporan</a>
    <hr>
    <table class="table table-bordered border-black">
        <tr>
            <th class="text-white text-center">ID Transaksi</th>
            <th class="text-white text-center">Tanggal Waktu</th>
            <th class="text-white text-center">Barang</th>
            <th class="text-white text-center">Jumlah Barang</th>
            <th class="text-white text-center">Sub Total</th>
            <th class="text-white text-center">Total</th>
            <th class="text-white text-center">Di Bayar</th>
            <th class="text-white text-center">Kembalian</th>
            <th class="text-white text-center">Nama Kasir</th>
            <th class="text-white text-center">Aksi</th>
        </tr>
        <?php

        $currentTransactionId = null;

        while ($row = $view->fetch_array()) { 
            if ($row['id_transaksi'] !== $currentTransactionId) {
                // Display a new row for a different transaction
                $currentTransactionId = $row['id_transaksi'];
                ?>
                <tr>
                    <td class="text-white"><?= $row['id_transaksi'] ?> </td>
                    <td class="text-white"><?= convertToWITA($row['tanggal_waktu']) ?> </td>
                    <td class="text-white"><?= $row['nama'] ?></td>
                    <td class="text-white"><?= $row['qty'] ?></td>
                    <td class="text-white"><?= $row['harga'] * $row['qty'] ?></td>
                    <td class="text-white"><?= $row['total'] ?></td>
                    <td class="text-white"><?= $row['bayar'] ?></td>
                    <td class="text-white"><?= $row['kembali'] ?></td>
                    <td class="text-white"><?= $row['nama_user'] ?></td>
                    <td class="text-center">
                        <a href="transaksi_selesai.php?idtrx=<?= $row['id_transaksi'] ?>" class="btn btn-info text">Lihat</a>
                    </td>
                </tr>
            
            <?php } else { ?>
                <!-- Display additional items for the same transaction -->
                <tr>
                    <td></td>
                    <td></td>
                    <td class="text-white"><?= $row['nama'] ?></td>
                    <td class="text-white"><?= $row['qty'] ?></td>
                    <td class="text-white"><?= $row['harga'] * $row['qty'] ?></td>
                    <td colspan="1"></td>
                    <td colspan="1"></td>
                    <td colspan="1"></td>
                    <td colspan="1"></td>
                    <td colspan="1"></td>
                        
                    </td>
                </tr>
                
            <?php } ?>
        <?php }

        function convertToWITA($utcDateTime)
        {
            $dateTimeUTC = new DateTime($utcDateTime, new DateTimeZone('UTC'));
            $dateTimeWITA = clone $dateTimeUTC;
            
            // Subtract one hour from the converted time
            $dateTimeWITA->modify('-1 hour');
            
            $dateTimeWITA->setTimezone(new DateTimeZone('Asia/Makassar'));
            return $dateTimeWITA->format('Y-m-d H:i:s');
        }
        ?>
    </table>
</div>
</body>
</html>
