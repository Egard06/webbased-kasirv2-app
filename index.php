<?php
include 'config.php';
include 'authcheck.php';

$barang = mysqli_query($dbconnect, "SELECT*FROM barang");
$jml_barang = mysqli_num_rows($barang);

$role = mysqli_query($dbconnect, "SELECT*FROM role");
$jml_role = mysqli_num_rows($role);

$user = mysqli_query($dbconnect, "SELECT*FROM user");
$jml_user = mysqli_num_rows($user);

$transaksi = mysqli_query($dbconnect, "SELECT*FROM transaksi");
$jml_transaksi = mysqli_num_rows($transaksi);

?>

<!DOCTYPE html>
<html>
    <head>
        <title> Selamat Datang di Dashboard</title>
        <link rel="stylesheet" href="bootstrap/dist/css/bootstrap.css">
        <link rel="stylesheet" href="bootstrap\bootstrap-icons-1.11.3\font\bootstrap-icons.min.css">
        <link rel="stylesheet" href="">
        <style>
            body {
                background-image: url("bootstrap/img/desa2.jpg");
                background-size: cover;
                background-repeat: no-repeat;
                background-position: center center;
            }
            .new-line {
                white-space: pre-line;
            }
            .specific-btn:hover {
                background-color: #F4CE14; /* Change this to the desired brighter color on hover */
                transition: background-color 0.3s ease, color 0.3s ease; /* Smooth transition effect */
            }
            .card-body a.btn:hover {
                background-color: #e3fff350; /* Change this to the desired brighter color on hover */
                transition: background-color 0.3s ease, color 0.3s ease; /* Smooth transition effect */
            }
            .bg-chill {
                background-color: #39A7FF;
            }
            .bg-1 {
                background-color: #82CD47;
            }
            .bg-2 {
                background-color: #FFB534;
            }
            .bg-3 {
                background-color: #FF8080;
            }
            .bg-4 {
                background-color: #5CD2E6;
            }
            .bg-img {
                background-color: #F8FAE5;
            }
        </style>
        
    </head>
    <body> 
        <div class="container">
            <div class="content mt-3">
            <marquee class="text-white mt-3"><font size="6">SELAMAT DATANG DI APLIKASI KASIR WARUNG ACIL</font></marquee>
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
            <div class="content mt-3">
                <div class="row">
                    <div class="col-sm-3">
                        <div class="card border-black"> 
                            <div class="card-body bg-1 text-center">
                                <h3>List Barang</h3>
                                <svg xmlns="http://www.w3.org/2000/svg" width="100px" height="100px" class="bi bi-basket" viewBox="0 0 16 16">
                                    <path d="M5.757 1.071a.5.5 0 0 1 .172.686L3.383 6h9.234L10.07 1.757a.5.5 0 1 1 .858-.514L13.783 6H15a1 1 0 0 1 1 1v1a1 1 0 0 1-1 1v4.5a2.5 2.5 0 0 1-2.5 2.5h-9A2.5 2.5 0 0 1 1 13.5V9a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h1.217L5.07 1.243a.5.5 0 0 1 .686-.172zM2 9v4.5A1.5 1.5 0 0 0 3.5 15h9a1.5 1.5 0 0 0 1.5-1.5V9zM1 7v1h14V7zm3 3a.5.5 0 0 1 .5.5v3a.5.5 0 0 1-1 0v-3A.5.5 0 0 1 4 10m2 0a.5.5 0 0 1 .5.5v3a.5.5 0 0 1-1 0v-3A.5.5 0 0 1 6 10m2 0a.5.5 0 0 1 .5.5v3a.5.5 0 0 1-1 0v-3A.5.5 0 0 1 8 10m2 0a.5.5 0 0 1 .5.5v3a.5.5 0 0 1-1 0v-3a.5.5 0 0 1 .5-.5m2 0a.5.5 0 0 1 .5.5v3a.5.5 0 0 1-1 0v-3a.5.5 0 0 1 .5-.5"
                                    style="fill: #F8FAE5;"/>
                                </svg>
                                <br><br>
                                <h2><?php echo $jml_barang;?></h2>
                                <hr>
                                <a href="barang.php" class="btn btn-dark btn-sm">Lihat Data</a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-sm-3">
                        <div class="card border-black">
                            <div class="card-body bg-2 text-center user">
                                <h3>List Role</h3>
                                <img src="bootstrap/img/counter.png" width="100px" height="100px">
                                <br><br>
                                <h2><?php echo $jml_role;?></h2>
                                <hr>
                                <a href="role.php" class="btn btn-dark btn-sm">Lihat Data</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="card border-black">
                            <div class="card-body bg-3 text-center">
                                <h3>List User</h3>
                                <img src="bootstrap/img/user.png" width="100px" height="100px">
                                <br><br>
                                <h2><?php echo $jml_user;?></h2>
                                <hr>
                                <a href="user.php" class="btn btn-dark btn-sm">Lihat Data</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="card border-black">
                            <div class="card-body bg-4 text-center user">
                                <h3>Riwayat Transaksi</h3>
                                <img src="bootstrap/img/history.png" width="100px" height="100px">
                                <br><br>
                                <h2><?php echo $jml_transaksi;?></h2>
                                <hr>
                                <a href="riwayat_kasir.php" class="btn btn-dark btn-sm">Lihat Data</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="content mt-3">
                <div class="card opacity-75 bg-chill">
                    <div class="card-body text-white">
                        <p>Halo <b><?php echo $_SESSION['nama_user']; ?></b>, Anda telah login sebagai <b><?php echo $_SESSION['nama_user']; ?></b> dengan Nomor ID <b><?php echo $_SESSION['role_id']; ?></b>.</p>
                    </div>
                </div>
            </div>
            <div class="content mt-3">
                <p class="text-center text-white new-line">©2024 Aplikasi Kasir Digital 
                    Made with 💖 by Egarda Kurniawan🔥</p>
            </div>
        </div>
        <link rel="stylesheet" href="../bootstrap/dist/js/bootstrap.min.js">
    </body>
</html>