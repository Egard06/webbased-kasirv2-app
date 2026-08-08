<?php
include 'config.php';

$id_trx = $_GET['idtrx'];

$data = mysqli_query($dbconnect, "SELECT * FROM transaksi WHERE id_transaksi='$id_trx'");
$trx = mysqli_fetch_assoc($data);

$detail = mysqli_query($dbconnect, "SELECT transaksi_detail.*, barang.nama FROM `transaksi_detail` INNER JOIN barang ON 
transaksi_detail.id_barang=barang.id_barang WHERE transaksi_detail.id_transaksi='$id_trx'");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasir Selesai</title>
    <style type="text/css">
        body {
            color: #a7a7a7;
        }
    </style>
</head>
<body onload="window.print(); self.close();">
    <div align="center">
        <table width="500" border="0" cellpadding="1" cellspacing="0">
            <tr>
                <th>WARUNG ACIL<br>
                    Jl At-Taubah Tanjung Selor<br>
                    Distrik Telur Pecah x Pimping x Transpungkur City</th>
            </tr>
            <tr align="center">
                <td><hr></td>
            </tr>
            <tr>
            <td>#<?=$trx['nomor']?> | <?=convertTimezone($trx['tanggal_waktu'], 'd-m-Y H:i:s', 'UTC', 'Asia/Jakarta')?> <?=$trx['nama_user']?></td>
            </tr>
            <tr>
                <td><hr></td>
            </tr>
        </table>
        <table width="500" border="0" cellpadding="3" cellspacing="0">
            <?php while ($row = mysqli_fetch_array($detail)) { ?>
                <tr>
                    <td valign="top"><?= $row['nama'] ?></td>
                    <td valign="top"><?= $row['qty'] ?></td>
                    <td valign="top" align="right"><?= number_format($row['harga']) ?></td>
                    <td valign="top" align="right"><?= number_format($row['total']) ?></td>
                </tr>
            <?php } ?>
            <tr>
                <td colspan="4"><hr></td>
            </tr>
            <tr>
                <td align="right" colspan="3">Total</td>
                <td align="right"><?= number_format($trx['total']) ?></td>
            </tr>
            <tr>
                <td align="right" colspan="3">Bayar</td>
                <td align="right"><?= number_format($trx['bayar']) ?></td>
            </tr>
            <tr>
                <td align="right" colspan="3">Kembali</td>
                <td align="right"><?= number_format($trx['kembali']) ?></td>
            </tr>
        </table>
        <table width="500" border="0" cellpadding="1" cellspacing="0">
            <tr>
                <td><hr></td>
            </tr>
            <tr>
                <th>Terimakasih, Silakan Berkunjung Kembali</th>
            </tr>
            <tr>
                <th>==== Layanan Konsumen ====</th>
            </tr>
            <tr>
                <th>SMS/CALL 085348985254 </th>
            </tr>
        </table>
    </div>
    <?php
		function convertTimezone($dateTimeString, $format, $fromTimeZone, $toTimeZone) {
		$dateTime = new DateTime($dateTimeString, new DateTimeZone($fromTimeZone));
		$dateTime->setTimezone(new DateTimeZone($toTimeZone));
		return $dateTime->format($format);
	}
	?>
</body>
</html>
