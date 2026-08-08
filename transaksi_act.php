<?php

include 'config.php';

include "authcheckkasir.php";

//menghilangkan Rp pada nominal
$bayar = preg_replace('/\D/', '', $_POST['bayar']);

$tanggal_waktu = date('Y-m-d H:i:s');
$nomor = rand(111111,999999);
$total = $_POST['total'];
$nama_user = $_SESSION['nama_user'];
$kembali = $bayar - $total;

//insert ke tabel transaksi
mysqli_query($dbconnect, "INSERT INTO transaksi (id_transaksi, tanggal_waktu, nomor, total, nama_user, bayar, kembali) VALUES (NULL, '$tanggal_waktu','$nomor','$total','$nama_user','$bayar','$kembali')");

//mendapatkan id transaksi baru
$id_transaksi = mysqli_insert_id($dbconnect);

//insert ke detail transaksi
foreach ($_SESSION['cart'] as $key => $value) {
    
    $id_barang = $value['id'];
    $harga = $value['harga'];
    $qty = $value['qty'];
    $tot = $harga*$qty ;

    $selSto = mysqli_query($dbconnect,"SELECT jumlah FROM barang WHERE id_barang='$id_barang'");
    $sto    = mysqli_fetch_assoc($selSto);
    $jumlah = $sto['jumlah'];
    $sisa   = $jumlah - $qty;

    mysqli_query($dbconnect,"INSERT INTO transaksi_detail (id_transaksi_detail,id_transaksi,id_barang,harga,qty,total) VALUES (NULL,'$id_transaksi','$id_barang','$harga','$qty','$tot')");
    mysqli_query($dbconnect,"UPDATE barang SET jumlah='$sisa' WHERE id_barang='$id_barang'");
}

$_SESSION['cart'] = [];

header("location:transaksi_selesai.php?idtrx=".$id_transaksi);

?>