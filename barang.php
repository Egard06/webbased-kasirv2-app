<?php
include 'authcheck.php';
include 'config.php';

$view = $dbconnect->query('SELECT * FROM barang');

?>

<!DOCTYPE html>
<html>
<head>
	<title>List Barang</title>
	<link rel="stylesheet" href="bootstrap/dist/css/bootstrap.css">
	<link rel="stylesheet" href="index.css">

	<style>
body {
	background-image: url("bootstrap/img/desa2.jpg");
	background-size: cover; /* or "contain" depending on your preference */
	background-repeat: no-repeat;
	background-position: center center;

}
table tr td, table tr th{
    background-color: rgba(0,0,0, 0.20) !important;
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

	<?php if (isset($_SESSION['success']) && $_SESSION['success'] != '') {?>

		<div class="alert alert-success" role="alert">
			<?=$_SESSION['success']?>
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
						<a href="riwayat_kasir.php" class="btn text-light specific-btn">Riwayat Transaksi</a>
                        <a href="logout.php" class="btn text-light specific-btn">Logout</a>
                    </div>
                </div>
            </div>
			
	<h1 class="mt-3 text-white">List Barang</h1>
	<a href="barang_add.php" class="btn btn-primary">Tambah Barang</a>
	<a href="index.php" class="btn btn-warning">Kembali</a>
	<hr>
	<table class="table table-bordered border-black">
		<tr >
			<th class="text-white text-center">ID Barang</th>
			<th class="text-white text-center">Nama</th>
			<th class="text-white text-center">Harga</th>
			<th class="text-white text-center">Jumlah Stok</th>
			<th class="text-white text-center">Aksi</th>
		</tr>
		<?php

        while ($row = $view->fetch_array()) { ?>

		<tr>
			<td class="text-white"> <?= $row['id_barang'] ?> </td>
			<td class="text-white"><?= $row['nama'] ?></td>
			<td class="text-white"><?=$row['harga']?></td>
			<td class="text-white"><?=$row['jumlah']?></td>
			<td class="text-center">
				<a href="barang_edit.php?id=<?= $row['id_barang'] ?>" class="btn btn-warning text">Edit</a> 
				<a href="barang_hapus.php?id=<?= $row['id_barang'] ?>" class="btn btn-danger text" onclick="return confirm('apakah anda yakin?')">Hapus</a>
			</td>
		</tr>

		<?php }
        ?>

	</table>
</div>
</body>
</html>
