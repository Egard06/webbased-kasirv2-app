<?php
include 'config.php';
include 'authcheckkasir.php';

if (isset($_POST['id_barang'])) {
    $id_barang = $_POST['id_barang'];
    $qty = $_POST['qty'];

    $itemExists = false;
    foreach ($_SESSION['cart'] as $key => $value) {
        if ($value['id'] == $id_barang) {
            $itemExists = true;

            $selSto = mysqli_query($dbconnect, "SELECT jumlah FROM barang WHERE id_barang='$id_barang'");
            $sto = mysqli_fetch_assoc($selSto);
            $availableStock = $sto['jumlah'];

            if ($qty <= $availableStock) {
                $_SESSION['cart'][$key]['qty'] = $qty;
            } else {
                $_SESSION['cart'][$key]['qty'] = $availableStock;
                echo '<script>alert("Jumlah barang dalam keranjang telah disesuaikan dengan stock yang tersedia"); window.location.href = "kasir.php";</script>';
            }
            break;
        }
    }

    if (!$itemExists) {
        $selSto = mysqli_query($dbconnect, "SELECT jumlah FROM barang WHERE id_barang='$id_barang'");
        $sto = mysqli_fetch_assoc($selSto);
        $availableStock = $sto['jumlah'];

        if ($qty <= $availableStock) {
            $data = mysqli_query($dbconnect, "SELECT * FROM barang WHERE id_barang='$id_barang'");
            $b = mysqli_fetch_assoc($data);

            $barang = [
                'id' => $b['id_barang'],
                'nama' => $b['nama'],
                'harga' => $b['harga'],
                'qty' => $qty
            ];

            $_SESSION['cart'][] = $barang;
        } else {
            $data = mysqli_query($dbconnect, "SELECT * FROM barang WHERE id_barang='$id_barang'");
            $b = mysqli_fetch_assoc($data);

            $barang = [
                'id' => $b['id_barang'],
                'nama' => $b['nama'],
                'harga' => $b['harga'],
                'qty' => $availableStock
            ];

            $_SESSION['cart'][] = $barang;
            echo '<script>alert("Jumlah barang dalam keranjang telah disesuaikan dengan stock yang tersedia"); window.location.href = "kasir.php";</script>';
        }
    }

    header('location:kasir.php');
}
?>