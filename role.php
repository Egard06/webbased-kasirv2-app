<?php
include 'authcheck.php';
include 'config.php';


$view = $dbconnect->query('SELECT * FROM role');

?>
<!DOCTYPE html>
<html>
<head>
	<title>List Role</title>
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

<div class="container">

	<?php if(isset($_SESSION['success']) && $_SESSION['success'] != '') {?>

		<div class="alert alert-success" role="alert">
			<?=$_SESSION['success']?>
		</div>

	<?php
		}
		$_SESSION['success'] = '';
	?>
<div class="content mt-3 mb-3">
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
	<h1 class="text-light">List Role</h1>
	<a href="role_add.php" class="btn btn-primary">Tambah Role</a>
	<a href="index.php" class="btn btn-warning">Kembali</a>
	<hr>
	<table class="table table-bordered border-black">
		<tr>
			<th class="text-light text-center">ID Role</th>
			<th class="text-light text-center">Nama</th>
			<th class="text-light text-center">Aksi</th>
		</tr>
		<?php

		while ($row = $view->fetch_array()) { ?>

		<tr>
			<td class="text-light"> <?= $row['id_role'] ?> </td>
			<td class="text-light"><?= $row['nama'] ?></td>
			<td class="text-center">
				<a href="role_edit.php?id=<?=$row['id_role']?>" class="btn btn-warning text">Edit</a> 
				<a href="role_hapus.php?id=<?=$row['id_role']?>" onclick="return confirm('apakah anda yakin?')" class="btn btn-danger text">Hapus</a>
			</td>
		</tr>

		<?php }
		?>

	</table>

</div>