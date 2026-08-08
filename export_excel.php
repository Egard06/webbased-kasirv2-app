<?php
include 'config.php';

$view = $dbconnect->query('SELECT * FROM transaksi_detail, barang, user, transaksi WHERE user.nama_user=transaksi.nama_user AND transaksi.id_transaksi=transaksi_detail.id_transaksi AND barang.id_barang=transaksi_detail.id_barang');

// Create an Excel file
$filename = 'riwayat_kasir_' . date('YmdHis') . '.xls';
header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment; filename="' . $filename . '"');

echo '<table border="1">
    <tr>
        <th>ID Transaksi</th>
        <th>Tanggal Waktu</th>
        <th>Barang</th>
        <th>Jumlah Barang</th>
        <th>Sub Total</th>
        <th>Total</th>
        <th>Di Bayar</th>
        <th>Kembalian</th>
        <th>Nama Kasir</th>
    </tr>';

$currentTransactionId = null;

while ($row = $view->fetch_array()) {
    if ($row['id_transaksi'] !== $currentTransactionId) {
        $currentTransactionId = $row['id_transaksi'];
        // Display a new row for a different transaction
        echo '<tr>
            <td>' . $row['id_transaksi'] . '</td>
            <td>' . convertToWITA($row['tanggal_waktu']) . '</td>
            <td>' . $row['nama'] . '</td>
            <td>' . $row['qty'] . '</td>
            <td>' . $row['harga'] * $row['qty'] . '</td>
            <td>' . $row['total'] . '</td>
            <td>' . $row['bayar'] . '</td>
            <td>' . $row['kembali'] . '</td>
            <td>' . $row['nama_user'] . '</td>
        </tr>';
    } else {
        // Display additional items for the same transaction
        echo '<tr>
            <td colspan="2"></td>
            <td>' . $row['nama'] . '</td>
            <td>' . $row['qty'] . '</td>
            <td>' . $row['harga'] * $row['qty'] . '</td>
            <td colspan="1"></td>
            <td colspan="1"></td>
            <td colspan="1"></td>
            <td colspan="1"></td>
        </tr>';
    }
}

echo '</table>';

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
