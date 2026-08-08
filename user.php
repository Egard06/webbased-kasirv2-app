
<?php
include 'authcheck.php';
include 'config.php';



$view = $dbconnect->query("SELECT u.*,r.nama as nama_role FROM user as u INNER JOIN role as r ON u.role_id=r.id_role");

?>
<!DOCTYPE html>
<html>
<head>
	<title>List User</title>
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

	<h1 class="mt-3 text-light">List User</h1>
	<a href="user_add.php" class="btn btn-primary">Tambah User</a>
	<a href="index.php" class="btn btn-warning">Kembali</a>
	<hr>
	<table class="table table-bordered border-black">
		<tr>
			<th class="text-white text-center">ID User</th>
			<th class="text-white text-center">Nama</th>
			<th class="text-white text-center">Username</th>
			<th class="text-white text-center">Password</th>
			<th class="text-white text-center">Role Akses</th>
			<th class="text-white text-center">Aksi</th>
		</tr>
		<?php

		while ($row = $view->fetch_array()) { ?>

		<tr>
			<td class="text-white"> <?= $row['id_user'] ?> </td>
			<td class="text-white"><?= $row['nama_user'] ?></td>
			<td class="text-white"><?=$row['username']?></td>
			<td class="text-white"><?=$row['password']?></td>
			<td class="text-white"><?=$row['nama_role']?></td>
			<td class="text-center">
				<a href="user_edit.php?id=<?= $row['id_user'] ?>" class="btn btn-warning text">Edit</a> 
				<a href="user_hapus.php?id=<?= $row['id_user'] ?>" onclick="return confirm('apakah anda yakin?')" class="btn btn-danger text">Hapus</a>
			</td>
		</tr>

		<?php }
		?>

	</table>
</div>