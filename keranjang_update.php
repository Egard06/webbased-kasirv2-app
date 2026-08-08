<?php

include 'config.php';
include 'authcheckkasir.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["qty"])) {
        $updatedQuantities = $_POST["qty"];

        foreach ($updatedQuantities as $key => $updatedQty) {
            $id_barang = $_SESSION['cart'][$key]['id'];
            $selSto = mysqli_query($dbconnect, "SELECT jumlah FROM barang WHERE id_barang='$id_barang'");
            $sto = mysqli_fetch_assoc($selSto);
            $stock = $sto['jumlah'];

            if ($updatedQty > $stock) {
                echo '<script>alert("Pesanan melebihi jumlah stock yang tersedia"); window.location.href = "kasir.php";</script>';
                exit;
            }
            $_SESSION['cart'][$key]['qty'] = $updatedQty;
        }
        header('Location: kasir.php');
    }
}
?>
