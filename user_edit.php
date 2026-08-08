
<?php
include 'config.php';
include 'authcheck.php';

$role = mysqli_query($dbconnect,"SELECT * FROM role");

if (isset($_GET['id'])) {
	$id = $_GET['id'];

	//menampilkan data berdasarkan ID
	$data = mysqli_query($dbconnect, "SELECT * FROM user where id_user='$id'");
	$data = mysqli_fetch_assoc($data);
}

if(isset($_POST['update']))
{
	$id = $_GET['id'];

	$nama_user = $_POST['nama_user'];
	$username = $_POST['username'];
	$password = $_POST['password'];
	$role_id = $_POST['role_id'];

	// Menyimpan ke database;
	mysqli_query($dbconnect, "UPDATE user SET nama_user='$nama_user', username='$username', password='$password', role_id=$role_id where id_user='$id' ");

	$_SESSION['success'] = 'Berhasil memperbaruhi data';

	// mengalihkan halaman ke list barang
	header('location: user.php');
}

?>
<!DOCTYPE html>
<html>
<head>
	<title>List User</title>
	<link rel="stylesheet" href="bootstrap/dist/css/bootstrap.css">
	<style>
body {
    background-image: url(bootstrap/img/desa2.jpg);
    background-size: cover; /* or "contain" depending on your preference */
    background-repeat: no-repeat;
    background-position: center center;

* {
    margin: 0;
    padding: 0;
    font-family: "Trebuchet MS", "Lucida Sans Unicode", "Lucida Grande", "Lucida Sans", Arial, sans-serif;
}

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

.bg-chill {
                background-color: #39A7FF;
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
	<div class="container text-light pt-3 pb-3">
    
    
    <div class="form-box mt-3">
                        <div class="form-value">
                            <form method="post">
                            
                             <h2>Edit User</h2>
                            <div class="inputbox"> <input type="text" name="nama_user" value="<?=$data['nama_user']?>" > <label>Nama</label> </div>
                            <div class="inputbox">  <input type="text" name="username"value="<?=$data['username']?>" > <label>Username</label> </div>
                            <div class="inputbox">  <input type="text" name="password" value="<?=$data['password']?>" > <label>Password</label> </div>
							<div class="">
                    <label>Role Akses</label>
                    <select class="form-control" name="role_id">
                        <option value="">Pilih Role Akses</option>
                        <?php while($row = mysqli_fetch_array($role)){?>
                            <option value="<?=$row['id_role']?>" <?=$row['id_role']==$data['role_id']?'selected':''?>><?=$row['nama']?></option>
                        <?php } ?>
                    </select>
                </div>
                          <input type="submit" name="update" value="Perbarui" class="btn btn-primary mt-3">
        <a href="user.php" class="btn btn-warning mt-3">Kembali</a>
</form>

                            
                        </div>
                    </div>
                </div>
        
    </form>
</div>
</div>
</div>