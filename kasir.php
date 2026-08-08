<?php
include 'config.php';
include 'authcheckkasir.php';

$barang = mysqli_query($dbconnect, 'SELECT * FROM barang');

$sum = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $key => $value) {
        $sum += ($value['harga'] * $value['qty']);
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Kasir</title>
    <link rel="stylesheet" href="bootstrap/dist/css/bootstrap.css">
    <style>
body {
    background-image: url("bootstrap/img/desa2.jpg");
    background-size: cover; /* or "contain" depending on your preference */
    background-repeat: no-repeat;
    background-position: center center;

}

.bg-chill {
    background-color: #39A7FF;
}

.specific-btn:hover {
    background-color: #e3fff350; /* Change this to the desired brighter color on hover */
    transition: background-color 0.3s ease, color 0.3s ease; /* Smooth transition effect */
}


table tr td, table tr th{
    background-color: rgba(0,0,0, 0.20) !important;
	backdrop-filter: blur(15px) brightness(80%);


section {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    width: 100%;
    background: url("bootstrap/img/desa2.jpg") no-repeat;
    background-position: center;
    background-size: cover;
}

input {
    background-color: rgba(0,0,0, 0.20) !important;
	backdrop-filter: blur(15px) brightness(80%);
}

.form-box {
    position: relative;
    width: 100%;
    height: 700px;
    background: transparent;
    border: none;
    border-radius: 100px;
    backdrop-filter: blur(15px) brightness(80%);
    display: flex;
    justify-content: center;
    align-items: center;
}

h2 {
    font-size: 2em;
    color: #fff;
    text-align: center;
}

.inputbox {
    position: relative;
    margin: 30px 0;
    width: 610px;
    border-bottom: 2px solid #fff;
}

.inputbox label {
    position: absolute;
    top: 50%;
    left: 5px;
    transform: translateY(-50%);
    color: #fff;
    font-size: 1em;
    pointer-events: none;
    transition: 0.5s;
}

/* animations: start */
input:focus~label,
input:valid~label {
    top: -5px;
}

/* animation:end */
.inputbox input {
    width: 100%;
    height: 50px;
    background: transparent;
    border: none;
    outline: none;
    font-size: 1em;
    padding: 0 35px 0 5px;
    color: #fff;
}

.inputbox ion-icon {
    position: absolute;
    right: 8px;
    color: #fff;
    font-size: 1.2em;
    top: 20px;
}

.forget {
    margin: -10px 0 17px;
    font-size: 0.9em;
    color: #fff;
    display: flex;
    justify-content: space-between;
}

.forget label input {
    margin-right: 3px;
}

.forget a {
    color: #fff;
    text-decoration: none;
}

.forget a:hover {
    text-decoration: underline;
}

button {
    width: 100%;
    height: 40px;
    border-radius: 40px;
    background-color: #fff;
    border: none;
    outline: none;
    cursor: pointer;
    font-size: 1em;
    font-weight: 600;
}

.register {
    font-size: 0.9em;
    color: #fff;
    text-align: center;
    margin: 25px 0 10px;
}

.register p a {
    text-decoration: none;
    color: #fff;
    font-weight: 600;
}

.register p a:hover {
    text-decoration: underline;
}

@media screen and (max-width: 480px) {
    .form-box {
        width: 100%;
        border-radius: 0px;
    }
}


}

</style>
</head>
<body>
    <div class="container">
    <div class="content mt-3">
                <div class="card bg-chill bg-gradient">
                    <div class="card-body">
                        <a href="logout.php" class="btn text-light specific-btn">Logout</a>
                    </div>
                </div>
            </div>
        <div class="row">
            <div class="col-md-12">
                <h1 class="text-light">Kasir</h1>
                <h2 class="text-light">Hai <?=$_SESSION['nama_user']?></h2>
            </div>
        </div>
        <hr>
        <div class="row">
            <div class="col-md-8">
                <form method="post" action="keranjang_act.php" class="form-inline">
                    <div class="btn-group" role="group" aria-label="basic mixed style example">
                        <select name="id_barang" class="form-control">
                            <option class="text-light" value="">Pilih Barang</option>
                            <?php
                            while ($row = mysqli_fetch_array($barang)) {
                                ?>
                                <option value="<?=$row['id_barang']?>"><?=$row['nama']?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="btn-group" role="group" aria-label="basic mixed style example">
                        <input type="number" name="qty" class="form-control" placeholder="Jumlah">
                    </div>
                    <button class="btn btn-primary bi-round btn-tambah" type="submit">Tambah</button>
                </form>
                <br>
                <form method="post" action="keranjang_update.php">
                    <table class="table table-bordered">
                        <tr>
                            <th class="text-light">Nama</th>
                            <th class="text-light">Harga</th>
                            <th class="text-light">Qty</th>
                            <th class="text-light">Sub Total</th>
                            <th class="text-light">Aksi</th>
                        </tr>
                        <?php if (isset($_SESSION['cart'])): ?>
                            <?php foreach ($_SESSION['cart'] as $key => $value) { ?>
                                <tr>
                                    <td class="text-light"><span><?= $value['nama'] ?></span></td>
                                    <td align="right" class="text-light"><?=number_format($value['harga'])?></td>
                                    <td class="col-md-2 text-light">
                                        <input type="number" class="text-light" name="qty[]" value="<?=$value['qty']?>" class="form-control">
                                    </td>
                                    <td class="text-light" align="right">Rp. <?=number_format($value['qty'] * $value['harga'])?></td>
                                    <td><a href="keranjang_hapus.php?id=<?=$value['id']?>" class="btn btn-danger">Hapus<i class="bi bi-round"></i></a></td>
                                </tr>
                            <?php } ?>
                        <?php endif; ?>
                    </table>
                    <button type="submit" class="btn btn-success">Perbarui</button>
                    <a href="keranjang_reset.php" class="btn btn-primary" >Reset Keranjang</a>
                </form>
                <br><br>
            </div>
            <div class="col-md-6">
                <div class="row justify-content-end">
                    <div class="text-right ">
                        <h3 class="text-light">Total Rp. <?=number_format($sum)?></h3>
                    </div>
                    <div>
                        <form action="transaksi_act.php" method="POST">
                            <input type="hidden" name="total" value="<?=$sum?>">
                            <div class="form-group">
                                <label class="text-light">Bayar</label>
                                <input type="text" id="bayar" name="bayar" class="form-control">
                            </div>
                            <button type="submit" class="mt-2 btn btn-primary mb-3">Selesai</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script type="text/javascript">
        var bayar = document.getElementById('bayar');

        bayar.addEventListener('keyup', function (e) {
            bayar.value = formatRupiah(this.value, 'Rp. ');
        });

        function formatRupiah(angka, prefix) {
            var number_string = angka.replace(/[^,\d]/g, '').toString(),
                split = number_string.split(','),
                sisa = split[0].length % 3,
                rupiah = split[0].substr(0, sisa),
                ribuan = split[0].substr(sisa).match(/\d{3}/gi);

            if (ribuan) {
                separator = sisa ? '.' : '';
                rupiah += separator + ribuan.join('.');
            }

            rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
            return prefix == undefined ? rupiah : (rupiah ? 'Rp. ' + rupiah : '');
        }

        function cleanRupiah(rupiah) {
            var clean = rupiah.replace(/\D/g, '');
            return clean;
        }
    </script>
</body>
</html>
